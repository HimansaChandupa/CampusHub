<?php
include "../CampusHub/includes/connection.php";

$fullname = $_POST["f"];
$studentId = $_POST["s"];
$institute = $_POST["i"];
$email = $_POST["e"];
$mobile = $_POST["m"];
$dateOfBirth = $_POST["d"];
$gender = $_POST["g"];
$password = $_POST["p"];
$cpassword = $_POST["cp"];

if (empty($fullname)) {
    echo ("Please Enter Your Full Name");
} else if (strlen($fullname) > 50) {
    echo ("Full Name Must be Contain Lower Than 50 Characters");
} else if (empty($studentId)) {
    echo "Please Enter Your Student ID";
} elseif (empty($institute) || $institute == "Select Institution") {
    echo "Please Select Your Institution";
} else if (empty($email)) {
    echo ("Please Enter Your Email");
} else if (strlen($email) > 100) {
    echo ("Email Must be Contain Lower Than 100 Characters");
} else if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    echo ("Invalide Email Format");
} elseif (empty($mobile)) {
    echo ("Please Enter Your Phone Number");
} else if (!preg_match("/07[0,1,2,3,4,5,6,7,8]{1}[0-9]{7}/", $mobile)) {
    echo ("Invalid Mobile Number");
} elseif (empty($dateOfBirth)) {
    echo ("Please Select Your Date of Birth");
} elseif (empty($gender) || $gender == "Select Gender") {
    echo ("Please Select Your Gender");

} elseif (empty($password)) {
    echo ("Please Enter Your Password");
} elseif (strlen($password) < 8 || strlen($password) > 20) {
    echo ("Password Must Contain 8 - 20 Characters");
} elseif (empty($cpassword)) {
    echo ("Please Confirm Your Password");
} else if ($password !== $cpassword) {
    echo ("Passwords Do Not Match");
}

else{
    $result = Database::search("SELECT * FROM `student` WHERE `email` = '".$email."'");
    $num = $result->num_rows;

    if($num > 0){
        echo("User Already Exists");
    }else{
        Database::iud("INSERT INTO `student`
        (`fullname`,`studentId`,`institute`,`email`,`mobile`,`dateOfBirth`,`password`,`gender_id`)
        VALUES ('".$fullname."','".$studentId."','".$institute."','".$email."','".$mobile."','".$dateOfBirth."','".$password."','".$gender."')");
        echo("success");
    }
}

?>