<?php
session_start();
include 'connects.php';

if (isset($_GET['usr'])) {
    $mysqli = connectdb();
    $usr = test_input($_GET['usr']);

    // Validate: Ensure it's a number
    if (!is_numeric($usr)) {
        $_SESSION['msg'] = "Invalid User ID.";
        header("Location:manageuser.php");
        exit();
    }

    $query = "DELETE FROM register WHERE UserId=?";
    $statement = $mysqli->prepare($query);

    if (!$statement) {
        $_SESSION['msg'] = "Prepare failed: " . $mysqli->error;
        header("Location:manageuser.php");
        exit();
    }

    $statement->bind_param('i', $usr);

    if ($statement->execute()) {
        $_SESSION['msg'] = "User deleted successfully.";
    } else {
        $_SESSION['msg'] = "Error deleting user: " . $mysqli->error;
    }

    $statement->close();
    $mysqli->close();

    header("Location:manageuser.php");
    exit();
}




//feedback user delete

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


//

if(isset($_GET['sno']))
{
	$mysqli=connectdb();
	$sno=test_input($_GET['sno']);
	$query = "delete from service where sid=?";
	$statement = $mysqli->prepare($query);
	//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
	$statement->bind_param('i',$sno);
	if(!$statement->execute()){
		die('Error : ('. $mysqli->error .') '. $mysqli->error);
	}
	header("location:manageservice.php");
}



if(isset($_GET['vno']))
{
	$mysqli=connectdb();
	$vno=test_input($_GET['vno']);
	$query = "delete from vehicle where Vid=?";
	$statement = $mysqli->prepare($query);
	//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
	$statement->bind_param('i',$vno);
	if(!$statement->execute()){
		die('Error : ('. $mysqli->error .') '. $mysqli->error);
	}
	header("location:manage_vehicle.php");
}

function test_input($data) {
    return htmlspecialchars(stripslashes(trim($data)));
}





