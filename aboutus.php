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
      <div class="col-sm-3">
	  </div>
  
   <div class="col-sm-6">
	 <div id="wrapper" align="center">
	  <p><font color="#003399">ABOUT SUNRISE CAFE</font></p>
	  <p><font color="#006699">An online food ordering system is a system that will help sunrise hotel improve it services to its customers. A customer will be able to place the order and be able to be served on time because the system will solve on time mismanagement.
The hotel, sunrise hotel, currently has no online food ordering system, they rely on the manual means whereby a customer has to be present at the hotel, then places the order and wait to be served. This system will help its customers to place their order and informs them when it will be ready. This means that the customers don’t have to be at the hotel to order since the system can be accessed by a smartphone, hence saving their time.
</p>
	 
	 </div>  
 </div>
  
  
  <div class="col-sm-3">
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