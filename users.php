<?php
// Database connection 
$servername = "localhost";
$dbusername = "root";   
$dbpassword = "1234";       
$dbname     = "pro";    

$conn = new mysqli($servername, $dbusername, $dbpassword, $dbname);

// Check connection
if ($conn->connect_error) {
    die("❌ Connection failed: " . $conn->connect_error);
}

// users in ascending order
$sql = "SELECT username, email FROM users ORDER BY username ASC";
$result = $conn->query($sql);

if ($result->num_rows > 0) {
    echo "<h2>Registered Users</h2>";
    echo "<ol>"; 
    while ($row = $result->fetch_assoc()) {
        echo "<li>" . htmlspecialchars($row["username"]) . " (" . htmlspecialchars($row["email"]) . ")</li>";
    }
    echo "</ol>";
} else {
    echo "No users found.";
}

$conn->close();
?>
