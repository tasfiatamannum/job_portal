<?php include __DIR__ . '/header.php'; ?>
<?php include __DIR__ . '/menu.php'; ?>

<h2>Platform Policies</h2>

<div class="card">
    <form method="post" action="index.php?action=savePolicies">

        <label>Maximum Jobs Per Employer</label>
        <input type="number"
               name="max_jobs"
               value="<?php echo $policy['max_jobs_per_employer']; ?>"
               required>

        <label>Maximum Applications Per Seeker</label>
        <input type="number"
               name="max_applications"
               value="<?php echo $policy['max_applications_per_seeker']; ?>"
               required>

        <label>Resume Visibility Default</label>
        <input type="text"
               name="visibility"
               value="<?php echo $policy['resume_visibility_default']; ?>"
               required>

        <button type="submit">Save Policies</button>
    </form>
</div>

<?php include __DIR__ . '/footer.php'; ?>