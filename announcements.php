<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/includes/connection.php';
Database::setUpConnection();
$conn = Database::$connection;
$isAdmin = ($_SESSION['role'] ?? '') === 'admin' && isset($_SESSION['user_id']);
function e($v)
{
  return htmlspecialchars((string)$v, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
$announcements = [];
$error = null;
try {
  $sql = 'SELECT announcement_id, title, message, published_at, is_published FROM announcements';
  if (!$isAdmin) $sql .= ' WHERE is_published = 1 AND published_at <= NOW()';
  $sql .= ' ORDER BY published_at DESC, announcement_id DESC';
  $result = $conn->query($sql);
  while ($row = $result->fetch_assoc()) $announcements[] = $row;
} catch (Throwable $ex) {
  error_log('Announcement page error: ' . $ex->getMessage());
  $error = 'Announcements are temporarily unavailable.';
}
$publishedCount = count(array_filter($announcements, static fn($a) => (int)$a['is_published'] === 1));
$latest = $announcements[0] ?? null;
?>
<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Announcements | CampusHub</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="css/style.css">
  <link rel="stylesheet" href="css/announcements.css">
  <link rel="icon" href="asset/school.png">
</head>

<body class="campus-announcements">
  <?php include __DIR__ . '/includes/header.php'; ?>
  <main class="announcement-page container py-5">
    <div class="announce-hero mb-4">
      <div class="d-flex align-items-center gap-2 eyebrow mb-3"><i class="bi bi-megaphone-fill"></i> CAMPUSHUB NOTICE BOARD</div>
      <div class="row align-items-center g-4">
        <div class="col-lg-8">
          <h1 class="announce-title">Campus Announcements</h1>
          <p class="mb-0 hero-description">Stay informed with important campus updates, notices, and community news.</p>
        </div>
        <div class="col-lg-4">
          <div class="hero-counter"><strong><?= $publishedCount ?></strong><span>Published announcements</span></div>
        </div>
      </div>
    </div>
    <?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
    <?php if (!$error && $latest): ?>
      <section class="featured-announcement mb-4" aria-label="Most recent announcement">
        <div class="d-flex flex-wrap align-items-center gap-2 mb-3"><span class="featured-label"><i class="bi bi-stars"></i> MOST RECENT</span><?php if (!(int)$latest['is_published']): ?><span class="draft-label">DRAFT</span><?php endif; ?></div>
        <h2><?= e($latest['title']) ?></h2>
        <p class="announcement-text mb-3"><?= nl2br(e($latest['message'])) ?></p>
        <div class="notice-date"><i class="bi bi-calendar3"></i> <?= e(date('d M Y, h:i A', strtotime($latest['published_at']))) ?></div>
      </section>
    <?php endif; ?>
    <section class="announcement-list-section" aria-labelledby="notice-heading">
      <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
          <div class="eyebrow">NOTICE BOARD</div>
          <h2 id="notice-heading" class="section-heading mb-0">Browse Announcements</h2>
        </div><span id="result-count" class="result-counter"></span>
      </div>
      <div class="notice-toolbar d-flex flex-column flex-lg-row gap-3 mb-4">
        <label class="search-box flex-grow-1"><i class="bi bi-search"></i><span class="visually-hidden">Search announcements</span><input id="announcement-search" type="search" placeholder="Search titles and messages..." autocomplete="off"></label>
        <div class="filter-controls" role="group" aria-label="Filter announcements"><button class="notice-filter active" data-filter="all" type="button">All</button><button class="notice-filter" data-filter="latest" type="button">Latest</button><button class="notice-filter" data-filter="older" type="button">Older</button><?php if ($isAdmin): ?><button class="notice-filter" data-filter="draft" type="button">Drafts</button><?php endif; ?></div>
      </div>
      <div class="row g-3" id="announcement-grid">
        <?php foreach ($announcements as $index => $a): ?>
          <div class="col-md-6 col-xl-4 announcement-item" data-index="<?= $index ?>" data-draft="<?= (int)$a['is_published'] === 1 ? '0' : '1' ?>" data-search="<?= e(mb_strtolower($a['title'] . ' ' . $a['message'])) ?>">
            <article class="notice-card h-100">
              <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                <div class="notice-icon"><i class="bi bi-megaphone"></i></div><span class="notice-status <?= (int)$a['is_published'] ? '' : 'draft' ?>"><?= (int)$a['is_published'] ? 'Published' : 'Draft' ?></span>
              </div>
              <h3><?= e($a['title']) ?></h3>
              <p class="notice-excerpt"><?= nl2br(e($a['message'])) ?></p>
              <div class="notice-footer"><i class="bi bi-clock"></i> <?= e(date('d M Y · h:i A', strtotime($a['published_at']))) ?></div>
            </article>
          </div>
        <?php endforeach; ?>
      </div>
      <div id="announcement-empty" class="empty-state" hidden><i class="bi bi-inbox"></i>
        <h3>No announcements found</h3>
        <p>Try another search or filter.</p>
      </div>
    </section>
  </main>
  <?php include __DIR__ . '/includes/footer.php'; ?>
  <script src="js/bootstrap.bundle.js"></script>
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      const search = document.getElementById('announcement-search');
      const cards = [...document.querySelectorAll('.announcement-item')];
      const filters = [...document.querySelectorAll('.notice-filter')];
      const count = document.getElementById('result-count');
      const empty = document.getElementById('announcement-empty');
      let selected = 'all';
      const render = () => {
        const term = search.value.trim().toLocaleLowerCase();
        let visible = 0;
        cards.forEach(card => {
          const index = Number(card.dataset.index);
          const isDraft = card.dataset.draft === '1';
          const matches = card.dataset.search.toLocaleLowerCase().includes(term);
          const category = selected === 'all' || (selected === 'latest' && index < 3 && !isDraft) || (selected === 'older' && index >= 3 && !isDraft) || (selected === 'draft' && isDraft);
          const show = matches && category;
          card.hidden = !show;
          card.style.display = show ? '' : 'none';
          if (show) visible++;
        });
        count.textContent = `${visible} announcement${visible === 1 ? '' : 's'}`;
        empty.hidden = visible > 0;
      };
      search.addEventListener('input', render);
      filters.forEach(button => button.addEventListener('click', () => {
        selected = button.dataset.filter;
        filters.forEach(b => {
          b.classList.toggle('active', b === button);
          b.setAttribute('aria-pressed', String(b === button));
        });
        render();
      }));
      filters.forEach(b => b.setAttribute('aria-pressed', String(b.classList.contains('active'))));
      render();
    });
  </script>
</body>

</html>