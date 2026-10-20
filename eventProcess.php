<?php
include "../CampusHub/includes/connection.php";

$eventTitle = $_POST["et"];
// $img = $_FILES["im"]; 
$eventDate = $_POST["ed"];
$eventDescription = $_POST["d"];

if (empty($eventTitle)) {
    echo ("Please Enter Event Title");
}else if (strlen($eventTitle) > 50) {
    echo ("Event Title Must be Contain Lower Than 50 Characters");
}if (empty($eventDate)) {
    echo ("Please Select Event Shedule Date");
}else if (strlen($eventDescription) > 150) {
    echo ("Description Must be Contain Lower Than 150 Characters");
}
else{
    $result = Database::search("SELECT * FROM `events` WHERE `event_title` = '".$eventTitle."'");
    $num = $result->num_rows;

    if($num > 0){
        echo("Event Title Already Exists");
    }else{
        Database::iud("INSERT INTO `events`
        (`event_title`,`event_date`,`event_d`)
        VALUES ('".$eventTitle."','".$eventDate."','".$eventDescription."')");
        echo("success");
    }
}

?>