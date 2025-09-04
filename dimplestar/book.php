<!DOCTYPE html>
<?php
	include 'php_includes/connection.php';
	include 'php_includes/book.php';
?>
<html>
<head>
<meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
<title>Dimple Star Transport</title>
<link rel="stylesheet" type="text/css" href="style/style.css" />
<link rel="stylesheet" type="text/css" href="style/book.css" />
<link rel="icon" href="images/icon.ico" type="image/x-con">
</head>
<body>
<div id="wrapper">
	<div id="header">
		<h1><a href="index.php"><img src="images/logo.png" class="logo" alt="Dimple Star Transport" /></a></h1>
		<ul id="mainnav">
			<li><a href="index.php">Home</a></li>
			<li><a href="about.php">About Us</a></li>
			<li><a href="terminal.php">Terminals</a></li>
			<li><a href="routeschedule.php">Routes / Schedules</a></li>
			<li><a href="contact.php">Contact</a></li>
			<li class="current"><a href="book.php">Book Now</a></li>
		</ul>
	</div>

	<div id="content">
		<div id="gallerycontainer2">
			<div style="margin:0 auto; padding:30px 20px 20px 20px; width:820px;">	

				<div id="right">
					<h3><?php include_once("php_includes/date_time.php"); ?></h3>
				</div>
				<br><br><br>

				<form action="<?php echo $_SERVER['PHP_SELF']; ?>" method="post">
					<h1>BOOK NOW!</h1>

					<div class="trip-options">
						<label><input type="radio" name="way" value="2" onclick="document.getElementById('datepick2').disabled=false"> Two Way</label>
						<label><input type="radio" name="way" value="1" onclick="document.getElementById('datepick2').disabled=true" checked> One Way</label>
					</div>

					<label>Origin:</label>
					<select name="Origin" required>
						<option value="0">Select</option>
						<option value="San Lazaro">San Lazaro</option>
						<option value="Espana">Espana</option>
						<option value="Alabang">Alabang</option>
						<option value="Cabuyao">Cabuyao</option>
						<option value="Naujan">Naujan</option>
						<option value="Victoria">Victoria</option>
						<option value="Pinamalayan">Pinamalayan</option>
						<option value="Gloria">Gloria</option>
						<option value="Bongabong">Bongabong</option>
						<option value="Roxas">Roxas</option>
						<option value="Mansalay">Mansalay</option>
						<option value="Bulalacao">Bulalacao</option>
						<option value="Magsaysay">Magsaysay</option>
						<option value="San Jose">San Jose</option>
						<option value="Pola">Pola</option>
						<option value="Soccoro">Soccoro</option>
					</select>

					<label>Destination:</label>
					<select name="Destination" required>
						<option value="0">Select</option>
						<option value="San Lazaro">San Lazaro</option>
						<option value="Espana">Espana</option>
						<option value="Alabang">Alabang</option>
						<option value="Cabuyao">Cabuyao</option>
						<option value="Naujan">Naujan</option>
						<option value="Victoria">Victoria</option>
						<option value="Pinamalayan">Pinamalayan</option>
						<option value="Gloria">Gloria</option>
						<option value="Bongabong">Bongabong</option>
						<option value="Roxas">Roxas</option>
						<option value="Mansalay">Mansalay</option>
						<option value="Bulalacao">Bulalacao</option>
						<option value="Magsaysay">Magsaysay</option>
						<option value="San Jose">San Jose</option>
						<option value="Pola">Pola</option>
						<option value="Soccoro">Soccoro</option>
					</select>

					<label>No. of Passengers:</label>
					<input type="number" name="no_of_pass" min="1" required />

					<label>Departure:</label>
					<input id="datepick1" name="Departure" required />

					<label>Return:</label>
					<input id="datepick2" name="Return" disabled />

					<label>Bus Type:</label>
					<select name="bustype" required>
						<option value="0">Select</option>
						<option value="Air Conditioned">Air Conditioned</option>
						<option value="Ordinary">Ordinary</option>
					</select>

					<input type="submit" name="submit" id="submit" class="submit-btn" value="Submit">
				</form>

			</div>
			<div class="column-clear"></div>
		</div>
		<div class="clearfix"></div>
	</div>

	<div id="footer">
		<a href="index.php"><img src="images/footer-logo.jpg" alt="Dimple Star Transport" /></a>
		<p>&copy;Dimple Star Transport<br /></p>
	</div>
</div>

<script type="text/javascript" src="js/datepickr.js"></script>
<script type="text/javascript">
	new datepickr('datepick1', { 'dateFormat': '20y-m-d' });
	new datepickr('datepick2', { 'dateFormat': '20y-m-d' });
</script>
</body>
</html>
