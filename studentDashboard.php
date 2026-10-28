<?php
if (session_status() === PHP_SESSION_NONE) session_start();
if (($_SESSION['role'] ?? '') !== 'student' || empty($_SESSION['user_id'])) {
    header('Location: register.php');
    exit;
}
require_once __DIR__ . '/includes/connection.php';
Database::setUpConnection();
$conn = Database::$connection;
$conn->set_charset('utf8mb4');
function esc($value)
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
$userId = (int)$_SESSION['user_id'];
$stmt = $conn->prepare("SELECT s.id, s.fullname, s.studentId, s.institute, s.email, s.mobile, s.dateOfBirth, g.gender_name FROM users u INNER JOIN student s ON s.id=u.student_id LEFT JOIN gender g ON g.gender_id=s.gender_id WHERE u.user_id=? AND u.role='student' LIMIT 1");
$stmt->bind_param('i', $userId);
$stmt->execute();
$student = $stmt->get_result()->fetch_assoc();
$stmt->close();
if (!$student) {
    http_response_code(403);
    exit('Student account is not linked. Please contact the administrator.');
}
$studentId = (int)$student['id'];
if (empty($_SESSION['profile_csrf'])) $_SESSION['profile_csrf'] = bin2hex(random_bytes(32));
$stmt = $conn->prepare('SELECT COUNT(*) total, COALESCE(SUM(e.event_date >= NOW()),0) upcoming FROM student_has_events she JOIN events e ON e.events_id=she.events_id WHERE she.student_id=?');
$stmt->bind_param('i', $studentId);
$stmt->execute();
$stats = $stmt->get_result()->fetch_assoc();
$stmt->close();
$announcements = (int)$conn->query('SELECT COUNT(*) total FROM announcements WHERE is_published=1')->fetch_assoc()['total'];
$stmt = $conn->prepare('SELECT e.events_id,e.event_title,e.event_date,e.event_location FROM student_has_events she JOIN events e ON e.events_id=she.events_id WHERE she.student_id=? ORDER BY e.event_date DESC LIMIT 30');
$stmt->bind_param('i', $studentId);
$stmt->execute();
$registrations = $stmt->get_result()->fetch_all(MYSQLI_ASSOC);
$stmt->close();
$upcoming = array_values(array_filter($registrations, fn($e) => strtotime($e['event_date']) >= time()));
usort($upcoming, fn($a, $b) => strcmp($a['event_date'], $b['event_date']));
$latestAnnouncements = $conn->query('SELECT title,message,published_at FROM announcements WHERE is_published=1 ORDER BY published_at DESC LIMIT 3')->fetch_all(MYSQLI_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusHub – Student Portal</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="css/bootstrap.css">
    <link rel="stylesheet" href="css/style.css">
    <link rel="icon" href="asset/school.png">
    <style>
        .sidebar-link[data-target] {
            cursor: pointer
        }

        .student-panel[hidden] {
            display: none !important
        }

        .student-note {
            color: #80533a;
            font-size: .9rem
        }

        .profile-fields input {
            width: 100%
        }

        .student-dashboard-msg {
            min-height: 1.5rem;
            margin-top: .6rem
        }
    </style>
</head>

<body class="main-body-d">
    <?php include __DIR__ . '/includes/header.php'; ?>
    <div class="dash-page active" style="min-height:calc(100vh - 60px);">
        <aside class="sidebar" data-group="student">
            <div style="padding:0.75rem 1.1rem 0.5rem;">
                <div style="font-size:0.7rem;color:var(--ch-text-light);">Student Portal</div>
                <div style="font-size:0.78rem;font-weight:600;color:var(--ch-text-muted);">Academic Year <?= date('Y') ?></div>
            </div>
            <div class="sidebar-link active" data-target="dashboard"><i class="bi bi-grid-1x2-fill"></i> Dashboard</div>
            <div class="sidebar-link" data-target="profile"><i class="bi bi-person"></i> My Profile</div>
            <div class="sidebar-link" data-target="registrations"><i class="bi bi-person-check"></i> My Registrations</div>
            <div class="sidebar-link" data-target="events"><i class="bi bi-calendar3"></i> Upcoming Events</div>
            <div class="sidebar-link" data-target="schedule"><i class="bi bi-calendar-week"></i> Activity Schedule</div>
            <div class="sidebar-link" data-target="photos"><i class="bi bi-upload"></i> Upload Photos</div>
            <div class="sidebar-link" data-target="media"><i class="bi bi-collection-play"></i> Multimedia Library</div>
            <div class="sidebar-bottom">
                <div class="sidebar-link" data-target="settings"><i class="bi bi-gear"></i> Settings</div><a class="sidebar-link" href="logout.php" style="display:block;text-decoration:none"><i class="bi bi-box-arrow-right"></i> Logout</a>
            </div>
        </aside>
        <main class="dash-main">
            <section class="student-panel" id="panel-dashboard">
                <div class="dash-header">
                    <div>
                        <h2>Welcome back, <?= esc($student['fullname']) ?></h2>
                        <p>Here's what's happening on campus today.</p>
                    </div><button class="btn-ch-primary" id="quick-action-btn" type="button"><i class="bi bi-plus-lg"></i> Quick Action</button>
                </div>
                <div class="row g-3 mb-4">
                    <div class="col-6 col-md-3">
                        <div class="stat-tile">
                            <div class="d-flex justify-content-between align-items-start"><span class="stat-tile__label">Registered Events</span><i class="bi bi-calendar-check stat-tile__icon"></i></div><span class="stat-tile__val"><?= (int)$stats['total'] ?></span><span class="stat-tile__badge">Your registrations</span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-tile">
                            <div class="d-flex justify-content-between align-items-start"><span class="stat-tile__label">Upcoming Activities</span><i class="bi bi-clock stat-tile__icon"></i></div><span class="stat-tile__val"><?= (int)$stats['upcoming'] ?></span><span class="stat-tile__sub">Your future events</span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-tile">
                            <div class="d-flex justify-content-between align-items-start"><span class="stat-tile__label">Published Alerts</span><i class="bi bi-bell-fill stat-tile__icon"></i></div><span class="stat-tile__val"><?= $announcements ?></span><span class="stat-tile__badge">Published announcements</span>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="stat-tile">
                            <div class="d-flex justify-content-between align-items-start"><span class="stat-tile__label">Shared Photos</span><i class="bi bi-images stat-tile__icon"></i></div><span class="stat-tile__val">—</span><span class="stat-tile__sub">Coming soon</span>
                        </div>
                    </div>
                </div>
                <div class="row g-3">
                    <div class="col-lg-7">
                        <div class="profile-card" id="profile-card">
                            <div class="d-flex align-items-center gap-3">
                                <div>
                                    <div class="profile-card__name"><?= esc($student['fullname']) ?></div>
                                    <div class="profile-card__role">Student · <?= esc($student['institute']) ?></div>
                                    <div class="profile-action-btns mt-2"><button type="button" class="profile-action-btn" data-open-panel="profile">My Profile</button></div>
                                </div>
                            </div>
                            <form id="student-profile-form" class="profile-fields" autocomplete="on"><input type="hidden" name="csrf" value="<?= esc($_SESSION['profile_csrf']) ?>">
                                <div class="profile-field"><label for="p-name">Full Name</label><input id="p-name" name="fullname" type="text" maxlength="45" required value="<?= esc($student['fullname']) ?>"></div>
                                <div class="profile-field"><label for="p-phone">Phone Number</label><input id="p-phone" name="mobile" type="tel" maxlength="10" pattern="07[0-8][0-9]{7}" required value="<?= esc($student['mobile']) ?>"></div>
                                <div class="profile-field"><label for="p-email">Email Address</label><input id="p-email" name="email" type="email" maxlength="100" required value="<?= esc($student['email']) ?>"></div>
                                <div class="profile-field"><label>Student ID</label><input type="text" readonly value="<?= esc($student['studentId']) ?>"></div>
                                <div class="profile-field"><label>Institute</label><input type="text" readonly value="<?= esc($student['institute']) ?>"></div><button class="save-btn" id="save-profile" type="submit">Save Changes</button>
                                <p class="student-dashboard-msg" id="profile-message" role="status" aria-live="polite"></p>
                            </form>
                        </div>
                        <div class="row g-3 mt-1">
                            <div class="col-md-6">
                                <div class="dash-widget">
                                    <h4>Registration Status <span class="widget-icon"><i class="bi bi-gear"></i></span></h4>
                                    <?php if (!$registrations): ?><p class="student-note">No event registrations yet.</p><?php else: foreach (array_slice($registrations, 0, 3) as $e): ?><div class="reg-item">
                                                <div class="reg-icon active"><i class="bi bi-mortarboard"></i></div>
                                                <div>
                                                    <div class="reg-label"><?= esc($e['event_title']) ?></div>
                                                    <div class="reg-status">Registered</div>
                                                </div><span class="reg-check ok"><i class="bi bi-check-circle-fill"></i></span>
                                            </div><?php endforeach;
                                                                                                                        endif; ?>
                                    <button class="btn-ch-ghost w-100 mt-2" type="button" data-open-panel="registrations">View My Registrations</button>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="dash-widget">
                                    <h4>Multimedia Library</h4>
                                    <p class="student-note">Media library is not available yet.</p><button type="button" class="view-all-link" data-open-panel="media">View Media</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-5 d-flex flex-column gap-3">
                        <div class="dash-widget">
                            <h4>Recent Announcements</h4>
                            <div class="recent-activity-list">
                                <?php if (!$latestAnnouncements): ?><p class="student-note">No published announcements.</p><?php else: foreach ($latestAnnouncements as $a): ?><div class="ra-item">
                                            <div class="ra-icon"><i class="bi bi-bell"></i></div>
                                            <div>
                                                <div class="ra-text"><?= esc($a['title']) ?></div>
                                                <div class="ra-time"><?= esc(mb_strimwidth($a['message'], 0, 95, '…')) ?></div>
                                            </div>
                                        </div><?php endforeach;
                                                                                                                        endif; ?>
                            </div>
                        </div>
                        <div class="dash-widget" style="flex:1;">
                            <h4>Upcoming Schedule</h4>
                            <?php if (!$upcoming): ?><p class="student-note">No upcoming registered events.</p><?php else: foreach (array_slice($upcoming, 0, 3) as $e): ?><div class="schedule-card"><span class="sched-tag today"><?= esc(date('d M', strtotime($e['event_date']))) ?></span><span class="sched-time"><?= esc(date('g:i A', strtotime($e['event_date']))) ?></span>
                                        <div class="sched-title"><?= esc($e['event_title']) ?></div>
                                        <div class="sched-loc"><i class="bi bi-geo-alt"></i> <?= esc($e['event_location'] ?: 'Campus') ?></div>
                                    </div><?php endforeach;
                                                                                                            endif; ?>
                            <button class="btn-ch-ghost w-100 mt-2" type="button" data-open-panel="schedule">View Full Calendar</button>
                        </div>
                    </div>
                </div>
            </section>
            <section class="student-panel" id="panel-profile" hidden>
                <div class="dash-header">
                    <div>
                        <h2>My Profile</h2>
                        <p>Edit your contact details on the dashboard.</p>
                    </div>
                </div>
                <div class="dash-widget">
                    <p>Name: <strong><?= esc($student['fullname']) ?></strong></p>
                    <p>Student ID: <?= esc($student['studentId']) ?></p>
                    <p>Institute: <?= esc($student['institute']) ?></p>
                    <p>Date of Birth: <?= esc($student['dateOfBirth']) ?></p>
                    <p>Gender: <?= esc($student['gender_name'] ?: 'Not specified') ?></p><button class="btn-ch-primary" type="button" data-open-panel="dashboard" data-focus-profile="1">Edit Contact Details</button>
                </div>
            </section>
            <section class="student-panel" id="panel-registrations" hidden>
                <div class="dash-header">
                    <div>
                        <h2>My Registrations</h2>
                        <p>Events you have registered for.</p>
                    </div>
                </div>
                <div class="dash-widget"><?php if (!$registrations): ?><p>No registrations yet. <a href="events.php">Browse events</a>.</p><?php else: ?><div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Event</th>
                                        <th>Date</th>
                                        <th>Status</th>
                                    </tr>
                                </thead>
                                <tbody><?php foreach ($registrations as $e): ?><tr>
                                            <td><?= esc($e['event_title']) ?></td>
                                            <td><?= esc(date('d M Y, g:i A', strtotime($e['event_date']))) ?></td>
                                            <td>Registered</td>
                                        </tr><?php endforeach; ?></tbody>
                            </table>
                        </div><?php endif; ?><a class="btn-ch-primary" href="events.php">Browse Events</a></div>
            </section>
            <section class="student-panel" id="panel-schedule" hidden>
                <div class="dash-header">
                    <div>
                        <h2>Activity Schedule</h2>
                        <p>Your upcoming registered activities.</p>
                    </div>
                </div>
                <div class="dash-widget"><?php if (!$upcoming): ?><p>No upcoming registered activities.</p><?php else: foreach ($upcoming as $e): ?><div class="schedule-card"><span class="sched-tag today"><?= esc(date('d M Y', strtotime($e['event_date']))) ?></span><span class="sched-time"><?= esc(date('g:i A', strtotime($e['event_date']))) ?></span>
                                <div class="sched-title"><?= esc($e['event_title']) ?></div>
                                <div class="sched-loc"><?= esc($e['event_location'] ?: 'Campus') ?></div>
                            </div><?php endforeach;
                                                                                                        endif; ?></div>
            </section>
            <?php foreach (['photos' => ['Upload Photos', 'Photo uploads are not implemented yet.'], 'media' => ['Multimedia Library', 'The media library is not implemented yet.'], 'settings' => ['Settings', 'Account settings are not implemented yet.']] as $key => $info): ?><section class="student-panel" id="panel-<?= esc($key) ?>" hidden>
                    <div class="dash-header">
                        <div>
                            <h2><?= esc($info[0]) ?></h2>
                            <p><?= esc($info[1]) ?></p>
                        </div>
                    </div>
                    <div class="dash-widget">
                        <p class="student-note">Coming Soon</p><button class="btn-ch-ghost" type="button" data-open-panel="dashboard">Back to Dashboard</button>
                    </div>
                </section><?php endforeach; ?>
        </main>
    </div>
    <?php include __DIR__ . '/includes/footer.php'; ?>
    <script src="js/bootstrap.bundle.js"></script>
    <script src="js/script.js"></script>
    <script src="js/student-dashboard.js"></script>
</body>

</html>