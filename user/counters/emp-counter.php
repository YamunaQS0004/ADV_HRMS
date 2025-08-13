<?php 
    include '../user/includes/dbconn.php';

    $sql = "SELECT COUNT(*) AS empcount FROM tblemployees WHERE Status = 1";
    $query = $dbh->prepare($sql);
    $query->execute();
    $result = $query->fetch(PDO::FETCH_ASSOC);
    $empcount = $result['empcount'];

    echo htmlentities($empcount);
?>
