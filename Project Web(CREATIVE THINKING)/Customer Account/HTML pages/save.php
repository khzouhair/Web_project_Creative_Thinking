<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
<?php
include('mysql_connect.php'); 
$ID = $_POST['id'];
/*$data = mysqli_query($connexion, "SELECT FROM login");*/
/*if(isset($_POST['login'])){
   /* $EMAIL = $_POST['email'];
    $PASSWORD = $_POST['password'];
    while($row = mysqli_fetch_array($data)){
        if($row['email']==$EMAIL && $row['password']==$PASSWORD){*/

            /*header('location: ../../Customer Account/HTML pages/customerAccount.php');*/
            echo "<center><a href='f.php? id={$row['ID']}' style='background-color:green;padding:20px;color:white;text-decoration:none;font-size:20px;'>click here to continue</a></center>";

        
    

?>
</body>
</html>



