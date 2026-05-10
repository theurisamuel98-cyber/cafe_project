<?php
include ('dbconnection.php');
if(isset($_POST['register']))
{
$username=$_POST['username'];
$password=$_POST['password'];
$phone=$_POST['phone'];

if($username == 'customer')
{
$sql="SELECT * FROM customer WHERE PHONE='$phone'";
$result=$con->query($sql);
$num_rows=$result->num_rows;
if($num_rows==0)
{
 $sql="INSERT INTO customer VALUES('$username','$password','$phone')";
  $result=$con->query($sql);

echo "<script type='text/javascript'>alert('YOU HAVE SUCCESSIFULLY REGISTERED');
window.location='login.php';
</script>";
}

else

{

echo "<script type='text/javascript'>alert('User with that PHONE NUMBER already exists');
window.location='register.php';
</script>";
}

}


else if ($username == 'admin')
{
$sql="SELECT * FROM admin WHERE PHONE='$phone'";
$result=$con->query($sql);
$num_rows=$result->num_rows;
if($num_rows==0)
{
 $sql="INSERT INTO admin VALUES('$username','$password','$phone')";
  $result=$con->query($sql);

echo "<script type='text/javascript'>alert('YOU HAVE SUCCESSIFULLY REGISTERED');
window.location='login.php';
</script>";
}

else

{

echo "<script type='text/javascript'>alert('User with that PHONE NUMBER already exists');
window.location='register.php';
</script>";
}

}


else
{
echo "<script type='text/javascript'>alert('USERNAME CATEGORY DOES NOT EXIST');
window.location='register.php';
</script>";
}

}



?>
