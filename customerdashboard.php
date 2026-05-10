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
      
	  
	  
	  <div class="col-sm-5">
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
  
   <div class="col-sm-7">
	 <div id="wrapper" align="center">
	  <p><font color="#003399">FILL ORDER DETAILS</font></p>
	<form role="form" action="customerapplication.php" method="post">
	<div class="form-group">
    <input type="text" class="form-control" name="names" placeholder="NAMES" required>
    </div>	
	<div class="form-group">
    <input type="text" class="form-control" name="phone" placeholder="YOUR PHONE NUMBER" required>
    </div>
	
	<select class="form-control" name="food">
    <option value="">CHHOSE MENU</option>
    <option value="tea">TEA(20/= per cup)</option>
    <option value="mandazi">MANDAZI(10/= each)</option>
	<option value="fish">FISH FILLET (100/=)</option>
    <option value="beef">BEEF (120/=)</option>
	<option value="ugali">UGALI (30/=)PLAIN</option>
    <option value="chapati">CHAPATI(20/= each)</option>
    </select><br>
	<div class="form-group">
    <input type="text" class="form-control" name="time" placeholder="TIME NEEDED" required>
    </div>	
	<select class="form-control" name="payment">
    <option value="">PAYMENT METHOD</option>
    <option value="cash">CASH</option>
    <option value="mpesa">M-PESA</option>
    </select><br>		
    <button type="submit" name="record" class="btn btn-primary">SEND ORDER</button>
	 </form>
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