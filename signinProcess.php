
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/includes/connection.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Invalid request.");
}

$email = trim($_POST["e"] ?? "");
$password = $_POST["p"] ?? "";
$rememberMe = $_POST["r"] ?? "";

if ($email === "") {
    exit("Please Enter Your Email");
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    exit("Invalid Email Format");
}

if ($password === "") {
    exit("Please Enter Your Password");
}

Database::setUpConnection();
$conn = Database::$connection;

// Get student login and profile
$stmt = $conn->prepare(
    "SELECT
        u.user_id,
        u.student_id,
        u.email,
        u.password_hash,
        u.role,
        s.id,
        s.fullname
     FROM users u
     INNER JOIN student s
        ON s.id = u.student_id
     WHERE u.email = ?
       AND u.role = 'student'
     LIMIT 1"
);

$stmt->bind_param("s", $email);
$stmt->execute();

$result = $stmt->get_result();
$user = $result->fetch_assoc();

$stmt->close();

// Verify hashed password
if (!$user || !password_verify($password, $user["password_hash"])) {
    exit("Invalid Email or Password");
}

// Regenerate session after authentication
session_regenerate_id(true);

// Correct login session
$_SESSION["user_id"] = (int)$user["user_id"];
$_SESSION["student_id"] = (int)$user["student_id"];
$_SESSION["role"] = "student";

// Preserve compatibility with older pages
$_SESSION["u"] = [
    "id" => (int)$user["student_id"],
    "fullname" => $user["fullname"],
    "email" => $user["email"]
];

// Remember email only
if ($rememberMe === "true") {
    setcookie("email", $email, [
        "expires" => time() + (86400 * 365),
        "path" => "/",
        "secure" => !empty($_SERVER["HTTPS"]) &&
            $_SERVER["HTTPS"] !== "off",
        "httponly" => true,
        "samesite" => "Lax"
    ]);
} else {
    setcookie("email", "", [
        "expires" => time() - 3600,
        "path" => "/"
    ]);
}

echo "success";
?>
