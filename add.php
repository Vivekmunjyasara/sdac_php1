<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
     <h1>ADD USER</h1>
    <form method="post">
        <label>Username :</label>
        <input type="text" name="username"><br><br>
        <label>Email :</label>
        <input type="email" name="email"><br><br>
        <label>Salary :</label>
        <input type="number" name="sal"><br><br>
        <label>Hobby :</label>
        <input type="text" name="hobby"><br><br>
        <button type="submit">Submit</button>
    </form>
</body>
</html>
<?php
include 'db.php';
if($_SERVER['REQUEST_METHOD']=="POST"){
    $username=$_POST['username'];
    $email=$_POST['email'];
    $sal=$_POST['sal'];
    $hobby=$_POST['hobby'];
    $sql=$conn->prepare('insert into user(username,email,sal,hobby) values(?,?,?,?)');
    $sql->bind_param('ssis',$username,$email,$sal,$hobby);
    if($sql->execute()){
        header('location:home.php');
    }
}
?>