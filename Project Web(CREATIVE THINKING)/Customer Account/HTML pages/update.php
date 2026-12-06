<?php
/*include('mysql_connect.php');*/
include('mysql_connect.php'); 
$EMAIL = $_GET['id'];
if(isset($_POST['update'])){
   
    $FIRSTNAME = $_POST['firstname'];
    $LASTNAME = $_POST['lastname'];
   /* $PHONE = $_POST['phone'];*/
    $PHONE = $_POST['phone'];
   /* $PASSWORD = $_POST['password'];
    /*$IMAGE = $_FILES['image'];
    $image_location = $_FILES['image']['tmp_name'];
    $image_name = $_FILES['image']['name'];
    $image_up = "images/".$image_name;*/
    $update = "UPDATE client SET firstname='$FIRSTNAME' , lastname='$LASTNAME' , phone='$PHONE' where email='$EMAIL'";
    mysqli_query($connexion, $update);
    /*if(move_uploaded_file($image_location, 'images/'.$image_name)){
        echo "<script>alert('1')</script>";
    }else {
        echo "<script>alert('Error!')</script>";
    }*/
}

/*if(isset($_POST['updatePhoto'])){
   // $EMAIL=$_GET['ID'];
    $IMAGE = $_FILES['photo'];
    $image_location = $_FILES['photo']['tmp_name'];
    $image_name = $_FILES['photo']['name'];
    $image_up = "image/".$image_name;
    $update = "UPDATE client SET photo='$image_up' where email='$EMAIL'";
    mysqli_query($connexion, $update);
    if(move_uploaded_file($image_location, 'images/'.$image_name)){
        echo "<script>alert('1')</script>";
    }else {
        echo "<script>alert('Error!')</script>";
    }
}*/

?>

?>