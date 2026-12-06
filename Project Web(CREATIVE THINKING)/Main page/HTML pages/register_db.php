<?php
include('mysql_connect.php');
/*if(isset($_POST['changePhotoButton'])){
    $image_name = $_FILES['image']['name'];
    $image_up = "../../Customer Account/Pictures".$image_name;
    $insert = "INSERT INTO client (photo) VALUES ('$image_up')";
    mysqli_query($connexion, $insert);
    echo "<script>window.history.back();</script>";
}*/
  

if(isset($_POST['register'])){
    $FIRSTNAME = $_POST['firstname'];
    $LASTNAME = $_POST['lastname'];
    $PHONE = $_POST['phone'];
    $EMAIL = $_POST['inputEmail'];
    $PASSWORD = $_POST['password'];
    $checkEmailQuery = "SELECT COUNT(*) AS emailCount FROM client WHERE email = '$EMAIL'";
    $result = mysqli_query($connexion, $checkEmailQuery);
    $row = mysqli_fetch_assoc($result);
    $emailCount = $row['emailCount'];
    if($emailCount == 0 ){
        $insert = "INSERT INTO client (firstname, lastname, email, phone) VALUES ('$FIRSTNAME', '$LASTNAME', '$EMAIL', '$PHONE')";
        mysqli_query($connexion, $insert);
        $insertLogin = "INSERT INTO login (email, password) VALUES ('$EMAIL', '$PASSWORD')";
        mysqli_query($connexion, $insertLogin);
    
    } else {
        echo "<script>alert('This email already exists. Please use another email.'); window.history.back();</script>";
    }        
    header('location: login.php');

}
?>