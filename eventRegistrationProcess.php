
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("Content-Type: application/json; charset=utf-8");

function respond($success, $message, $status = 200)
{
    http_response_code($status);

    echo json_encode([
        "success" => $success,
        "message" => $message
    ]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    respond(false, "Invalid request.", 405);
}

if (
    !isset($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "student"
) {
    respond(false, "Please log in as a student.", 401);
}

$sessionToken = $_SESSION["event_csrf"] ?? "";
$submittedToken = $_POST["csrf"] ?? "";

if (
    !is_string($submittedToken) ||
    $sessionToken === "" ||
    !hash_equals($sessionToken, $submittedToken)
) {
    respond(false, "Invalid security token. Refresh the page.", 403);
}

$eventId = filter_var(
    $_POST["event_id"] ?? null,
    FILTER_VALIDATE_INT
);

if (!$eventId || $eventId < 1) {
    respond(false, "Invalid event.", 422);
}

require_once __DIR__ . "/includes/connection.php";

Database::setUpConnection();
$conn = Database::$connection;

try {
    $userId = (int)$_SESSION["user_id"];

    // Find student linked to login account
    $stmt = $conn->prepare(
        "SELECT student_id
         FROM users
         WHERE user_id = ?
         AND role = 'student'
         LIMIT 1"
    );

    $stmt->bind_param("i", $userId);
    $stmt->execute();

    $student = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$student || !$student["student_id"]) {
        respond(false, "Student account not found.", 403);
    }

    $studentId = (int)$student["student_id"];

    // Check whether event is upcoming
    $stmt = $conn->prepare(
        "SELECT events_id
         FROM events
         WHERE events_id = ?
         AND event_date >= NOW()
         LIMIT 1"
    );

    $stmt->bind_param("i", $eventId);
    $stmt->execute();

    $event = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if (!$event) {
        respond(false, "Event not found or already ended.", 422);
    }

    // Register student
    $stmt = $conn->prepare(
        "INSERT INTO student_has_events
         (student_id, events_id)
         VALUES (?, ?)"
    );

    $stmt->bind_param("ii", $studentId, $eventId);
    $stmt->execute();
    $stmt->close();

    respond(true, "Successfully registered for the event.");
} catch (mysqli_sql_exception $e) {

    if ((int)$e->getCode() === 1062) {
        respond(false, "You are already registered.", 409);
    }

    error_log("Event Registration Error: " . $e->getMessage());

    respond(false, "Unable to register for this event.", 500);
}
?>
