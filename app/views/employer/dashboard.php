<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: ../login/login.php");
}

include("../layouts/header.php");

?>

<h2>Employer Dashboard</h2>

<p>Welcome Employer</p>

<br>

<a href="profile.php">
Company Profile
</a>

<br><br>

<a href="create_job.php">
Create Job
</a>

<br><br>

<a href="jobs.php">
Manage Jobs
</a>

<br><br>

<a href="applications.php">
Applications
</a>

<br><br>

<a href="analytics.php">
Analytics
</a>

<br><br>

<a href="complaints.php">
Complaints
</a>

<br><br>

<a href="../../../public/logout.php">
Logout
</a>

<?php

include("../layouts/footer.php");

?>