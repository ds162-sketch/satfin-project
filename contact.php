<?php

$name = $_POST['name'];
$email = $_POST['email'];
$message = $_POST['message'];

$conn = new mysqli("localhost", "root", "", "satfin_db");

if ($conn->connect_error) {
die("Connection failed: " . $conn->connect_error);
}

$sql = "INSERT INTO contacts (name,email,message) VALUES ('$name','$email','$message')";

if ($conn->query($sql) === TRUE) {

echo "Thank you for contacting SatFin!";

} else {

echo "Error: " . $conn->error;

}

$conn->close();

?>