<?php
session_start(); 

include 'connects.php';

if(isset($_GET['uno']))
{
	$mysqli=connectdb();
	$uno=test_input($_GET['uno']);
	$query = "delete from feedback where FId=?";
	$statement = $mysqli->prepare($query);
	//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
	$statement->bind_param('i',$uno);
	if(!$statement->execute()){
		die('Error : ('. $mysqli->error .') '. $mysqli->error);
	}
	header("location:view_feedback.php");
}


function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}
?>