<!DOCTYPE html>
<html>
<head>
    <title>Employer Login</title>
</head>
<body>

<h2>Employer Login</h2>

<form action="../../controllers/LoginController.php" method="POST">

    <input type="hidden" name="action" value="login">

    Email:<br>
    <input type="email" name="email"><br><br>

    Password:<br>
    <input type="password" name="password"><br><br>

    <button type="submit">Login</button>

</form>

<a href="register.php">Register</a>

</body>
</html>