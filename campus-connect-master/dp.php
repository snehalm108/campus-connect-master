
<?php
$conn = new mysqli("localhost", "root", "", "campus_db");

if ($conn->connect_error) {
    die("Database connection failed");
}
?>
