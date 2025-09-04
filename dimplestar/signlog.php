<?php
	$con = mysqli_connect("localhost","root","","users_db");
	
	$errors = array();
	
	if($_SERVER['REQUEST_METHOD'] == 'POST'){
	
	if(preg_match("/\S+/", $_POST['fname']) === 0){
		$errors['fname'] = "* First Name is required.";
	}
	if(preg_match("/\S+/", $_POST['lname']) === 0){
		$errors['lname'] = "* Last Name is required.";
	}
	if(preg_match("/.+@.+\..+/", $_POST['email']) === 0){
		$errors['email'] = "* Not a valid e-mail address.";
	}
	if(preg_match("/.{8,}/", $_POST['password']) === 0){
		$errors['password'] = "* Password Must Contain at least 8 Chanacters.";
	}
	if(strcmp($_POST['password'], $_POST['confirm_password'])){
		$errors['confirm_password'] = "* Password do not much.";
	}
	
	if(count($errors) === 0){
		$fname = mysqli_real_escape_string($con, $_POST['fname']);
		$lname = mysqli_real_escape_string($con, $_POST['lname']);
		$email = mysqli_real_escape_string($con, $_POST['email']);
		
		$password = hash('sha256', $_POST['password']);
		function createSalt(){
   			$string = md5(uniqid(rand(), true));
    		return substr($string, 0, 3);
		}
		$salt = createSalt();
		$password = hash('sha256', $salt . $password);
		
		$search_query = mysqli_query($con, "SELECT * FROM members WHERE email = '$email'");
		$num_row = mysqli_num_rows($search_query);
		if($num_row >= 1){
			$errors['email'] = "Email address is unavailable.";
		}else{
			$sql = "INSERT INTO members(`fname`, `lname`, `email`, `salt`, `password`) VALUES ('$fname', '$lname', '$email', '$salt', '$password')";
			$query = mysqli_query($con, $sql);
			$_POST['fname'] = '';
			$_POST['lname'] = '';
			$_POST['email'] = '';
			
			$successful = "<h3> You are successfully registered.</h3>";
		}
	}
	}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dimple Star Transport - Login</title>
  <link rel="stylesheet" type="text/css" href="style/style.css" />
  <link rel="icon" href="images/icon.ico" type="image/x-icon">
</head>
<body class="login-page">

  <div class="login-layout">

    <!-- Slideshow on the left -->
    <div class="slideshow-container">
      <div class="mySlides fade">
        <img src="slide/images/b1.png" style="width:100%">
      </div>
      <div class="mySlides fade">
        <img src="slide/images/b2.png" style="width:100%">
      </div>
      <div class="mySlides fade">
        <img src="slide/images/b3.png" style="width:100%">
      </div>
      <div class="mySlides fade">
        <img src="slide/images/b4.png" style="width:100%">
      </div>

      <div class="dots">
        <span class="dot"></span> 
        <span class="dot"></span> 
        <span class="dot"></span>
        <span class="dot"></span> 
      </div>
    </div>

    <!-- Login card on the right -->
    <div class="login-card">
      <h1>Dimple Star Transport</h1>
      <p class="subtitle">Login to your account</p>
      
      <form method="post" action="login.php">
        <div class="form-group">
          <input type="text" name="login_email" id="login_email" placeholder="E-mail">
        </div>
        <div class="form-group">
          <input type="password" name="login_password" id="login_password" placeholder="Password">
        </div>
        <div class="form-group">
          <button type="submit" name="submit" class="btn">Login</button>
        </div>
        <div class="form-message">
          <?php if(isset($_GET['message'])){ echo "<p>" .$_GET['message']. "</p>"; } ?>
        </div>
      </form>

      <p class="signup-text">Don’t have an account? <a href="signup.php">Sign Up</a></p>
    </div>

  </div>

  <!-- Slideshow script -->
  <script>
  let slideIndex = 0;
  showSlides();

  function showSlides() {
    let i;
    let slides = document.getElementsByClassName("mySlides");
    let dots = document.getElementsByClassName("dot");
    for (i = 0; i < slides.length; i++) {
      slides[i].style.display = "none";  
    }
    slideIndex++;
    if (slideIndex > slides.length) {slideIndex = 1}    
    for (i = 0; i < dots.length; i++) {
      dots[i].className = dots[i].className.replace(" active", "");
    }
    slides[slideIndex-1].style.display = "block";  
    dots[slideIndex-1].className += " active";
    setTimeout(showSlides, 2000); // Change every 2s
  }
  </script>

</body>
</html>

