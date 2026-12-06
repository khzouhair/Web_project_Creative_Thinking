<?php
$connection = mysqli_connect("localhost:3306", "root", "", "creative_thinking");

if(isset($_POST["addclient"])) {
    $firstname = $_POST["firstName"];
    $lastname = $_POST["lastName"];
    $email = $_POST["email"]; 
    $tele = $_POST["tele"];
   mysqli_query($connection, "INSERT INTO client(firstname, lastname, email,phone) VALUES('$firstname','$lastname', '$email', '$tele')");
   echo "<script>window.history.back();</script>";
}

if(isset($_POST["deleteclient"])) {
    $firstname = $_POST["firstName"];
    $lastname = $_POST["lastName"];
    $email = $_POST["email"]; 
    $tele = $_POST["tele"];
   mysqli_query($connection, "DELETE FROM client WHERE firstname='$firstname' AND lastname='$lastname' AND email='$email' AND phone='$tele'");
   echo "<script>window.history.back();</script>";
}
if(isset($_POST["modifyclient"])) {
    $firstname = $_POST["firstName"];
    $lastname = $_POST["lastName"];
    $email = $_POST["email"]; 
    $tele = $_POST["tele"];
   mysqli_query($connection, "UPDATE client SET firstname='$firstname', lastname='$lastname', phone='$tele' WHERE email='$email'");
   echo "<script>window.history.back();</script>";
}

?>