<?php
if (session_status() === PHP_SESSION_NONE)
  session_start();

require_once __DIR__ . "/includes/connection.php";

Database::setUpConnection();

$conn = Database::$connection;

$isStudent = isset($_SESSION["user_id"]) && ($_SESSION["role"] ?? "") === "student";
$studentId = 0;

if ($isStudent) {
  $uid = (int)$_SESSION["user_id"];
  $s = $conn->prepare("SELECT student_id FROM users WHERE user_id=? AND role='student' LIMIT 1");
  $s->bind_param("i", $uid);
  $s->execute();
  $r = $s->get_result()->fetch_assoc();
  $studentId = (int)($r["student_id"] ?? 0);
  $s->close();
}

if (empty($_SESSION["event_csrf"])) $_SESSION["event_csrf"] = bin2hex(random_bytes(32));

$events = [];

$q = $conn->prepare("SELECT e.*, CASE WHEN she.student_id IS NULL THEN 0 ELSE 1 END AS registered FROM events e LEFT JOIN student_has_events she ON she.events_id=e.events_id AND she.student_id=? ORDER BY e.event_date ASC, e.events_id ASC");

$q->bind_param("i", $studentId);

$q->execute();
$res = $q->get_result();
while ($row = $res->fetch_assoc()) $events[] = $row;

$q->close();
$registeredCount = count(array_filter($events, fn($e) => (int)$e["registered"] === 1));
function h($s)

{

  return htmlspecialchars((string)$s, ENT_QUOTES | ENT_SUBSTITUTE, "UTF-8");
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>CampusHub – Events </title>
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@24,400,0,0" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/bootstrap.css" />
  <link rel="icon" href="asset/school.png">

</head>

<body class="container-fluid overflow-x-hidden">
  <div class="row">
    <?php include '../CampusHub/includes/header.php'; ?>
    <div class="container py-5 page-wrapper">

      <header class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center gap-3 mb-4">
        <div>
          <h1 class="main-title mb-2">Campus Events</h1>
          <p class="subtitle mb-0">Discover and engage with the vibrant academic and social life at CampusHub. From high-stakes competitions to relaxed cultural gatherings.</p>
        </div>

        <div class="calendar-toggle-group d-flex p-1">
          <button type="button" data-event-view="upcoming" class="btn toggle-btn active">Upcoming</button>
          <button type="button" data-event-view="past" class="btn toggle-btn">Past</button>
          <button type="button" data-event-view="calendar" class="btn toggle-btn position-relative">
            My Calendar
            <span id="calendar-count" class="position-absolute top-0 start-100 translate-middle badge rounded-circle count-badge"><?= $registeredCount ?></span>
          </button>
        </div>
      </header>

      <div class="filter-scroll-container d-flex gap-2 pb-3 mb-4 overflow-x-auto">
        <button type="button" data-event-filter="All Events" class="btn filter-pill active d-flex align-items-center gap-2">
          <span class="material-symbols-outlined fs-5">auto_awesome</span> All Events
        </button>
        <button type="button" data-event-filter="Workshops" class="btn filter-pill d-flex align-items-center gap-2">
          <span class="material-symbols-outlined fs-5">school</span> Workshops
        </button>
        <button type="button" data-event-filter="Competitions" class="btn filter-pill d-flex align-items-center gap-2">
          <span class="material-symbols-outlined fs-5">emoji_events</span> Competitions
        </button>
        <button type="button" data-event-filter="Sports" class="btn filter-pill d-flex align-items-center gap-2">
          <span class="material-symbols-outlined fs-5">sports_soccer</span> Sports
        </button>
        <button type="button" data-event-filter="Community Events" class="btn filter-pill d-flex align-items-center gap-2">
          <span class="material-symbols-outlined fs-5">groups</span> Community Events
        </button>
      </div>

      <div class="row g-4 mb-5" id="events-grid">
        <?php foreach ($events as $event):
          $category = $event['event_category'] ?: 'Other';
          $styles = ['Workshops' => 'tag-workshop', 'Competitions' => 'tag-competition', 'Sports' => 'tag-sports', 'Community Events' => 'tag-community', 'Cultural' => 'tag-cultural', 'Networking' => 'tag-networking'];
          $tagClass = $styles[$category] ?? 'tag-community';
          $date = new DateTime($event['event_date']);
          $upcoming = $date->format('Y-m-d') >= date('Y-m-d');
          $image = $event['event_image'] ?: 'asset/school.png';
          // Restrict images to local upload paths.
          if (!preg_match('~^asset/uploads/events/[a-zA-Z0-9._-]+$~', $image) && $image !== 'asset/school.png') $image = 'asset/school.png';
        ?>
          <div class="col-md-6 col-lg-4 event-entry" data-category="<?= h($category) ?>" data-period="<?= $upcoming ? 'upcoming' : 'past' ?>" data-registered="<?= (int)$event['registered'] ?>">
            <div class="event-card h-100 position-relative">
              <span class="date-badge"><strong><?= h($date->format('d')) ?></strong><br><?= h(strtoupper($date->format('M'))) ?></span>
              <img src="<?= h($image) ?>" alt="<?= h($event['event_title']) ?>" class="card-img-top">
              <div class="card-body p-4 d-flex flex-column justify-content-between">
                <div>
                  <div class="d-flex align-items-center gap-2 mb-2">
                    <span class="category-tag <?= h($tagClass) ?>"><?= h(strtoupper($category)) ?></span>
                    <span class="schedule-text">schedule <?= h($date->format('H:i')) ?><?= !empty($event['event_end_time']) ? ' - ' . h(substr($event['event_end_time'], 0, 5)) : '' ?></span>
                  </div>
                  <h5 class="event-card-title"><?= h($event['event_title']) ?></h5>
                  <p class="event-card-desc text-muted"><?= h($event['event_d']) ?></p>
                </div>
                <div class="d-flex justify-content-between align-items-center mt-3">
                  <span class="location-text text-muted"><span class="material-symbols-outlined fs-6 align-middle me-1">location_on</span><?= h($event['event_location']) ?></span>
                 
                  <?php if ((int)$event['registered'] === 1): ?>

                    <span class="badge status-registered px-3 py-2">
                      Registered
                    </span>

                  <?php elseif ($upcoming && $isStudent && $studentId > 0): ?>

                    <button
                      type="button"
                      class="btn btn-action-brown px-3 py-15 btn-sm event-register-btn"
                      data-event-id="<?= (int)$event['events_id'] ?>">
                      Register
                    </button>

                  <?php elseif ($upcoming): ?>

                    <a href="index.php"
                      class="btn btn-action-brown px-3 py-15 btn-sm">
                      Log in to Register
                    </a>

                  <?php else: ?>

                    <span class="badge text-bg-secondary">
                      Ended
                    </span>

                  <?php endif; ?>
                </div>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
      <p id="emptyEvents" class="text-center text-muted" hidden>No events found for this filter.</p>
      <p id="events-message" class="text-center" role="status" aria-live="polite"></p>
      <input type="hidden" id="events-csrf" value="<?= h($_SESSION['event_csrf']) ?>">
      <div class="text-center py-2">
        <button type="button" id="showMoreEvents" class="btn btn-show-more px-4 py-2">
          Show More Events <span class="material-symbols-outlined fs-6 align-middle ms-1">expand_more</span>
        </button>
      </div>

    </div>

    <?php include '../CampusHub/includes/footer.php'; ?>
  </div>
  <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
  <script src="js/bootstrap.bundle.js"></script>
  <script src="js/bootstrap.js"></script>
  <script src="js/script.js"></script>
  <script src="js/events-page.js"></script>
</body>

</html>