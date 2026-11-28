

showallservice below


<?php
include 'connects.php';
$conn = connectdb();



$sql = "SELECT * FROM bookdetail, service WHERE service.serviceId = bookdetail.service_Id";
$result = $conn->query($sql);
    

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        echo ' 
        <div class="col-md-4 mb-4">
    <div class="card h-100 shadow-sm">
                <img class="img-fluid w-100 h-50" src="uploads/' . $row["image"] . '" alt="">         
                <div class="text pt-4">
                    <div class="meta mb-3">
                        <div><a href="#">Service Id: ' . $row["serviceId"] . '</a></div>
                        <div><a href="#">From Location: ' . $row["from_address"] . '</a></div>
                        <div><a href="#">To Location: ' . $row["to_address"] . '</a></div><br>
                        <div><a href="#">Pickup Date: ' . $row["service_date"] . '</a></div><br>
                        <div><a href="#">User Id: ' . $row["user_id"] . '</a></div><br>
                        <div><a href="#">Service Time: ' . $row["btime"] . '</a></div><br>
                        <div><a href="#">Price: ₹' . $row["Price"] . '</a></div><br>
						  <div><a href="#">status: ' . $row["status"] . '</a></div><br>';
						  
						  if ($row["status"] == "Pending") {
							echo '
					<form method="post" action="updatestatus.php" style="display:inline;">
					  <input type="hidden" name="Book_id" value="'.$row["Book_id"].'">
					  <input type="hidden" name="action" value="Approve">
					  <button type="submit" class="btn btn-success btn-sm">Approve</button>

					</form>

					<form method="post" action="updatestatus.php" style="display:inline; margin-left:10px;">
					  <input type="hidden" name="Book_id" value="'.$row["Book_id"].'">
					  <input type="hidden" name="action" value="Reject">
					  <button type="submit" class="btn btn-danger btn-sm">Reject</button>
					</form>' ;
				   }


                  echo'  </div>
					
                  <td><a href="viewvehicle.php?user_id='.$row["user_id"].'&serviceId='.$row["serviceId"].'&Book_id='.$row["Book_id"].'" class="btn btn-primary" onclick="this.style.display="none";"> Assign</a></td>
          
        




                </div>
            </div>
        </div>';
    }
} else {
    echo "<p>No bookings found.</p>";
}
?>










showbookedservice below


<?php
				include 'connects.php';
				$conn =connectdb();
               
				
				$sql="Select * from bookdetail, service,assigned, register where bookdetail.user_id=register.UserId and service.serviceId=bookdetail.service_Id  and assigned.BookId = bookdetail.Book_id and bookdetail.user_id='".$_SESSION['user_id']."'" ;
				$result=$conn->query($sql);

				if($result->num_rows>0)
				{
				while($row=$result->fetch_assoc())
				{	
				echo ' 
				<div class="col-md-4 d-flex ftco-animate">
          	<div class="blog-entry justify-content-end">
           <img class="img-fluid w-100 h-50" src=uploads/'.$row["image"].' alt="">         
              <div class="text pt-4">
              	<div class="meta mb-3">
                  <div><a href="#">Service Id: '.$row["serviceId"].'</a></div>
                  <div><a href="#">Form Location: '.$row["from_address"].'</a></div>
				          <div><a href="#">to Location: '.$row["to_address"].'</a></div>
                  <div><a href="#">Pickup Date: '.$row["service_date"].'</a></div>
                  <div><a href="#">Service Time: '.$row["btime"].'</a></div>
                  <div><a href="#">Price: ₹ '.$row["price"].'</a></div>
				  <div><a href="#">status:' . $row["status"] . '</a></div><br>
				  <div><a href="#">Vehicle type:' . $row["Vtype"] . '</a></div><br>
                 
                  
                  <td><a href="userDashboard.php?UserId='.$row["UserId"].'" class="btn btn-primary"> Back</a></td>
               
                </div>
               
               
              </div>
            </div>
          </div>';
}  
}
else {
    echo '<div class="text-center mt-4">
            <h5 class="text-muted">You have not booked any service yet.</h5>
          </div>';
}
?>