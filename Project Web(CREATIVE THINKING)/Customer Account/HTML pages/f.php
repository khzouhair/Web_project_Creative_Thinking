<?php 
include('mysql_connect.php'); 
/*$updatte = "SELECT * FROM client where ID=$EMAIL";

mysqli_query($connexion, $updatte);

/*$row = mysqli_fetch_array(mysqli_query($connexion, $updatte));
echo "<center>
         <h5 class='card-title'>{$row['lastname']}</h5>
         <p class='card-text'>{$row['email']}</p>           
       </center>";*/
if(isset($_POST['save'])){
    $ID = $_POST['ID'];
    $FIRSTNAME = $_POST['newfirstname'];
    //$LASTNAME = $_POST['lastname'];
   /* $PHONE = $_POST['phone'];*/
   // $EMAIL1 = $_POST['inputEmail'];
    $update = "UPDATE client SET firstname='$FIRSTNAME' where ID= $ID";
    mysqli_query($connexion, $update);
   
}

if(isset($_POST['save1'])){
    $ID = $_POST['ID'];
    $LASTNAME = $_POST['newlastname'];
    //$LASTNAME = $_POST['lastname'];
   /* $PHONE = $_POST['phone'];*/
   // $EMAIL1 = $_POST['inputEmail'];
    $update = "UPDATE client SET lastname='$LASTNAME' where ID= $ID";
    mysqli_query($connexion, $update);
   
}

if(isset($_POST['save2'])){
    $ID = $_POST['ID'];
    //$PHONE = $_POST['phone'];
    //$LASTNAME = $_POST['lastname'];
   /* $PHONE = $_POST['phone'];*/
    $PHONE = $_POST['phone'];
    $update = "UPDATE client SET phone='$PHONE' where ID= $ID";
   // $update2 = "UPDATE login SET email='$EMAIL' where ID= $ID";
    mysqli_query($connexion, $update);
   // mysqli_query($connexion, $update2);
   echo "document.getElementById('save2').onclick = function save2(){
    //document.getElementById('lastNameLabel').innerHTML = document.getElementById('newLastNameInput').value;
    cancel2();
};";
   
}

if(isset($_POST['save3'])){
    $EMAIL1 = $_POST['rowemail'];
    $PASSWORD = $_POST['password'];
    //$LASTNAME = $_POST['lastname'];
   /* $PHONE = $_POST['phone'];*/
   // $EMAIL1 = $_POST['inputEmail'];
    $update3 = "UPDATE login SET password='$PASSWORD' where email= '$EMAIL1'";
    mysqli_query($connexion, $update3);
   
   // echo "<center><a href='customerAccount.php? id={$EMAIL1}' style='background-color:green;padding:20px;color:white;text-decoration:none;font-size:20px;'>click here to continue</a></center>";

}

/*if(isset($_POST['updatePhoto'])){
     $EMAIL=$_POST['ID'];
     $IMAGE = $_FILES['photo'];
     $image_location = $_FILES['photo']['tmp_name'];
     $image_name = $_FILES['photo']['name'];
     $image_up = "image/".$image_name;
     $update = "INSERT INTO client (photo) VALUE ('$image_up') where ID=$EMAIL";
     mysqli_query($connexion, $update);
     if(move_uploaded_file($image_location, 'images/'.$image_name)){
         echo "<script>alert('1')</script>";
     }else {
         echo "<script>alert('Error!')</script>";
     }
 }*/
echo '<script>
window.history.back();
//window.location.reload();
</script>
';
/*echo '<script>document.getElementById("saveAll").onclick = function saveAll(){
    window.location.assign("customerAccount.php");
    document.getElementById("settings").classList.remove("hidden");
};</script>';*/
//header('location: customerAccount.php');
//echo "<a href='../../Customer Account/HTML pages/customerAccount.php id={$row['email']}' style='background-color:green;padding:20px;color:white;text-decoration:none;font-size:20px;'>click here to continue</a></center>";

//echo "<center><a href='f.php? id={$row['ID']}' style='background-color:green;padding:20px;color:white;text-decoration:none;font-size:20px;'>click here to continue</a></center>";
?>
