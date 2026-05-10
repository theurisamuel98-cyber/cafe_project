<?php
include ('dbconnection.php');
if(isset($_POST['deleterecord']))
{   
  
    
  $contact = $_POST['phone'];
 
  
  
$sql="DELETE FROM orders WHERE PHONE ='$contact'"; 
   $result=$con->query($sql);
   
echo "<script type='text/javascript'>alert('Order Deleted Successifully.');
window.location='customerdashboard.php';
</script>";

}

?>