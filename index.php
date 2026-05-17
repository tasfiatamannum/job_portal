<?php

session_start();

require_once "config/database.php";

$page = isset($_GET['page']) ? $_GET['page'] : 'login';

/*
|--------------------------------------------------------------------------
| LOGOUT
|--------------------------------------------------------------------------
*/

if ($page == 'logout') {
    session_destroy();
    header("Location: ?page=login");
    exit;
}

/*
|--------------------------------------------------------------------------
| REGISTER
|--------------------------------------------------------------------------
*/

if (isset($_POST['register'])) {

    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    $role = "seeker";

    $sql = "INSERT INTO users (name, email, phone, password_hash, role)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("sssss", $name, $email, $phone, $password, $role);

    if ($stmt->execute()) {
        $user_id = $conn->insert_id;

        $profile_sql = "INSERT INTO seeker_profiles (user_id) VALUES (?)";
        $profile_stmt = $conn->prepare($profile_sql);
        $profile_stmt->bind_param("i", $user_id);
        $profile_stmt->execute();

        echo "Registration Successful";
    }
}

/*
|--------------------------------------------------------------------------
| LOGIN
|--------------------------------------------------------------------------
*/

if (isset($_POST['login'])) {

    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();

    $result = $stmt->get_result();

    if ($result->num_rows > 0) {

        $user = $result->fetch_assoc();

        if (password_verify($password, $user['password_hash'])) {

            $_SESSION['user_id'] = $user['id'];
            $_SESSION['name'] = $user['name'];
            $_SESSION['role'] = $user['role'];

            header("Location: ?page=dashboard");
            exit;

        } else {
            echo "Wrong Password";
        }

    } else {
        echo "User Not Found";
    }
}
/*
|--------------------------------------------------------------------------
| UPDATE PROFILE
|--------------------------------------------------------------------------
*/

if (isset($_POST['update_profile'])) {

    $headline = $_POST['headline'];
    $summary = $_POST['summary'];
    $skills = $_POST['skills'];
    $years_experience = $_POST['years_experience'];
    $education_level = $_POST['education_level'];
    $current_salary = $_POST['current_salary'];
    $expected_salary = $_POST['expected_salary'];
    $preferred_location = $_POST['preferred_location'];

    $user_id = $_SESSION['user_id'];

    /*
    |--------------------------------------------------------------------------
    | Resume Upload
    |--------------------------------------------------------------------------
    */

    $resume_path = null;

    if (!empty($_FILES['resume']['name'])) {

        $resume_name = time() . "_" . $_FILES['resume']['name'];

        $resume_tmp = $_FILES['resume']['tmp_name'];

        $resume_size = $_FILES['resume']['size'];

        $resume_ext = strtolower(pathinfo($resume_name, PATHINFO_EXTENSION));

        if ($resume_ext == "pdf" && $resume_size <= 5 * 1024 * 1024) {

            $resume_path = "public/uploads/resumes/" . $resume_name;

            move_uploaded_file($resume_tmp, $resume_path);
        }
    }

    /*
    |--------------------------------------------------------------------------
    | Profile Picture Upload
    |--------------------------------------------------------------------------
    */

    $profile_pic_path = null;

    if (!empty($_FILES['profile_pic']['name'])) {

        $pic_name = time() . "_" . $_FILES['profile_pic']['name'];

        $pic_tmp = $_FILES['profile_pic']['tmp_name'];

        $profile_pic_path = "public/uploads/profile_pics/" . $pic_name;

        move_uploaded_file($pic_tmp, $profile_pic_path);

        $pic_sql = "UPDATE users SET profile_pic = ? WHERE id = ?";

        $pic_stmt = $conn->prepare($pic_sql);

        $pic_stmt->bind_param("si", $profile_pic_path, $user_id);

        $pic_stmt->execute();
    }

    /*
    |--------------------------------------------------------------------------
    | Update Profile
    |--------------------------------------------------------------------------
    */

    if ($resume_path != null) {

        $sql = "UPDATE seeker_profiles 
                SET headline = ?,
                    summary = ?,
                    skills = ?,
                    years_experience = ?,
                    education_level = ?,
                    current_salary = ?,
                    expected_salary = ?,
                    preferred_location = ?,
                    resume_path = ?
                WHERE user_id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "sssissdssi",
            $headline,
            $summary,
            $skills,
            $years_experience,
            $education_level,
            $current_salary,
            $expected_salary,
            $preferred_location,
            $resume_path,
            $user_id
        );

    } else {

        $sql = "UPDATE seeker_profiles 
                SET headline = ?,
                    summary = ?,
                    skills = ?,
                    years_experience = ?,
                    education_level = ?,
                    current_salary = ?,
                    expected_salary = ?,
                    preferred_location = ?
                WHERE user_id = ?";

        $stmt = $conn->prepare($sql);

        $stmt->bind_param(
            "sssissdsi",
            $headline,
            $summary,
            $skills,
            $years_experience,
            $education_level,
            $current_salary,
            $expected_salary,
            $preferred_location,
            $user_id
        );
    }

    if ($stmt->execute()) {
        echo "Profile Updated Successfully";
    } else {
        echo "Error Updating Profile";
    }
}
/*
|--------------------------------------------------------------------------
| APPLY JOB
|--------------------------------------------------------------------------
*/

if (isset($_POST['apply_job'])) {

    $job_id = $_POST['job_id'];
    $cover_letter = $_POST['cover_letter'];

    $user_id = $_SESSION['user_id'];

    /*
    |--------------------------------------------------
    | Get seeker profile id
    |--------------------------------------------------
    */

    $seeker_sql = "SELECT id FROM seeker_profiles WHERE user_id = ?";

    $seeker_stmt = $conn->prepare($seeker_sql);
    $seeker_stmt->bind_param("i", $user_id);
    $seeker_stmt->execute();

    $seeker_result = $seeker_stmt->get_result();
    $seeker = $seeker_result->fetch_assoc();

    $seeker_id = $seeker['id'];

    /*
    |--------------------------------------------------
    | Prevent duplicate applications
    |--------------------------------------------------
    */

    $check_sql = "SELECT * FROM applications 
                  WHERE job_id = ? AND seeker_id = ?";

    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ii", $job_id, $seeker_id);
    $check_stmt->execute();

    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows > 0) {

        echo "You already applied for this job.";

    } else {

        $apply_sql = "INSERT INTO applications 
                      (job_id, seeker_id, cover_letter)
                      VALUES (?, ?, ?)";

        $apply_stmt = $conn->prepare($apply_sql);

        $apply_stmt->bind_param(
            "iis",
            $job_id,
            $seeker_id,
            $cover_letter
        );

        if ($apply_stmt->execute()) {
            echo "Application Submitted Successfully";
        } else {
            echo "Application Failed";
        }
    }
}
/*
|--------------------------------------------------------------------------
| SAVE JOB
|--------------------------------------------------------------------------
*/

if ($page == 'save_job') {

    if (!isset($_SESSION['user_id'])) {
        header("Location: ?page=login");
        exit;
    }

    $job_id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    $check_sql = "SELECT * FROM saved_jobs
                  WHERE user_id = ? AND job_id = ?";

    $check_stmt = $conn->prepare($check_sql);
    $check_stmt->bind_param("ii", $user_id, $job_id);
    $check_stmt->execute();

    $check_result = $check_stmt->get_result();

    if ($check_result->num_rows == 0) {

        $sql = "INSERT INTO saved_jobs (user_id, job_id)
                VALUES (?, ?)";

        $stmt = $conn->prepare($sql);
        $stmt->bind_param("ii", $user_id, $job_id);
        $stmt->execute();
    }

    header("Location: ?page=jobs");
    exit;
}

/*
|--------------------------------------------------------------------------
| UNSAVE JOB
|--------------------------------------------------------------------------
*/

if ($page == 'unsave_job') {

    $saved_id = $_GET['id'];

    $sql = "DELETE FROM saved_jobs WHERE id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $saved_id);
    $stmt->execute();

    header("Location: ?page=saved_jobs");
    exit;
}
/*
|--------------------------------------------------------------------------
| WITHDRAW APPLICATION
|--------------------------------------------------------------------------
*/

if ($page == 'withdraw_application') {

    if (!isset($_SESSION['user_id'])) {
        header("Location: ?page=login");
        exit;
    }

    $application_id = $_GET['id'];

    $sql = "UPDATE applications
            SET status = 'withdrawn'
            WHERE id = ? AND status = 'submitted'";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i", $application_id);

    $stmt->execute();

    header("Location: ?page=my_applications");
    exit;
}
/*
|--------------------------------------------------------------------------
| CREATE JOB ALERT
|--------------------------------------------------------------------------
*/

if (isset($_POST['create_alert'])) {

    $keyword = $_POST['keyword'];
    $category_id = !empty($_POST['category_id']) ? $_POST['category_id'] : null;
    $location = $_POST['location'];
    $job_type = $_POST['job_type'];

    $user_id = $_SESSION['user_id'];

    $seeker_sql = "SELECT id FROM seeker_profiles WHERE user_id = ?";
    $seeker_stmt = $conn->prepare($seeker_sql);
    $seeker_stmt->bind_param("i", $user_id);
    $seeker_stmt->execute();

    $seeker_result = $seeker_stmt->get_result();
    $seeker = $seeker_result->fetch_assoc();

    $seeker_id = $seeker['id'];

    $sql = "INSERT INTO job_alerts 
            (seeker_id, keyword, category_id, location, job_type)
            VALUES (?, ?, ?, ?, ?)";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("isiss", $seeker_id, $keyword, $category_id, $location, $job_type);

    if ($stmt->execute()) {
        echo "Job Alert Created Successfully";
    } else {
        echo "Error Creating Alert";
    }
}
/*
|--------------------------------------------------------------------------
| PAGE ROUTING
|--------------------------------------------------------------------------
*/

/*
|--------------------------------------------------------------------------
| PAGE ROUTING
|--------------------------------------------------------------------------
*/

if ($page == 'register') {

    include "app/views/auth/register.php";

} elseif ($page == 'dashboard') {

    if (!isset($_SESSION['user_id'])) {
        header("Location: ?page=login");
        exit;
    }

    include "app/views/seeker/dashboard.php";

} elseif ($page == 'edit_profile') {

    if (!isset($_SESSION['user_id'])) {
        header("Location: ?page=login");
        exit;
    }

    include "app/views/seeker/edit_profile.php";

} elseif ($page == 'jobs') {

    if (!isset($_SESSION['user_id'])) {
        header("Location: ?page=login");
        exit;
    }

    $sql = "SELECT jobs.*, employer_profiles.company_name
            FROM jobs
            JOIN employer_profiles ON jobs.employer_id = employer_profiles.id
            WHERE jobs.status = 'active'
            ORDER BY jobs.created_at DESC";

    $jobs_result = $conn->query($sql);

    include "app/views/seeker/jobs.php";
} elseif ($page == 'job_detail') {

    if (!isset($_SESSION['user_id'])) {
        header("Location: ?page=login");
        exit;
    }

    $job_id = $_GET['id'];

    $sql = "SELECT jobs.*, employer_profiles.company_name, categories.name AS category_name
            FROM jobs
            JOIN employer_profiles ON jobs.employer_id = employer_profiles.id
            JOIN categories ON jobs.category_id = categories.id
            WHERE jobs.id = ?";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $job_id);
    $stmt->execute();

    $result = $stmt->get_result();
    $job = $result->fetch_assoc();

    include "app/views/seeker/job_detail.php";
    } elseif ($page == 'my_applications') {

    if (!isset($_SESSION['user_id'])) {
        header("Location: ?page=login");
        exit;
    }

    $user_id = $_SESSION['user_id'];

    $sql = "SELECT applications.*, jobs.title, employer_profiles.company_name
            FROM applications

            JOIN seeker_profiles 
            ON applications.seeker_id = seeker_profiles.id

            JOIN jobs 
            ON applications.job_id = jobs.id

            JOIN employer_profiles 
            ON jobs.employer_id = employer_profiles.id

            WHERE seeker_profiles.user_id = ?

            ORDER BY applications.applied_at DESC";

    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $user_id);
    $stmt->execute();

    $applications_result = $stmt->get_result();

    include "app/views/seeker/my_applications.php";
    } elseif ($page == 'saved_jobs') {

    if (!isset($_SESSION['user_id'])) {
        header("Location: ?page=login");
        exit;
    }

    $user_id = $_SESSION['user_id'];

    $sql = "SELECT saved_jobs.id AS saved_id,
                   saved_jobs.job_id,
                   jobs.title,
                   jobs.location,
                   jobs.job_type,
                   employer_profiles.company_name

            FROM saved_jobs

            JOIN jobs
            ON saved_jobs.job_id = jobs.id

            JOIN employer_profiles
            ON jobs.employer_id = employer_profiles.id

            WHERE saved_jobs.user_id = ?";

    $stmt = $conn->prepare($sql);

    $stmt->bind_param("i", $user_id);

    $stmt->execute();

    $saved_jobs_result = $stmt->get_result();

    include "app/views/seeker/saved_jobs.php";
} elseif ($page == 'ajax_filter_jobs') {

    $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
    $location = isset($_GET['location']) ? $_GET['location'] : '';
    $job_type = isset($_GET['job_type']) ? $_GET['job_type'] : '';
    $experience_level = isset($_GET['experience_level']) ? $_GET['experience_level'] : '';

    $sql = "SELECT jobs.*, employer_profiles.company_name
            FROM jobs
            JOIN employer_profiles 
            ON jobs.employer_id = employer_profiles.id
            WHERE jobs.status = 'active'";

    if (!empty($keyword)) {
        $sql .= " AND (
                    jobs.title LIKE '%$keyword%' OR
                    jobs.description LIKE '%$keyword%' OR
                    employer_profiles.company_name LIKE '%$keyword%'
                  )";
    }

    if (!empty($location)) {
        $sql .= " AND jobs.location LIKE '%$location%'";
    }

    if (!empty($job_type)) {
        $sql .= " AND jobs.job_type = '$job_type'";
    }

    if (!empty($experience_level)) {
        $sql .= " AND jobs.experience_level = '$experience_level'";
    }

    $sql .= " ORDER BY jobs.created_at DESC";

    $result = $conn->query($sql);

    if ($result->num_rows > 0) {

        while ($job = $result->fetch_assoc()) {

            echo '
            <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">

                <h3>' . $job['title'] . '</h3>

                <p><strong>Company:</strong> ' . $job['company_name'] . '</p>

                <p><strong>Location:</strong> ' . $job['location'] . '</p>

                <p><strong>Type:</strong> ' . $job['job_type'] . '</p>

                <p><strong>Experience:</strong> ' . $job['experience_level'] . '</p>

                <a href="?page=job_detail&id=' . $job['id'] . '">
                    View Details
                </a>

                |

                <a href="?page=save_job&id=' . $job['id'] . '">
                    Save Job
                </a>

            </div>
            ';
        }

    } else {

        echo "<p>No jobs found.</p>";
    }

    exit;
} elseif ($page == 'job_alerts') {

    if (!isset($_SESSION['user_id'])) {
        header("Location: ?page=login");
        exit;
    }

    $user_id = $_SESSION['user_id'];

    $seeker_sql = "SELECT id FROM seeker_profiles WHERE user_id = ?";
    $seeker_stmt = $conn->prepare($seeker_sql);
    $seeker_stmt->bind_param("i", $user_id);
    $seeker_stmt->execute();
    $seeker_result = $seeker_stmt->get_result();
    $seeker = $seeker_result->fetch_assoc();
    $seeker_id = $seeker['id'];

    $categories_result = $conn->query("SELECT * FROM categories");

    $alerts_sql = "SELECT * FROM job_alerts WHERE seeker_id = ? ORDER BY created_at DESC";
    $alerts_stmt = $conn->prepare($alerts_sql);
    $alerts_stmt->bind_param("i", $seeker_id);
    $alerts_stmt->execute();
    $alerts_result = $alerts_stmt->get_result();

    include "app/views/seeker/job_alerts.php";

} elseif ($page == 'delete_alert') {

    if (!isset($_SESSION['user_id'])) {
        header("Location: ?page=login");
        exit;
    }

    $alert_id = $_GET['id'];

    $sql = "DELETE FROM job_alerts WHERE id = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $alert_id);
    $stmt->execute();

    header("Location: ?page=job_alerts");
    exit;
} else {

    include "app/views/auth/login.php";
}
?>