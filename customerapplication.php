<?php
include ('dbconnection.php');
if(isset($_POST['record']))
{
     
  $names=$_POST['names'];
  $contact = $_POST['phone'];
  $food=$_POST['food']; 
  $time=$_POST['time'];
  $payment=$_POST['payment'];
  
 
$sql1="SELECT * FROM orders WHERE PHONE='$contact'";
$result1=$con->query($sql1);
$row1=$result1->fetch_array();
$num_rows1=$result1->num_rows;
if($num_rows1==0)
{

   $sql2="INSERT INTO orders VALUES('$names','$contact','$food','$time','$payment')";
   $result2=$con->query($sql2);


	echo "<script type='text/javascript'>alert('Order details successifully added');
	window.location='customerdashboard.php';
	</script>";
}
  
else
{

echo "<script type='text/javascript'>alert('Order with same phone number exists');
window.location='customerdashboard.php';
</script>";

}		
				
}
?>