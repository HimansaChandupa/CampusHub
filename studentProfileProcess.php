<?php
if (session_status() === PHP_SESSION_NONE) session_start();
header('Content-Type: application/json; charset=utf-8');
function reply($ok, $msg, $code = 200)
{
    http_response_code($code);
    echo json_encode(['success' => $ok, 'message' => $msg]);
    exit;
}
if ($_SERVER['REQUEST_METHOD'] !== 'POST') reply(false, 'Invalid request.', 405);
if (($_SESSION['role'] ?? '') !== 'student' || empty($_SESSION['user_id'])) reply(false, 'Please sign in.', 401);
$token = $_POST['csrf'] ?? '';
if (!is_string($token) || empty($_SESSION['profile_csrf']) || !hash_equals($_SESSION['profile_csrf'], $token)) reply(false, 'Security token invalid. Refresh the page.', 403);
$name = trim($_POST['fullname'] ?? '');
$email = trim($_POST['email'] ?? '');
$mobile = trim($_POST['mobile'] ?? '');
if ($name === '' || mb_strlen($name) > 45) reply(false, 'Name must be 1–45 characters.', 422);
if (!filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($email) > 100) reply(false, 'Invalid email.', 422);
if (!preg_match('/^07[0-8][0-9]{7}$/', $mobile)) reply(false, 'Invalid Sri Lankan mobile number.', 422);
require_once __DIR__ . '/includes/connection.php';
Database::setUpConnection();
$conn = Database::$connection;
$conn->set_charset('utf8mb4');
try {
    $conn->begin_transaction();
    $uid = (int)$_SESSION['user_id'];
    $s = $conn->prepare("SELECT student_id FROM users WHERE user_id=? AND role='student' FOR UPDATE");
    $s->bind_param('i', $uid);
    $s->execute();
    $row = $s->get_result()->fetch_assoc();
    $s->close();
    if (!$row || !$row['student_id']) {
        $conn->rollback();
        reply(false, 'Student account not linked.', 403);
    }
    $sid = (int)$row['student_id'];
    $s = $conn->prepare('UPDATE student SET fullname=?, mobile=?, email=? WHERE id=?');
    $s->bind_param('sssi', $name, $mobile, $email, $sid);
    $s->execute();
    $s->close();
    $s = $conn->prepare('UPDATE users SET email=? WHERE user_id=?');
    $s->bind_param('si', $email, $uid);
    $s->execute();
    $s->close();
    $conn->commit();
    if (isset($_SESSION['u']) && is_array($_SESSION['u'])) {
        $_SESSION['u']['fullname'] = $name;
        $_SESSION['u']['email'] = $email;
        $_SESSION['u']['mobile'] = $mobile;
    }
    reply(true, 'Profile updated successfully.');
} catch (mysqli_sql_exception $e) {
    $conn->rollback();
    error_log('Profile update: ' . $e->getMessage());
    reply(false, $e->getCode() == 1062 ? 'Email already in use.' : 'Could not update profile.', 500);
}
