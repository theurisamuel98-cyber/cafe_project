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
<div class="col-sm-12">
	  <div id="myCarousel" class="carousel slide" data-ride="carousel">
    <!-- Indicators -->
    

    <!-- Wrapper for slides -->
    <div class="carousel-inner" role="listbox">

      <div class="item active">
        <img src="images/one.png" alt="Chania" width="100" height="120">
        <div class="carousel-caption">
        </div>
      </div>

      <div class="item">
        <img src="images/two.png" alt="Chania" width="460" height="345">
        <div class="carousel-caption">
        </div>
      </div>
    
      <div class="item">
        <img src="images/three.jpg" alt="Flower" width="460" height="345">
        <div class="carousel-caption">
          
        </div>
      </div>

      <div class="item">
        <img src="images/four.jpg" alt="Flower" width="460" height="345">
        <div class="carousel-caption">
          
        </div>
      </div>
	  
	  
	 
	  <div class="item">
        <img src="images/five.jpg" alt="Flower" width="460" height="345">
        <div class="carousel-caption">
          
        </div>
      </div>
	  
	  <div class="item">
        <img src="images/six.jpg" alt="Flower" width="460" height="345">
        <div class="carousel-caption">
          
        </div>
      </div>
	 
	  <div class="item">
        <img src="images/seven.png" alt="Flower" width="460" height="345">
        <div class="carousel-caption">
          
        </div>
      </div>
	 
	 <div class="item">
        <img src="images/eight.jpg" alt="Flower" width="460" height="345">
        <div class="carousel-caption">
          
        </div>
      </div>
	 
	
    </div>
  </div>
  
  		
  </div>
  
  
  
  </div>
       
  <div class="row footer top-buffer">
      <div class="footer-section">
	    <div class="col-sm-4 text-center">
	     
		
		 <p></span></p>
	    </div>
		<div class="col-sm-4 text-center">
	     <p><h4>Quick Links</h4></p>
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
	  <p> |&copy;&nbsp;2020&nbsp;|Designed by John Kimemia&nbsp;|&nbsp;email:Kimemiajohn88@gmail.com&nbsp;|phone:077865645677|</p>
      </div>
   </div> 
 </div>
</body>
</html>