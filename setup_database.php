<?php
// Database setup script to create the contacts table
require_once 'config/database.php';

// Get database connection
$conn = getDBConnection();

// SQL to create table
$sql = "CREATE TABLE IF NOT EXISTS contacts (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(150) NOT NULL,
    phone VARCHAR(20) NOT NULL,
    company VARCHAR(150) NOT NULL,
    services VARCHAR(100) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
)";

if ($conn->query($sql) === TRUE) {
    echo "Table 'contacts' created successfully in database 'Sinki_database'";
} else {
    echo "Error creating table: " . $conn->error;
}

$conn->close();
?>