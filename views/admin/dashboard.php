<?php include __DIR__.'/header.php'; include __DIR__.'/menu.php'; ?>

<h2>Dashboard</h2>

<div class="stats-grid">

  <div class="stat-card">
    <div class="stat-icon blue">👥</div>
    <div class="stat-info">
      <div class="stat-value"><?php echo $totalUsers; ?></div>
      <div class="stat-label">Total Users</div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon green">💼</div>
    <div class="stat-info">
      <div class="stat-value"><?php echo $totalJobs; ?></div>
      <div class="stat-label">Active Jobs</div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon purple">🗂️</div>
    <div class="stat-info">
      <div class="stat-value"><?php echo $totalCategories; ?></div>
      <div class="stat-label">Categories</div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon orange">⏳</div>
    <div class="stat-info">
      <div class="stat-value"><?php echo $pendingVerifications; ?></div>
      <div class="stat-label">Pending Verification</div>
    </div>
  </div>

  <div class="stat-card">
    <div class="stat-icon red">🚨</div>
    <div class="stat-info">
      <div class="stat-value"><?php echo $openComplaints; ?></div>
      <div class="stat-label">Open Complaints</div>
    </div>
  </div>

</div>

<?php include __DIR__.'/footer.php'; ?>
