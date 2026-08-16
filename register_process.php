<?php

include "db.php";

$fullname = $_POST['fullname'];
$email = $_POST['email'];
$password = password_hash($_POST['password'], PASSWORD_DEFAULT);

$sql = "INSERT INTO users(fullname,email,password)
VALUES('$fullname','$email','$password')";

if(mysqli_query($conn,$sql)){
    echo "<script>
    alert('Registration Successful');
    window.location.href='login.php';
    </script>";
}else{
    echo "Error: ".mysqli_error($conn);
}

?>