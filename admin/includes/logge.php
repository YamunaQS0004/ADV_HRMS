<?php
    include '../includes/dbconn.php';
    
    $tlid=$_SESSION['tlid'];
    $sql = "SELECT id,EmpId,FirstName,LastName,Department,EmailId from teamleader where id=:tlid";
    $query = $dbh -> prepare($sql);
    $query->bindParam(':tlid',$tlid,PDO::PARAM_STR);
    $query->execute();
    $results=$query->fetchAll(PDO::FETCH_OBJ);
    $cnt=1;

    if($query->rowCount() > 0){
        foreach($results as $result)
    {    ?>
        <p style="color:white;"><?php echo htmlentities($result->FirstName." ".$result->LastName);?></p>
        <p style="color:white;"><?php echo htmlentities($result->Department);?>- Team Leader</p>
        <span><?php echo htmlentities($result->EmpId)?></span>

<?php }
    } 
?>