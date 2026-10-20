<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusHub – Home Page</title>
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="css/bootstrap.css" />
    <link rel="stylesheet" href="css/style.css" />
    <link rel="icon" href="asset/school.png">

</head>

<body class="main-body">
    <div class="container-fluid">
        <div class="row">

            <?php include '../CampusHub/includes/header.php'; ?>

            <!-- background img -->
            <section class="ch-hero">
                <div class="ch-hero__bg"></div>
                <div class="ch-hero__gradient"></div>
                <div class="container-fluid px-4 px-md-5 pb-5">
                    <div class="ch-hero__content">
                        <div class="ch-hero__eyebrow">Empowering Student Life</div>
                        <h1 class="ch-hero__title">CampusHub – Connect,<br>Participate, Grow</h1>
                        <p class="ch-hero__sub">Manage student activities, events, registrations, announcements, and communities through one powerful platform designed for the digital campus.</p>
                        <div class="d-flex gap-3 flex-wrap">
                            <button class="explore-btn px-4 py-2 border-0">Explore Events &nbsp;<i class="bi bi-arrow-right"></i></button>
                            <button class="register-btn px-4 py-2 border-0" onclick="ChangeBtn();">Register Now</button>
                        </div>
                    </div>
                </div>
            </section>
            <!-- background img -->

            <!-- bar -->
            <div class="ch-stats-bar">
                <div class="container-fluid px-4 px-md-5">
                    <div class="row g-0 text-center">
                        <div class="col-3 ch-stat">
                            <span class="ch-stat__num">5000+</span>
                            <span class="ch-stat__label">Students</span>
                        </div>
                        <div class="col-3 ch-stat">
                            <span class="ch-stat__num">150+</span>
                            <span class="ch-stat__label">Events</span>
                        </div>
                        <div class="col-3 ch-stat">
                            <span class="ch-stat__num">75+</span>
                            <span class="ch-stat__label">Activities</span>
                        </div>
                        <div class="col-3 ch-stat">
                            <span class="ch-stat__num">1000+</span>
                            <span class="ch-stat__label">Registrations</span>
                        </div>
                    </div>
                </div>
            </div>
            <!-- bar -->

            <!-- Core Services -->
            <section class="py-5 col-12">
                <div class="container-fluid px-4 px-md-5">
                    <h2 class="section-title">University Core Services</h2>
                    <p class="section-sub">Streamlining your academic and social journey with centralized tools and resources.</p>

                    <div class="service-grid">
                        <!-- Featured: Online Event Registration -->
                        <div class="service-card">
                            <div class="service-icon"><i class="bi bi-calendar-check"></i></div>
                            <h3>Online Event Registration</h3>
                            <p>Seamlessly book your spot for seminars, workshops, and social gatherings with real-time slot availability.</p>
                            <a href="#" class="service-link" data-page="page-events">Get Started <i class="bi bi-arrow-right"></i></a>
                        </div>

                        <div class="service-card events-card">
                            <div>
                                <div class="service-icon"><i class="bi bi-calendar3"></i></div>
                                <h3>Upcoming Events</h3>
                                <p>Stay ahead with the personalized campus calendar synced with your department schedule.</p>
                                <a href="events.php" class="service-link" data-page="page-events">See More</i></a>
                            </div>
                        </div>

                        <!-- Profile Management -->
                        <div class="service-card events-card1">
                            <div class="service-icon"><i class="bi bi-person-badge"></i></div>
                            <h3>Profile Management</h3>
                            <p>Update your academic preferences, track your involvement, and manage certifications all in one place.</p>
                        </div>

                        <!-- Photo & Media -->
                        <div class="service-card" style="position:relative;overflow:hidden;">
                            <div class="d-flex gap-3">
                                <div class="flex-grow-1">
                                    <div class="service-icon"><i class="bi bi-images"></i></div>
                                    <h3>Photo &amp; Media Uploads</h3>
                                    <p>Contribute to the campus gallery and share your event experiences with the community.</p>
                                </div>
                                <div class="service-media flex-shrink-0 d-none d-sm-flex">
                                    <img src="https://images.unsplash.com/photo-1523240795612-9a054b0db644?w=200&q=70" alt="Campus photo" />
                                    <img src="https://images.unsplash.com/photo-1546519638-68e109498ffc?w=200&q=70" alt="Sports event" />
                                </div>
                            </div>
                        </div>

                        <!-- Multimedia Access -->
                        <div class="service-card events-card1">
                            <div class="service-icon"><i class="bi bi-play-circle"></i></div>
                            <h3>Multimedia Access</h3>
                            <p>Watch recorded lectures, webinars, and highlight reels from previous campus events.</p>
                        </div>

                        <!-- Online Forms -->
                        <div class="service-card events-card1">
                            <div class="service-icon"><i class="bi bi-file-earmark-text"></i></div>
                            <h3>Online Forms</h3>
                            <p>Access digital application forms for clubs, grants, and administrative requests quickly.</p>
                        </div>
                    </div>
                </div>
            </section>

            <!-- Latest Announcements -->
            <section class="ch-announcements py-5">
                <div class="container-fluid px-4 px-md-5">
                    <div class="d-flex justify-content-between align-items-center mb-1">
                        <div>
                            <h2 class="mb-1 h2-f">Latest Announcements</h2>
                            <p class="text-muted" style="font-size:0.85rem;">Crucial updates and bulletins from the Administration.</p>
                        </div>
                        <button class="btn-ch-ghost">View All Announcements</button>
                    </div>
                    <div class="mt-4 row g-3">
                        <div class="col-md-4">
                            <div class="announcement-card">
                                <div class="ann-date">Nov 24, 2024</div>
                                <h3>Winter Semester Registration Now Open</h3>
                                <p>All students are advised to complete their course selections by the end of this week to secure their preferred schedules.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="announcement-card">
                                <div class="ann-date">Nov 22, 2024</div>
                                <h3>New Digital Library Resources Available</h3>
                                <p>Access over 10,000+ new journals and e-books through the updated Student Portal starting December 1st.</p>
                            </div>
                        </div>
                        <div class="col-md-4">
                            <div class="announcement-card">
                                <div class="ann-date">Nov 20, 2024</div>
                                <h3>Campus-wide Connectivity Maintenance</h3>
                                <p>Scheduled maintenance for campus Wi-Fi will occur this Sunday from 2:00 AM to 6:00 AM. Plan accordingly.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </section>


            <!-- Featured Events -->
            <section class="py-5" style="background:#FFFFFF;">
                <div class="container-fluid px-4 px-md-5">
                    <h2 class="section-title h2-f">Featured Events</h2>
                    <p class="section-sub">Don't miss out on these high-impact campus experiences.</p>
                    <div class="row g-4">
                        <!-- Card 1 -->
                        <div class="col-md-4">
                            <div class="event-card">
                                <div class="event-card__img">
                                    <img src="https://images.unsplash.com/photo-1540575467063-178a50c2df87?w=600&q=70" alt="Innovation Summit" />
                                    <div class="event-date-badge"><span class="day">15</span><span class="mon">Dec</span></div>
                                </div>
                                <div class="event-card__body">
                                    <div class="event-loc"><i class="bi bi-geo-alt-fill"></i> Main Auditorium</div>
                                    <h3>Annual Innovation Summit 2026</h3>
                                    <div class="event-card__footer">
                                        <span class="event-price">Free Entry</span>
                                        <button class="btn-ch-primary btn-register" data-event="Annual Innovation Summit 2024">See More</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card 2 -->
                        <div class="col-md-4">
                            <div class="event-card">
                                <div class="event-card__img">
                                    <img src="https://images.unsplash.com/photo-1514525253161-7a46d19cd819?w=600&q=70" alt="Winter Festival" />
                                    <div class="event-date-badge"><span class="day">18</span><span class="mon">Dec</span></div>
                                </div>
                                <div class="event-card__body">
                                    <div class="event-loc"><i class="bi bi-geo-alt-fill"></i> North Campus Square</div>
                                    <h3>Winter Cultural Festival</h3>
                                    <div class="event-card__footer">
                                        <span class="event-price">$10 Admission</span>
                                        <button class="btn-ch-primary btn-register" data-event="Winter Cultural Festival">See More</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <!-- Card 3 -->
                        <div class="col-md-4">
                            <div class="event-card">
                                <div class="event-card__img">
                                    <img src="https://images.unsplash.com/photo-1485827404703-89b55fcc595e?w=600&q=70" alt="AI Workshop" />
                                    <div class="event-date-badge"><span class="day">22</span><span class="mon">Dec</span></div>
                                </div>
                                <div class="event-card__body">
                                    <div class="event-loc"><i class="bi bi-geo-alt-fill"></i> Engineering Block R4</div>
                                    <h3>Robotics &amp; AI Workshop</h3>
                                    <div class="event-card__footer">
                                        <span class="event-price">Limited Seats</span>
                                        <button class="btn-ch-primary btn-register" data-event="Robotics & AI Workshop">See More</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>


           <?php include '../CampusHub/includes/footer.php'; ?>

        </div>
    </div>




    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="js/bootstrap.bundle.js"></script>
    <script src="js/bootstrap.js"></script>
    <script src="js/script.js"></script>
</body>

</html>