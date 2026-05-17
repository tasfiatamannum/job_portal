<?php

include("../../../config/database.php");

$jobs = $conn->query(
"SELECT * FROM jobs"
)->num_rows;

$applications = $conn->query(
"SELECT * FROM applications"
)->num_rows;

?>

<!DOCTYPE html>
<html>
<head>
<title>Analytics</title>
</head>
<body>

<h2>Analytics</h2>

<p>Total Jobs:
<?php echo $jobs; ?>
</p>

<p>Total Applications:
<?php echo $applications; ?>
</p>
<br><br>

<a href="dashboard.php">
<button>Home</button>
</a>

</body>
</html>