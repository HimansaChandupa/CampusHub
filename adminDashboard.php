<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
if (empty($_SESSION["admin_csrf"])) {
    $_SESSION["admin_csrf"] = bin2hex(random_bytes(32));
}

if (
    !isset($_SESSION["user_id"]) ||
    !isset($_SESSION["role"]) ||
    $_SESSION["role"] !== "admin"
) {
    header("Location: adminlogin.php");
    exit();
}


require_once __DIR__ . "/includes/connection.php";

Database::setUpConnection();
$conn = Database::$connection;

// Total events
$result = $conn->query(
    "SELECT COUNT(*) AS total FROM events"
);
$totalEvents = (int) $result->fetch_assoc()["total"];

// Events scheduled for today or later
$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM events
     WHERE event_date >= NOW()"
);
$upcomingActivities = (int) $result->fetch_assoc()["total"];

// Published announcements
$result = $conn->query(
    "SELECT COUNT(*) AS total
     FROM announcements
     WHERE is_published = 1"
);
$totalAnnouncements = (int) $result->fetch_assoc()["total"];

// Total students
$result = $conn->query(
    "SELECT COUNT(*) AS total FROM student"
);
$totalStudents = (int) $result->fetch_assoc()["total"];

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusHub – Admin Dashbord</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="css/bootstrap.css" />
    <link rel="stylesheet" href="css/style.css" />
    <link rel="icon" href="asset/school.png">
    <link rel="stylesheet" href="css/admin-management.css">
    <link rel="stylesheet" href="css/admin-events-control.css">
    <link rel="stylesheet" href="css/admin-registrations.css">

</head>

<body class="mainbodya" data-admin-csrf="<?php echo htmlspecialchars($_SESSION["admin_csrf"], ENT_QUOTES, "UTF-8"); ?>">
    <?php include '../CampusHub/includes/header.php'; ?>
    <div class="dash-page active" style="min-height:calc(100vh - 60px);">



        <!-- Main content -->
        <main class="dash-main">
            <!-- Header -->
            <div class="dash-header">
                <div>
                    <h2>Welcome back</h2>

                </div>
                <button class="btn-ch-primary" id="quick-action-btn" type="button"><i class="bi bi-plus-lg"></i> New Event</button>
            </div>

            <!-- Stat tiles -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-tile">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="stat-tile__label">Registered Events</span>
                            <i class="bi bi-calendar-check stat-tile__icon"></i>
                        </div>
                        <span class="stat-tile__val">
                            <?php echo $totalEvents; ?>
                        </span>

                        <span class="stat-tile__badge">All events</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-tile">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="stat-tile__label">Upcoming Activities</span>
                            <i class="bi bi-clock stat-tile__icon"></i>
                        </div>
                        <span class="stat-tile__val"><?php echo $upcomingActivities; ?></span>
                        <span class="stat-tile__sub">Upcoming</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-tile">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="stat-tile__label">Announcement</span>
                            <i class="bi bi-bell-fill stat-tile__icon"></i>
                        </div>
                        <span class="stat-tile__val"> <?php echo $totalAnnouncements; ?> </span>
                        <span class="stat-tile__badge">New</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-tile">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="stat-tile__label">Total Students</span>
                            <i class="bi bi-images stat-tile__icon"></i>
                        </div>
                        <span class="stat-tile__val"> <?php echo $totalStudents; ?> </span>
                    </div>
                </div>
            </div>

            <!-- Control Center: select an action to open its workspace -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <section class="dash-widget admin-management">
                        <div class="admin-section-heading">
                            <div><span class="admin-eyebrow">CONTROL CENTER</span>
                                <h4>Admin Management</h4>
                                <p>Manage your campus from one place.</p>
                            </div><i class="bi bi-grid-1x2"></i>
                        </div>
                        <div class="admin-actions">
                            <button type="button" class="admin-action" data-panel="add-event"><i class="bi bi-calendar-plus"></i><span><strong>Add New Event</strong><small>Create a campus event</small></span><i class="bi bi-chevron-right"></i></button>
                            <button type="button" class="admin-action" data-panel="announcement"><i class="bi bi-megaphone"></i><span><strong>Add Announcement</strong><small>Publish campus news</small></span><i class="bi bi-chevron-right"></i></button>
                            <button type="button" class="admin-action" data-panel="students"><i class="bi bi-people"></i><span><strong>Student Records</strong><small>Search and edit students</small></span><i class="bi bi-chevron-right"></i></button>
                            <button type="button" class="admin-action" data-panel="events"><i class="bi bi-calendar-event"></i><span><strong>Events & Activities</strong><small>Review saved events</small></span><i class="bi bi-chevron-right"></i></button>
                            <button type="button" class="admin-action" data-panel="registrations"><i class="bi bi-clipboard-check"></i><span><strong>Registrations</strong><small>Coming soon</small></span><i class="bi bi-chevron-right"></i></button>
                            <button type="button" class="admin-action" data-panel="media"><i class="bi bi-images"></i><span><strong>Media Library</strong><small>Coming soon</small></span><i class="bi bi-chevron-right"></i></button>
                            <button type="button" class="admin-action" data-panel="content"><i class="bi bi-file-earmark-richtext"></i><span><strong>Website Content</strong><small>Coming soon</small></span><i class="bi bi-chevron-right"></i></button>
                            <button type="button" class="admin-action" data-panel="organisation"><i class="bi bi-building"></i><span><strong>Organisation Info</strong><small>Coming soon</small></span><i class="bi bi-chevron-right"></i></button>
                        </div>
                    </section>
                </div>
            </div>
            <section class="dash-widget admin-workspace d-none" id="admin-workspace">
                <div class="admin-workspace-head">
                    <div><span class="admin-eyebrow">WORKSPACE</span>
                        <h4 id="panel-title">Select a Management Option</h4>
                    </div><span id="panel-message" role="status" aria-live="polite"></span>
                </div>
                <div class="admin-panel d-none" id="panel-add-event">
                    <div class="profile-card admin-event-form-card">
                        <div class="profile-card__name mb-3">Add New Events</div>
                        <div class="d-none" id="msgdiv">
                            <div class="alert alert-danger" role="alert" id="msg"></div>
                        </div>
                        <form id="admin-event-form" enctype="multipart/form-data">
                            <div class="row g-3">
                                <div class="col-md-6 profile-field"><label for="eventTitle">Event Title</label><input type="text" id="eventTitle" maxlength="50" required></div>
                                <div class="col-md-6 profile-field"><label for="eventDate">Schedule Date</label><input type="date" id="eventDate" required></div>
                                <div class="col-md-6 profile-field"><label for="eventTime">Start Time</label><input type="time" id="eventTime" required></div>
                                <div class="col-md-6 profile-field"><label for="eventEndTime">End Time (optional)</label><input type="time" id="eventEndTime"></div>
                                <div class="col-md-6 profile-field"><label for="eventCategory">Category</label><select id="eventCategory" required>
                                        <option value="">Select Category</option>
                                        <option>Workshops</option>
                                        <option>Competitions</option>
                                        <option>Sports</option>
                                        <option>Community Events</option>
                                        <option>Cultural</option>
                                        <option>Networking</option>
                                        <option>Other</option>
                                    </select></div>
                                <div class="col-md-6 profile-field"><label for="eventLocation">Location</label><input type="text" id="eventLocation" maxlength="150" required></div>
                                <div class="col-12 profile-field"><label for="eventDescription">Description</label><textarea id="eventDescription" maxlength="150" rows="3" required></textarea></div>
                                <div class="col-12 profile-field"><label for="img">Upload Your Image Here (optional, max 5 MB)</label><input type="file" id="img" accept="image/jpeg,image/png,image/gif,image/webp"></div>
                                <div class="col-12"><button class="btn-ch-primary" type="submit" id="save-event-btn"><i class="bi bi-check2-circle"></i> Save Event</button></div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="admin-panel d-none" id="panel-students">
                    <div class="admin-toolbar"><input type="search" id="student-search" placeholder="Search by name, ID, email or institute" aria-label="Search students"><button class="admin-outline" id="refresh-students" type="button"><i class="bi bi-arrow-clockwise"></i> Refresh</button></div>
                    <div class="table-responsive">
                        <table class="table admin-table">
                            <thead>
                                <tr>
                                    <th>Student ID</th>
                                    <th>Name</th>
                                    <th>Institute</th>
                                    <th>Email</th>
                                    <th>Mobile</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody id="student-rows">
                                <tr>
                                    <td colspan="6">Loading students...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="admin-panel d-none" id="panel-announcement">
                    <form id="announcement-form" class="admin-form"><label>Announcement title<input name="title" maxlength="150" required></label><label>Message<textarea name="message" rows="4" required></textarea></label><label class="admin-check"><input type="checkbox" name="publish" value="1" checked> Publish immediately</label><button class="btn-ch-primary" type="submit">Save Announcement</button></form>
                </div>
                <div class="admin-panel d-none" id="panel-events">
                    <div class="table-responsive">
                        <table class="table admin-table">
                            <thead>
                                <tr>
                                    <th>Event</th>
                                    <th>Date</th>
                                    <th>Description</th>
                                    <th>Image</th>
                                </tr>
                            </thead>
                            <tbody id="event-rows">
                                <tr>
                                    <td colspan="4">Loading events...</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
                <div class="admin-panel d-none" id="panel-registrations">
                    <p>Registration management is planned for the next phase.</p>
                </div>
                <div class="admin-panel d-none" id="panel-media">
                    <p>Media upload and library management are planned for the next phase.</p>
                </div>
                <div class="admin-panel d-none" id="panel-content">
                    <p>Website content publishing is planned for the next phase.</p>
                </div>
                <div class="admin-panel d-none" id="panel-organisation">
                    <p>Organisation information editing is planned for the next phase.</p>
                </div>
            </section>
            <div class="modal fade" id="studentEditModal" tabindex="-1" aria-labelledby="studentEditTitle" aria-hidden="true">
                <div class="modal-dialog modal-lg">
                    <div class="modal-content">
                        <form id="student-edit-form">
                            <div class="modal-header">
                                <h5 class="modal-title" id="studentEditTitle">Edit Student</h5><button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body"><input type="hidden" name="id">
                                <div class="row g-3">
                                    <div class="col-md-6"><label class="form-label">Full name<input class="form-control" name="fullname" maxlength="45" required></label></div>
                                    <div class="col-md-6"><label class="form-label">Student ID<input class="form-control" name="studentId" maxlength="45" required></label></div>
                                    <div class="col-md-6"><label class="form-label">Institute<input class="form-control" name="institute" maxlength="45" required></label></div>
                                    <div class="col-md-6"><label class="form-label">Email<input class="form-control" type="email" name="email" maxlength="100" required></label></div>
                                    <div class="col-md-6"><label class="form-label">Mobile<input class="form-control" name="mobile" maxlength="10" required></label></div>
                                    <div class="col-md-6"><label class="form-label">Date of birth<input class="form-control" type="date" name="dateOfBirth" required></label></div>
                                    <div class="col-md-6"><label class="form-label">Gender ID<input class="form-control" type="number" min="1" name="gender_id" required></label></div>
                                </div>
                            </div>
                            <div class="modal-footer"><button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button><button type="submit" class="btn btn-primary">Save changes</button></div>
                        </form>
                    </div>
                </div>
            </div>
        </main>


    </div>

    <?php include '../CampusHub/includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="js/bootstrap.bundle.js"></script>
    <script src="js/bootstrap.js"></script>
    <script src="js/script.js"></script>
    <script src="js/admin-management.js"></script>
    <script src="js/admin-events-control.js"></script>
    <script src="js/admin-registrations.js"></script>
</body>

</html>