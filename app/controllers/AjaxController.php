<?php

include("../../config/database.php");

if(isset($_POST['status'])){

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

    echo json_encode([
        "message" => "Updated Successfully"
    ]);
}

?>