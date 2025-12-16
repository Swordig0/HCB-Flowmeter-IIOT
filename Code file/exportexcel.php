<?php
$servername = "localhost";
$username = "Sirimal";
$password = "12345678";
$dbname = "sirimal";

try {
    $conn = new PDO("mysql:host=$servername;dbname=$dbname", $username, $password);
    // Set the PDO error mode to exception
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
} catch(PDOException $e) {
    die("Connection failed: " . $e->getMessage());
}

// Get current date and time
$datetime = date('Y-m-d_H-i-s');
$filename = "report_$datetime.csv";

// Set headers to prompt the user to download the file
header("Content-Type: text/csv");
header("Content-Disposition: attachment; filename=\"$filename\"");

// Open output stream
$output = fopen('php://output', 'w');

// Write CSV header
fputcsv($output, ['Date and Time', 'Temperature (°C)', 'Voltage (V)', 'Flow Rate (Nm3/h)', 'Total Flow (Nm3)']);

// Prepare SQL statement to get 100 readings at 10-minute intervals
$stmt = $conn->prepare("
    SELECT 
        MIN(_dbTime) AS _dbTime,
        Modbus_1_Temperature,
        Modbus_1_Voltage,
        Modbus_1_Flow_rate,
        Modbus_1_Total_flow
    FROM `groupflow`
    GROUP BY FLOOR(UNIX_TIMESTAMP(_dbTime) / 600)
    ORDER BY _dbTime DESC
    LIMIT 100
");
$stmt->execute();

// Fetch data and write to CSV
while ($row = $stmt->fetch(PDO::FETCH_ASSOC)) {
    fputcsv($output, [
        $row['_dbTime'],
        $row['Modbus_1_Temperature'],
        $row['Modbus_1_Voltage'],
        $row['Modbus_1_Flow_rate'],
        $row['Modbus_1_Total_flow']
    ]);
}

// Close output stream
fclose($output);
?>
