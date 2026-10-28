<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once __DIR__ . "/includes/connection.php";

$error = "";

// Redirect an already logged-in administrator.
if (
    isset($_SESSION["user_id"], $_SESSION["role"]) &&
    $_SESSION["role"] === "admin"
) {
    header("Location: adminDashboard.php");
    exit();
}

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $email = trim($_POST["email"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($email === "" || $password === "") {
        $error = "Please enter your email and password.";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error = "Please enter a valid email address.";
    } else {

        Database::setUpConnection();

        $stmt = Database::$connection->prepare(
            "SELECT user_id, student_id, email, password_hash, role
             FROM users
             WHERE email = ?
             LIMIT 1"
        );

        if (!$stmt) {
            $error = "Unable to process your login. Please try again.";
        } else {

            $stmt->bind_param("s", $email);
            $stmt->execute();

            $result = $stmt->get_result();
            $user = $result->fetch_assoc();

            if (
                $user &&
                $user["role"] === "admin" &&
                password_verify($password, $user["password_hash"])
            ) {

                session_regenerate_id(true);

                $_SESSION["user_id"] = $user["user_id"];
                $_SESSION["email"] = $user["email"];
                $_SESSION["role"] = $user["role"];

                $stmt->close();

                header("Location: adminDashboard.php");
                exit();
            } else {
                $error = "Invalid administrator email or password.";
            }

            $stmt->close();
        }
    }
}
?>


<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>CampusHub – Admin Login</title>

    <link rel="stylesheet"
        href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" href="asset/school.png">
</head>

<body class="main-body-r">

    <div class="container-fluid col-12 overflow-x-hidden">
        <div class="row">

            <?php include __DIR__ . "/includes/header.php"; ?>

            <div class="container my-lg-5">
                <div class="row g-5 align-items-center">

                    <!-- Left side: Introduction -->
                    <div class="col-lg-6">

                        <div class="badge-accent d-inline-flex align-items-center gap-2 px-3 py-1 mb-4">
                            <i class="bi bi-shield-lock-fill"></i>
                            <span>Secure Administration Portal</span>
                        </div>

                        <h1 class="display-5 main-heading mb-4">
                            Welcome back, CampusHub Administrator.
                        </h1>

                        <p class="description-text mb-4">
                            Sign in to manage student records, campus events,
                            registrations, announcements, and multimedia content
                            through your administration dashboard.
                        </p>

                        <div class="row g-3 mb-4">

                            <div class="col-sm-6">
                                <div class="stat-card p-3">
                                    <h3 class="stat-number">
                                        <i class="bi bi-people-fill"></i>
                                    </h3>
                                    <p class="stat-label mb-0">
                                        Student Management
                                    </p>
                                </div>
                            </div>

                            <div class="col-sm-6">
                                <div class="stat-card p-3">
                                    <h3 class="stat-number">
                                        <i class="bi bi-calendar-event-fill"></i>
                                    </h3>
                                    <p class="stat-label mb-0">
                                        Event Management
                                    </p>
                                </div>
                            </div>

                        </div>

                        <div class="showcase-image-wrapper">
                            <img
                                src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&q=80&w=800"
                                alt="University campus"
                                class="img-fluid showcase-image">
                        </div>

                    </div>

                    <!-- Right side: Admin login form -->

                    <div class="col-lg-6">
                        <div class="registration-card p-4 p-md-5">

                            <div class="text-center mb-4">
                                <i class="bi bi-shield-lock-fill display-3"
                                    style="color: #8B4513;"></i>

                                <h2 class="form-title mb-2 mt-3">
                                    Administrator Login
                                </h2>

                                <p class="form-subtitle mb-4">
                                    Sign in to manage CampusHub.
                                </p>
                            </div>

                            <?php if ($error !== ""): ?>
                                <div class="alert alert-danger" role="alert">
                                    <?php echo htmlspecialchars($error); ?>
                                </div>
                            <?php endif; ?>

                            <form method="POST" action="adminlogin.php">

                                <div class="mb-3">
                                    <label for="email"
                                        class="selection-box-label mb-2">
                                        Administrator Email
                                    </label>

                                    <input
                                        type="email"
                                        name="email"
                                        id="email"
                                        class="form-control custom-input"
                                        placeholder="Enter your email"
                                        autocomplete="username"
                                        required>
                                </div>

                                <div class="mb-4">
                                    <label for="password"
                                        class="selection-box-label mb-2">
                                        Password
                                    </label>

                                    <input
                                        type="password"
                                        name="password"
                                        id="password"
                                        class="form-control custom-input"
                                        placeholder="Enter your password"
                                        autocomplete="current-password"
                                        required>
                                </div>

                                <button type="submit"
                                    class="btn btn-submit-brown w-100 py-3 mb-3">
                                    <i class="bi bi-box-arrow-in-right me-2"></i>
                                    Sign In as Administrator
                                </button>

                                <div class="text-center mt-3">
                                    <a href="register.php"
                                        class="text-decoration-none">
                                        <i class="bi bi-arrow-left me-1"></i>
                                        Back to Student Login
                                    </a>
                                </div>


                              
                            </form>
                        </div>
                    </div>


                </div>
            </div>

            <?php include __DIR__ . "/includes/footer.php"; ?>

        </div>
    </div>

    <script src="js/bootstrap.bundle.js"></script>
    <script src="js/script.js"></script>

</body>

</html>