<?php
    include '../user/includes/dbconn.php';

    
    // Check if the user is logged in
    if (!isset($_SESSION['emplogin'])) {
        echo "User not logged in";
        exit;
    }

    $emplogin = $_SESSION['emplogin'];

    $sql = "SELECT id from tblleaves WHERE AdminStatus = '2'";
    $query = $dbh -> prepare($sql);
    $query->execute();
    $results=$query->fetchAll(PDO::FETCH_OBJ);
    $leavtypcount=$query->rowCount();

    echo htmlentities($leavtypcount);

?>   