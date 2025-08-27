<?php
include 'db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $conn->real_escape_string($_POST['name']);
    $email = $conn->real_escape_string($_POST['email']);
    $category = $conn->real_escape_string($_POST['category']);
    $message = $conn->real_escape_string($_POST['message']);

    $sql = "INSERT INTO complaints (name, email, category, message) 
            VALUES ('$name', '$email', '$category', '$message')";

    if ($conn->query($sql) === TRUE) {
        echo "<h2>Complaint submitted successfully!</h2>";
        echo "<a href='index.html'>Go Back</a>";
    } else {
        echo "Error: " . $conn->error;
    }
}
$conn->close();
?>
