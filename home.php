<?php
include 'db.php';
session_start();
$result=$conn->query('select * from user');
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <a href="add.php" style="margin-left:35%;">Add</a>
    <a href="logout.php" style="margin-left:20%;">Logout</a>
    <h2>Hello <?php echo $_SESSION['name'] ?></h2>
    <table border=primary>
        <th>
            <tr>
                <td>Id</td>
                <td>UserName</td>
                <td>email</td>
                <td>Salary</td>
                <td>Hobby</td>
                <td>Action</td>
                <td>Action</td>
            <tr>
        </th>
            <tr>
                <?php
                while($row=$result->fetch_assoc()){ 
                ?>
                <td><?php echo $row['Id']?></td>
                <td><?php echo $row['username']?></td>
                <td><?php echo $row['email']?></td>
                <td><?php echo $row['sal']?></td>
                <td><?php echo $row['hobby']?></td>
                <td><a href="edit.php">Edit</a></td>
                <td><a href="delete.php">Delete</a></td>
            </tr>
            <?php
            }
            ?>
    </table>
</body>
</html>