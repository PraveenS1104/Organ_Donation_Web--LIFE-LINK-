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
                        <a class="text-decoration-none text-body px-3" href=""><i class="bi bi-envelope me-2"></i>lifelink@gmail.com</a>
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

<!-- Recipient Information Form Start -->
<!-- Recipient Information Form Start -->
<div class="container-fluid bg-primary my-5 py-5">
    <div class="container py-5">
        <h1 class="text-white mb-4 text-center">Recipient Information Form</h1>
        <form action="submit_form.php" method="POST" enctype="multipart/form-data"> 
            <!-- Personal Information -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <h5 class="text-white">Personal Information</h5>
                </div>
                <div class="col-12 col-md-6">
                    <input type="text" name="full_name" class="form-control bg-light border-0" placeholder="Full Name" required style="height: 55px;">
                </div>
                <div class="col-12 col-md-3">
                    <input type="date" name="date_of_birth" class="form-control bg-light border-0" required style="height: 55px;">
                </div>
                <div class="col-12 col-md-3">
                    <select name="gender" class="form-select bg-light border-0" required style="height: 55px;">   
                        <option selected disabled>Gender</option>
                        <option value="1">Male</option>
                        <option value="2">Female</option>
                        <option value="3">Other</option>
                    </select>
                </div>
                <div class="col-12">
                    <input type="text" name="contact_information" class="form-control bg-light border-0" placeholder="Contact Information" required style="height: 55px;">
                </div>
                <div class="col-12">
                    <input type="text" name="next_of_kin" class="form-control bg-light border-0" placeholder="Next of Kin or Emergency Contact" required style="height: 55px;">
                </div>
            </div>

            <!-- Medical History -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <h5 class="text-white">Medical History</h5>
                </div>
                <div class="col-12 col-md-4">
                    <input type="text" name="blood_type" class="form-control bg-light border-0" placeholder="Blood Type" required style="height: 55px;">
                </div>
                <div class="col-12 col-md-4">
                    <input type="text" name="medical_conditions" class="form-control bg-light border-0" placeholder="Current and Past Medical Conditions" required style="height: 55px;">
                </div>
                <div class="col-12 col-md-4">
                    <input type="text" name="previous_surgeries" class="form-control bg-light border-0" placeholder="Previous Surgeries" required style="height: 55px;">
                </div>
                <div class="col-12 col-md-6">
                    <input type="text" name="current_medications" class="form-control bg-light border-0" placeholder="Current Medications" required style="height: 55px;">
                </div>
                <div class="col-12 col-md-6">
                    <input type="text" name="allergies" class="form-control bg-light border-0" placeholder="Allergies" style="height: 55px;">
                </div>
                <div class="col-12 col-md-6">
                    <input type="text" name="infectious_diseases" class="form-control bg-light border-0" placeholder="Infectious Diseases" style="height: 55px;">
                </div>
                <div class="col-12 col-md-6">
                    <input type="text" name="history_of_cancer" class="form-control bg-light border-0" placeholder="History of Cancer" style="height: 55px;">
                </div>
            </div>
               <!-- Physiological Information -->
               <div class="row g-3 mb-4">
                <div class="col-12">
                    <h5 class="text-white">Physiological Information</h5>
                </div>
                <div class="col-12 col-md-4">
                    <input type="text" name="height" class="form-control bg-light border-0" placeholder="Height (cm)" required style="height: 55px;">
                </div>
                <div class="col-12 col-md-4">
                    <input type="text" name="weight" class="form-control bg-light border-0" placeholder="Weight (kg)" required style="height: 55px;">
                </div>
                <div class="col-12 col-md-4">
                    <input type="text" name="bmi" class="form-control bg-light border-0" placeholder="BMI" style="height: 55px;">
                </div>
                <div class="col-12 col-md-6">
                    <input type="text" name="organ_functionality" class="form-control bg-light border-0" placeholder="Organ Functionality" style="height: 55px;">
                </div>
                <div class="col-12 col-md-6">
                    <input type="text" name="blood_pressure" class="form-control bg-light border-0" placeholder="Blood Pressure" style="height: 55px;">
                </div>
                <div class="col-12 col-md-6">
                    <input type="text" name="heart_rate" class="form-control bg-light border-0" placeholder="Heart Rate" style="height: 55px;">
                </div>
                <div class="col-12 col-md-6">
                    <input type="text" name="diagnostic_reports" class="form-control bg-light border-0" placeholder="Diagnostic Reports" style="height: 55px;">
                </div>
            </div>

            <!-- Lifestyle Information -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <h5 class="text-white">Lifestyle Information</h5>
                </div>
                <div class="col-12 col-md-6">
                    <input type="text" name="smoking_status" class="form-control bg-light border-0" placeholder="Smoking Status" style="height: 55px;">
                </div>
                <div class="col-12 col-md-6">
                    <input type="text" name="alcohol_consumption" class="form-control bg-light border-0" placeholder="Alcohol Consumption" style="height: 55px;">
                </div>
                <div class="col-12 col-md-6">
                    <input type="text" name="dietary_habits" class="form-control bg-light border-0" placeholder="Dietary Habits" style="height: 55px;">
                </div>
                <div class="col-12">
                    <input type="text" name="exercise_frequency" class="form-control bg-light border-0" placeholder="Exercise Frequency" style="height: 55px;">
                </div>
            </div>

            <!-- Compatibility Testing Section -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <h5 class="text-white">Compatibility Testing</h5>
                </div>
                <div class="col-12 col-md-4">
                    <input type="text" name="hla_typing" class="form-control bg-light border-0" placeholder="HLA Typing" required style="height: 55px;">
                </div>
                <div class="col-12 col-md-4">
                    <input type="text" name="crossmatching_tests" class="form-control bg-light border-0" placeholder="Crossmatching Tests" required style="height: 55px;">
                </div>
                <div class="col-12 col-md-4">
                    <input type="text" name="pra_level" class="form-control bg-light border-0" placeholder="Panel Reactive Antibody (PRA) Level" required style="height: 55px;">
                </div>
            </div>
                
            <!-- Psychosocial Evaluation Section -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <h5 class="text-white">Psychosocial Evaluation</h5>
                </div>
                <div class="col-12">
                    <textarea name="mental_health_assessment" class="form-control bg-light border-0" rows="3" placeholder="Mental Health Assessment" required></textarea>
                </div>
                <div class="col-12">
                    <textarea name="social_support_system" class="form-control bg-light border-0" rows="3" placeholder="Social Support System" required></textarea>
                </div>
                <div class="col-12">
                    <textarea name="financial_stability" class="form-control bg-light border-0" rows="3" placeholder="Financial Stability" required></textarea>
                </div>
            </div>
                
            <!-- Legal Documentation Section -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <h5 class="text-white">Legal Documentation</h5>
                </div>
                <div class="col-12">
                    <textarea name="consent_transplant_surgery" class="form-control bg-light border-0" rows="3" placeholder="Consent for Transplant Surgery" required></textarea>
                </div>
                <div class="col-12">
                    <textarea name="advance_directives" class="form-control bg-light border-0" rows="3" placeholder="Advance Directives or Living Will" required></textarea>
                </div>
                <div class="col-12">
                    <input type="text" name="insurance_information" class="form-control bg-light border-0" placeholder="Insurance Information" required style="height: 55px;">
                </div>
            </div>
                
            <!-- Post-Transplant Care Preparedness Section -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <h5 class="text-white">Post-Transplant Care Preparedness</h5>
                </div>
                <div class="col-12">
                    <textarea name="follow_up_care_plan" class="form-control bg-light border-0" rows="3" placeholder="Plan for Follow-Up Care" required></textarea>
                </div>
                <div class="col-12">
                    <textarea name="medication_adherence" class="form-control bg-light border-0" rows="3" placeholder="Adherence to Medication Regimen" required></textarea>
                </div>
                <div class="col-12">
                    <textarea name="understanding_risks" class="form-control bg-light border-0" rows="3" placeholder="Understanding of Risks and Complications" required></textarea>
                </div>
            </div>
                
            <!-- Communication with Healthcare Providers Section -->
            <div class="row g-3 mb-4">
                <div class="col-12">
                    <h5 class="text-white">Communication with Healthcare Providers</h5>
                </div>
                <div class="col-12 col-md-4">
                    <input type="text" name="primary_care_physician" class="form-control bg-light border-0" placeholder="Primary Care Physician Information" required style="height: 55px;">
                </div>
                <div class="col-12 col-md-4">
                    <input type="text" name="specialists_contacts" class="form-control bg-light border-0" placeholder="Specialists' Contacts" required style="height: 55px;">
                </div>
                <div class="col-12 col-md-4">
                    <input type="text" name="hospital_transplant_center" class="form-control bg-light border-0" placeholder="Hospital or Transplant Center Information" required style="height: 55px;">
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
<!-- Recipient Information Form End -->
<!-- Recipient Information Form End -->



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