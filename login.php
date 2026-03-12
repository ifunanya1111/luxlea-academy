<?php
session_start();

$conn = new mysqli("localhost","root","","luxlea_portal");

if($conn->connect_error){
die("Connection failed: " . $conn->connect_error);
}

$student_id = $_POST['student_id'];
$password = $_POST['password'];

$stmt = $conn->prepare("SELECT * FROM students WHERE student_id=?");
$stmt->bind_param("s",$student_id);
$stmt->execute();

$result = $stmt->get_result();

if($result->num_rows == 1){

$row = $result->fetch_assoc();

if(password_verify($password,$row['password'])){

$_SESSION['student_id'] = $student_id;

header("Location: dashboard.php");
exit();

}else{
echo "Incorrect password";
}

}else{
echo "Student ID not found";
}

?>