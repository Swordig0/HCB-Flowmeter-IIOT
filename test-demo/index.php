<?php
// Display a welcome message
echo "<h1>Welcome to XAMPP!</h1>";

// Display PHP configuration information
echo "<h2>Server Info:</h2>";
echo "PHP Version: " . phpversion() . "<br>";

// Database connection test
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "testdb"; // Change this if you have a different database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("<p style='color:red;'>Database Connection Failed: " . $conn->connect_error . "</p>");
} else {
    echo "<p style='color:green;'>Database Connected Successfully!</p>";
}

// Close connection
$conn->close();

// Display PHP info link
echo "<p><a href='phpinfo.php'>Click here for full PHP Info</a></p>";
?>
