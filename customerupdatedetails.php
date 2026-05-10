<?php
include ('dbconnection.php');
if(isset($_POST['updaterecord']))
{   
  $names=$_POST['names'];
  $contact = $_POST['phone'];
  $food=$_POST['food']; 
  $time=$_POST['time'];
  $payment=$_POST['payment'];
  
  
   

$sql="UPDATE orders SET NAMES='$names', PHONE='$contact',FOODITEM='$food', TIME='$time',PAYMENT='$payment' WHERE PHONE='$contact'";
   $result=$con->query($sql);
echo "<script type='text/javascript'>alert('Record updated successifully');
window.location='customerdashboard.php';
</script>";

}

?>