<?php
include 'db_config.php';

$result = $conn->query("SELECT * FROM complaints ORDER BY created_at DESC");
echo "<h1>All Complaints</h1>";
echo "<table border='1'>
<tr><th>ID</th><th>Name</th><th>Email</th><th>Category</th><th>Message</th><th>Time</th></tr>";

while($row = $result->fetch_assoc()) {
    echo "<tr>
            <td>{$row['id']}</td>
            <td>{$row['name']}</td>
            <td>{$row['email']}</td>
            <td>{$row['category']}</td>
            <td>{$row['message']}</td>
            <td>{$row['created_at']}</td>
          </tr>";
}
echo "</table>";
echo "<a href='index.html'>Go Back</a>";
$conn->close();
?>
