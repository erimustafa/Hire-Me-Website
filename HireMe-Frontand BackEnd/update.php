<?php
include_once('config.php');

if(isset($_POST['updatesubmit']))
{
    $id = $_POST['email']; // Assuming you have a field named 'id' in your HTML form

    $emri = $_POST['emri'];
    $username = $_POST['username'];
    $email = $_POST['email'];

    $sql = "UPDATE users SET emri=:emri, username=:username, email=:email WHERE email=:email";
    $prep = $conn->prepare($sql);
    $prep->bindParam(':id', $id);
    $prep->bindParam(':emri', $emri);
    $prep->bindParam(':username', $username);
    $prep->bindParam(':email', $email);

    $prep->execute();

    header("Location: main.php");
    exit(); 
}
?>