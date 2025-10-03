<?php
require_once 'config/database.php';

$conn = getDBConnection();

echo "<h2>Database Structure Check</h2>";

// Check if table exists
$result = $conn->query("SHOW TABLES LIKE 'contacts'");
if ($result->num_rows > 0) {
    echo "<h3>Contacts table exists</h3>";

    // Show current structure
    $result = $conn->query("DESCRIBE contacts");
    echo "<h3>Current Table Structure:</h3>";
    echo "<table border='1'>";
    echo "<tr><th>Field</th><th>Type</th><th>Null</th><th>Key</th><th>Default</th><th>Extra</th></tr>";
    while ($row = $result->fetch_assoc()) {
        echo "<tr>";
        echo "<td>" . $row['Field'] . "</td>";
        echo "<td>" . $row['Type'] . "</td>";
        echo "<td>" . $row['Null'] . "</td>";
        echo "<td>" . $row['Key'] . "</td>";
        echo "<td>" . $row['Default'] . "</td>";
        echo "<td>" . $row['Extra'] . "</td>";
        echo "</tr>";
    }
    echo "</table>";
} else {
    echo "<h3>Contacts table does not exist</h3>";
    echo "Need to create the table first.";
}

$conn->close();
?>