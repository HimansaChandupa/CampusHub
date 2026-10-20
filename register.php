<?php

include "../CampusHub/includes/connection.php";

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CampusHub – Register</title>
    <!-- Bootstrap Icons -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="css/bootstrap.css" />
    <link rel="stylesheet" href="css/style.css" />
    <link rel="icon" href="asset/school.png">
</head>

<body class="main-body-r">
    <div class="container-fluid col-12 overflow-x-hidden">
        <div class="row">
            <?php include '../CampusHub/includes/header.php'; ?>

            <div class="container my-lg-4">
                <div class="row g-5 align-items-start">

                    <!-- Left Side: Content & Image -->
                    <div class="col-lg-6">
                        <!-- Top Badge -->
                        <div class="badge-accent d-inline-flex align-items-center gap-2 px-3 py-1 mb-4">
                            <i class="bi bi-mortarboard-fill"></i>
                            <span>Academic Excellence & Community</span>
                        </div>

                        <!-- Main Heading -->
                        <h1 class="display-5 main-heading mb-4">
                            Join the heart of your campus ecosystem.
                        </h1>

                        <!-- Paragraph -->
                        <p class="description-text mb-4">
                            Register today to access exclusive events, join prestigious clubs, and connect with your academic community in a unified, modern platform.
                        </p>

                        <!-- Stats Blocks -->
                        <div class="row g-3 mb-4">
                            <div class="col-sm-6">
                                <div class="stat-card p-3">
                                    <h3 class="stat-number">50+</h3>
                                    <p class="stat-label mb-0">Active Members</p>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="stat-card p-3">
                                    <h3 class="stat-number">200+</h3>
                                    <p class="stat-label mb-0">Events</p>
                                </div>
                            </div>
                        </div>

                        <!-- Showcase Image -->
                        <div class="showcase-image-wrapper">
                            <!-- Using a high-quality placeholder matching the modern university interior look -->
                            <img src="https://images.unsplash.com/photo-1541339907198-e08756dedf3f?auto=format&fit=crop&q=80&w=800" alt="Campus Interior" class="img-fluid showcase-image">
                        </div>
                    </div>

                    <!-- Right Side: Registration Form Card -->
                    <div class="col-lg-6">
                        <div class="registration-card p-4 p-md-5" id="signUp">
                            <h2 class="form-title mb-2">Student Registration</h2>
                            <p class="form-subtitle mb-4">Complete your profile to unlock all student services.</p>

                            <div class="col-12 d-none" id="msgdiv">
                                <div class="alert alert-danger" role="alert" id="msg">

                                </div>

                            </div>
                            <form>
                                <!-- Row 1: Name and ID -->
                                <div class="row g-3 mb-3 ">
                                    <div class="col-md-6">
                                        <input type="text" class="form-control custom-input" placeholder="Full Name" id="fullName" required>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="text" class="form-control custom-input" placeholder="Student ID" id="studentId" required>
                                    </div>
                                </div>

                                <!-- Row 2: Select Institution -->
                                <div class="mb-3">
                                    <select class="form-select custom-input text-muted" id="institute">
                                        <option selected hidden>Select Institution</option>
                                        <option>Main Campus University</option>
                                        <option>Engineering School</option>
                                        <option>School of Arts & Design</option>
                                    </select>
                                </div>

                                <!-- Row 3: Email and Phone -->
                                <div class="row g-3 mb-3">
                                    <div class="col-md-6">
                                        <input type="email" class="form-control custom-input" placeholder="Email Address" id="email" required>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="tel" class="form-control custom-input" placeholder="Phone Number" id="mobile">
                                    </div>
                                </div>

                                <!-- Row 4: Selections Containers -->
                                <div class="row g-3 mb-3 mt-2">
                                    <!-- Club Selection Panel -->

                                    <!-- <div class="col-md-6">
                                        <label class="selection-box-label mb-1">Club Selection</label>
                                        <div class="selection-container-box p-3 d-flex flex-wrap gap-2 align-content-start">
                                            <span class="badge-pill-item">Debate Society</span>
                                            <span class="badge-pill-item">Tech Innovators</span>
                                            <span class="badge-pill-item">Creative Arts</span>
                                            <span class="badge-pill-item">Varsity Sports</span>
                                        </div>
                                    </div> -->
                                    <!-- Event Selection Panel -->
                                    <!-- <div class="col-md-6">
                                        <label class="selection-box-label mb-1">Event Selection</label>
                                        <div class="selection-container-box p-3 d-flex flex-column gap-2">
                                            <div class="form-check custom-radio-item">
                                                <input class="form-check-input" type="radio" name="eventSelect" id="event1">
                                                <label class="form-check-label" for="event1">Orientation Week 2024</label>
                                            </div>
                                            <div class="form-check custom-radio-item">
                                                <input class="form-check-input" type="radio" name="eventSelect" id="event2">
                                                <label class="form-check-label" for="event2">Annual Science Fair</label>
                                            </div>
                                            <div class="form-check custom-radio-item">
                                                <input class="form-check-input" type="radio" name="eventSelect" id="event3">
                                                <label class="form-check-label" for="event3">Career Networking Gala</label>
                                            </div>
                                        </div>
                                    </div> -->

                                    <div class="col-md mt-3">
                                        <label class="selection-box-label">Date of Birth</label>
                                        <input type="date" class="form-control custom-input" id="dateOfBirth" placeholder="DD/MM/YYYY">
                                    </div>
                                    <div class="col-md-6">
                                        <label class="selection-box-label">Gender</label>
                                        <select class=" form-select form-control p-3 d-flex flex-column gap-2 custom-input" id="gender">
                                            <?php
                                            $result = Database::search("SELECT * FROM `gender`");
                                            $num = $result->num_rows;

                                            for ($x = 0; $x < $num; $x++) {
                                                $data = $result->fetch_assoc();
                                            ?>
                                                <option value="<?php echo $data["gender_id"]; ?>">
                                                    <?php echo $data["gender_name"]; ?>
                                                </option>
                                            <?php
                                            }
                                            ?>
                                        </select>
                                    </div>
                                </div>

                                <!-- Row 5: Passwords -->
                                <div class="row g-3 mb-4">
                                    <div class="col-md-6">
                                        <input type="password" class="form-control custom-input" placeholder="Password" id="password" required>
                                    </div>
                                    <div class="col-md-6">
                                        <input type="password" class="form-control custom-input" placeholder="Confirm Password" id="cpassword" required>
                                    </div>
                                </div>

                                <!-- Submit Button -->
                                <button type="button" class="btn btn-submit-brown w-100 py-3 mb-3" onclick="register();">Create Account</button>
                                <button type="submit" class="btn btn-submit-brown02 w-100 py-3 mb-3 " onclick="changeView();">Sign in</button>

                                <!-- Footer Terms -->
                                <p class="terms-text text-center mb-0">
                                    By registering, you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.
                                </p>
                            </form>
                        </div>



                        <!-- signin -->
                        <div class="col-12 mt-6 d-none" id="login">
                            <div class="registration-card p-4 p-md-5">
                                <h2 class="form-title mb-2">Student Sign in</h2>
                                <p class="form-subtitle mb-4">Complete your profile to unlock all student services.</p>

                                <div class="col-12 d-none" id="msgdiv1">
                                    <div class="alert alert-danger" role="alert" id="msg1">

                                    </div>

                                </div>
                                
                                <form>
                                    <?php
                                $email = "";
                                $password = "";

                                if(isset($_COOKIE["email"])){
                                    $email = $_COOKIE["email"];
                                }
                                if(isset($_COOKIE["password"])){
                                    $password = $_COOKIE["password"];
                                }

                                ?>
                                    <!-- Row 1: Name and ID -->
                                    <div class="row g-3 mb-3">
                                        <div class="col-12">
                                            <label class="selection-box-label mb-3"> Email </label>
                                            <input type="text" value="<?php echo $email; ?>" class="form-control custom-input mb-2" placeholder="Email Address" id="email2" required>
                                        </div>
                                        <div class="col=12">
                                            <label class="selection-box-label mb-3"> Password </label>
                                            <input type="password" value="<?php echo $password; ?>" class="form-control custom-input mb-2" placeholder="**********" id="password2" required>
                                        </div>
                                    </div>

                                    <div class="col-6">
                                        <div class="form-check">
                                            <input type="checkbox" class="form-check-input" id="rememberMe">
                                            <label class="form-check-label">Remember Me</label>
                                        </div>

                                    </div>
                                    <!-- <div class="col-6 text-end">
                                        <a href="####" class="link-primary">Forget Password</a>
                                    </div> -->


                                    <!-- Submit Button -->
                                    <div>
                                        <button type="button" class="btn btn-submit-brown w-100 py-3 mb-3 mt-3" onclick="signin();">Sign in</button>
                                    </div>

                                    <div class="container-fluid">
                                        <button type="button" class="btn btn-submit-brown col-7 py-2 mb-3 mt-2" onclick="changeView();"> Register </button>
                                        <button type="button" class="btn btn-submit-brown01 col-4 py-2 mb-3 mt-2">Admin Login</button>
                                    </div>


                                    <!-- Footer Terms -->
                                    <p class="terms-text text-center mb-0">
                                        By registering, you agree to our <a href="#">Terms of Service</a> and <a href="#">Privacy Policy</a>.
                                    </p>
                                </form>
                            </div>
                        </div>
                        <!-- signin -->
                    </div>
                </div>
            </div>




            <?php include '../CampusHub/includes/footer.php'; ?>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
    <script src="js/bootstrap.bundle.js"></script>
    <script src="js/bootstrap.js"></script>
    <script src="js/script.js"></script>
</body>

</html>