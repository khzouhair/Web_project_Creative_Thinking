
<?php
/*include('mysql_connect.php');*/
include('mysql_connect.php'); 
$ID = $_POST['ID'];
echo $ID;
$result = mysqli_query($connexion, "SELECT * FROM project WHERE id_client=$ID");
echo "<div class='row'>";
while($row = mysqli_fetch_array($result)){
        echo " <div class='row'>
        <div class='col-3 bg-light  border p-2 border-info text-center font-weight-bold'>Projects</div>
        <div class='col-3 bg-light  border p-2 border-info text-center font-weight-bold'>Design</div>
        <div class='col-3 bg-light  border p-2 border-info text-center font-weight-bold'>Team</div>
        <div class='col-3 bg-light  border p-2 border-info text-center font-weight-bold'>Status</div>
      </div> 
    ";
    }
echo "</div>";
?>
<!--div class='card' style='width: 15rem;'>
           <div class='card-body'>
             <h5 class='card-title'>{$row['budget']}</h5>
             <p class='card-text'>{$row['id_client']}</p>
           </div>
           </div-->