<?php
include 'db.php';
session_start();
if($_SERVER['REQUEST_METHOD']=="POST"){
    $name=$_POST['name'];
    $pass=$_POST['pass'];
    $sql=$conn->prepare('select password from employee where Name=?');
    $sql->bind_param('s',$name);
    $sql->execute();
    $sql->bind_result($password1);
    $sql->fetch();
    if(password_verify($pass,$password1)){
        $_SESSION['name']=$name;
        header('location:home.php');
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Login Form</h1>
    <form method="post">
        <label>Name :</label>
        <input type="text" name="name"><br><br>
         <label>Password :</label>
        <input type="password" name="pass"><br><br>
        <button type="submit">Submit</button>
    </form>
</body>
</html>