<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$isLoggedIn = isset($_SESSION["user_id"], $_SESSION["role"])
    || isset($_SESSION["u"]);

$role = $_SESSION["role"] ?? "";

if ($role === "" && isset($_SESSION["u"])) {
    $role = "student";
}
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="css/bootstrap.css" />
    <link rel="stylesheet" href="css/style.css" />
</head>

<body>


    <nav class="navbar navbar-expand-lg navbar-custom py-1 fixed-top">
        <div class="container-fluid px-5">
            <a class="navbar-brand d-flex align-items-center gap-2" href="#">
                <i class="bi bi-bank2 brand-icon fs-2"></i>
                <span class="brand-text ps-2">CampusHub</span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#campusNavbar" aria-controls="campusNavbar" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="campusNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 align-items-center gap-3">

                    <li class="nav-item">
                        <a class="nav-link" href="index.php">🏠 Home</a>
                    </li>

                    <li class="nav-item">
                        <a class="nav-link" href="events.php">📅 Events</a>
                    </li>

                    <?php if ($role === 'student'): ?>

                        <li class="nav-item">
                            <a class="nav-link" href="studentDashboard.php">
                                👤 Student Portal
                            </a>
                        </li>

                    <?php elseif ($role === 'admin'): ?>

                        <li class="nav-item">
                            <a class="nav-link" href="adminDashboard.php">
                                ⚙️ Admin Portal
                            </a>
                        </li>

                    <?php endif; ?>


                    <li class="nav-item">
                        <a class="nav-link" href="announcements.php">
                            📢 Announcements
                        </a>
                    </li>

                </ul>

                <div class="d-flex align-items-center gap-3 flex-column flex-lg-row custom-actions-wrapper">
                    <div class="search-container d-flex align-items-center px-4 py-2">
                        <span class="search-label me-2">search</span>
                        <input class="form-control border-0 bg-transparent p-0 shadow-none" type="search" placeholder="Search CampusHub..." aria-label="Search">
                    </div>

                    <div class="position-relative mx-2">
                        <a href="announcements.php"
                            class="text-decoration-none"
                            aria-label="View announcements">

                            <i class="bi bi-bell notification-icon fs-4"></i>

                            <span class="position-absolute top-0 start-100
                     translate-middle p-1 bg-danger
                     border border-light rounded-circle
                     notification-badge">
                                <span class="visually-hidden">
                                    View announcements
                                </span>
                            </span>

                        </a>
                    </div>

                    <div class="portal-switcher-btn d-flex align-items-center gap-2 ps-2 pe-2 py-1">

                        <?php if ($isLoggedIn): ?>

                            <span class="fw-bold">
                                <i class="bi bi-person-circle fs-5"></i>

                                <?php
                                if ($role === "admin") {
                                    echo "Admin";
                                } elseif ($role === "student") {
                                    echo "Student";
                                } else {
                                    echo "Welcome";
                                }
                                ?>
                            </span>

                            <form action="logout.php" method="POST" class="m-0">
                                <button type="submit"
                                    class="btn btn-submit-brown fw-bold">
                                    <i class="bi bi-box-arrow-right me-1"></i>
                                    Logout
                                </button>
                            </form>

                        <?php else: ?>

                            <a href="register.php"
                                class="btn btn-submit-brown fw-bold">
                                <i class="bi bi-box-arrow-in-right me-1"></i>
                                Login
                            </a>

                        <?php endif; ?>

                    </div>
                </div>
            </div>
        </div>
    </nav>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="js/bootstrap.bundle.js"></script>
    <script src="js/bootstrap.js"></script>
    <script src="js/script.js"></script>
</body>

</html>