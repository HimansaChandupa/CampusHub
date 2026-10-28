<?php
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json; charset=utf-8');
function respond($ok, $message, $data = null, $status = 200)
{
    http_response_code($status);
    echo json_encode(['ok' => $ok, 'message' => $message, 'data' => $data]);
    exit;
}
if (empty($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') respond(false, 'Administrator login required', null, 403);
require_once __DIR__ . '/includes/connection.php';
Database::setUpConnection();
$db = Database::$connection;
$action = $_POST['action'] ?? $_GET['action'] ?? '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && !hash_equals($_SESSION['admin_csrf'] ?? '', $_POST['csrf'] ?? '')) respond(false, 'Invalid security token', null, 403);
try {
    if ($action === 'list' && $_SERVER['REQUEST_METHOD'] === 'GET') {
        $rows = [];
        $q = $db->query('SELECT id, fullname, studentId, institute, email, mobile, dateOfBirth, gender_id FROM student ORDER BY id DESC');
        while ($r = $q->fetch_assoc()) $rows[] = $r;
        respond(true, 'Students loaded', $rows);
    }
    if ($action === 'update' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        $fields = ['fullname' => 45, 'studentId' => 45, 'institute' => 45, 'email' => 100, 'mobile' => 10, 'dateOfBirth' => 10];
        $values = [];
        foreach ($fields as $key => $max) {
            $v = trim($_POST[$key] ?? '');
            if ($v === '' || mb_strlen($v) > $max) respond(false, 'Invalid ' . $key);
            $values[$key] = $v;
        }
        if (!$id || !filter_var($values['email'], FILTER_VALIDATE_EMAIL)) respond(false, 'Invalid student ID or email');
        $date = DateTime::createFromFormat('!Y-m-d', $values['dateOfBirth']);
        if (!$date || $date->format('Y-m-d') !== $values['dateOfBirth']) respond(false, 'Invalid date of birth');
        $gender = filter_var($_POST['gender_id'] ?? null, FILTER_VALIDATE_INT);
        if (!$gender) respond(false, 'Invalid gender ID');
        $db->begin_transaction();
        $q = $db->prepare('SELECT id,email FROM student WHERE id=? FOR UPDATE');
        $q->bind_param('i', $id);
        $q->execute();
        $old = $q->get_result()->fetch_assoc();
        $q->close();
        if (!$old) {
            $db->rollback();
            respond(false, 'Student not found', null, 404);
        }
        $q = $db->prepare('SELECT id FROM student WHERE (email=? OR studentId=?) AND id<>? LIMIT 1');
        $q->bind_param('ssi', $values['email'], $values['studentId'], $id);
        $q->execute();
        $duplicate = $q->get_result()->fetch_assoc();
        $q->close();
        if ($duplicate) {
            $db->rollback();
            respond(false, 'Email or Student ID already exists');
        }
        $q = $db->prepare('UPDATE student SET fullname=?,studentId=?,institute=?,email=?,mobile=?,dateOfBirth=?,gender_id=? WHERE id=?');
        $q->bind_param('ssssssii', $values['fullname'], $values['studentId'], $values['institute'], $values['email'], $values['mobile'], $values['dateOfBirth'], $gender, $id);
        $q->execute();
        $q->close();
        $q = $db->prepare("UPDATE users SET email=? WHERE student_id=? AND role='student'");
        $q->bind_param('si', $values['email'], $id);
        $q->execute();
        $q->close();
        $db->commit();
        respond(true, 'Student updated');
    }
    if ($action === 'delete' && $_SERVER['REQUEST_METHOD'] === 'POST') {
        $id = filter_var($_POST['id'] ?? null, FILTER_VALIDATE_INT);
        if (!$id) respond(false, 'Invalid student ID');
        $db->begin_transaction();
        $q = $db->prepare('SELECT id FROM student WHERE id=? FOR UPDATE');
        $q->bind_param('i', $id);
        $q->execute();
        $found = $q->get_result()->fetch_assoc();
        $q->close();
        if (!$found) {
            $db->rollback();
            respond(false, 'Student not found', null, 404);
        }
        $q = $db->prepare('SELECT COUNT(*) AS total FROM student_has_events WHERE student_id=?');
        $q->bind_param('i', $id);
        $q->execute();
        $count = (int)$q->get_result()->fetch_assoc()['total'];
        $q->close();
        if ($count) {
            $db->rollback();
            respond(false, 'Student has event registrations. Remove registrations first.');
        }
        $q = $db->prepare("DELETE FROM users WHERE student_id=? AND role='student'");
        $q->bind_param('i', $id);
        $q->execute();
        $q->close();
        $q = $db->prepare('DELETE FROM student WHERE id=?');
        $q->bind_param('i', $id);
        $q->execute();
        $q->close();
        $db->commit();
        respond(true, 'Student deleted');
    }
    respond(false, 'Unknown action', null, 400);
} catch (Throwable $e) {
    try {
        $db->rollback();
    } catch (Throwable $ignored) {
    }
    error_log($e->getMessage());
    respond(false, 'Database operation failed. Check server logs.', null, 500);
}
