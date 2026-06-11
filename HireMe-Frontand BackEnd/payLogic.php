<?php 
require_once("config.php");
if((isset($_POST['name'])&& $_POST['email'] !='') && (isset($_POST['address'])&& $_POST['city'] !='')&& (isset($_POST['state'])&& $_POST['zip'] !='')&& (isset($_POST['card'])&& $_POST['expdate'] !='')&& (isset($_POST['cvv'])&& $_POST['cvv'] !=''))
{


$yourName = $_POST['name'];
$yourEmail = $_POST['email'];
$yourAddress = $_POST['address'];
$yourCity = $_POST['city'];
$yourState = $_POST['state'];
$yourZip = $_POST['zip'];
$yourCard = $_POST['card'];
$yourExpdate = $_POST['expdate'];
$yourCvv = $_POST['cvv'];
$sql="INSERT INTO payment (name, email, address, city, state, zip, card, expdate, cvv) VALUES ('".$yourName."','".$yourEmail."','".$yourAddress."', '".$yourCity."', '".$yourState."', '".$yourZip."', '".$yourCard."', '".$yourExpdate."', '".$yourCvv."')";
if(!$result = $conn->query($sql)){
}
else
{
echo "Thank you!";
header("Location: main.php");
}
}
else
{
echo "Please fill your informations";
}
header("Location: main.php");

?>	