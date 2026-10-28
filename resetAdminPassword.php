
<?php
// Run this file from PHP CLI only.
// Example: php resetAdminPassword.php

if (PHP_SAPI !== "cli") {
    http_response_code(403);
    exit("CLI access only.");
}

require_once __DIR__ . "/includes/connection.php";

Database::setUpConnection();
$conn = Database::$connection;

// Change this to your existing administrator email.
$adminEmail = "admin@campushub.com";

// Enter your new password securely in the terminal.
echo "Enter new administrator password: ";
$password = trim(fgets(STDIN));

if (strlen($password) < 12) {
    exit("Password must contain at least 12 characters.\n");
}

$passwordHash = password_hash(
    $password,
    PASSWORD_DEFAULT
);

// Update only an existing administrator.
$stmt = $conn->prepare(
    "UPDATE users
     SET password_hash = ?
     WHERE email = ?
       AND role = 'admin'"
);

$stmt->bind_param("ss", $passwordHash, $adminEmail);
$stmt->execute();

if ($stmt->affected_rows === 1) {
    echo "Administrator password updated successfully.\n";
} else {
    echo "No matching administrator was updated.\n";
}

$stmt->close();
?>
