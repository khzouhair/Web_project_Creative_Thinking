

<?php
 $connexion = mysqli_connect("localhost", "root", "", "creative_thinking");
 if (!$connexion) {
     die("Connection failed: " . mysqli_connect_error());
 }
/*if(mysqli_connect_errno()){
    echo "Failed to connect: " . mysqli_connect_error();
    exit();
}
echo "Connection success!";*/
?>