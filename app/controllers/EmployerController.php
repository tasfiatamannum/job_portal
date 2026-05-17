<?php

session_start();

include("../../config/database.php");

if(isset($_POST['action']) && $_POST['action'] == "save_profile"){

    $user_id = $_SESSION['user_id'];

    $company_name = trim($_POST['company_name']);

    $industry = trim($_POST['industry']);

    $company_size = trim($_POST['company_size']);

    $website = trim($_POST['website']);

    $address = trim($_POST['address']);

    $logo_path = "";

    if(isset($_FILES['logo']) && $_FILES['logo']['name'] != ""){

        $logo_name = time() . "_" . $_FILES['logo']['name'];

        $tmp_name = $_FILES['logo']['tmp_name'];

        $logo_path = "../../uploads/logos/" . $logo_name;

        move_uploaded_file($tmp_name, $logo_path);
    }

    $stmt = $conn->prepare(
        "INSERT INTO employer_profiles(
            user_id,
            company_name,
            industry,
            company_size,
            website,
            address,
            logo_path
        )
        VALUES(?,?,?,?,?,?,?)"
    );

    $stmt->bind_param(
        "issssss",
        $user_id,
        $company_name,
        $industry,
        $company_size,
        $website,
        $address,
        $logo_path
    );

    if($stmt->execute()){

        header(
            "Location: ../views/employer/dashboard.php"
        );

    }else{

        echo "Profile Save Failed";

    }

}

if(isset($_POST['action']) && $_POST['action'] == "create_job"){

    $employer_id = $_SESSION['user_id'];

    $title = trim($_POST['title']);

    $description = trim($_POST['description']);

    $salary_min = $_POST['salary_min'];

    $salary_max = $_POST['salary_max'];

    $location = trim($_POST['location']);

    $deadline = $_POST['deadline'];

    $status = $_POST['status'];

    $stmt = $conn->prepare(
        "INSERT INTO jobs(
            employer_id,
            title,
            description,
            salary_min,
            salary_max,
            location,
            deadline,
            status
        )
        VALUES(?,?,?,?,?,?,?,?)"
    );

    $stmt->bind_param(
        "issiisss",
        $employer_id,
        $title,
        $description,
        $salary_min,
        $salary_max,
        $location,
        $deadline,
        $status
    );

    if($stmt->execute()){

        header(
            "Location: ../views/employer/jobs.php"
        );

    }else{

        echo "Job Creation Failed";

    }

}

if(isset($_GET['delete'])){

    $job_id = $_GET['delete'];

    $stmt = $conn->prepare(
        "DELETE FROM jobs WHERE id=?"
    );

    $stmt->bind_param("i", $job_id);

    if($stmt->execute()){

        header(
            "Location: ../views/employer/jobs.php"
        );

    }else{

        echo "Delete Failed";

    }

}

if(isset($_POST['action']) && $_POST['action'] == "submit_complaint"){

    $submitter_id = $_SESSION['user_id'];

    $subject_id = $_POST['subject_id'];

    $description = trim($_POST['description']);

    $status = "open";

    $stmt = $conn->prepare(
        "INSERT INTO complaints(
            submitter_id,
            subject_id,
            description,
            status
        )
        VALUES(?,?,?,?)"
    );

    $stmt->bind_param(
        "iiss",
        $submitter_id,
        $subject_id,
        $description,
        $status
    );

    if($stmt->execute()){

        echo "Complaint Submitted";

    }else{

        echo "Complaint Failed";

    }

}

?>