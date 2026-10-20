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

</head>

<body class="mainbodya">
    <?php include '../CampusHub/includes/header.php'; ?>
    <div class="dash-page active" style="min-height:calc(100vh - 60px);">

        <!-- Sidebar -->
        <!-- <aside class="sidebar" data-group="student">
      <div style="padding:0.75rem 1.1rem 0.5rem;">
        <div style="font-size:0.7rem;color:var(--ch-text-light);">Admin Portal</div>
        <div style="font-size:0.78rem;font-weight:600;color:var(--ch-text-muted);">Academic Year 2026</div>
      </div>
      <div class="sidebar-link active" data-target="dashboard"><i class="bi bi-grid-1x2-fill"></i> Dashboard</div>
      <div class="sidebar-link" data-target="profile"><i class="bi bi-person"></i> Admin Profile</div>
      <div class="sidebar-link" data-target="registrations"><i class="bi bi-person-check"></i> My Registrations</div>
      <div class="sidebar-link" data-target="events"><i class="bi bi-calendar3"></i> Add New Events</div>
      <div class="sidebar-link" data-target="schedule"><i class="bi bi-calendar-week"></i> Activity Schedule</div>
      <div class="sidebar-link" data-target="photos"><i class="bi bi-upload"></i> Upload Photos</div>
      <div class="sidebar-link d-none" data-target="media"><i class="bi bi-collection-play"></i> Multimedia Library</div>
      <div class="sidebar-bottom">
        <div class="sidebar-link" data-target="settings"><i class="bi bi-gear"></i> Settings</div>
        <div class="sidebar-link" data-target="logout"><i class="bi bi-box-arrow-right"></i> Logout</div>
      </div>
    </aside> -->

        <!-- Main content -->
        <main class="dash-main">
            <!-- Header -->
            <div class="dash-header">
                <div>
                    <h2>Welcome back</h2>

                </div>
                <button class="btn-ch-primary" id="quick-action-btn"><i class="bi bi-plus-lg"></i> Report</button>
            </div>

            <!-- Stat tiles -->
            <div class="row g-3 mb-4">
                <div class="col-6 col-md-3">
                    <div class="stat-tile">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="stat-tile__label">Registered Events</span>
                            <i class="bi bi-calendar-check stat-tile__icon"></i>
                        </div>
                        <span class="stat-tile__val">12</span>
                        <span class="stat-tile__badge">+2 this week</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-tile">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="stat-tile__label">Upcoming Activities</span>
                            <i class="bi bi-clock stat-tile__icon"></i>
                        </div>
                        <span class="stat-tile__val">4</span>
                        <span class="stat-tile__sub">Today</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-tile">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="stat-tile__label">Announcement</span>
                            <i class="bi bi-bell-fill stat-tile__icon"></i>
                        </div>
                        <span class="stat-tile__val">7</span>
                        <span class="stat-tile__badge">New</span>
                    </div>
                </div>
                <div class="col-6 col-md-3">
                    <div class="stat-tile">
                        <div class="d-flex justify-content-between align-items-start">
                            <span class="stat-tile__label">Total Students</span>
                            <i class="bi bi-images stat-tile__icon"></i>
                        </div>
                        <span class="stat-tile__val">142</span>
                    </div>
                </div>
            </div>

            <!-- Main grid -->
            <div class="row g-3">
                <!-- Profile card -->
                 
                <div class="col-lg-7">
                    
                    <div class="profile-card">
                        <button class="profile-card__edit py-2" title="Edit" type="submit" onclick="addEvents();"><i class="bi bi-pencil"></i> Save </button>
                        <!-- <button class="save-btn" id="save-profile">Save Changes</button> -->
                        <div class="d-flex align-items-center gap-3">
                            <!-- <img src="https://randomuser.me/api/portraits/men/32.jpg" alt="Alex Thompson" class="profile-avatar" /> -->
                            <div>
                                <div class="profile-card__name"> Add New Events </div>
                                <div class="profile-card__role d-none">B.Sc Computer Science | Senior Year</div>

                                <!-- msg -->
                                <div class="profile-action-btns mt-2">
                                    <div class="col-12 d-none" id="msgdiv">
                                        <div class="alert alert-danger" role="alert" id="msg">

                                        </div>
                                    </div>
                                </div>
                                <!-- msg -->

                            </div>
                        </div>

                        <div class="container col-12">
                            <div class="row">
                                <div class="profile-field">
                                    <label class="form-label">Event Title </label>
                                    <input type="text" id="eventTitle" />
                                    <div class="col-6">
                                        <label class="form-label mt-3">Upload Your Image Here</label>
                                        <input type="file" id="img" class="mb-2" />
                                    </div>

                                </div>
                                <div class="profile-field">
                                    <label>Schedule date</label>
                                    <input type="date" id="eventDate" />
                                </div>
                                <div class="profile-field col-12">
                                    <label>Description</label>
                                    <input type="text" class="py-5" id="eventDescription" />
                                </div>
                            </div>
                        </div>

                    </div>
                   

                    <!-- Bottom widgets row -->
                    <div class="row g-3 mt-1">
                        <!-- Registration Status -->
                        <div class="col-md-6">
                            <div class="dash-widget">
                                <h4>Registration Status <span class="widget-icon"><i class="bi bi-gear"></i></span></h4>
                                <div class="reg-item">
                                    <div class="reg-icon active"><i class="bi bi-mortarboard"></i></div>
                                    <div>
                                        <div class="reg-label">Fall Semester '24</div>
                                        <div class="reg-status">Registered</div>
                                    </div>
                                    <span class="reg-check ok"><i class="bi bi-check-circle-fill"></i></span>
                                </div>
                                <div class="reg-item">
                                    <div class="reg-icon pending"><i class="bi bi-patch-exclamation"></i></div>
                                    <div>
                                        <div class="reg-label">Ethics in Tech Club</div>
                                        <div class="reg-status">Pending Approval</div>
                                    </div>
                                    <span class="reg-check pend"><i class="bi bi-dash-circle-fill"></i></span>
                                </div>
                            </div>
                        </div>
                        <!-- Multimedia Library -->
                        <div class="col-md-6">
                            <div class="dash-widget">
                                <h4>Multimedia Library</h4>
                                <div class="media-thumbs">
                                    <img src="https://images.unsplash.com/photo-1486325212027-8081e485255e?w=200&q=70" alt="Media 1" />
                                    <img src="https://images.unsplash.com/photo-1537432376769-00f5c2f4c8d2?w=200&q=70" alt="Media 2" />
                                </div>
                                <a href="#" class="view-all-link">View All 142 Assets</a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Right column -->
                <div class="col-lg-5 d-flex flex-column gap-3">
                    <!-- Recent Activity -->
                    <div class="dash-widget">
                        <h4>Recent Activity</h4>
                        <div class="recent-activity-list">
                            <div class="ra-item">
                                <div class="ra-icon"><i class="bi bi-upload"></i></div>
                                <div>
                                    <div class="ra-text">New Photo Uploaded</div>
                                    <div class="ra-time">2 hours ago • Multimedia Library</div>
                                </div>
                            </div>
                            <div class="ra-item">
                                <div class="ra-icon"><i class="bi bi-check2-square"></i></div>
                                <div>
                                    <div class="ra-text">Registration Confirmed</div>
                                    <div class="ra-time">Yesterday • Fall Semester '24</div>
                                </div>
                            </div>
                            <div class="ra-item">
                                <div class="ra-icon"><i class="bi bi-chat-text"></i></div>
                                <div>
                                    <div class="ra-text">New Message</div>
                                    <div class="ra-time">2 days ago • From Dean's Office</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Upcoming Schedule -->
                    <div class="dash-widget" style="flex:1;">
                        <h4>Upcoming Schedule</h4>
                        <div class="schedule-card">
                            <span class="sched-tag today">TODAY</span>
                            <span class="sched-time">2:00 PM</span>
                            <div class="sched-title">Advanced Algorithms Seminar</div>
                            <div class="sched-loc"><i class="bi bi-geo-alt"></i> Building 4, Room 202</div>
                        </div>
                        <div class="schedule-card">
                            <span class="sched-tag tomorrow">TOMORROW</span>
                            <span class="sched-time">10:00 AM</span>
                            <div class="sched-title">Career Fair: Tech Partners</div>
                            <div class="sched-loc"><i class="bi bi-geo-alt"></i> Main Plaza Ballroom</div>
                        </div>
                        <button class="btn-ch-ghost w-100 mt-2">View Full Calendar</button>
                    </div>
                </div>
            </div><!-- /row -->
        </main>


    </div>

    <?php include '../CampusHub/includes/footer.php'; ?>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="js/bootstrap.bundle.js"></script>
    <script src="js/bootstrap.js"></script>
    <script src="js/script.js"></script>
</body>

</html>