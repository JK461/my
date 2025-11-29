<?php
// Simple MySQL Connection + Insert

$servername = "localhost";
$username = "jef";      // change if needed
$password = "P00rnam@123##";          // change if needed
$dbname = "testdb";      // change to your database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Get form data
$name = $_POST['name'];
$phone = $_POST['phone'];
$email = $_POST['email'];

// Insert into database
$sql = "INSERT INTO contacts (name, phone, email) VALUES ('$name', '$phone', '$email')";

if ($conn->query($sql) === TRUE) {
    echo "New record created successfully";
} else {
    echo "Error: " . $sql . "<br>" . $conn->error;
}

$conn->close();
?>

