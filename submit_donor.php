<?php
require 'config.php';
// Database connection details
$servername = 'localhost'; // Usually localhost
$username = 'root'; // Database username
$password = ''; // Database password
$dbname = 'medinova'; // Database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if ($_SERVER["REQUEST_METHOD"] == "POST") {
$full_name = $_POST['full_name'] ?? '';
$date_of_birth = $_POST['date_of_birth'] ?? '';
$gender = $_POST['gender'] ?? '';
$emergency_contact = $_POST['emergency_contact'] ?? '';
$blood_type = $_POST['blood_type'] ?? '';
$past_medical_conditions = $_POST['past_medical_conditions'] ?? '';
$infectious_disease_history = $_POST['infectious_disease_history'] ?? '';
$medications_taken = $_POST['medications_taken'] ?? '';
$allergies = $_POST['allergies'] ?? '';
$cause_of_death = $_POST['cause_of_death'] ?? '';
$time_of_death = $_POST['time_of_death'] ?? '';
$circumstances = $_POST['circumstances'] ?? '';
$brain_death_confirmation = $_POST['brain_death_confirmation'] ?? '';
$brain_death_documentation = $_POST['brain_death_documentation'] ?? '';
$donor_registration_status = $_POST['donor_registration_status'] ?? '';
$consent_next_of_kin = $_POST['consent_next_of_kin'] ?? '';
$advance_directives = $_POST['advance_directives'] ?? '';
$organ_function_tests = $_POST['organ_function_tests'] ?? '';
$imaging_reports = $_POST['imaging_reports'] ?? '';
$confirmation_no_infections = $_POST['confirmation_no_infections'] ?? '';
$hospital_name = $_POST['hospital_name'] ?? '';
$physician_contact = $_POST['physician_contact'] ?? '';
$life_support_details = $_POST['life_support_details'] ?? '';
$body_condition = $_POST['body_condition'] ?? '';
$organ_retrieval_time = $_POST['organ_retrieval_time'] ?? '';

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
if (!empty($emergency_contact)) {
    $columns[] = 'emergency_contact';
    $values[] = $emergency_contact;
    $placeholders[] = '?';
}
if (!empty($blood_type)) {
    $columns[] = 'blood_type';
    $values[] = $blood_type;
    $placeholders[] = '?';
}
if (!empty($past_medical_conditions)) {
    $columns[] = 'past_medical_conditions';
    $values[] = $past_medical_conditions;
    $placeholders[] = '?';
}
if (!empty($infectious_disease_history)) {
    $columns[] = 'infectious_disease_history';
    $values[] = $infectious_disease_history;
    $placeholders[] = '?';
}
if (!empty($medications_taken)) {
    $columns[] = 'medications_taken';
    $values[] = $medications_taken;
    $placeholders[] = '?';
}
if (!empty($allergies)) {
    $columns[] = 'allergies';
    $values[] = $allergies;
    $placeholders[] = '?';
}
if (!empty($cause_of_death)) {
    $columns[] = 'cause_of_death';
    $values[] = $cause_of_death;
    $placeholders[] = '?';
}
if (!empty($time_of_death)) {
    $columns[] = 'time_of_death';
    $values[] = $time_of_death;
    $placeholders[] = '?';
}
if (!empty($circumstances)) {
    $columns[] = 'circumstances';
    $values[] = $circumstances;
    $placeholders[] = '?';
}
if (!empty($brain_death_confirmation)) {
    $columns[] = 'brain_death_confirmation';
    $values[] = $brain_death_confirmation;
    $placeholders[] = '?';
}
if (!empty($brain_death_documentation)) {
    $columns[] = 'brain_death_documentation';
    $values[] = $brain_death_documentation;
    $placeholders[] = '?';
}
if (!empty($donor_registration_status)) {
    $columns[] = 'donor_registration_status';
    $values[] = $donor_registration_status;
    $placeholders[] = '?';
}
if (!empty($consent_next_of_kin)) {
    $columns[] = 'consent_next_of_kin';
    $values[] = $consent_next_of_kin;
    $placeholders[] = '?';
}
if (!empty($advance_directives)) {
    $columns[] = 'advance_directives';
    $values[] = $advance_directives;
    $placeholders[] = '?';
}
if (!empty($organ_function_tests)) {
    $columns[] = 'organ_function_tests';
    $values[] = $organ_function_tests;
    $placeholders[] = '?';
}
if (!empty($imaging_reports)) {
    $columns[] = 'imaging_reports';
    $values[] = $imaging_reports;
    $placeholders[] = '?';
}
if (!empty($confirmation_no_infections)) {
    $columns[] = 'confirmation_no_infections';
    $values[] = $confirmation_no_infections;
    $placeholders[] = '?';
}
if (!empty($hospital_name)) {
    $columns[] = 'hospital_name';
    $values[] = $hospital_name;
    $placeholders[] = '?';
}
if (!empty($physician_contact)) {
    $columns[] = 'physician_contact';
    $values[] = $physician_contact;
    $placeholders[] = '?';
}
if (!empty($life_support_details)) {
    $columns[] = 'life_support_details';
    $values[] = $life_support_details;
    $placeholders[] = '?';
}
if (!empty($body_condition)) {
    $columns[] = 'body_condition';
    $values[] = $body_condition;
    $placeholders[] = '?';
}
if (!empty($organ_retrieval_time)) {
    $columns[] = 'organ_retrieval_time';
    $values[] = $organ_retrieval_time;
    $placeholders[] = '?';
}


// Check if there are any columns to insert
if (count($columns) > 0) {
    // Build the final SQL statement
    $sql = "INSERT INTO  donors (" . implode(", ", $columns) . ") VALUES (" . implode(", ", $placeholders) . ")";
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