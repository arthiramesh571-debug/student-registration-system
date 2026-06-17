<!DOCTYPE html>
<html>

<head>

<title>Student Registration Form</title>

<style>

body{
font-family: Arial;
}

.container{
width:400px;
margin:50px auto;
border:2px solid black;
padding:25px;
border-radius:8px;
}

h2{
text-align:center;
font-weight:bold;
margin-bottom:25px;
}

label{
font-weight:bold;
}

input{
width:100%;
padding:8px;
margin-top:5px;
margin-bottom:15px;
box-sizing:border-box;
}
button{
padding:12px 20px;
border:2px solid black;
cursor:pointer;
color:black;
font-weight:bold;
font-size:16px;
margin-right:12px;
border-radius:5px;
}

button:nth-child(1){
background-color:green;
}

button:nth-child(2){
background-color:orange;
}

button:nth-child(3){
background-color:red;
}

</style>

</head>

<body>

<div class="container">

<h2>Student Registration Form</h2>

<form method="POST">

<label>Student ID</label><br>
<input type="number" name="id">

<label>Student Name</label><br>
<input type="text" name="name">

<label>Department</label><br>
<input type="text" name="department">

<label>Email</label><br>
<input type="email" name="email">

<label>Phone Number</label><br>
<input type="text" name="phone">

<button type="submit" formaction="insert.php">Insert</button>

<button type="submit" formaction="update.php">Update</button>

<button type="submit" formaction="delete.php">Delete</button>

</form>

</div>

</body>

</html>