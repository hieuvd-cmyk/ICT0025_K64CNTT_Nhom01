<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Helpers;
use App\Models\User;
use PDO;
use PDOException;

final class AdminController extends Controller
{
    private const USERS_PER_PAGE = 15;
    private const LOGS_PER_PAGE = 50;
    private const LOG_TAIL_BYTES = 1048576; // chỉ đọc 1 MB cuối của file log

    private User $users;

    public function __construct(PDO $db)
    {
        parent::__construct($db);
        $this->users = new User($db);
    }

    /* ------------------------------------------------------------------ */
    /* Danh sách tài khoản                                                */
    /* ------------------------------------------------------------------ */

    public function users(): void
    {
        $this->requireAdmin();

        $q = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 100, 'UTF-8');
        $role = (string)($_GET['role'] ?? '');
        $status = (string)($_GET['status'] ?? '');
        if (!in_array($role, ['admin', 'user'], true)) {
            $role = '';
        }
        if (!in_array($status, ['active', 'locked'], true)) {
            $status = '';
        }

        $page = max(1, (int)($_GET['p'] ?? 1));
        $result = $this->users->search($q, $role, $status, $page, self::USERS_PER_PAGE);
        $pages = max(1, (int)ceil($result['total'] / self::USERS_PER_PAGE));
        if ($page > $pages) {
            $page = $pages;
            $result = $this->users->search($q, $role, $status, $page, self::USERS_PER_PAGE);
        }

        $filters = array_filter(['q' => $q, 'role' => $role, 'status' => $status], static fn($v) => $v !== '');

        $this->render('admin/users', [
            'title' => 'Quản lý tài khoản',
            'users' => $result['rows'],
            'total' => $result['total'],
            'page' => $page,
            'pages' => $pages,
            'filters' => $filters,
            'backQuery' => http_build_query($page > 1 ? $filters + ['p' => $page] : $filters),
            'allTotal' => (int)$this->db->query('SELECT COUNT(*) FROM users')->fetchColumn(),
        ]);
    }

    /** Quay lại danh sách với đúng bộ lọc/trang đang xem. */
    private function backToUsers(): never
    {
        $back = preg_replace('/[^a-zA-Z0-9_=&%.+\-]/', '', (string)($_POST['back'] ?? '')) ?? '';
        $this->redirect('?page=users' . ($back !== '' ? '&' . $back : ''));
    }

    /** Lấy tài khoản đích; chặn thao tác lên chính mình. */
    private function targetOrBack(string $selfMessage): array
    {
        $current = Helpers::user();
        $targetId = (int)($_POST['id'] ?? 0);

        if ($targetId <= 0 || $targetId === (int)($current['id'] ?? 0)) {
            Helpers::flash($selfMessage);
            $this->backToUsers();
        }
        $target = $this->users->findById($targetId);
        if (!$target) {
            Helpers::flash('Không tìm thấy tài khoản cần cập nhật.');
            $this->backToUsers();
        }
        return $target;
    }

    /* ------------------------------------------------------------------ */
    /* Thao tác tài khoản                                                 */
    /* ------------------------------------------------------------------ */

    public function toggleRole(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $target = $this->targetOrBack('Không thể tự thay đổi vai trò của chính tài khoản đang đăng nhập.');
        $targetId = (int)$target['id'];

        $nextRole = ($target['role'] === 'admin') ? 'user' : 'admin';
        if ($nextRole === 'user' && $this->users->countActiveAdmins() <= 1 && (int)$target['is_active'] === 1) {
            Helpers::flash('Không thể hạ quyền quản trị viên cuối cùng.');
            $this->backToUsers();
        }
        $this->users->updateRoleByName($targetId, $nextRole);

        Helpers::log('ADMIN_CHANGE_ROLE', "User#$targetId -> $nextRole");
        Helpers::flash("Đã đổi vai trò của {$target['full_name']} thành " . ($nextRole === 'admin' ? 'Admin' : 'Người dùng') . '.');
        $this->backToUsers();
    }

    public function toggleActive(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $target = $this->targetOrBack('Không thể tự khóa chính tài khoản đang đăng nhập.');
        $targetId = (int)$target['id'];
        $isActive = (int)$target['is_active'] === 1;

        if ($isActive && $target['role'] === 'admin' && $this->users->countActiveAdmins() <= 1) {
            Helpers::flash('Không thể khóa quản trị viên đang hoạt động cuối cùng.');
            $this->backToUsers();
        }

        $this->users->setActive($targetId, !$isActive);

        Helpers::log($isActive ? 'ADMIN_LOCK_USER' : 'ADMIN_UNLOCK_USER', "User#$targetId");
        Helpers::flash(($isActive ? 'Đã khóa' : 'Đã mở khóa') . " tài khoản {$target['full_name']}."
            . ($isActive ? ' Mọi phiên đăng nhập của họ đã bị thu hồi.' : ''));
        $this->backToUsers();
    }

    public function forceLogout(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $target = $this->targetOrBack('Muốn đăng xuất chính mình, hãy dùng nút Đăng xuất.');
        $targetId = (int)$target['id'];

        $this->users->revokeSessions($targetId);

        Helpers::log('ADMIN_FORCE_LOGOUT', "User#$targetId");
        Helpers::flash("Đã đăng xuất {$target['full_name']} khỏi mọi thiết bị.");
        $this->backToUsers();
    }

    public function resetPassword(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $target = $this->targetOrBack('Hãy đổi mật khẩu của chính bạn trong Hồ sơ cá nhân.');
        $targetId = (int)$target['id'];
        $password = (string)($_POST['password'] ?? '');

        if (strlen($password) < 8 || strlen($password) > 200) {
            Helpers::flash('Mật khẩu mới không hợp lệ: cần từ 8 đến 200 ký tự.');
            $this->backToUsers();
        }

        // updatePassword() tăng auth_version nên các phiên cũ tự bị đăng xuất.
        $this->users->updatePassword($targetId, $password);

        Helpers::log('ADMIN_RESET_PASSWORD', "User#$targetId");
        Helpers::flash("Đã đặt lại mật khẩu cho {$target['full_name']}. Hãy gửi mật khẩu mới cho họ qua kênh an toàn.");
        $this->backToUsers();
    }

    public function createUser(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $name = trim((string)($_POST['full_name'] ?? ''));
        $email = mb_strtolower(trim((string)($_POST['email'] ?? '')), 'UTF-8');
        $password = (string)($_POST['password'] ?? '');
        $roleName = ((string)($_POST['role'] ?? 'user')) === 'admin' ? 'admin' : 'user';

        if (
            $name === '' || mb_strlen($name, 'UTF-8') > 120
            || strlen($email) > 190 || !filter_var($email, FILTER_VALIDATE_EMAIL)
            || strlen($password) < 8 || strlen($password) > 200
        ) {
            Helpers::flash('Không hợp lệ: cần họ tên, email đúng định dạng và mật khẩu từ 8 đến 200 ký tự.');
            $this->backToUsers();
        }

        $roleId = $this->users->roleIdByName($roleName);
        if ($roleId === null) {
            Helpers::flash('Không tìm thấy vai trò trong cơ sở dữ liệu.');
            $this->backToUsers();
        }

        try {
            $newId = $this->users->create($name, $email, $password, $roleId);
        } catch (PDOException $e) {
            Helpers::flash('Không thể tạo tài khoản: email đã được sử dụng.');
            $this->backToUsers();
        }

        Helpers::log('ADMIN_CREATE_USER', "User#$newId role=$roleName");
        Helpers::flash("Đã tạo tài khoản {$name} (" . ($roleName === 'admin' ? 'Admin' : 'Người dùng') . ').');
        $this->backToUsers();
    }

    public function deleteUser(): void
    {
        $this->requireAdmin();
        $this->requireCsrf();

        $target = $this->targetOrBack('Không thể tự xóa tài khoản quản trị đang đăng nhập.');
        $targetId = (int)$target['id'];

        if ($target['role'] === 'admin' && $this->users->countActiveAdmins() <= 1 && (int)$target['is_active'] === 1) {
            Helpers::flash('Không thể xóa quản trị viên cuối cùng.');
            $this->backToUsers();
        }

        $avatar = basename((string)($target['avatar'] ?? ''));
        $this->users->delete($targetId);

        // Dọn ảnh đại diện để không để lại file mồ côi.
        if ($avatar !== '' && $avatar !== '.' && $avatar !== '..') {
            $path = dirname(__DIR__, 2) . '/public/uploads/avatars/' . $avatar;
            if (is_file($path)) {
                @unlink($path);
            }
        }

        Helpers::log('ADMIN_DELETE_USER', "User#$targetId");
        Helpers::flash("Đã xóa tài khoản {$target['full_name']} và toàn bộ dữ liệu của họ.");
        $this->backToUsers();
    }

    /* ------------------------------------------------------------------ */
    /* Nhật ký hoạt động                                                  */
    /* ------------------------------------------------------------------ */

    public function logs(): void
    {
        $this->requireAdmin();

        $logFile = dirname(__DIR__, 2) . '/logs/activity.log';
        $entries = array_map([$this, 'parseLogLine'], $this->readLogTail($logFile));

        $events = [];
        foreach ($entries as $en) {
            if ($en['event'] !== '') {
                $events[$en['event']] = true;
            }
        }
        $events = array_keys($events);
        sort($events);

        $event = (string)($_GET['event'] ?? '');
        $date = (string)($_GET['date'] ?? '');
        $q = mb_substr(trim((string)($_GET['q'] ?? '')), 0, 100, 'UTF-8');
        if ($event !== '' && !in_array($event, $events, true)) {
            $event = '';
        }
        if ($date !== '' && !preg_match('/^\d{4}-\d{2}-\d{2}$/', $date)) {
            $date = '';
        }

        if ($event !== '' || $date !== '' || $q !== '') {
            $entries = array_values(array_filter($entries, static function (array $en) use ($event, $date, $q): bool {
                if ($event !== '' && $en['event'] !== $event) {
                    return false;
                }
                if ($date !== '' && strncmp($en['time'], $date, 10) !== 0) {
                    return false;
                }
                if ($q !== '' && mb_stripos($en['raw'], $q, 0, 'UTF-8') === false) {
                    return false;
                }
                return true;
            }));
        }

        $total = count($entries);
        $pages = max(1, (int)ceil($total / self::LOGS_PER_PAGE));
        $page = min($pages, max(1, (int)($_GET['p'] ?? 1)));
        $slice = array_slice($entries, ($page - 1) * self::LOGS_PER_PAGE, self::LOGS_PER_PAGE);

        // Đổi user#ID thành họ tên cho các dòng đang hiển thị.
        $ids = [];
        foreach ($slice as $en) {
            if ($en['actor_id'] > 0) {
                $ids[$en['actor_id']] = true;
            }
        }
        $names = [];
        if ($ids) {
            $in = implode(',', array_fill(0, count($ids), '?'));
            $st = $this->db->prepare("SELECT id, full_name FROM users WHERE id IN ($in)");
            $st->execute(array_keys($ids));
            foreach ($st->fetchAll() as $row) {
                $names[(int)$row['id']] = (string)$row['full_name'];
            }
        }

        $this->render('admin/logs', [
            'title' => 'Nhật ký hoạt động',
            'entries' => $slice,
            'names' => $names,
            'total' => $total,
            'page' => $page,
            'pages' => $pages,
            'perPage' => self::LOGS_PER_PAGE,
            'events' => $events,
            'filters' => array_filter(['event' => $event, 'date' => $date, 'q' => $q], static fn($v) => $v !== ''),
            'fileExists' => is_file($logFile),
        ]);
    }

    /** Đọc các dòng cuối của file log (mới nhất trước) mà không nạp cả file vào RAM. */
    private function readLogTail(string $file): array
    {
        if (!is_file($file)) {
            return [];
        }
        $size = (int)@filesize($file);
        if ($size <= 0) {
            return [];
        }
        $fh = @fopen($file, 'rb');
        if (!$fh) {
            return [];
        }
        $start = max(0, $size - self::LOG_TAIL_BYTES);
        fseek($fh, $start);
        $chunk = stream_get_contents($fh);
        fclose($fh);
        if ($chunk === false) {
            return [];
        }
        $lines = preg_split('/\r?\n/', $chunk) ?: [];
        if ($start > 0) {
            array_shift($lines); // dòng đầu có thể bị cắt dở
        }
        $lines = array_values(array_filter($lines, static fn($l) => trim((string)$l) !== ''));
        return array_reverse($lines);
    }

    private function parseLogLine(string $line): array
    {
        $line = rtrim($line, "\r\n");
        $out = ['raw' => $line, 'time' => '', 'ip' => '', 'actor' => '', 'actor_id' => 0, 'event' => '', 'detail' => $line];
        if (preg_match('/^\[([^\]]+)\] \[ip:([^\]]*)\] \[([^\]]*)\] (\S+)\s?(.*)$/us', $line, $m)) {
            $out['time'] = $m[1];
            $out['ip'] = substr($m[2], 0, 8);
            $out['actor'] = $m[3];
            $out['event'] = $m[4];
            $out['detail'] = $m[5];
            if (preg_match('/^user#(\d+)$/', $m[3], $a)) {
                $out['actor_id'] = (int)$a[1];
            }
        }
        return $out;
    }
}
