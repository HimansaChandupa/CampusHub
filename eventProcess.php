<?php
if (session_status() === PHP_SESSION_NONE) 
  session_start();

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
  http_response_code(405);
  exit('Invalid request.');
}
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] ?? '') !== 'admin') {
  http_response_code(403);
  exit('Administrator login required.');
}
if (empty($_SESSION['admin_csrf']) || !hash_equals($_SESSION['admin_csrf'], (string)($_POST['csrf'] ?? ''))) {
  http_response_code(403);
  exit('Invalid security token. Refresh and try again.');
}
require_once __DIR__ . '/includes/connection.php';

$title = trim($_POST['et'] ?? '');
$date = trim($_POST['ed'] ?? '');
$time = trim($_POST['time'] ?? '');
$end = trim($_POST['end_time'] ?? '');
$category = trim($_POST['category'] ?? '');
$location = trim($_POST['location'] ?? '');
$description = trim($_POST['d'] ?? '');

$categories = ['Workshops', 'Competitions', 'Sports', 'Community Events', 'Cultural', 'Networking', 'Other'];

if ($title === '' || mb_strlen($title) > 50) exit('Enter an event title (maximum 50 characters).');
if ($description === '' || mb_strlen($description) > 150) exit('Enter a description (maximum 150 characters).');
if (!in_array($category, $categories, true)) exit('Select a valid category.');
if ($location === '' || mb_strlen($location) > 150) exit('Enter a location (maximum 150 characters).');
$dt = DateTimeImmutable::createFromFormat('!Y-m-d H:i', $date . ' ' . $time);
if (!$dt || $dt->format('Y-m-d H:i') !== $date . ' ' . $time) exit('Select a valid date and start time.');
if ($end !== '' && (!preg_match('/^([01]\d|2[0-3]):[0-5]\d$/', $end) || $end <= $time)) exit('End time must be later than start time.');
if ($dt->getTimestamp() < time()) exit('Select a future event date and time.');

$start = $dt->format('Y-m-d H:i:s');
$endTime = $end !== '' ? $end . ':00' : null;

Database::setUpConnection();
$conn = Database::$connection;

$imagePath = null;
$destination = null;

try {
  $check = $conn->prepare('SELECT events_id FROM events WHERE event_title=? LIMIT 1');
  $check->bind_param('s', $title);
  $check->execute();
  $check->store_result();
  $duplicate = $check->num_rows > 0;
  $check->close();

  if ($duplicate) exit('Event Title Already Exists');
  if (isset($_FILES['im']) && $_FILES['im']['error'] !== UPLOAD_ERR_NO_FILE) {
    $file = $_FILES['im'];

    if ($file['error'] !== UPLOAD_ERR_OK) exit('Upload failed. Check PHP upload_max_filesize and post_max_size.');
    if ($file['size'] > 5 * 1024 * 1024) exit('Image must be 5 MB or smaller.');
    if (!is_uploaded_file($file['tmp_name'])) exit('Invalid upload.');

    $info = @getimagesize($file['tmp_name']);

    $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/gif' => 'gif', 'image/webp' => 'webp'];
    if (!$info || !isset($allowed[$info['mime']])) exit('Only JPG, PNG, GIF and WEBP images are allowed.');
    $directory = __DIR__ . '/asset/uploads/events/';
    if (!is_dir($directory) && !mkdir($directory, 0755, true) && !is_dir($directory)) exit('Could not create image directory.');
    if (!is_writable($directory)) exit('Image directory is not writable.');
    $filename = bin2hex(random_bytes(16)) . '.' . $allowed[$info['mime']];
    $destination = $directory . $filename;
    if (!move_uploaded_file($file['tmp_name'], $destination)) exit('Could not save uploaded image.');
    $imagePath = 'asset/uploads/events/' . $filename;
  }

  $stmt = $conn->prepare('INSERT INTO events (event_title,event_date,event_d,event_image,event_category,event_location,event_end_time) VALUES (?,?,?,?,?,?,?)');
  $stmt->bind_param('sssssss', $title, $start, $description, $imagePath, $category, $location, $endTime);
  $stmt->execute();
  $stmt->close();

  echo 'success';

} catch (Throwable $e) {
  if ($destination && is_file($destination)) @unlink($destination);
  error_log('CampusHub event save: ' . $e->getMessage());
  http_response_code(500);
  
  echo 'Unable to save event. Check your database columns and server logs.';
}
