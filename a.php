<?php 
include 'connects.php';
session_start();
if (isset($_GET['VehicleId'])) {
	include 'connects.php';
    $_SESSION['VehicleId'] = $_GET['VehicleId'];

}

$mysqli=connectdb();
if(isset($_POST['Assign']))
{
	



	
	$Vid = $_SESSION['Vid'];
	$email = $_SESSION['email'];
	$serviceId = $_SESSION['serviceId'] ;
	
	
	
	


				 $sql="select * from booking where Book_Id='".$Book_Id."'";
				// $result=$mysqli->query($sql);
					
					$query = "INSERT INTO assigned(Vid,email,serviceId) VALUES(?,?,?)";
					$statement = $mysqli->prepare($query);
					//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
					$statement->bind_param('sss',$Vid,$email,$serviceId);
					if($statement->execute())
					{
						//sending mail
						
					/*	$to = $email;
						$subject = "Registration successfully done!!!";
						$txt = "Hi! Your registration is done in ADVOCATE DIARY App. Now you can save unlimited cases. Thank You";
						$headers = "From: secretsnowy37@gmail.com";
						 //"Cc: secretsnowy37@gmail.com \r\n" ;
						mail($to,$subject,$txt,$headers);
						//mail ended
						$_SESSION['USERID']=$userid;*/
						// header("location:viewbike.php");
					echo '<script type="text/javascript">alert("booking successfully done!!!") ;  window.location="admindashboards.php";</script>';	
					}
					else
					{
					   echo '<script type="text/javascript">alert("Error... in booking try again!") ;  window.history.back();</script>';
					}
					
					$statement->close();
					
				}	
	




function test_input($data) {
  $data = trim($data);
  $data = stripslashes($data);
  $data = htmlspecialchars($data);
  return $data;
}


?>
