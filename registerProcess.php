
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/includes/connection.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Invalid request.");
}

$fullname = trim($_POST["f"] ?? "");
$studentId = trim($_POST["s"] ?? "");
$institute = trim($_POST["i"] ?? "");
$email = trim($_POST["e"] ?? "");
$mobile = trim($_POST["m"] ?? "");
$dateOfBirth = trim($_POST["d"] ?? "");
$gender = $_POST["g"] ?? "";
$password = $_POST["p"] ?? "";
$cpassword = $_POST["cp"] ?? "";

// Validate student details
if ($fullname === "") {
    exit("Please Enter Your Full Name");
}

if (mb_strlen($fullname) > 45) {
    exit("Full Name Must Not Exceed 45 Characters");
}

if ($studentId === "") {
    exit("Please Enter Your Student ID");
}

if (mb_strlen($studentId) > 45) {
    exit("Student ID Must Not Exceed 45 Characters");
}

if ($institute === "" || $institute === "Select Institution") {
    exit("Please Select Your Institution");
}

if (mb_strlen($institute) > 45) {
    exit("Institution Must Not Exceed 45 Characters");
}

if ($email === "") {
    exit("Please Enter Your Email");
}

if (
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    strlen($email) > 100
) {
    exit("Invalid Email Address");
}

if (!preg_match("/^07[0-8][0-9]{7}$/", $mobile)) {
    exit("Invalid Mobile Number");
}

$date = DateTime::createFromFormat("!Y-m-d", $dateOfBirth);

if (!$date || $date->format("Y-m-d") !== $dateOfBirth) {
    exit("Please Select a Valid Date of Birth");
}

$genderId = filter_var($gender, FILTER_VALIDATE_INT);

if (!$genderId || $genderId < 1) {
    exit("Please Select Your Gender");
}

if (strlen($password) < 8 || strlen($password) > 20) {
    exit("Password Must Contain 8 - 20 Characters");
}

if ($password !== $cpassword) {
    exit("Passwords Do Not Match");
}

// Connect database
Database::setUpConnection();
$conn = Database::$connection;

try {
    // Check existing email in either table
    $check = $conn->prepare(
        "SELECT
            (SELECT COUNT(*) FROM student WHERE email = ?) +
            (SELECT COUNT(*) FROM users WHERE email = ?) AS total"
    );

    $check->bind_param("ss", $email, $email);
    $check->execute();

    $existing = $check->get_result()->fetch_assoc();
    $check->close();

    if ((int)$existing["total"] > 0) {
        exit("User Already Exists");
    }

    // Check student ID
    $check = $conn->prepare(
        "SELECT id FROM student WHERE studentId = ? LIMIT 1"
    );

    $check->bind_param("s", $studentId);
    $check->execute();
    $check->store_result();

    if ($check->num_rows > 0) {
        $check->close();
        exit("Student ID Already Exists");
    }

    $check->close();

    // Hash password securely
    $passwordHash = password_hash(
        $password,
        PASSWORD_DEFAULT
    );

    // Begin transaction
    $conn->begin_transaction();

    // Insert student profile
    // Do not store plaintext passwords.
    $stmt = $conn->prepare(
        "INSERT INTO student
        (fullname, studentId, institute, email,
         mobile, dateOfBirth, password, gender_id)
        VALUES (?, ?, ?, ?, ?, ?, ?, ?)"
    );

    // Temporary compatibility with existing student.password column
    $stmt->bind_param(
        "sssssssi",
        $fullname,
        $studentId,
        $institute,
        $email,
        $mobile,
        $dateOfBirth,
        $passwordHash,
        $genderId
    );

    $stmt->execute();
    $newStudentId = $conn->insert_id;
    $stmt->close();

    // Create linked login account
    $stmt = $conn->prepare(
        "INSERT INTO users
        (student_id, email, password_hash, role)
        VALUES (?, ?, ?, 'student')"
    );

    $stmt->bind_param(
        "iss",
        $newStudentId,
        $email,
        $passwordHash
    );

    $stmt->execute();
    $stmt->close();

    // Save both records
    $conn->commit();

    echo "success";
} catch (Throwable $e) {
    if ($conn->errno) {
        error_log("Student registration: " . $e->getMessage());
    }

    try {
        $conn->rollback();
    } catch (Throwable $ignored) {
    }

    http_response_code(500);
    echo "Registration failed. Please try again.";
}
?>
