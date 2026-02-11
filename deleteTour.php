<?php
session_start();

$servername = "devweb2025.cis.strath.ac.uk";
$username   = "pjb23142";
$password   = "ieDohth2laiH";
$dbname     = $username;

$conn = new mysqli($servername, $username, $password, $dbname);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

if (!isset($_GET['id']) || !ctype_digit($_GET['id'])) {
    $conn->close();
    header("Location: account.php");
    exit;
}

$tourId = (int) $_GET['id'];

$sql  = "DELETE FROM tours WHERE tourId = ?";
$stmt = $conn->prepare($sql);
if ($stmt) {
    $stmt->bind_param("i", $tourId);
    $stmt->execute();
    $stmt->close();
}

$conn->close();

// Go back to the admin page
header("Location: account.php");
exit;
?>

