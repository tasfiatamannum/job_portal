<?php

include("../config/database.php");

$status = $_POST['status'];

$id = $_POST['id'];

$stmt = $conn->prepare(
"UPDATE applications
SET status=?
WHERE id=?"
);

$stmt->bind_param(
"si",
$status,
$id
);

$stmt->execute();

echo "Updated";
?>