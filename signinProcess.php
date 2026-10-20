<?php

session_start();
include "../CampusHub/includes/connection.php";

$email = $_POST["e"];
$password = $_POST["p"];
$rememberMe = $_POST["r"];



if (empty($email)) {
    echo ("Please Enter Your Email");
} elseif (strlen($email) > 100) {
    echo ("Email Address must Contain Lower Than 100");
} else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo ("Invalide Email Format");
} else if (empty($password)) {
    echo ("Please Enter Your password");
} elseif (empty($password)) {
    echo ("Please Enter Your Password");
} elseif (strlen($password) < 8 || strlen($password) > 20) {
    echo ("Password Must Contain 8 - 20 Characters");
    
} else {
    $rs = Database::search("SELECT * FROM `student` WHERE `email` = '" . $email . "' AND `password` = '" . $password . "'");
    $n = $rs->num_rows;

    if ($n == 1) {
        echo ("success");
        $d = $rs->fetch_assoc();
        $_SESSION["u"] = $d;

        if ($rememberMe == "true") {
            setcookie("email", $email, time() + (60 * 60 * 24 * 365));
            setcookie("password", $password, time() + (60 * 60 * 24 * 365));
        } else {
            setcookie("email", "", -1);
            setcookie("password", "", -1);
        }
    } else {
        echo ("Invalide Email or Password");
    }
}
?>