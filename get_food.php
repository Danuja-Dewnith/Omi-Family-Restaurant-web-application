<?php
include 'config.php';
$result = $conn->query("SELECT * FROM food");
$data = [];
while ($row = $result->fetch_assoc()) {
    $data[] = $row;
}
echo json_encode($data);
?>
