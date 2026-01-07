<?php
$firstname = $_POST["a"];
$lastname = $_POST["b"];
$dateofbirth = $_POST["c"];
$email = $_POST["d"];
$mobile = $_POST["e"];

$host = "localhost";
$user = "root";
$password = "";
$database = "registration_project";
$conn = mysqli_connect($host, $user, $password, $database);

if (!$conn) {
    die("CONNECTION FAILED: ". mysqli_connect_error());
}
else {
    $SELECT = "SELECT emailID, mobilenumber FROM registration WHERE emailID=? OR mobilenumber=? LIMIT 1";
    $INSERT = "INSERT INTO registration (firstname, lastname, dateofbirth, emailID, mobilenumber) VALUES (?, ?, ?, ?, ?)";
    $stmt = $conn->prepare($SELECT);
    $stmt->bind_param("ss", $email, $mobile);
    $stmt->execute();
    $stmt->store_result();
    $rnum = $stmt->num_rows;
    if ($rnum == 0) {
        $stmt->close();
        $stmt = $conn->prepare($INSERT);
        $stmt->bind_param("sssss", $firstname, $lastname, $dateofbirth, $email, $mobile) ;
        $stmt->execute();
        echo "SUBMITTED SUCCESSFULLLY";
    }
    else {
        echo "THIS EMAIL OR MOBILE NUMBER IS ALREADY REGISTERED";
    }
    $stmt->close();
    $conn->close();
}
?>