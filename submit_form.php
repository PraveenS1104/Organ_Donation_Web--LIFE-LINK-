<?php
require 'config.php';

// Database connection parameters
$servername = 'localhost'; // Change if your database is hosted elsewhere
$username = 'root'; // Replace with your database username
$password = ''; // Replace with your database password
$dbname = 'medinova'; // Your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check if the form was submitted
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Get data from the form with default values
    $full_name = $_POST['full_name'] ?? '';
    $date_of_birth = $_POST['date_of_birth'] ?? '';
    $gender = $_POST['gender'] ?? '';
    $contact_information = $_POST['contact_information'] ?? '';
    $next_of_kin = $_POST['next_of_kin'] ?? '';
    $blood_type = $_POST['blood_type'] ?? '';
    $medical_conditions = $_POST['medical_conditions'] ?? '';
    $previous_surgeries = $_POST['previous_surgeries'] ?? '';
    $current_medications = $_POST['current_medications'] ?? '';
    $allergies = $_POST['allergies'] ?? '';
    $infectious_diseases = $_POST['infectious_diseases'] ?? '';
    $height = $_POST['height'] ?? '';
    $weight = $_POST['weight'] ?? '';
    $bmi = $_POST['bmi'] ?? ''; // Optional if you want to calculate it later
    $organ_functionality = $_POST['organ_functionality'] ?? '';
    $blood_pressure = $_POST['blood_pressure'] ?? '';
    $heart_rate = $_POST['heart_rate'] ?? '';
    $diagnostic_reports = $_POST['diagnostic_reports'] ?? '';
    $smoking_history = $_POST['smoking_history'] ?? '';
    $alcohol_consumption = $_POST['alcohol_consumption'] ?? '';
    $drug_use = $_POST['drug_use'] ?? '';
    $dietary_habits = $_POST['dietary_habits'] ?? '';
    $exercise_levels = $_POST['exercise_levels'] ?? '';
    $hla_typing = $_POST['hla_typing'] ?? '';
    $crossmatching_tests = $_POST['crossmatching_tests'] ?? '';
    $pra_level = $_POST['pra_level'] ?? '';
    $mental_health = $_POST['mental_health'] ?? '';
    $social_support = $_POST['social_support'] ?? '';
    $financial_stability = $_POST['financial_stability'] ?? '';
    $consent_transplant = $_POST['consent_transplant'] ?? '';
    $advance_directives = $_POST['advance_directives'] ?? '';
    $insurance_information = $_POST['insurance_information'] ?? '';
    $follow_up_plan = $_POST['follow_up_plan'] ?? '';
    $medication_adherence = $_POST['medication_adherence'] ?? '';
    $risk_understanding = $_POST['risk_understanding'] ?? '';
    $primary_physician = $_POST['primary_physician'] ?? '';
    $specialists_contacts = $_POST['specialists_contacts'] ?? '';
    $transplant_center = $_POST['transplant_center'] ?? '';

    // Prepare an array for the columns and values
    $columns = [];
    $values = [];
    $placeholders = [];

    // Check which variables are not empty and add them to the columns and values arrays
    if (!empty($full_name)) {
        $columns[] = 'full_name';
        $values[] = $full_name;
        $placeholders[] = '?';
    }
    if (!empty($date_of_birth)) {
        $columns[] = 'date_of_birth';
        $values[] = $date_of_birth;
        $placeholders[] = '?';
    }
    if (!empty($gender)) {
        $columns[] = 'gender';
        $values[] = $gender;
        $placeholders[] = '?';
    }
    if (!empty($contact_information)) {
        $columns[] = 'contact_information';
        $values[] = $contact_information;
        $placeholders[] = '?';
    }
    if (!empty($next_of_kin)) {
        $columns[] = 'next_of_kin';
        $values[] = $next_of_kin;
        $placeholders[] = '?';
    }
    if (!empty($blood_type)) {
        $columns[] = 'blood_type';
        $values[] = $blood_type;
        $placeholders[] = '?';
    }
    if (!empty($medical_conditions)) {
        $columns[] = 'medical_conditions';
        $values[] = $medical_conditions;
        $placeholders[] = '?';
    }
    if (!empty($previous_surgeries)) {
        $columns[] = 'previous_surgeries';
        $values[] = $previous_surgeries;
        $placeholders[] = '?';
    }
    if (!empty($current_medications)) {
        $columns[] = 'current_medications';
        $values[] = $current_medications;
        $placeholders[] = '?';
    }
    if (!empty($allergies)) {
        $columns[] = 'allergies';
        $values[] = $allergies;
        $placeholders[] = '?';
    }
    if (!empty($infectious_diseases)) {
        $columns[] = 'infectious_diseases';
        $values[] = $infectious_diseases;
        $placeholders[] = '?';
    }
    if (!empty($height)) {
        $columns[] = 'height';
        $values[] = $height;
        $placeholders[] = '?';
    }
    if (!empty($weight)) {
        $columns[] = 'weight';
        $values[] = $weight;
        $placeholders[] = '?';
    }
    if (!empty($bmi)) {
        $columns[] = 'bmi';
        $values[] = $bmi;
        $placeholders[] = '?';
    }
    if (!empty($organ_functionality)) {
        $columns[] = 'organ_functionality';
        $values[] = $organ_functionality;
        $placeholders[] = '?';
    }
    if (!empty($blood_pressure)) {
        $columns[] = 'blood_pressure';
        $values[] = $blood_pressure;
        $placeholders[] = '?';
    }
    if (!empty($heart_rate)) {
        $columns[] = 'heart_rate';
        $values[] = $heart_rate;
        $placeholders[] = '?';
    }
    if (!empty($diagnostic_reports)) {
        $columns[] = 'diagnostic_reports';
        $values[] = $diagnostic_reports;
        $placeholders[] = '?';
    }
    if (!empty($smoking_history)) {
        $columns[] = 'smoking_history';
        $values[] = $smoking_history;
        $placeholders[] = '?';
    }
    if (!empty($alcohol_consumption)) {
        $columns[] = 'alcohol_consumption';
        $values[] = $alcohol_consumption;
        $placeholders[] = '?';
    }
    if (!empty($drug_use)) {
        $columns[] = 'drug_use';
        $values[] = $drug_use;
        $placeholders[] = '?';
    }
    if (!empty($dietary_habits)) {
        $columns[] = 'dietary_habits';
        $values[] = $dietary_habits;
        $placeholders[] = '?';
    }
    if (!empty($exercise_levels)) {
        $columns[] = 'exercise_levels';
        $values[] = $exercise_levels;
        $placeholders[] = '?';
    }
    if (!empty($hla_typing)) {
        $columns[] = 'hla_typing';
        $values[] = $hla_typing;
        $placeholders[] = '?';
    }
    if (!empty($crossmatching_tests)) {
        $columns[] = 'crossmatching_tests';
        $values[] = $crossmatching_tests;
        $placeholders[] = '?';
    }
    if (!empty($pra_level)) {
        $columns[] = 'pra_level';
        $values[] = $pra_level;
        $placeholders[] = '?';
    }
    if (!empty($mental_health)) {
        $columns[] = 'mental_health';
        $values[] = $mental_health;
        $placeholders[] = '?';
    }
    if (!empty($social_support)) {
        $columns[] = 'social_support';
        $values[] = $social_support;
        $placeholders[] = '?';
    }
    if (!empty($financial_stability)) {
        $columns[] = 'financial_stability';
        $values[] = $financial_stability;
        $placeholders[] = '?';
    }
    if (!empty($consent_transplant)) {
        $columns[] = 'consent_transplant';
        $values[] = $consent_transplant;
        $placeholders[] = '?';
    }
    if (!empty($advance_directives)) {
        $columns[] = 'advance_directives';
        $values[] = $advance_directives;
        $placeholders[] = '?';
    }
    if (!empty($insurance_information)) {
        $columns[] = 'insurance_information';
        $values[] = $insurance_information;
        $placeholders[] = '?';
    }
    if (!empty($follow_up_plan)) {
        $columns[] = 'follow_up_plan';
        $values[] = $follow_up_plan;
        $placeholders[] = '?';
    }
    if (!empty($medication_adherence)) {
        $columns[] = 'medication_adherence';
        $values[] = $medication_adherence;
        $placeholders[] = '?';
    }
    if (!empty($risk_understanding)) {
        $columns[] = 'risk_understanding';
        $values[] = $risk_understanding;
        $placeholders[] = '?';
    }
    if (!empty($primary_physician)) {
        $columns[] = 'primary_physician';
        $values[] = $primary_physician;
        $placeholders[] = '?';
    }
    if (!empty($specialists_contacts)) {
        $columns[] = 'specialists_contacts';
        $values[] = $specialists_contacts;
        $placeholders[] = '?';
    }
    if (!empty($transplant_center)) {
        $columns[] = 'transplant_center';
        $values[] = $transplant_center;
        $placeholders[] = '?';
    }

    // Check if there are any columns to insert
    if (count($columns) > 0) {
        // Build the final SQL statement
        $sql = "INSERT INTO recipient_information (" . implode(", ", $columns) . ") VALUES (" . implode(", ", $placeholders) . ")";
        $stmt = $conn->prepare($sql);

        // Create a dynamic bind_param string based on the number of values
        $types = str_repeat('s', count($values)); // Assuming all values are strings
        $stmt->bind_param($types, ...$values);

        // Execute the statement
        if ($stmt->execute()) {
            echo "New record created successfully.";
        } else {
            echo "Error: " . $stmt->error;
        }

        // Close the statement
        $stmt->close();
    } else {
        echo "No data to insert.";
    }
}

// Close the connection
$conn->close();
?>