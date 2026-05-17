<!DOCTYPE html>
<html>
<head>
    <title>Employer Register</title>
</head>
<body>

<h2>Employer Register</h2>

<form action="../../controllers/LoginController.php" method="POST">

    <input type="hidden" name="action" value="register">

    Name:<br>
    <input type="text" name="name"><br><br>

    Email:<br>
    <input type="email" name="email"><br><br>

    Phone:<br>
    <input type="text" name="phone"><br><br>

    Password:<br>
    <input type="password" name="password"><br><br>

    <button type="submit">Register</button>

</form>

<a href="login.php">Login</a>

</body>
</html>