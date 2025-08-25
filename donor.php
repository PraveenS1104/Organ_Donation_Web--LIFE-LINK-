<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="utf-8">
    <title>LIFE LINK - Hospital Website Template</title>
    <meta content="width=device-width, initial-scale=1.0" name="viewport">
    <meta content="Free HTML Templates" name="keywords">
    <meta content="Free HTML Templates" name="description">

    <!-- Favicon -->
    <link href="img/favicon.ico" rel="icon">

    <!-- Google Web Fonts -->
    <link rel="preconnect" href="https://fonts.gstatic.com">
    <link href="https://fonts.googleapis.com/css2?family=Roboto+Condensed:wght@400;700&family=Roboto:wght@400;700&display=swap" rel="stylesheet">  

    <!-- Icon Font Stylesheet -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.4.1/font/bootstrap-icons.css" rel="stylesheet">

    <!-- Libraries Stylesheet -->
    <link href="lib/owlcarousel/assets/owl.carousel.min.css" rel="stylesheet">
    <link href="lib/tempusdominus/css/tempusdominus-bootstrap-4.min.css" rel="stylesheet" />

    <!-- Customized Bootstrap Stylesheet -->
    <link href="css/bootstrap.min.css" rel="stylesheet">

    <!-- Template Stylesheet -->
    <link href="css/style.css" rel="stylesheet">
</head>

<body>
    <!-- Topbar Start -->
    <div class="container-fluid py-2 border-bottom d-none d-lg-block">
        <div class="container">
            <div class="row">
                <div class="col-md-6 text-center text-lg-start mb-2 mb-lg-0">
                    <div class="d-inline-flex align-items-center">
                        <a class="text-decoration-none text-body pe-3" href=""><i class="bi bi-telephone me-2"></i>+91 8248793021</a>
                        <span class="text-body">|</span>
                        <a class="text-decoration-none text-body px-3" href=""><i class="bi bi-envelope me-2"></i>lifelink@email.com</a>
                    </div>
                </div>
                <div class="col-md-6 text-center text-lg-end">
                    <div class="d-inline-flex align-items-center">
                        <a class="text-body px-2" href="https://facebook.com/freewebsitecode/">
                            <i class="fab fa-facebook-f"></i>
                        </a>
                        <a class="text-body px-2" href="https://freewebsitecode.com/">
                            <i class="fab fa-twitter"></i>
                        </a>
                        <a class="text-body px-2" href="https://freewebsitecode.com/">
                            <i class="fab fa-linkedin-in"></i>
                        </a>
                        <a class="text-body px-2" href="https://freewebsitecode.com/">
                            <i class="fab fa-instagram"></i>
                        </a>
                        <a class="text-body ps-2" href="https://youtube.com/freewebsitecode/">
                            <i class="fab fa-youtube"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- Topbar End -->


    <!-- Navbar Start -->
    <div class="container-fluid sticky-top bg-white shadow-sm mb-5">
        <div class="container">
            <nav class="navbar navbar-expand-lg bg-white navbar-light py-3 py-lg-0">
                <a href="index.php" class="navbar-brand">
                    <h1 class="m-0 text-uppercase text-primary"><i class="fa fa-clinic-medical me-2"></i>LIFE LINK</h1>
                </a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarCollapse">
                    <div class="navbar-nav ms-auto py-0">
                        <a href="index.php" class="nav-item nav-link">Home</a>
                        <a href="about.php" class="nav-item nav-link">About</a>
                        <a href="service.php" class="nav-item nav-link active">Service</a>
                        <a href="contact.php" class="nav-item nav-link">Contact</a>
                    </div>
                </div>
            </nav>
        </div>
    </div>
    <!-- Navbar End -->
    

   

   <!-- Donor Information Form Start -->
   <div class="container-fluid bg-primary my-5 py-5">
    <div class="container py-5">
        <h1 class="text-white mb-4 text-center">Donor Information Form</h1>
        <form action="submit_donor.php" method="POST" enctype="multipart/form-data">
            <!-- Personal Information -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <h5 class="text-white">Personal Information</h5>
                </div>
                <div class="col-12 col-md-6">
                    <input type="text" name="full_name" class="form-control bg-light border-0" placeholder="Full Name" required style="height: 55px;">
                </div>
                <div class="col-12 col-md-3">
                    <input type="date"name="date_of_birth" class="form-control bg-light border-0" placeholder="Date of Birth" required style="height: 55px;">
                </div>
                <div class="col-12 col-md-3">
                    <select name="gender" class="form-select bg-light border-0" required style="height: 55px;">
                        <option selected>Gender</option>
                        <option value="1">Male</option>
                        <option value="2">Female</option>
                        <option value="3">Other</option>
                    </select>
                </div>
                <div class="col-12">
                    <input type="text"  name="emergency_contact" class="form-control bg-light border-0" placeholder="Next of Kin or Emergency Contact Information" required style="height: 55px;">
                </div>
            </div>

            <!-- Medical History -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <h5 class="text-white">Medical History</h5>
                </div>
                <div class="col-12 col-md-4">
                    <input type="text" name="blood_type"class="form-control bg-light border-0" placeholder="Blood Type" required style="height: 55px;">
                </div>
                <div class="col-12 col-md-4">
                    <input type="text"  name="past_medical_conditions" class="form-control bg-light border-0" placeholder="Past Medical Conditions" required style="height: 55px;">
                </div>
                <div class="col-12 col-md-4">
                    <input type="text"  name="infectious_disease_history"class="form-control bg-light border-0" placeholder="Infectious Disease History" required style="height: 55px;">
                </div>
                <div class="col-12 col-md-6">
                    <input type="text"  name="medications_taken"class="form-control bg-light border-0" placeholder="Medications Taken Before Death" required style="height: 55px;">
                </div>
                <div class="col-12 col-md-6">
                    <input type="text" name="allergies"  class="form-control bg-light border-0" placeholder="Allergies (if applicable)" style="height: 55px;">
                </div>
            </div>

            <!-- Cause and Time of Death -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <h5 class="text-white">Cause and Time of Death</h5>
                </div>
                <div class="col-12 col-md-6">
                    <input type="text" name="cause_of_death"  class="form-control bg-light border-0" placeholder="Official Cause of Death" required style="height: 55px;">
                </div>
                <div class="col-12 col-md-6">
                    <input type="datetime-local" name="time_of_death" class="form-control bg-light border-0" placeholder="Time of Death" required style="height: 55px;">
                </div>
                <div class="col-12">
                    <textarea name="circumstances"class="form-control bg-light border-0" rows="3" placeholder="Circumstances Surrounding the Death" required></textarea>
                </div>
            </div>

            <!-- Brain Death Declaration -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <h5 class="text-white">Brain Death Declaration</h5>
                </div>
                <div class="col-12">
                    <textarea name="brain_death_confirmation" class="form-control bg-light border-0" rows="3" placeholder="Confirmation of Brain Death" required></textarea>
                </div>
                <div class="col-12">
                    <textarea name="brain_death_documentation" class="form-control bg-light border-0" rows="3" placeholder="Documentation of Brain Death" required></textarea>
                </div>
            </div>

            <!-- Legal and Consent Documentation -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <h5 class="text-white">Legal and Consent Documentation</h5>
                </div>
                <div class="col-12 col-md-4">
                    <select name="donor_registration_status" class="form-select bg-light border-0" required style="height: 55px;">
                        <option selected>Donor Registration Status</option>
                        <option value="1">Registered</option>
                        <option value="2">Not Registered</option>
                    </select>
                </div>
                <div class="col-12 col-md-4">
                    <input type="text" name="consent_next_of_kin"class="form-control bg-light border-0" placeholder="Consent from Next of Kin" required style="height: 55px;">
                </div>
                <div class="col-12 col-md-4">
                    <input type="text"name="advance_directives" class="form-control bg-light border-0" placeholder="Advance Directives or Living Will" required style="height: 55px;">
                </div>
            </div>

            <!-- Physiological and Organ Viability Information -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <h5 class="text-white">Physiological and Organ Viability Information</h5>
                </div>
                <div class="col-12 col-md-4">
                    <input type="text" name="organ_function_tests"class="form-control bg-light border-0" placeholder="Organ Function Tests" required style="height: 55px;">
                </div>
                <div class="col-12 col-md-4">
                    <input type="text" name="imaging_reports"class="form-control bg-light border-0" placeholder="Imaging Reports" required style="height: 55px;">
                </div>
                <div class="col-12 col-md-4">
                    <input type="text"name="confirmation_no_infections" class="form-control bg-light border-0" placeholder="Confirmation of No Active Infections or Metastatic Cancer" required style="height: 55px;">
                </div>
            </div>

            <!-- Hospital and Healthcare Facility Information -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <h5 class="text-white">Hospital and Healthcare Facility Information</h5>
                </div>
                <div class="col-12 col-md-6">
                    <input type="text" name="hospital_name" class="form-control bg-light border-0" placeholder="Hospital Where Death Occurred" required style="height: 55px;">
                </div>
                <div class="col-12 col-md-6">
                    <input type="text" name="physician_contact"class="form-control bg-light border-0" placeholder="Contact Information for Treating Physicians" required style="height: 55px;">
                </div>
                <div class="col-12">
                    <textarea name="life_support_details"class="form-control bg-light border-0" rows="3" placeholder="Details of Any Life Support Provided" required></textarea>
                </div>
            </div>

            <!-- Post-Mortem Care -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <h5 class="text-white">Post-Mortem Care</h5>
                </div>
                <div class="col-12 col-md-6">
                    <input type="text" name="body_condition"class="form-control bg-light border-0" placeholder="Condition of the Body" required style="height: 55px;">
                </div>
                <div class="col-12 col-md-6">
                    <input type="datetime-local"name="organ_retrieval_time" class="form-control bg-light border-0" placeholder="Time and Method of Organ Retrieval" required style="height: 55px;">
                </div>
            </div>

            <!-- Submit Button -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <button type="submit" class="btn btn-primary">Submit</button>
                </div>
            </div>
        </form>
    </div>
</div>
<!-- Donor Information Form End -->

<!-- Footer Start -->
<div class="container-fluid bg-dark text-light mt-5 py-5">
    <div class="container py-5">
        <div class="row g-5">
            <div class="col-lg-3 col-md-6">
                <h4 class="d-inline-block text-primary text-uppercase border-bottom border-5 border-secondary mb-4">Get In Touch</h4>
                <p class="mb-2"><i class="fa fa-map-marker-alt text-primary me-3"></i>ADAYAR, Chennai, INDIA</p>
                <p class="mb-2"><i class="fa fa-envelope text-primary me-3"></i>lifelink@gmail.com</p>
                <p class="mb-0"><i class="fa fa-phone-alt text-primary me-3"></i>+91 8248793021</p>
            </div>
            <div class="col-lg-3 col-md-6">
                <h4 class="d-inline-block text-primary text-uppercase border-bottom border-5 border-secondary mb-4">Quick Links</h4>
                <div class="d-flex flex-column justify-content-start">
                    <a class="text-light mb-2" href="#"><i class="fa fa-angle-right me-2"></i>Home</a>
                    <a class="text-light mb-2" href="#"><i class="fa fa-angle-right me-2"></i>About Us</a>
                    <a class="text-light mb-2" href="#"><i class="fa fa-angle-right me-2"></i>Our Services</a>
                    <a class="text-light mb-2" href="#"><i class="fa fa-angle-right me-2"></i>Meet The Team</a>
                    <a class="text-light mb-2" href="#"><i class="fa fa-angle-right me-2"></i>Latest Blog</a>
                    <a class="text-light" href="#"><i class="fa fa-angle-right me-2"></i>Contact Us</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <h4 class="d-inline-block text-primary text-uppercase border-bottom border-5 border-secondary mb-4">Popular Links</h4>
                <div class="d-flex flex-column justify-content-start">
                    <a class="text-light mb-2" href="#"><i class="fa fa-angle-right me-2"></i>Home</a>
                    <a class="text-light mb-2" href="#"><i class="fa fa-angle-right me-2"></i>About Us</a>
                    <a class="text-light mb-2" href="#"><i class="fa fa-angle-right me-2"></i>Our Services</a>
                    <a class="text-light mb-2" href="#"><i class="fa fa-angle-right me-2"></i>Meet The Team</a>
                    <a class="text-light mb-2" href="#"><i class="fa fa-angle-right me-2"></i>Latest Blog</a>
                    <a class="text-light" href="#"><i class="fa fa-angle-right me-2"></i>Contact Us</a>
                </div>
            </div>
            <div class="col-lg-3 col-md-6">
                <h4 class="d-inline-block text-primary text-uppercase border-bottom border-5 border-secondary mb-4">Newsletter</h4>
                <form action="">
                    <div class="input-group">
                        <input type="text" class="form-control p-3 border-0" placeholder="Your Email Address">
                        <button class="btn btn-primary">Sign Up</button>
                    </div>
                </form>
                <h6 class="text-primary text-uppercase mt-4 mb-3">Follow Us</h6>
                <div class="d-flex">
                    <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-2" href="https://freewebsitecode.com/"><i class="fab fa-twitter"></i></a>
                    <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-2" href="https://facebook.com/freewebsitecode/"><i class="fab fa-facebook-f"></i></a>
                    <a class="btn btn-lg btn-primary btn-lg-square rounded-circle me-2" href="https://freewebsitecode.com/"><i class="fab fa-linkedin-in"></i></a>
                    <a class="btn btn-lg btn-primary btn-lg-square rounded-circle" href="https://youtube.com/freewebsitecode/"><i class="fab fa-youtube"></i></a>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="container-fluid bg-dark text-light border-top border-secondary py-4">
    <div class="container">
        <div class="row g-5">
            <div class="col-md-6 text-center text-md-start">
                <p class="mb-md-0">&copy; <a class="text-primary" href="#">LIFE LINK</a>. All Rights Reserved.</p>
            </div>
            
        </div>
    </div>
</div>
<!-- Footer End -->


<!-- Back to Top -->
<a href="#" class="btn btn-lg btn-primary btn-lg-square back-to-top"><i class="bi bi-arrow-up"></i></a>


<!-- JavaScript Libraries -->
<script src="https://code.jquery.com/jquery-3.4.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="lib/easing/easing.min.js"></script>
<script src="lib/waypoints/waypoints.min.js"></script>
<script src="lib/owlcarousel/owl.carousel.min.js"></script>
<script src="lib/tempusdominus/js/moment.min.js"></script>
<script src="lib/tempusdominus/js/moment-timezone.min.js"></script>
<script src="lib/tempusdominus/js/tempusdominus-bootstrap-4.min.js"></script>

<!-- Template Javascript -->
<script src="js/main.js"></script>
</body>

</html>