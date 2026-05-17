<!DOCTYPE html>
<html>
<head>
    <title>Job Alerts</title>
</head>
<body>

<h2>Create Job Alert</h2>

<form method="POST">

    <label>Keyword</label><br>
    <input type="text" name="keyword"><br><br>

    <label>Category</label><br>
    <select name="category_id">
        <option value="">Any Category</option>
        <?php while ($category = $categories_result->fetch_assoc()) { ?>
            <option value="<?php echo $category['id']; ?>">
                <?php echo $category['name']; ?>
            </option>
        <?php } ?>
    </select><br><br>

    <label>Location</label><br>
    <input type="text" name="location"><br><br>

    <label>Job Type</label><br>
    <select name="job_type">
        <option value="">Any Type</option>
        <option value="full-time">Full Time</option>
        <option value="part-time">Part Time</option>
        <option value="remote">Remote</option>
        <option value="contract">Contract</option>
    </select><br><br>

    <button type="submit" name="create_alert">Create Alert</button>

</form>

<hr>

<h2>My Job Alerts</h2>

<?php if ($alerts_result->num_rows > 0) { ?>

    <table border="1" cellpadding="10">
        <tr>
            <th>Keyword</th>
            <th>Location</th>
            <th>Job Type</th>
            <th>Created At</th>
            <th>Action</th>
        </tr>

        <?php while ($alert = $alerts_result->fetch_assoc()) { ?>
            <tr>
                <td><?php echo $alert['keyword']; ?></td>
                <td><?php echo $alert['location']; ?></td>
                <td><?php echo $alert['job_type']; ?></td>
                <td><?php echo $alert['created_at']; ?></td>
                <td>
                    <a href="?page=delete_alert&id=<?php echo $alert['id']; ?>">
                        Delete
                    </a>
                </td>
            </tr>
        <?php } ?>
    </table>

<?php } else { ?>

    <p>No job alerts found.</p>

<?php } ?>

<br>
<a href="?page=dashboard">Back to Dashboard</a>

</body>
</html>