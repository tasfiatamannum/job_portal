<!DOCTYPE html>
<html>
<head>
    <title>Create Job</title>
</head>
<body>

<h2>Create Job</h2>

<form action="../../controllers/EmployerController.php"
method="POST">

<input type="hidden"
name="action"
value="create_job">

Title:<br>
<input type="text" name="title"><br><br>

Description:<br>
<textarea name="description"></textarea><br><br>

Salary Min:<br>
<input type="number" name="salary_min"><br><br>

Salary Max:<br>
<input type="number" name="salary_max"><br><br>

Location:<br>
<input type="text" name="location"><br><br>

Deadline:<br>
<input type="date" name="deadline"><br><br>

Status:<br>
<select name="status">
<option value="active">Active</option>
<option value="draft">Draft</option>
</select>

<br><br>

<button type="submit">
Create Job
</button>
<br><br>
</form>

<a href="dashboard.php">
<button>Home</button>
</a>

</body>
</html>