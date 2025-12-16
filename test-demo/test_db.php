<?php
// Database connection details
$servername = "localhost";
$username = "root";  // Default XAMPP username
$password = "";      // Default password (empty in XAMPP)
$dbname = "test_db";  // Change this if your database has a different name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("<p style='color:red;'>Database Connection Failed: " . $conn->connect_error . "</p>");
}
echo "<p style='color:green;'>Database Connected Successfully!</p>";

// Fetch data from the users table
$sql = "SELECT * FROM users";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Users List:</h2>";
    while ($row = $result->fetch_assoc()) {
        echo " - Name: " . $row["Name"] . " - Email: " . $row["Email"] . "<br>";
    }
} else {
    echo "<p>No records found!</p>";
}

// Close connection
$conn->close();
?>
