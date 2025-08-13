<?php
include '../user/includes/dbconn.php';

try {
    $tomorrow = date('Y-m-d', strtotime('+1 day'));

    // Fetch the holiday for tomorrow only
    $sqlHolidays = "SELECT Name, FromDate, ToDate 
                    FROM tblholiday 
                    WHERE FromDate = :tomorrow 
                    ORDER BY id DESC
                    LIMIT 1";

    $queryHolidays = $dbh->prepare($sqlHolidays);
    $queryHolidays->bindParam(':tomorrow', $tomorrow, PDO::PARAM_STR);
    $queryHolidays->execute();
    $holidays = $queryHolidays->fetchAll(PDO::FETCH_OBJ);
    // Initialize $upcomingHolidays to hold selected holidays
    $upcomingHolidays = [];
    foreach ($holidays as $holiday) {
        if (strtotime($holiday->FromDate) >= strtotime(date("Y-m-d"))) {
            $upcomingHolidays[] = $holiday;
        }
    }
    if (empty($upcomingHolidays) && !empty($holidays)) {
        $upcomingHolidays[] = $holidays[0];
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>