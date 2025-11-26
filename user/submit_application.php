<?php
require 'header_session.php'; // Ensures user is logged in
require '../db/db.php'; // Database connection

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Sanitize user input to avoid SQL injection
    $full_name = mysqli_real_escape_string($conn, $_POST['full_name']);
    $dob = mysqli_real_escape_string($conn, $_POST['dob']);
    $address = mysqli_real_escape_string($conn, $_POST['address']);
    $phone_number = mysqli_real_escape_string($conn, $_POST['phone_number']);
    $identity_type = mysqli_real_escape_string($conn, $_POST['identity_type']);
    $user_id = $id; // Assuming you store user ID in session when they log in

    // Server-side validation
    if (empty($full_name) || empty($dob) || empty($address) || empty($phone_number) || empty($identity_type)) {
        echo "All fields are required!";
        header("Location: apply.php"); // Redirect back to the apply page
        exit();
    }

    // Check if the user already applied for the selected identity type
    $check_identity_query = "SELECT * FROM applications WHERE user_id = '$user_id' AND type = '$identity_type'";
    $result = mysqli_query($conn, $check_identity_query);

    if (mysqli_num_rows($result) > 0) {
        echo "You have already applied for this identity type.";
        header("Location: apply.php"); // Redirect back to the apply page
        exit();
    }

    // Insert application into the database
    $apply_query = "INSERT INTO applications (user_id, full_name, dob, address, phone_number, type, date) 
                    VALUES ('$user_id', '$full_name', '$dob', '$address', '$phone_number', '$identity_type', NOW())";
    
    if (mysqli_query($conn, $apply_query)) {
        echo "Application submitted successfully!";
        header("Location: apply.php"); // Redirect back to the apply page
        exit();
    } else {
        echo "Error: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request!";
}
?>
