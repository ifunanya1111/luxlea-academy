<?php
// 1️⃣ Connect to database
$conn = new mysqli("localhost","root","","luxlea_portal");

// Check connection
if($conn->connect_error){
    die("Connection failed: " . $conn->connect_error);
}

// 2️⃣ Get POST data safely
$firstname = $_POST['firstname'] ?? '';
$lastname  = $_POST['lastname'] ?? '';
$email     = $_POST['email'] ?? '';
$student_id= $_POST['student_id'] ?? '';
$password  = $_POST['password'] ?? '';

// 3️⃣ Hash password for security
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// 4️⃣ Insert into database
$sql = "INSERT INTO students(firstname, lastname, email, student_id, password) 
        VALUES ('$firstname','$lastname','$email','$student_id','$hashed_password')";

if($conn->query($sql)){
    echo "✅ Registration successful!";
}else{
    echo "❌ Error: " . $conn->error;
}

$conn->close();
?>