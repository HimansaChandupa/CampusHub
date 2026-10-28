
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

header("Content-Type: application/json; charset=utf-8");

function out($ok, $message, $data = null, $status = 200)
{
    http_response_code($status);

    echo json_encode([
        "ok" => $ok,
        "message" => $message,
        "data" => $data
    ]);

    exit;
}

// Check admin session
if (
    empty($_SESSION["user_id"]) ||
    ($_SESSION["role"] ?? "") !== "admin"
) {
    out(false, "Admin access required. Please log in again.", null, 403);
}

// Check request method
if (!in_array($_SERVER["REQUEST_METHOD"], ["GET", "POST"], true)) {
    out(false, "Invalid request method.", null, 405);
}

// Validate CSRF token
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $sessionToken = $_SESSION["admin_csrf"] ?? "";
    $submittedToken = $_POST["csrf"] ?? "";

    if (
        !is_string($sessionToken) ||
        !is_string($submittedToken) ||
        $sessionToken === "" ||
        !hash_equals($sessionToken, $submittedToken)
    ) {
        out(false, "Invalid security token. Refresh the page.", null, 403);
    }
}

require_once __DIR__ . "/includes/connection.php";

$action = $_POST["action"] ?? $_GET["action"] ?? "";

try {
    Database::setUpConnection();
    $db = Database::$connection;

    // Verify administrator exists in users table
    $adminId = (int)$_SESSION["user_id"];

    $check = $db->prepare(
        "SELECT user_id
         FROM users
         WHERE user_id = ?
           AND role = 'admin'
         LIMIT 1"
    );

    $check->bind_param("i", $adminId);
    $check->execute();

    $admin = $check->get_result()->fetch_assoc();
    $check->close();

    if (!$admin) {
        out(
            false,
            "Administrator account not found. Please log in again.",
            null,
            403
        );
    }

    // Load events
    if (
        $action === "events" &&
        $_SERVER["REQUEST_METHOD"] === "GET"
    ) {
        $rows = [];

        $query = $db->query(
            "SELECT
                events_id,
                event_title,
                event_date,
                event_d,
                event_image
             FROM events
             ORDER BY event_date DESC
             LIMIT 100"
        );

        while ($row = $query->fetch_assoc()) {
            $rows[] = $row;
        }

        out(true, "Events loaded", $rows);
    }

    // Add announcement
    if (
        $action === "announcement" &&
        $_SERVER["REQUEST_METHOD"] === "POST"
    ) {
        $title = trim($_POST["title"] ?? "");
        $announcementMessage = trim($_POST["message"] ?? "");

        $publish = isset($_POST["publish"]) ? 1 : 0;

        if ($title === "") {
            out(false, "Please enter announcement title.");
        }

        if (mb_strlen($title) > 150) {
            out(false, "Title must not exceed 150 characters.");
        }

        if ($announcementMessage === "") {
            out(false, "Please enter announcement message.");
        }

        // Save publication timestamp only when published
        $stmt = $db->prepare(
            "INSERT INTO announcements
                (
                    title,
                    message,
                    created_by,
                    is_published,
                    published_at
                )
             VALUES
                (?, ?, ?, ?, IF(? = 1, NOW(), NULL))"
        );

        $stmt->bind_param(
            "ssiii",
            $title,
            $announcementMessage,
            $adminId,
            $publish,
            $publish
        );

        $stmt->execute();

        $announcementId = $db->insert_id;

        $stmt->close();

        out(
            true,
            "Announcement saved successfully.",
            [
                "announcement_id" => $announcementId,
                "is_published" => $publish
            ]
        );
    }

    out(false, "Unknown action.", null, 400);
} catch (Throwable $e) {

    // Detailed error for server log only
    error_log(
        "CampusHub adminContentProcess: " .
            $e->getMessage()
    );

    out(
        false,
        "Database operation failed. Check server logs.",
        null,
        500
    );
}
?>
