<?php include "db.php"; ?>

<!DOCTYPE html>
<html>
<head>
<title>User Registration</title>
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

<h2>User Registration</h2>

<form class="kl" action="register_process.php" method="POST">

<label>Full Name</label>
<input type="text" name="fullname" required>

<label>Email</label>
<input type="email" name="email" required>

<label>Password</label>
<input type="password" name="password" required>

<button type="submit">Register</button>

</form>

<p>Already have an account? <a href="login.php">Login</a></p>

</body>
</html>