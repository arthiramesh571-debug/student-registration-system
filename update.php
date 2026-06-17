<?php

include "db.php";

$id = $_POST['id'];
$name = $_POST['name'];
$department = $_POST['department'];
$email = $_POST['email'];
$phone = $_POST['phone'];

$sql = "UPDATE students SET name='$name', department='$department', email='$email', phone='$phone' WHERE id=$id";

if(mysqli_query($conn,$sql))
{
    echo "Data updated sucessfully";
}
else
{
    echo "Error";
}

?>    