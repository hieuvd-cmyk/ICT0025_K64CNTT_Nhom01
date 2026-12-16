<?php
declare(strict_types=1);

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Helpers;
use App\Core\Mailer;
use App\Models\Reminder;
use App\Models\Task;
use PDO;

final class ReminderController extends Controller
{
    private PDO $pdo;
    private Reminder $reminders;
    private Task $tasks;

    public function __construct(PDO $db)
    {
        parent::__construct($db);
        $this->pdo = $db;
        $this->reminders = new Reminder($db);
        $this->tasks = new Task($db);
    }

    public function index(): void
    {
        $user = $this->requireAuth();
        $userId = (int)$user['id'];
        $isAdmin = Helpers::isAdmin();

        $statusFilter = (string)($_GET['status'] ?? '');
        $editId = (int)($_GET['edit_id'] ?? 0);
        $editing = $editId > 0 ? $this->reminders->find($editId, $userId, $isAdmin) : null;

        $this->render('reminders/index', [
            'title' => 'Quản lý nhắc nhở',
            'reminders' => $this->reminders->allForUser($userId, $isAdmin, $statusFilter),
            'tasks' => $this->tasks->allForUser($userId, $isAdmin),
            'editing' => $editing,
            'statusFilter' => $statusFilter,
        ]);
    }

    public function save(): void
    {
        $user = $this->requireAuth();
        $this->requireCsrf();
        $userId = (int)$user['id'];
        $isAdmin = Helpers::isAdmin();

        $id = (int)($_POST['id'] ?? 0);
        $taskId = (int)($_POST['task_id'] ?? 0);
        $remindAtRaw = trim((string)($_POST['remind_at'] ?? ''));
        $note = trim((string)($_POST['note'] ?? ''));
        $status = (string)($_POST['status'] ?? 'Chưa nhắc');
        $validStatuses = ['Chưa nhắc', 'Đã nhắc', 'Đã hủy'];

        $remindAt = str_replace('T', ' ', $remindAtRaw);
        if (strlen($remindAt) === 16) {
            $remindAt .= ':00';
        }

        $task = $this->tasks->find($taskId, $userId, $isAdmin);
        if (!$task || $remindAtRaw === '' || strtotime($remindAt) === false || !in_array($status, $validStatuses, true)) {
            Helpers::flash('Dữ liệu nhắc nhở không hợp lệ. Vui lòng chọn công việc hợp lệ và thời gian đúng.');
            $this->redirect($id ? '?page=reminders&edit_id=' . $id : '?page=reminders');
        }

        if (mb_strlen($note, 'UTF-8') > 255) {
            $note = mb_substr($note, 0, 255, 'UTF-8');
        }

        if ($id > 0) {
            if (!$this->reminders->find($id, $userId, $isAdmin)) {
                http_response_code(403);
                exit('Bạn không có quyền sửa nhắc nhở này.');
            }
            $this->reminders->update($id, $userId, $taskId, $remindAt, $note, $status, $isAdmin);
            Helpers::log('UPDATE_REMINDER', "ID=$id | Task#$taskId | $remindAt");
            Helpers::flash('Đã cập nhật nhắc nhở.');
        } else {
            $ownerId = $isAdmin ? (int)$task['user_id'] : $userId;
            $this->reminders->create($taskId, $ownerId, $remindAt, $note, $status);
            Helpers::log('CREATE_REMINDER', "Task#$taskId | $remindAt");
            Helpers::flash('Đã tạo nhắc nhở mới.');
        }

        $this->redirect('?page=reminders');
    }

    public function delete(): void
    {
        $user = $this->requireAuth();
        $this->requireCsrf();
        $id = (int)($_POST['id'] ?? 0);

        if (!$this->reminders->delete($id, (int)$user['id'], Helpers::isAdmin())) {
            http_response_code(403);
            exit('Bạn không có quyền xóa nhắc nhở này.');
        }

        Helpers::log('DELETE_REMINDER', "ID=$id");
        Helpers::flash('Đã xóa nhắc nhở.');
        $this->redirect('?page=reminders');
    }

    public function ajaxStatus(): void
    {
        $user = Helpers::user();
        if (!$user) {
            $this->json(['ok' => false, 'message' => 'Bạn cần đăng nhập.'], 401);
        }
        if (!Helpers::verifyCsrf()) {
            $this->json(['ok' => false, 'message' => 'CSRF không hợp lệ'], 403);
        }

        $id = (int)($_POST['id'] ?? 0);
        $nextStatus = (string)($_POST['status'] ?? 'Đã nhắc');
        if (!in_array($nextStatus, ['Chưa nhắc', 'Đã nhắc', 'Đã hủy'], true)) {
            $this->json(['ok' => false, 'message' => 'Trạng thái không hợp lệ'], 400);
        }

        $userId = (int)$user['id'];
        $isAdmin = Helpers::isAdmin();
        if (!$this->reminders->find($id, $userId, $isAdmin)) {
            $this->json(['ok' => false, 'message' => 'Không có quyền thao tác'], 403);
        }

        $this->reminders->updateStatus($id, $userId, $nextStatus, $isAdmin);
        Helpers::log('AJAX_REMINDER_STATUS', "ID=$id -> $nextStatus");

        $this->json([
            'ok' => true,
            'status' => $nextStatus,
            'pending_count' => $this->reminders->countPending($userId, $isAdmin),
        ]);
    }

    public function ajaxDueNotify(): void
    {
        $user = Helpers::user();
        if (!$user) {
            $this->json(['ok' => false, 'message' => 'Chưa đăng nhập'], 401);
        }
        if (!Helpers::verifyCsrf()) {
            $this->json(['ok' => false, 'message' => 'CSRF không hợp lệ'], 403);
        }

        $userId = (int)$user['id'];
        $sql = "SELECT r.id, r.remind_at, r.note, t.title AS task_title, u.email, u.full_name
                FROM reminders r
                JOIN tasks t ON t.id = r.task_id
                JOIN users u ON u.id = r.user_id
                WHERE r.user_id = ? AND r.status = 'Chưa nhắc' AND r.remind_at <= NOW()";
        $st = $this->pdo->prepare($sql);
        $st->execute([$userId]);
        $dueItems = $st->fetchAll();

        $sentList = [];
        $upd = $this->pdo->prepare("UPDATE reminders SET status = 'Đã nhắc' WHERE id = ?");

        foreach ($dueItems as $item) {
            $subject = '[TaskFlow] Nhắc nhở đến hạn: ' . $item['task_title'];
            $noteHtml = !empty($item['note'])
                ? '<p style="margin:6px 0;"><strong>Ghi chú:</strong> ' . htmlspecialchars((string)$item['note']) . '</p>'
                : '';

            $html = '
                <div style="font-family:Arial,sans-serif;max-width:520px;margin:auto;border:1px solid #e2e8f0;border-radius:10px;padding:20px;">
                    <h2 style="color:#4f46e5;margin-top:0;">⏰ Nhắc nhở công việc đến hạn</h2>
                    <p>Xin chào <strong>' . htmlspecialchars((string)$item['full_name']) . '</strong>,</p>
                    <p>Bạn có một công việc đã đến giờ nhắc nhở trên hệ thống TaskFlow:</p>
                    <div style="background:#f8fafc;padding:12px 16px;border-left:4px solid #4f46e5;border-radius:6px;margin:12px 0;">
                        <p style="margin:6px 0;"><strong>Công việc:</strong> ' . htmlspecialchars((string)$item['task_title']) . '</p>
                        <p style="margin:6px 0;"><strong>Thời gian nhắc:</strong> ' . htmlspecialchars((string)$item['remind_at']) . '</p>
                        ' . $noteHtml . '
                    </div>
                    <p style="color:#64748b;font-size:13px;margin-bottom:0;">Email được gửi tự động từ ứng dụng Quản lý công việc cá nhân.</p>
                </div>';

            if (Mailer::send((string)$item['email'], (string)$item['full_name'], $subject, $html)) {
                $upd->execute([$item['id']]);
                $sentList[] = [
                    'id'    => (int)$item['id'],
                    'title' => $item['task_title'],
                    'email' => $item['email'],
                ];
                Helpers::log('SEND_REMINDER_EMAIL', "ReminderID={$item['id']} -> {$item['email']}");
            } else {
                Helpers::log('SEND_REMINDER_FAIL', "ReminderID={$item['id']} -> {$item['email']}");
            }
        }

        $this->json([
            'ok'   => true,
            'sent' => $sentList,
        ]);
    }
}
