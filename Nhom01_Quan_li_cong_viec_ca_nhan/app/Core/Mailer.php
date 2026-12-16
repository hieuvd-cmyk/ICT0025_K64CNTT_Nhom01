<?php
declare(strict_types=1);

namespace App\Core;

final class Mailer
{
    public static function send(string $toEmail, string $toName, string $subject, string $htmlBody): bool
    {
        if (!defined('MAIL_USER') || !defined('MAIL_PASS') || MAIL_USER === '' || MAIL_PASS === '') {
            return false;
        }
        if (!filter_var($toEmail, FILTER_VALIDATE_EMAIL)) {
            return false;
        }

        $socket = @stream_socket_client(
            'tcp://' . MAIL_HOST . ':' . MAIL_PORT,
            $errno,
            $errstr,
            15
        );
        if (!$socket) {
            return false;
        }

        $read = static function () use ($socket): string {
            $data = '';
            while ($line = fgets($socket, 515)) {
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

        try {
            if (!str_starts_with($read(), '220')) return false;
            if (!str_starts_with($cmd('EHLO localhost'), '250')) return false;
            if (!str_starts_with($cmd('STARTTLS'), '220')) return false;

            if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLSv1_2_CLIENT | STREAM_CRYPTO_METHOD_TLSv1_3_CLIENT)) {
                return false;
            }

            if (!str_starts_with($cmd('EHLO localhost'), '250')) return false;
            if (!str_starts_with($cmd('AUTH LOGIN'), '334')) return false;
            if (!str_starts_with($cmd(base64_encode(MAIL_USER)), '334')) return false;
            if (!str_starts_with($cmd(base64_encode(str_replace(' ', '', MAIL_PASS))), '235')) return false;

            if (!str_starts_with($cmd('MAIL FROM:<' . MAIL_USER . '>'), '250')) return false;
            if (!str_starts_with($cmd('RCPT TO:<' . $toEmail . '>'), '250')) return false;
            if (!str_starts_with($cmd('DATA'), '354')) return false;

            $encodedSubject = '=?UTF-8?B?' . base64_encode($subject) . '?=';
            $encodedFrom    = '=?UTF-8?B?' . base64_encode(MAIL_FROM_NAME) . '?=';
            $encodedTo      = '=?UTF-8?B?' . base64_encode($toName) . '?=';

            $headers = [
                "From: {$encodedFrom} <" . MAIL_USER . ">",
                "To: {$encodedTo} <{$toEmail}>",
                "Subject: {$encodedSubject}",
                "MIME-Version: 1.0",
                "Content-Type: text/html; charset=UTF-8",
                "Content-Transfer-Encoding: base64",
            ];

            $payload = implode("\r\n", $headers) . "\r\n\r\n" . chunk_split(base64_encode($htmlBody)) . "\r\n.";
            $ok = str_starts_with($cmd($payload), '250');
            $cmd('QUIT');
            return $ok;
        } finally {
            fclose($socket);
        }
    }
}
