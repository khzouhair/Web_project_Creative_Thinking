<?php
include('mysql_connect.php'); 

$ID = $_POST['ID'];
if(isset($_POST['save'])){

    $NBRPAGE = $_POST['numberPages'];
    $BUDGET = $NBRPAGE * 200 - 50;

    //Portfolio
    $DESCRIPTION_P = $_POST['description_profile'];

    //formation
    $FORMATION = $_POST['formation'];
    $INSTITUTION = $_POST['institution'];
    $CITY = $_POST['city_formation'];
    $STARTDATE = date('Y-m-d', strtotime($_POST['start_date_formation']. '-01')); 
    $ENDDATE = date('Y-m-d', strtotime($_POST['end_date_formation']. '-01')); 
    $DESCRIPTION_F = $_POST['description_formation'];
    //mysqli_query($connexion,"INSERT INTO portfolio (descrioption) VLUES ('$DESCRIPTION')");
        //SELECT DATE_FORMAT(start_date_formation, '%Y-%m') AS formatted_start_date, DATE_FORMAT(end_date_formation, '%Y-%m') AS formatted_end_date FROM portfolio;
    //mysqli_query($connexion,"SELECT ID FROM portfolio WHERE formation='$FORMATION' ");
    
   
    //Professional Experience
    $JOB = $_POST['job'];
    $EMPLOYER = $_POST['employer'];
    $CITY = $_POST['city_job'];
    $STARTDATE = date('Y-m-d', strtotime($_POST['start_date_job']. '-01')); 
    $ENDDATE = date('Y-m-d', strtotime($_POST['end_date_job']. '-01')); 
    $DESCRIPTION_J = $_POST['description_job'];

    //Skill
    $SKILL = $_POST['skill'];
    $RANGE_S = $_POST['rangeSkill'];

    //Language
    $LANGUAGE = $_POST['language'];
    $RANGE_L = $_POST['rangeLanguage'];

    //INSERT
    mysqli_query($connexion,"INSERT INTO portfolio (description_profile,formation, institution, 
    city_formation, start_date_formation, end_date_formation, 
    description_formation, job, employer, city_job, start_date_job, end_date_job, description_job, 
    skill, level_skill, language, level_language ) VALUES ('$DESCRIPTION_P', '$FORMATION','$INSTITUTION', 
    '$CITY', '$STARTDATE', '$ENDDATE','$DESCRIPTION_F','$JOB','$EMPLOYER', '$CITY', '$STARTDATE', '$ENDDATE','$DESCRIPTION_J', 
    '$SKILL', $RANGE_S, '$LANGUAGE', $RANGE_L )");

    /*mysqli_query($connexion,"INSERT INTO portfolio (job, employer, city_job,'$DESCRIPTION_P' start_date_job, end_date_job, description_job) VALUES ('$JOB','$EMPLOYER', '$CITY', '$STARTDATE', '$ENDDATE','$DESCRIPTION')");
    echo $FORMATION;*/
    $dt = mysqli_query($connexion, "SELECT ID FROM portfolio WHERE description_profile='$DESCRIPTION_P'");
    while($row = mysqli_fetch_array($dt)){
        $IDPORTFOLIO = $row['ID'];
    }
    
    mysqli_query($connexion, "INSERT INTO project (title, budget, status, id_client) VALUES ('$DESCRIPTION_P', $BUDGET,'In progress', $ID)");
    $dt2 = mysqli_query($connexion, "SELECT ID FROM project WHERE title='$DESCRIPTION_P' AND id_client=$ID");
    while($row2 = mysqli_fetch_array($dt2)){
    $IDPROJECT = $row2['ID'];
    }
    
    mysqli_query($connexion, "INSERT INTO project_portfolio (id_project, id_portfolio) VALUES ($IDPROJECT, $IDPORTFOLIO)");
    echo "<script>window.history.back();</script>";


}

if(isset($_POST['save2'])){ 
    $FORMATION = $_POST['formation'];
    //$INSTITUTION = $_POST['institution'];
    $JOB = $_POST['job'];
    $EMPLOYER = $_POST['employer'];
    $CITY = $_POST['city_job'];
    $STARTDATE = date('Y-m-d', strtotime($_POST['start_date_job']. '-01')); 
    $ENDDATE = date('Y-m-d', strtotime($_POST['end_date_job']. '-01')); 
    $DESCRIPTION = $_POST['description_job'];
    mysqli_query($connexion,"INSERT INTO portfolio (job, employer, city_job, start_date_job, end_date_job, description_job) VALUES ('$JOB','$EMPLOYER', '$CITY', '$STARTDATE', '$ENDDATE','$DESCRIPTION')");
    echo $FORMATION;
}

//skill
if(isset($_POST['save3'])){
    $SKILL = $_POST['skill'];
    $RANGE = $_POST['range'];
    mysqli_query($connexion,"INSERT INTO portfolio (skill, range) VALUES ('$SKILL',$RANGE)");

}

//language
if(isset($_POST['save4'])){
    $LANGUAGE = $_POST['language'];
    $RANGE = $_POST['range'];
    mysqli_query($connexion,"INSERT INTO portfolio (language, range) VALUES ('$LANGUAGE',$RANGE)");
}



?>