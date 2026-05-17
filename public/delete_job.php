<?php

session_start();

include($_SERVER['DOCUMENT_ROOT'] . "/job_portal/config/database.php");

if(isset($_POST['id'])){

    $id = $_POST['id'];

    $stmt = $conn->prepare(
    "DELETE FROM jobs WHERE id=?"
    );

    $stmt->bind_param("i", $id);

    if($stmt->execute()){

        echo "Deleted";

    }else{

        echo "Delete Failed";

    }

}

?>