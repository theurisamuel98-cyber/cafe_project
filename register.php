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
<div class="row" align="center">

<p><h2><font color="#000066">SUNRISE HOTEL <br>
ONLINE FOOD ORDERING SYSTEM </font></h2></p>
<h3 id=motto>
Order at your convinience
</h3>
</div>
<div class="row">
  <div align="center">
     <div class="container1">
	  	<a href="#">Outlets</a>
	 	<a href="#">Our delicacies</a>
	  	<a href="#">Social media</a>
	  	<a href="login.php">Signup</a>
		<a href="aboutus.php">About us</a> 
  		<a href="index.php">Home</a>
 
     </div>
  </div>
 
</div>

<div class="row top-buffer2">
      <div class="col-sm-4">
	  </div>
	 <div class="col-sm-4">
	 <div id="wrapper" align="center">
	  <p><font color="#003399">Register</font></p>
	  <img src="images/loginimage.png" id="loginimage"/><br/><br/>
		 <form role="form" action="registerusers.php" method="post">
	<select class="form-control" name="username">
    <option value="">select user</option>
    <option value="customer">Customer</option>
	<option value="admin">Admin</option>
    </select><br>
      <div class="form-group">
    <input type="password" class="form-control" name="password" placeholder="PASSWORD" required>
    </div>	
	<div class="form-group">
    <input type="text" class="form-control" name="phone" placeholder="CONTACT" required>
    </div>	
    <button type="submit" name="register" class="btn btn-primary">REGISTER</button>
	<a href="login.php">click here to login</a>
	 </form>
	 </div>  
 </div>

  
  
  <div class="col-sm-4">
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