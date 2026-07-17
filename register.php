<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Register Form</h1>
    <form method="post">
        <label>Name :</label>
        <input type="text" name="name"><br><br>
        <label>Email :</label>
        <input type="email" name="email"><br><br>
        <label>Age :</label>
        <input type="number" name="age"><br><br>
        <label>Password :</label>
        <input type="password" name="pass"><br><br>
        <button type="submit">Submit</button>
    </form>
</body>
</html>
<?php
include 'db.php';
if($_SERVER['REQUEST_METHOD']=="POST"){
    $name=$_POST['name'];
    $email=$_POST['email'];
    $age=$_POST['age'];
    $password=password_hash($_POST['pass'],PASSWORD_BCRYPT);
    $sql=$conn->prepare('insert into employee(Name,email,age,password) values(?,?,?,?)');
    $sql->bind_param('ssis',$name,$email,$age,$password);
    if($sql->execute()){
        header('location:login.php');
    }
}

?>