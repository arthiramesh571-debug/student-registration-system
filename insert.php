<?php

include "db.php";

$id = $_POST['id'];
$name = $_POST['name'];
$department = $_POST['department'];
$email = $_POST['email'];
$phone = $_POST['phone'];

$sql = "INSERT INTO students (name, department, email, phone) VALUES ( '$name', '$department', '$email', '$phone')";

if(mysqli_query($conn,$sql))
{
    echo "Data inserted sucessfully";
}
else
{
    echo "Error";
}

?>