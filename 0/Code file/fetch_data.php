<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

$servername = "localhost";
$username = "Sirimal";
$password = "12345678";
$dbname = "sirimal";

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

$sql = "SELECT * FROM groupflow ORDER BY _id DESC LIMIT 1";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();
    $data = array(
        "temperature" => $row['Modbus_1_Temperature'],  // Replace with actual column names
        "voltage" => $row['Modbus_1_Voltage'],
        "flowrate" => $row['Modbus_1_Flow_rate'],
        "total_flow" => $row['Modbus_1_Total_flow']
    );
    echo json_encode($data);
} else {
    echo json_encode(array("temperature" => "N/A", "voltage" => "N/A", "flowrate" => "N/A", "total_flow" => "N/A"));
}


$conn->close();
