<?php
declare(strict_types=1);

namespace App\Core;

final class Mailer
{
    public static string $lastError = '';

    private static function logError(string $msg): void
    {
        self::$lastError = $msg;
        $file = dirname(__DIR__, 2) . '/logs/activity.log';
        if (is_dir(dirname($file))) {
            @file_put_contents($file, '[' . date('Y-m-d H:i:s') . '] MAIL_ERROR ' . $msg . PHP_EOL, FILE_APPEND | LOCK_EX);
        }
    }

    public static function isConfigured(): bool
    {
        return defined('MAIL_USER') && defined('MAIL_PASS') && MAIL_USER !== '' && MAIL_PASS !== '';
    }

    public static function send(string $toEmail, string $toName, string $subject, string $htmlBody): bool
    {
        self::$lastError = '';
        if (!self::isConfigured()) {
            self::logError('Chua cau hinh MAIL_USER/MAIL_PASS (config/mail.local.php).');
            return false;
        }
        if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            self::logError('Email nguoi nhan khong hop le.');
            return false;
        }

        $implicitTls = (int)MAIL_PORT === 465;
        $ctx = stream_context_create(['ssl' => ['verify_peer' => true, 'verify_peer_name' => true, 'SNI_enabled' => true]]);
        $socket = @stream_socket_client(
            ($implicitTls ? 'ssl://' : 'tcp://') . MAIL_HOST . ':' . MAIL_PORT,
            $errno,
            $errstr,
            15,
            STREAM_CLIENT_CONNECT,
            $ctx
        );
        if (!$socket) {
            self::logError("Khong ket noi duoc SMTP {$errno} {$errstr}. Hosting co the chan cong " . MAIL_PORT . '.');
            return false;
        }
        stream_set_timeout($socket, 15);

        $read = static function () use ($socket): string {
            $data = '';
            while (($line = fgets($socket, 515)) !== false) {
                $data .= $line;
                if (isset($line[3]) && $line[3] === ' ') {
                    break;
                }
            }
            return $data;
        };

        $cmd = static function (string $command) use ($socket, $read): string {
            fwrite($socket, $command . "\r\n");
            return $read();
        };

        $expect = static function (string $resp, string $code, string $step): bool {
            if (str_starts_with($resp, $code)) {
                return true;
            }
            self::logError("SMTP buoc {$step} that bai: " . trim(substr($resp, 0, 200)));
            return false;
        };

        $ehloHost = 'taskflow.local';
        try {
            if (!$expect($read(), '220', 'ket noi')) return false;
            if (!$expect($cmd('EHLO ' . $ehloHost), '250', 'EHLO')) return false;

            if (!$implicitTls) {
                if (!$expect($cmd('STARTTLS'), '220', 'STARTTLS')) return false;
                $method = STREAM_CRYPTO_METHOD_TLS_CLIENT;
                if (!@stream_socket_enable_crypto($socket, true, $method)) {
                    self::logError('Khong bat duoc ma hoa TLS.');
                    return false;
                }
                if (!$expect($cmd('EHLO ' . $ehloHost), '250', 'EHLO sau TLS')) return false;
            }

            if (!$expect($cmd('AUTH LOGIN'), '334', 'AUTH')) return false;
            if (!$expect($cmd(base64_encode(MAIL_USER)), '334', 'USER')) return false;
            if (!$expect($cmd(base64_encode(str_replace(' ', '', MAIL_PASS))), '235', 'Dang nhap (kiem tra Mat khau ung dung Gmail)')) return false;

            if (!$expect($cmd('MAIL FROM:<' . MAIL_USER . '>'), '250', 'MAIL FROM')) return false;
            if (!$expect($cmd('RCPT TO:<' . $toEmail . '>'), '250', 'RCPT TO')) return false;
            if (!$expect($cmd('DATA'), '354', 'DATA')) return false;

            $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
            $encodedFrom    = '=?UTF-8?B?' . base64_encode(MAIL_FROM_NAME) . '?=';
            $encodedTo      = '=?UTF-8?B?' . base64_encode($toName) . '?=';

            $headers = [
                "From: {$encodedFrom} <" . MAIL_USER . ">",
                "To: {$encodedTo} <{$toEmail}>",
                "Subject: {$encodedSubject}",
                'Date: ' . date('r'),
                "MIME-Version: 1.0",
                "Content-Type: text/html; charset=UTF-8",
                "Content-Transfer-Encoding: base64",
            ];

            $payload = implode("\r\n", $headers) . "\r\n\r\n" . chunk_split(base64_encode($htmlBody)) . "\r\n.";
            $ok = $expect($cmd($payload), '250', 'gui noi dung');
            $cmd('QUIT');
            return $ok;
        } finally {
            fclose($socket);
        }
    }
}
