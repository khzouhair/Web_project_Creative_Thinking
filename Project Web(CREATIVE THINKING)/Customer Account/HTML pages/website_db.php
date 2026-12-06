
<?php

include('mysql_connect.php'); 
if (!$connexion) {
        die("Connection failed: " . mysqli_connect_error());
    }
    $IDPROJECT = null;
    $IDPROJECT = null;
    if(isset($_POST['saveProject'])){  
        $ID = $_POST['ID'];     
        $TITLEPROJECT = $_POST['titleProject'];
        $TITLEPAGE = $_POST['titlePage'];
        $CONTENT = $_POST['content'];
        $START = date('Y-m-d', strtotime($_POST['start'])); 
        $END = date('Y-m-d', strtotime($_POST['end'])); 
        $DESCRIPTION = $_POST['description'];
        $NBRPAGE = $_POST['numberPages'];
        $BUDGET = $NBRPAGE * 200 - 50;
        //$insert = "INSERT INTO project (title, description, ) VALUES ('$TITLEPROJECT', '$DESCRIPTION', '$START', '$END', $ID)";
        mysqli_query($connexion, "INSERT INTO website ( description, start_date, end_date) VALUES ('$DESCRIPTION', '$START', '$END')");
                /*if(isset($_POST['saveProject2'])){*/
        /*!!$TITLEPAGE = $_POST['titlePage'];
        $CONTENT = $_POST['content'];*/
        /*while($row = mysqli_fetch_array(mysqli_query($connexion, "SELECT ID, title, id_client FROM project"))){
                if($row['title']==$TITLEPAGE && $row['id_client']==$ID){
                    $IDPROJECT = $row['ID']; 
                    echo $IDPROJECT;
                  // echo "<a href='../../Customer Account/HTML pages/customerAccount.php? id={$row['ID']}' style='background-color: #080780;padding:20px;color:white;text-decoration:none;font-size:20px;'>click here to continue</a></center>";
                }
            }*/
        $dt = mysqli_query($connexion, "SELECT ID FROM website WHERE description='$DESCRIPTION'");
        
                //echo "<script>window.history.back();</script>";
        while($row = mysqli_fetch_array($dt)){
            $GLOBALS['IDWEBSITE'] = $row['ID'];
                }
        mysqli_query($connexion, "INSERT INTO web_page (title, content, id_website) VALUES ('$TITLEPAGE', '$CONTENT', {$GLOBALS['IDWEBSITE']})");
//echo $GLOBALS['IDPROJECT'];
        //echo '<form><input name="idproject"></form>';
        
        mysqli_query($connexion, "INSERT INTO project (title, id_client, budget, status) VALUES ('$TITLEPROJECT', $ID, $BUDGET, 'In progress')");
        $dt2 = mysqli_query($connexion, "SELECT ID FROM project WHERE title='$TITLEPROJECT' AND id_client=$ID");
        while($row2 = mysqli_fetch_array($dt2)){
            $GLOBALS['IDPROJECT'] = $row2['ID'];
        }
    
        mysqli_query($connexion, "INSERT INTO project_website (id_project, id_website) VALUES ({$GLOBALS['IDPROJECT']}, {$GLOBALS['IDWEBSITE']})");


        echo "<script>window.history.back();</script>";

}

if(isset($_POST['submitpayment'])){
    $NBRPAGE = $_POST['numberPages'];
    $BUDGET = $NBRPAGE * 200 - 50;
    $id=$GLOBALS["IDPROJECT"];
    mysqli_query($connexion, "UPDATE project SET bud = $BUDGET WHERE ID =$id");

}

        /*$dt = mysqli_query($connexion, "SELECT ID, title FROM project WHERE id_client=$ID AND title='$TITLEPROJECT'");*/

        //echo "<script>window.history.back();</script>";
        /*while($row = mysqli_fetch_array($dt)){
            $IDPROJECT = $row['ID'];
        }
        mysqli_query($connexion, "INSERT INTO web_page (title, content, id_project) VALUES ('$TITLEPAGE', '$CONTENT', $IDPROJECT)");
        //echo '$IDPROJECT';
        /*$insert1 = "INSERT INTO delivery (id_project) VALUES ($IDPROJECT)";
        mysqli_query($connexion, $insert1);
        $insert2 = "INSERT INTO invoice (id_client, id_project) VALUES ($ID, $IDPROJECT)";
        mysqli_query($connexion, $insert2);*/
        
    
   //$TITLE = $TITLEPROJECT;
   /* while($row = mysqli_fetch_array(mysqli_query($connexion, "SELECT ID, title, id_client FROM project"))){
        if($row['title']==$TITLEPAGE && $row['id_client']==$ID){
            $IDPROJECT = $row['ID']; 
            echo $IDPROJECT;
        }*/
    //$dt = mysqli_query($connexion, "SELECT ID, title FROM project WHERE id_client=$ID AND title='$TITLEPROJECT'");

        //echo "<script>window.history.back();</script>";
   /* while($row = mysqli_fetch_array($dt)){
            $IDPROJECT = $row['ID'];
        }
    mysqli_query($connexion, "INSERT INTO web_page (title, content, id_project) VALUES ('$TITLEPAGE', '$CONTENT', $IDPROJECT)");
*/

/*if(isset($_POST['saveProject'])){
    echo $TITLE;
   /* $TITLEPAGE = $_POST['titlePage'];
    $CONTENT = $_POST['content'];
   /* while($row = mysqli_fetch_array(mysqli_query($connexion, "SELECT ID, title, id_client FROM project"))){
        if($row['title']==$TITLEPAGE && $row['id_client']==$ID){
            $IDPROJECT = $row['ID']; 
            echo $IDPROJECT;
        }*/
   /* $dt = mysqli_query($connexion, "SELECT ID, title FROM project WHERE id_client=$ID AND title='$TITLE'");

        //echo "<script>window.history.back();</script>";
    while($row = mysqli_fetch_array($dt)){
            $IDPROJECT = $row['ID'];
        }
    mysqli_query($connexion, "INSERT INTO web_page (title, content, id_project) VALUES ('$TITLEPAGE', '$CONTENT', $IDPROJECT)");
    */ 

?>
