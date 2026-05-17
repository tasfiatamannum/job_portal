<!DOCTYPE html>
<html>
<head>
    <title>Profile</title>
</head>
<body>

<h2>Company Profile</h2>

<form
action="../../controllers/EmployerController.php"
method="POST"
enctype="multipart/form-data"
>

<input type="hidden"
name="action"
value="save_profile">

Company Name:<br>
<input type="text"
name="company_name"><br><br>

Industry:<br>
<input type="text"
name="industry"><br><br>

Company Size:<br>
<input type="text"
name="company_size"><br><br>

Website:<br>
<input type="text"
name="website"><br><br>

Address:<br>
<textarea
name="address">
</textarea><br><br>

Logo:<br>
<input type="file"
name="logo"><br><br>

<button type="submit">
Save Profile
</button>
<br><br>

<a href="dashboard.php">
<button>Home</button>
</a>
<br><br>
</form>

</body>
</html>