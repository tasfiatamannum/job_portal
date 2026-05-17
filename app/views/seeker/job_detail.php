<!DOCTYPE html>
<html>
<head>
    <title>Job Details</title>
</head>
<body>

<h2><?php echo $job['title']; ?></h2>

<p><strong>Company:</strong> <?php echo $job['company_name']; ?></p>
<p><strong>Category:</strong> <?php echo $job['category_name']; ?></p>
<p><strong>Location:</strong> <?php echo $job['location']; ?></p>
<p><strong>Job Type:</strong> <?php echo $job['job_type']; ?></p>
<p><strong>Experience:</strong> <?php echo $job['experience_level']; ?></p>
<p><strong>Salary:</strong> <?php echo $job['salary_min']; ?> - <?php echo $job['salary_max']; ?></p>
<p><strong>Deadline:</strong> <?php echo $job['deadline']; ?></p>

<h3>Description</h3>
<p><?php echo $job['description']; ?></p>

<h3>Requirements</h3>
<p><?php echo $job['requirements']; ?></p>

<h3>Benefits</h3>
<p><?php echo $job['benefits']; ?></p>

<hr>

<h3>Apply for this Job</h3>

<form method="POST">
    <input type="hidden" name="job_id" value="<?php echo $job['id']; ?>">

    <label>Cover Letter</label><br>
    <textarea name="cover_letter" required></textarea><br><br>

    <button type="submit" name="apply_job">Apply Now</button>
</form>

<br>

<a href="?page=jobs">Back to Jobs</a>

</body>
</html>