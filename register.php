<?php
$conn = new mysqli("localhost","root","","gym");

if($_SERVER["REQUEST_METHOD"] == "POST")
{
    $name = $_POST['name'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $plan = $_POST['plan'];

    $sql = "INSERT INTO members(name,email,phone,plan) 
            VALUES('$name','$email','$phone','$plan')";

    if($conn->query($sql) === TRUE)
    {
        echo "Member Registered Successfully";
        header("refresh:2; url=members.php");
    }
    else
    {
        echo "Error: " . $conn->error;
    }
}

$conn->close();
?>