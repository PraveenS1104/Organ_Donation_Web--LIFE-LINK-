<?php
$servername = "localhost";
$username = "root";  // Default XAMPP username
$password = "";      // Default XAMPP password (leave blank)
$dbname = "transplant_db";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
echo "Connected successfully";

// Prepare and bind (Example for inserting data)
$stmt = $conn->prepare("INSERT INTO recipient_information (full_name, dob, gender, contact_info, emergency_contact, blood_type, medical_conditions, previous_surgeries, current_medications, allergies, infectious_diseases, cancer_history, height, weight, bmi, organ_function_tests, blood_pressure, heart_rate, diagnostic_reports, smoking_history, alcohol_consumption, drug_use, dietary_habits, physical_activity, hla_typing, crossmatching_tests, pra_level, mental_health, social_support, financial_stability, consent_for_surgery, advance_directives, insurance_info, follow_up_care, medication_adherence, risk_awareness, primary_physician_info, specialists_contacts, transplant_center_info) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");

// Set parameters and execute (example data)
$full_name = "John Doe";
$dob = "1985-05-15";
$gender = "Male";
$contact_info = "123-456-7890";
$emergency_contact = "Jane Doe: 098-765-4321";
$blood_type = "O+";
$medical_conditions = "Hypertension";
$previous_surgeries = "Appendectomy";
$current_medications = "Lisinopril";
$allergies = "Penicillin";
$infectious_diseases = "None";
$cancer_history = "None";
$height = 175;
$weight = 70;
$bmi = $weight / (($height / 100) ** 2);
$organ_function_tests = "Kidney Function Normal";
$blood_pressure = "120/80";
$heart_rate = "75 bpm";
$diagnostic_reports = "All reports normal";
$smoking_history = "Non-smoker";
$alcohol_consumption = "Occasional";
$drug_use = "None";
$dietary_habits = "Balanced Diet";
$physical_activity = "Regular Exercise";
$hla_typing = "HLA-A1, HLA-B8";
$crossmatching_tests = "Negative";
$pra_level = "5%";
$mental_health = "Stable";
$social_support = "Family Support";
$financial_stability = "Sufficient";
$consent_for_surgery = "Signed";
$advance_directives = "None";
$insurance_info = "ABC Insurance, Policy #123456";
$follow_up_care = "Monthly Checkups";
$medication_adherence = "Good";
$risk_awareness = "Aware of risks";
$primary_physician_info = "Dr. Smith, ABC Hospital";
$specialists_contacts = "Dr. Brown, Nephrologist";
$transplant_center_info = "XYZ Transplant Center";

$stmt->bind_param("sssssssssssssssssssssssssssssssssssssss", $full_name, $dob, $gender, $contact_info, $emergency_contact, $blood_type, $medical_conditions, $previous_surgeries, $current_medications, $allergies, $infectious_diseases, $cancer_history, $height, $weight, $bmi, $organ_function_tests, $blood_pressure, $heart_rate, $diagnostic_reports, $smoking_history, $alcohol_consumption, $drug_use, $dietary_habits, $physical_activity, $hla_typing, $crossmatching_tests, $pra_level, $mental_health, $social_support, $financial_stability, $consent_for_surgery, $advance_directives, $insurance_info, $follow_up_care, $medication_adherence, $risk_awareness, $primary_physician_info, $specialists_contacts, $transplant_center_info);

// Execute the statement
$stmt->execute();

echo "New records created successfully";

$stmt->close();
$conn->close();
?>
