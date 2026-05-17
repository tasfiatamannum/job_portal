<!DOCTYPE html>
<html>
<head>
    <title>Browse Jobs</title>
    <script src="public/js/job_filter.js"></script>
</head>
<body>

<h2>Browse Jobs</h2>

<input type="text" id="keyword" placeholder="Search keyword" onkeyup="filterJobs()">

<input type="text" id="location" placeholder="Location" onkeyup="filterJobs()">

<select id="job_type" onchange="filterJobs()">
    <option value="">All Job Types</option>
    <option value="full-time">Full Time</option>
    <option value="part-time">Part Time</option>
    <option value="remote">Remote</option>
    <option value="contract">Contract</option>
</select>

<select id="experience_level" onchange="filterJobs()">
    <option value="">All Experience</option>
    <option value="entry">Entry</option>
    <option value="mid">Mid</option>
    <option value="senior">Senior</option>
</select>

<hr>

<div id="jobs_list">

<?php if ($jobs_result->num_rows > 0) { ?>

    <?php while ($job = $jobs_result->fetch_assoc()) { ?>

        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">
            <h3><?php echo $job['title']; ?></h3>

            <p><strong>Company:</strong> <?php echo $job['company_name']; ?></p>
            <p><strong>Location:</strong> <?php echo $job['location']; ?></p>
            <p><strong>Type:</strong> <?php echo $job['job_type']; ?></p>
            <p><strong>Experience:</strong> <?php echo $job['experience_level']; ?></p>
            <p><strong>Salary:</strong> <?php echo $job['salary_min']; ?> - <?php echo $job['salary_max']; ?></p>

            <a href="?page=job_detail&id=<?php echo $job['id']; ?>">View Details</a>
            |
            <a href="?page=save_job&id=<?php echo $job['id']; ?>">Save Job</a>
        </div>

    <?php } ?>

<?php } else { ?>

    <p>No active jobs found.</p>

<?php } ?>

</div>

<br>
<a href="?page=dashboard">Back to Dashboard</a>

</body>
</html>