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
        <div >
            <h1 class="main-title mb-2">Campus Events</h1>
            <p class="subtitle mb-0">Discover and engage with the vibrant academic and social life at CampusHub. From high-stakes competitions to relaxed cultural gatherings.</p>
        </div>
        
        <div class="calendar-toggle-group d-flex p-1">
            <button class="btn toggle-btn active">Upcoming</button>
            <button class="btn toggle-btn">Past</button>
            <button class="btn toggle-btn position-relative">
                My Calendar
                <span class="position-absolute top-0 start-100 translate-middle badge rounded-circle count-badge">2</span>
            </button>
        </div>
    </header>

    <div class="filter-scroll-container d-flex gap-2 pb-3 mb-4 overflow-x-auto">
        <button class="btn filter-pill active d-flex align-items-center gap-2">
            <span class="material-symbols-outlined fs-5">auto_awesome</span> All Events
        </button>
        <button class="btn filter-pill d-flex align-items-center gap-2">
            <span class="material-symbols-outlined fs-5">school</span> Workshops
        </button>
        <button class="btn filter-pill d-flex align-items-center gap-2">
            <span class="material-symbols-outlined fs-5">emoji_events</span> Competitions
        </button>
        <button class="btn filter-pill d-flex align-items-center gap-2">
            <span class="material-symbols-outlined fs-5">sports_soccer</span> Sports
        </button>
        <button class="btn filter-pill d-flex align-items-center gap-2">
            <span class="material-symbols-outlined fs-5">groups</span> Community Events
        </button>
    </div>

    <div class="row g-4 mb-5">
        
        <div class="col-md-6 col-lg-4">
            <div class="event-card h-100 position-relative">
                <span class="date-badge"><strong>15</strong><br>OCT</span>
                <span class="trending-badge"><span class="material-symbols-outlined fs-6 align-middle me-1">insights</span>Trending</span>
                <img src="https://images.unsplash.com/photo-1531403009284-440f080d1e12?auto=format&fit=crop&q=80&w=600" alt="UI/UX Principles" class="card-img-top">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="category-tag tag-workshop">WORKSHOP</span>
                            <span class="schedule-text">schedule 14:00 - 17:00</span>
                        </div>
                        <h5 class="event-card-title">Advanced UI/UX Principles for Next-Gen Apps</h5>
                        <p class="event-card-desc text-muted">Learn the secrets of Material Design 3 and professional UI workflows using state-of-the-art tools.</p>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="location-text text-muted"><span class="material-symbols-outlined fs-6 align-middle me-1">location_on</span>Innovation Hub, Lab 4</span>
                        <span class="badge status-registered px-3 py-2">Registered</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="event-card h-100 position-relative">
                <span class="date-badge"><strong>18</strong><br>OCT</span>
                <img src="https://images.unsplash.com/photo-1546519638-68e109498ffc?auto=format&fit=crop&q=80&w=600" alt="Basketball Championship" class="card-img-top">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="category-tag tag-sports">SPORTS</span>
                            <span class="schedule-text">schedule 18:30 - 21:00</span>
                        </div>
                        <h5 class="event-card-title">Annual Varsity Basketball Championship</h5>
                        <p class="event-card-desc text-muted">Support our home team as they take on regional rivals in the biggest sporting event of the term.</p>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="location-text text-muted"><span class="material-symbols-outlined fs-6 align-middle me-1">location_on</span>Campus Arena, Block A</span>
                        <button class="btn btn-action-brown px-3 py-15 btn-sm">Get Tickets</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="event-card h-100 position-relative">
                <span class="date-badge"><strong>22</strong><br>OCT</span>
                <img src="https://images.unsplash.com/photo-1492684223066-81342ee5ff30?auto=format&fit=crop&q=80&w=600" alt="Food and Music Festival" class="card-img-top">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="category-tag tag-cultural">CULTURAL</span>
                            <span class="schedule-text">schedule 19:00 - Late</span>
                        </div>
                        <h5 class="event-card-title">International Food and Music Festival</h5>
                        <p class="event-card-desc text-muted">Celebrate global diversity with authentic cuisines, live musical performances, and cultural booths.</p>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="location-text text-muted"><span class="material-symbols-outlined fs-6 align-middle me-1">location_on</span>Central Plaza Garden</span>
                        <button class="btn btn-action-brown px-3 py-15 btn-sm">Join Us</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="event-card h-100 position-relative">
                <span class="date-badge"><strong>25</strong><br>OCT</span>
                <img src="https://images.unsplash.com/photo-1504384308090-c894fdcc538d?auto=format&fit=crop&q=80&w=600" alt="Code4Impact Hackathon" class="card-img-top">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="category-tag tag-competition">COMPETITION</span>
                            <span class="schedule-text">schedule 48-Hour Event</span>
                        </div>
                        <h5 class="event-card-title">Code4Impact: Sustainable Campus Hackathon</h5>
                        <p class="event-card-desc text-muted">Build technology solutions to solve local sustainability challenges. Prizes for top teams and projects.</p>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="location-text text-muted"><span class="material-symbols-outlined fs-6 align-middle me-1">location_on</span>CS Building Auditorium</span>
                        <span class="badge status-registered px-3 py-2">Registered</span>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="event-card h-100 position-relative">
                <span class="date-badge"><strong>30</strong><br>OCT</span>
                <img src="https://images.unsplash.com/photo-1515187029135-18ee286d815b?auto=format&fit=crop&q=80&w=600" alt="Fall Career Connect" class="card-img-top">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="category-tag tag-networking">NETWORKING</span>
                            <span class="schedule-text">schedule 16:00 - 19:00</span>
                        </div>
                        <h5 class="event-card-title">Fall Career & Industry Connect</h5>
                        <p class="event-card-desc text-muted">Meet recruiters from top firms in finance, tech, and engineering. Bring your resume and look professional.</p>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="location-text text-muted"><span class="material-symbols-outlined fs-6 align-middle me-1">location_on</span>Atrium, North Campus</span>
                        <button class="btn btn-action-brown px-3 py-15 btn-sm">Register</button>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-lg-4">
            <div class="event-card h-100 position-relative">
                <span class="date-badge"><strong>02</strong><br>NOV</span>
                <img src="https://images.unsplash.com/photo-1524995997946-a1c2e315a42f?auto=format&fit=crop&q=80&w=600" alt="Evening Book Club" class="card-img-top">
                <div class="card-body p-4 d-flex flex-column justify-content-between">
                    <div>
                        <div class="d-flex align-items-center gap-2 mb-2">
                            <span class="category-tag tag-community">COMMUNITY</span>
                            <span class="schedule-text">schedule 17:00 - 18:30</span>
                        </div>
                        <h5 class="event-card-title">Evening Book Club: Modern Philosophy</h5>
                        <p class="event-card-desc text-muted">A relaxed discussion session focusing on this month's pick: "The Architecture of Happiness".</p>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="location-text text-muted"><span class="material-symbols-outlined fs-6 align-middle me-1">location_on</span>Main Library, Reading Room</span>
                        <button class="btn btn-action-brown px-3 py-15 btn-sm">RSVP</button>
                    </div>
                </div>
            </div>
        </div>

    </div>

    <div class="text-center py-2">
        <button class="btn btn-show-more px-4 py-2">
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
</body>
</html>