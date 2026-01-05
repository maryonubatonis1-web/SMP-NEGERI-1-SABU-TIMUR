<?php
require_once 'config.php';

// Read the SQL file
$sql = file_get_contents('database.sql');

// Split the SQL file into individual statements
$statements = array_filter(array_map('trim', explode(';', $sql)));

// Execute each statement
foreach ($statements as $statement) {
    if (!empty($statement)) {
        if ($conn->query($statement) === TRUE) {
            echo "Executed: " . substr($statement, 0, 50) . "...<br>";
        } else {
            echo "Error executing: " . $conn->error . "<br>";
        }
    }
}

echo "Database setup completed!";
?>
