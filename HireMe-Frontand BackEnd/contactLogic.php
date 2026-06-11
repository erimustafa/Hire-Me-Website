<?php 
require_once("config.php");
if((isset($_POST['fname'])&& $_POST['email'] !='') && (isset($_POST['phone'])&& $_POST['message'] !=''))
{


$yourName = $_POST['fname'];
$yourEmail = $_POST['email'];
$yourPhone = $_POST['phone'];
$message = $_POST['message'];
$sql="INSERT INTO contact (fname, email, phone, message) VALUES ('".$yourName."','".$yourEmail."', '".$yourPhone."', '".$message."')";
if(!$result = $conn->query($sql)){
}
else
{
echo "Thank you! We will contact you soon";
}
}
else
{
echo "Please fill Name and Email";
}
header("Location: contactus.php");
?>	