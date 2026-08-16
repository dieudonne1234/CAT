<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Fire Reporting & Management System</title>
<link rel="stylesheet" href="style.css">

<head>
<title>User Login</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<header>
<h1>Online Fire Reporting System</h1>
<nav>
<a href="index.html">Home</a>
<a href="register.php">Report Fire</a>
<a href="about.html">About</a>
<a href="services.html">Services</a>
<a href="contact.html">Contact Us</a>

</nav>
</header>


<h2>User Login</h2>

<form class="kl" action="login_process.php" method="POST">

<label>Email</label>
<input type="email" name="email" required>

<label>Password</label>
<input type="password" name="password" required>

<button type="submit">Login</button>

</form>

<p>Don't have an account? <a href="register.php">Register</a></p>

</body>
</html>