<!DOCTYPE html>
<html>
<head>
    <title>Login - Nimo's Repair Workshop</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

<form action="authenticate.php" method="POST">

    <h2>Login</h2>

    <input type="text"
           name="username"
           placeholder="Username"
           required>

    <input type="password"
           name="password"
           placeholder="Password"
           required>

    <button type="submit">Login</button>

</form>

</body>
</html>