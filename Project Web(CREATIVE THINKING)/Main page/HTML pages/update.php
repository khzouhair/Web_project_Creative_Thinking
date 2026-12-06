<?php
/*include('../../Main pages/HTML pages/mysql_connect.php');*/
$connexion = mysqli_connect("localhost:3307", "root", "", "creative_thinking");

$EMAIL = $_POST['id'];
echo $EMAIL;
if(isset($_POST['update'])){
    $FIRSTNAME = $_POST['firstname'];
    $LASTNAME = $_POST['lastname'];
    /*$PHONE = $_POST['phone'];*/
    $EMAIL1 = $_POST['inputEmail'];
   /* $PASSWORD = $_POST['password'];
    /*$IMAGE = $_FILES['image'];
    $image_location = $_FILES['image']['tmp_name'];
    $image_name = $_FILES['image']['name'];
    $image_up = "images/".$image_name;*/
    $update = "UPDATE client SET firstname='$FIRSTNAME' , lastname='$LASTNAME' , email='$EMAIL1' where email='$EMAIL'";
    mysqli_query($connexion, $update);
    /*if(move_uploaded_file($image_location, 'images/'.$image_name)){
        echo "<script>alert('1')</script>";
    }else {
        echo "<script>alert('Error!')</script>";
    }*/
}

?>