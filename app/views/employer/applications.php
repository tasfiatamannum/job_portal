<?php

include("../../../config/database.php");

$result = $conn->query(
"SELECT * FROM applications"
);

?>

<!DOCTYPE html>
<html>
<head>
<title>Applications</title>
</head>
<body>

<h2>Applications</h2>

<table border="1">

<tr>
<th>ID</th>
<th>Status</th>
<th>Change</th>
</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr>

<td><?php echo $row['id']; ?></td>

<td id="status<?php echo $row['id']; ?>">
<?php echo $row['status']; ?>
</td>

<td>

<select onchange=
"changeStatus(this.value,
<?php echo $row['id']; ?>)">

<option>Choose</option>

<option value="reviewed">
Reviewed
</option>

<option value="shortlisted">
Shortlisted
</option>

<option value="interview">
Interview
</option>

<option value="rejected">
Rejected
</option>

</select>

</td>

</tr>

<?php } ?>

</table>

<script src="../../../public/ajax.js"></script>
<br><br>

<a href="dashboard.php">
<button>Home</button>
</a>
</body>
</html>