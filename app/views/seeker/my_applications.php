<!DOCTYPE html>
<html>
<head>
    <title>My Applications</title>
</head>
<body>

<h2>My Applications</h2>

<table border="1" cellpadding="10">

    <tr>
        <th>Job Title</th>
        <th>Company</th>
        <th>Status</th>
        <th>Applied At</th>
        <th>Action</th>
    </tr>

    <?php while ($application = $applications_result->fetch_assoc()) { ?>

        <tr>
            <td><?php echo $application['title']; ?></td>

            <td><?php echo $application['company_name']; ?></td>

            <td><?php echo $application['status']; ?></td>

            <td><?php echo $application['applied_at']; ?></td>

            <td><?php if ($application['status'] == 'submitted') { ?>
            <a href="?page=withdraw_application&id=<?php echo $application['id']; ?>">
             Withdraw
             </a>
            <?php } else { ?>Cannot Withdraw<?php } ?>
            </td>
        </tr>

    <?php } ?>

</table>

<br>

<a href="?page=dashboard">Back to Dashboard</a>

</body>
</html>