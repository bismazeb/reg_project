<!DOCTYPE html>
<html lang=en>
    <head>
        <style>
            html {
                background-color: palevioletred
            }
            h1 {
                text-align: center;
            }
            table{
            border-collapse: collapse;
            margin: 300px;
            margin-top: 2px;
            margin-bottom: 0px;
            }
            th,td{
            border: 2px solid;
            padding: 15px;
            }
</style>
<title>Registeration</title>
<h1> REGISTERATION USER</h1>
</head>
<body>
    <table>
        <tr>
            <th> Reg.ID </th>
            <th> First Name </th>
            <th> Last Name </th>
            <th> Date of birth </th>
            <th> EmailID </th>
            <th> Mobile Number </th>
        </tr>
    <?php
    $host = "localhost";
    $user = "root";
    $password = "";
    $database = "registration_project";
    $conn = mysqli_connect($host, $user, $password, $database);

    if (!$conn) {
        die("CONNECTION FAILED: ". mysqli_connect_error());
    }
    else {
        $SELECT = "SELECT regID, firstname, lastname, dateofbirth, emailID, mobilenumber FROM registration";
        $result = $conn->query($SELECT);
    }
    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
    ?>
        <tr>
            <td><?php echo $row['regID'];?></td>
            <td><?php echo $row['firstname'];?></td>
            <td><?php echo $row['lastname'];?></td>
            <td><?php echo $row['dateofbirth'];?></td>
            <td><?php echo $row['emailID'];?></td>
            <td><?php echo $row['mobilenumber'];?></td>
        </tr>
    <?php
        }
    }
    ?>
    </table>
</body>

</html>