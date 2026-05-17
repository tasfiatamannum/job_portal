<!DOCTYPE html>
<html>
<head>
    <title>Saved Jobs</title>
</head>
<body>

<h2>Saved Jobs</h2>

<?php if ($saved_jobs_result->num_rows > 0) { ?>

    <?php while ($job = $saved_jobs_result->fetch_assoc()) { ?>

        <div style="border:1px solid #ccc; padding:10px; margin-bottom:10px;">

            <h3><?php echo $job['title']; ?></h3>

            <p>
                <strong>Company:</strong>
                <?php echo $job['company_name']; ?>
            </p>

            <p>
                <strong>Location:</strong>
                <?php echo $job['location']; ?>
            </p>

            <p>
                <strong>Job Type:</strong>
                <?php echo $job['job_type']; ?>
            </p>

            <a href="?page=job_detail&id=<?php echo $job['job_id']; ?>">
                View Details
            </a>

            |

            <a href="?page=unsave_job&id=<?php echo $job['saved_id']; ?>">
                Remove
            </a>

        </div>

    <?php } ?>

<?php } else { ?>

    <p>No saved jobs found.</p>

<?php } ?>

<br>

<a href="?page=dashboard">Back to Dashboard</a>

</body>
</html>