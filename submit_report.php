<?php

include "db.php";

$name = $_POST['name'];
$location = $_POST['location'];
$type = $_POST['fire_type'];
$description = $_POST['description'];

$sql = "INSERT INTO reports(name, location, fire_type, description)
VALUES('$name','$location','$type','$description')";

if(mysqli_query($conn, $sql)){
    
    echo "<script>
    alert('Fire Report Submitted Successfully');
    window.location.href='index.php';
    </script>";

}else{
    echo "Error: " . mysqli_error($conn);
}

?>