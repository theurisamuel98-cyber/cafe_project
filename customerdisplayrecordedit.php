<?php
session_start();
if(!isset($_SESSION['customer']))
{
   header("location:login.php");
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<link rel="icon"href="images/logo.png"/>
<title></title>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<script src="jquery/jquery.js"></script>
<link rel="stylesheet" href="css/bootstrap.min.css">
<link rel="stylesheet" href="styles.css">
<script src="js/bootstrap.min.js"></script>
<script>
$(document).ready(function(){
    $('.navbar .dropdown').hover(function() {
      $(this).find('.dropdown-menu').first().stop(true, true).slideDown(900);
    }, function() {
      $(this).find('.dropdown-menu').first().stop(true, true).slideUp(900)
    });
});

</script>
</head>
<body>
<div class="container">
<div class="row">
<div class="row" align="center">
<p><h2><font color="#000066">SUNRISE HOTEL <br>
ONLINE FOOD ORDERING SYSTEM </font></h2></p>
<h3 id=motto>
Order at your convinience
</h3>
</div>
  <div align="center">
     <div class="container1">
	   <div class="row">
	        <div class="col-md-10">
				    <a href="#">Outlets</a>
					<a href="#">Our delicacies</a>
					<a href="#">Social media</a>
					<a href="login.php">Signup</a>
					<a href="aboutus.php">About us</a> 
					<a href="index.php">Home</a>
			</div>
			<div class="col-md-2">
			   <div id="logout">
			    <form role="form" action="logout.php" method="post">
		     <div class="form-group">
       <button type="submit" name="logout" class="btn btn-danger">Logout&nbsp;<span class="glyphicon     glyphicon-user">                   </span></button>
                 </div>
                 </form>
			   </div>
			</div>
	      
	   </div>
  
          
     </div>
  </div>
 
</div>
<div class="row top-buffer2">
      
	  
	  
	  <div class="col-sm-4">
	  <div id="wrapper" align="center">
	   <p><font color="#003399">CUSTOMER PANEL</font></p>
	  <form role="form">
	         <div class="form-group">
              <a href="customerdashboard.php" id="admlinks"><p id="navigate">FILL ORDER&nbsp;</p></a>
            </div>
		   <div class="form-group">
		<a href="customersearchedit.php" id="admlinks"><p id="navigate">SEARCH ORDER&nbsp;</p></a>
           </div>
		    <div class="form-group">
           <a href="customersearchdelete.php" id="admlinks"><p id="navigate">DELETE ORDERT&nbsp;</p></a>
           </div>
		    <div class="form-group">
           <a href="customersearchreport.php" id="admlinks"><p id="navigate">ALL ORDERS REPORT&nbsp;</p></a>
           </div>
           </form>
	  </div>	 
  </div>
  
     <div class="col-sm-8">
	 <div id="wrapper" align="center">
	  <p><font color="#003399">SEARCHED ORDER DETAILS</font></p>
	<?php
				     include ('dbconnection.php');
					if(isset($_POST['search']))
					{	
						$phone = $_POST['phone'];  
	                  
                      $sql="SELECT * FROM orders WHERE PHONE ='$phone'";
                       $result=$con->query($sql);
					   
					   
                                           $num_rows=$result->num_rows;
                                          if($num_rows!=0)
										  {
                                         echo"<form action='customerupdatedetails.php' method='post'>";
										 echo "<table border='2' id='listing'>";

											echo"<tr>";
											echo "<th>CUSTOMER NAMES</th>";
											echo"<th>CONTACT</th>";
											echo"<th>FOOD ITEM</th>";
											echo"<th>TIME REQUIRED</th>";
											echo"<th>PAYMENT METHOD</th>";
											echo"</tr>";

									  while($row=$result->fetch_array())
									  
									  
											{
											
											?>
											  <tr>
						<td><input type='text' name='names' value="<?php echo $row['NAMES'];?>" size="15"></td>
						<td><input type='text' name='phone' value="<?php echo $row['PHONE'];?>"size="6"></td>
						<td><input type='text' name='food' value="<?php echo $row['FOODITEM'];?>"size="10"></td>
						<td><input type='text' name='time' value="<?php echo $row['TIME'];?>"size="10"></td>
						<td><input type='text' name='payment' value="<?php echo $row['PAYMENT'];?>"size="10"></td>
						
					
											  </tr>
											  <?php 
											}
											?>
											
											  <?php
											echo "</table>";
											?>
							
					 </div>
					 <input type='submit' name='updaterecord' value='UPDATE DETAILS' id="btnupdateorder">
					 <?php
											echo "</form>";
											
											}
											else
											  {
							echo "<script type='text/javascript'>alert('Record does not Exist in the database.');
                                              window.location='customerdashboard.php';
                                              </script>";
											  }
											  
								}
								
									  ?>
	 </div>  
 </div>
	  
	  
  
  
  </div>
       
  <div class="row footer top-buffer">
      <div class="footer-section">
	    <div class="col-sm-4 text-center">
	     
		
		 <p></span></p>
	    </div>
		<div class="col-sm-4 text-center">
	     <p><h4>Important Links</h4></p>
		 <p><a href="index.php">Home</a></p>
		 <p><a href="aboutus.php">Aboutus</a></p>
		 <p><a href="login.php">Access Your Account</a></p>
	    </div>
		<div class="col-sm-4 text-center">
	    
		 
	    </div>
	  </div>
  </div>
   <div class="row">
   <hr/> 
      <div class="copyright text-center">
	  <p> |&copy;&nbsp;2020&nbsp;|Designed by Alex Turee&nbsp;|&nbsp;email:turerealex8@gmail.com&nbsp;|phone:07786567897|</p>
      </div>
   </div> 
 </div>
</body>
</html>