<?php
require_once 'config/database.php';

$conn = getDBConnection();

echo "<h2>Database Update Script</h2>";

// First check if table exists
$result = $conn->query("SHOW TABLES LIKE 'contacts'");
if ($result->num_rows == 0) {
    echo "<h3>Creating contacts table...</h3>";
    $createTable = "
        CREATE TABLE contacts (
            id INT AUTO_INCREMENT PRIMARY KEY,
            name VARCHAR(255) NOT NULL,
            email VARCHAR(255) NOT NULL,
            phone VARCHAR(20) NOT NULL,
            company VARCHAR(255) NOT NULL,
            services VARCHAR(255) NOT NULL,
            message TEXT NOT NULL,
            country VARCHAR(100) DEFAULT NULL,
            city VARCHAR(100) DEFAULT NULL,
            ip_address VARCHAR(45) DEFAULT NULL,
            user_agent TEXT DEFAULT NULL,
            created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
        )";

    if ($conn->query($createTable) === TRUE) {
        echo "✅ Table 'contacts' created successfully with all fields<br>";
    } else {
        echo "❌ Error creating table: " . $conn->error . "<br>";
    }
} else {
    echo "<h3>Table exists, adding new columns...</h3>";

    // Check and add each column
    $columns = [
        'country' => 'VARCHAR(100) DEFAULT NULL',
        'city' => 'VARCHAR(100) DEFAULT NULL',
        'ip_address' => 'VARCHAR(45) DEFAULT NULL',
        'user_agent' => 'TEXT DEFAULT NULL'
    ];

    foreach ($columns as $columnName => $columnDef) {
        // Check if column exists
        $checkColumn = $conn->query("SHOW COLUMNS FROM contacts LIKE '$columnName'");
        if ($checkColumn->num_rows == 0) {
            $addColumn = "ALTER TABLE contacts ADD COLUMN $columnName $columnDef";
            if ($conn->query($addColumn) === TRUE) {
                echo "✅ Added column '$columnName'<br>";
            } else {
                echo "❌ Error adding column '$columnName': " . $conn->error . "<br>";
            }
        } else {
            echo "ℹ️ Column '$columnName' already exists<br>";
        }
    }
}

// Show final structure
echo "<h3>Final Table Structure:</h3>";
$result = $conn->query("DESCRIBE contacts");
echo "<table border='1' style='border-collapse: collapse;'>";
echo "<tr style='background-color: #f0f0f0;'><th style='padding: 8px;'>Field</th><th style='padding: 8px;'>Type</th><th style='padding: 8px;'>Null</th><th style='padding: 8px;'>Key</th><th style='padding: 8px;'>Default</th></tr>";
while ($row = $result->fetch_assoc()) {
    echo "<tr>";
    echo "<td style='padding: 8px;'>" . $row['Field'] . "</td>";
    echo "<td style='padding: 8px;'>" . $row['Type'] . "</td>";
    echo "<td style='padding: 8px;'>" . $row['Null'] . "</td>";
    echo "<td style='padding: 8px;'>" . $row['Key'] . "</td>";
    echo "<td style='padding: 8px;'>" . $row['Default'] . "</td>";
    echo "</tr>";
}
echo "</table>";

$conn->close();
echo "<br><h3>Database update completed!</h3>";
?>