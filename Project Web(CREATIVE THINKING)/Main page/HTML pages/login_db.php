<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>login</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="h-screen bg-green flex flex-col justify-center">
<?php
include('mysql_connect.php'); 
$data = mysqli_query($connexion, "SELECT email, password FROM login");
if(isset($_POST['login'])){
    $EMAIL = $_POST['email'];
    $PASSWORD = $_POST['password'];
    while($row = mysqli_fetch_array($data)){
        if($row['email']==$EMAIL && $row['password']==$PASSWORD){

            /*header('location: ../../Customer Account/HTML pages/customerAccount.php')? ;*/
            echo "<center>
            <!--input type='text' name='ID' class='hidden' value = '{$row['email']}'-->
            <a href='../../Customer Account/HTML pages/customerAccount.php? id={$row['email']}' style='background-color: #080780;padding:20px;color:white;text-decoration:none;font-size:20px;'>click here to continue</a></center>";
        }
    }
}

?>
</body>
</html>



