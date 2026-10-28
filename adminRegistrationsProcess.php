<?php
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json; charset=utf-8');
function respond($ok, $message, $data = null, $status = 200)
{
    http_response_code($status);
    echo json_encode(['ok' => $ok, 'message' => $message, 'data' => $data]);
    exit;
}
if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') respond(false, 'Admin access required.', null, 403);
require_once __DIR__ . '/includes/connection.php';
try {
    Database::setUpConnection();
    $db = Database::$connection;
    $adminId = (int)$_SESSION['user_id'];
    $auth = $db->prepare("SELECT user_id FROM users WHERE user_id = ? AND role = 'admin' LIMIT 1");
    $auth->bind_param('i', $adminId);
    $auth->execute();
    $validAdmin = $auth->get_result()->fetch_assoc();
    $auth->close();
    if (!$validAdmin) respond(false, 'Administrator account not found. Please log in again.', null, 403);

    if ($_SERVER['REQUEST_METHOD'] === 'GET') {
        $action = $_GET['action'] ?? '';
        if ($action !== 'list') respond(false, 'Unknown action.', null, 400);
        $sql = "SELECT she.student_id, she.events_id, s.fullname, s.studentId, s.email, s.institute, e.event_title, e.event_date
                FROM student_has_events AS she
                INNER JOIN student AS s ON s.id = she.student_id
                INNER JOIN events AS e ON e.events_id = she.events_id
                ORDER BY e.event_date DESC, s.fullname ASC";
        $result = $db->query($sql);
        $rows = [];
        while ($row = $result->fetch_assoc()) $rows[] = $row;
        respond(true, 'Registrations loaded.', $rows);
    }
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') respond(false, 'Method not allowed.', null, 405);
    $csrf = $_POST['csrf'] ?? '';
    $expected = $_SESSION['admin_csrf'] ?? '';
    if (!is_string($csrf) || !is_string($expected) || $expected === '' || !hash_equals($expected, $csrf)) respond(false, 'Invalid security token. Refresh and try again.', null, 403);
    if (($_POST['action'] ?? '') !== 'cancel') respond(false, 'Unknown action.', null, 400);
    $studentId = filter_var($_POST['student_id'] ?? null, FILTER_VALIDATE_INT);
    $eventId = filter_var($_POST['events_id'] ?? null, FILTER_VALIDATE_INT);
    if (!$studentId || !$eventId || $studentId < 1 || $eventId < 1) respond(false, 'Invalid registration.', null, 422);
    $stmt = $db->prepare('DELETE FROM student_has_events WHERE student_id = ? AND events_id = ?');
    $stmt->bind_param('ii', $studentId, $eventId);
    $stmt->execute();
    $deleted = $stmt->affected_rows;
    $stmt->close();
    if ($deleted === 0) respond(false, 'Registration not found. It may have been removed already.', null, 404);
    respond(true, 'Registration cancelled successfully.');
} catch (Throwable $e) {
    error_log('CampusHub registrations: ' . $e->getMessage());
    respond(false, 'Database operation failed. Check server logs.', null, 500);
}
