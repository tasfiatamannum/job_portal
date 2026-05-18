<?php include __DIR__ . '/header.php'; ?>
<?php include __DIR__ . '/menu.php'; ?>

<h2>Monthly Report</h2>

<div class="card">
    <p><strong>Total Users:</strong> <?php echo $totalUsers; ?></p>
    <p><strong>Active Jobs:</strong> <?php echo $totalJobs; ?></p>
    <p><strong>Total Categories:</strong> <?php echo $totalCategories; ?></p>
    <p><strong>Open Complaints:</strong> <?php echo $openComplaints; ?></p>
    <p><strong>Pending Verification Requests:</strong> <?php echo $pendingVerifications; ?></p>

    <hr>

    <p>
        Press <strong>Ctrl + P</strong> and choose
        <strong>Save as PDF</strong> to export this report.
    </p>
</div>

<?php include __DIR__ . '/footer.php'; ?>