if(isset($_GET['ufo']))
{
	$mysqli=connectdb();
	$ufo=test_input($_GET['ufo']);
	$query = "delete from vehicle where Vid=?";
	$statement = $mysqli->prepare($query);
	//bind parameters for markers, where (s = string, i = integer, d = double,  b = blob)
	$statement->bind_param('i',$ufo);
	if(!$statement->execute()){
		die('Error : ('. $mysqli->error .') '. $mysqli->error);
	}
	header("location:ufeedback_check.php");
}