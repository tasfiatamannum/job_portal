<!DOCTYPE html>
<html>
<head>
    <title>Dashboard</title>
</head>
<body>

<h1>Welcome <?php echo $_SESSION['name']; ?></h1>

<h3>Job Seeker Dashboard</h3>

<ul>
    <li><a href="?page=edit_profile">Edit Profile</a></li>
    <li><a href="?page=jobs">Browse Jobs</a></li>
    <li><a href="?page=my_applications">My Applications</a></li>
    <li><a href="?page=saved_jobs">Saved Jobs</a></li>
    <li><a href="?page=job_alerts">Job Alerts</a></li>
    <li>Messages</li>
    <li>Complaints</li>
</ul>

<a href="?page=logout">Logout</a>

</body>
</html>