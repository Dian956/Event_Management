<?php
$host = "localhost";
$user = "root";
$pass = "";
$db = "your_database_name";

// connect
$conn = new mysqli($host, $user, $pass, $db);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// get form data
$name = $_POST['eventName'];
$type = $_POST['eventType'];
$date = $_POST['date'];
$time = $_POST['time'];
$location = $_POST['location'];
$client = $_POST['client'];
$budget = $_POST['budget'];
$description = $_POST['description'];

// prepare statement
$stmt = $conn->prepare("INSERT INTO events (eventName, eventType, date, time, location, client, budget, description) VALUES (?, ?, ?, ?, ?, ?, ?, ?)");

// bind parameters
$stmt->bind_param("ssssssds", $name, $type, $date, $time, $location, $client, $budget, $description);

// execute
if ($stmt->execute()) {
    echo "Event created successfully!";
} else {
    echo "Error: " . $stmt->error;
}

$stmt->close();
$conn->close();
?>
