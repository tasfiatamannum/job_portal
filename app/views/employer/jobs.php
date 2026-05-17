<?php

session_start();

if(!isset($_SESSION['user_id'])){
    header("Location: ../login/login.php");
    exit();
}

include("../../../config/database.php");

$id = $_SESSION['user_id'];

$stmt = $conn->prepare(
"SELECT * FROM jobs
WHERE employer_id=?"
);

$stmt->bind_param("i", $id);

$stmt->execute();

$result = $stmt->get_result();

include("../layouts/header.php");

?>

<h2>My Jobs</h2>

<table border="1" cellpadding="10">

<tr>

<th>Title</th>

<th>Salary Min</th>

<th>Salary Max</th>

<th>Deadline</th>

<th>Status</th>

<th>Action</th>

</tr>

<?php while($row = $result->fetch_assoc()){ ?>

<tr id="row<?php echo $row['id']; ?>">

<td>
<?php echo $row['title']; ?>
</td>

<td>
<?php echo $row['salary_min']; ?>
</td>

<td>
<?php echo $row['salary_max']; ?>
</td>

<td>
<?php echo $row['deadline']; ?>
</td>

<td>
<?php echo $row['status']; ?>
</td>

<td>

<button
onclick="deleteJob(<?php echo $row['id']; ?>)">
Delete
</button>

</td>

</tr>

<?php } ?>

</table>

<script src="../../../public/ajax.js"></script>

<br><br>

<a href="dashboard.php">
<button>Home</button>
</a>

<?php

include("../layouts/footer.php");

?>