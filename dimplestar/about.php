<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Dimple Star Transport - About Us</title>
  <link rel="stylesheet" href="style/style.css">
  <link rel="icon" href="images/icon.ico" type="image/x-icon">
</head>
<body>
<div id="wrapper">

  <!-- Header -->
  <header id="header">
    <h1>
      <a href="index.php">
        <img src="images/logo.png" class="logo" alt="Dimple Star Transport">
      </a>
    </h1>
    <nav>
      <ul id="mainnav">
        <li><a href="index.php">Home</a></li>
        <li class="current"><a href="about.php">About Us</a></li>
        <li><a href="terminal.php">Terminals</a></li>
        <li><a href="routeschedule.php">Routes / Schedules</a></li>
        <li><a href="contact.php">Contact</a></li>
        <li><a href="book.php">Book Now</a></li>
      </ul>
    </nav>
  </header>

  <!-- Content -->
  <main id="content">
    <div id="gallerycontainer" style="margin:0 auto; padding:30px 20px; max-width: 900px;">
      
      <!-- Login Bar -->
      <div class="login">
        <div id="right">
          <?php
            session_start();
            if(isset($_SESSION['email'])){
              $email = $_SESSION['email'];
              echo "Welcome, ". htmlspecialchars($email) ."!";
              echo "<a href='logout.php'>Logout</a>";
            } else {
              echo "<a href='signlog.php'>Login</a>";
            }
          ?>
        </div>
      </div>

      <!-- Date & Time -->
      <div id="right">
        <h3><?php include_once("php_includes/date_time.php"); ?></h3>
      </div>

      <h1>About Us</h1>
      <img src="images/oldbus.jpg" alt="Old Dimple Star Bus" width="470" style="margin:20px 0;">

      <!-- Facebook Like -->
      <div id="fb">
        <?php include_once("php_includes/fblike.php"); ?>
      </div>

      <!-- History -->
      <section>
        <h3>History</h3>
        <p>
          Photo taken on October 16, 1993. Napat Transit (now Dimple Star Transport) NVR-963
          (fleet No. 800) going to Alabang and jeepneys under the Light Rail Line in Taft Ave near
          United Nations Avenue, Ermita, Manila, Philippines.
        </p>
        <p>
          In May 2004, changes were made and Napat Transit officially became Dimple Star Transport.
        </p>
      </section>

      <!-- Mission & Vision -->
      <section>
        <table style="width:100%; max-width:700px; margin-top:20px;">
          <tr>
            <th><h3>Mission</h3></th>
            <th><h3>Vision</h3></th>
          </tr>
          <tr>
            <td>To provide superior transport service to Metro Manila and Mindoro Province commuters.</td>
            <td>To lead the bus transport industry through innovative service to the riding public.</td>
          </tr>
        </table>
      </section>

      <div class="clearfix"></div>
    </div>
  </main>

  <!-- Footer -->
  <footer id="footer">
    <a href="index.php">
      <img src="images/footer-logo.jpg" alt="Dimple Star Transport">
    </a>
    <p>&copy; Dimple Star Transport</p>
  </footer>

</div>
</body>
</html>
