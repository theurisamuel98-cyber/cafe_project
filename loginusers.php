<?php
session_start();
include ('dbconnection.php');
if(isset($_POST['login']))
{
$username=$_POST['username'];
$password=$_POST['password'];
$phone=$_POST['phone'];

if($username == 'customer')
{
$sql="SELECT * FROM customer WHERE PHONE='$phone' AND PASSWORD='$password'";
$result=$con->query($sql);
$num_rows=$result->num_rows;
if($num_rows==1)
{

while($row=$result->fetch_array())
{
    $_SESSION['customer']=$username;
	
}
header("location:customerdashboard.php");
}

else

{

echo "<script type='text/javascript'>alert('USERNAME OR PASSWORD INCORRECT');
window.location='login.php';
</script>";
}

}

else if($username == 'admin')
{
$sql="SELECT * FROM admin WHERE PHONE='$phone' AND PASSWORD='$password'";
$result=$con->query($sql);
$num_rows=$result->num_rows;
if($num_rows==1)
{

while($row=$result->fetch_array())
{
    $_SESSION['admin']=$username;
	
}
header("location:admindashboard.php");
}

else

{

echo "<script type='text/javascript'>alert('USERNAME OR PASSWORD INCORRECT');
window.location='login.php';
</script>";
}

}


}



?>
