<!DOCTYPE html>
<html lang="en">
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=UTF-8" />
  <title>Dimple Star Transport</title>
  <link rel="stylesheet" type="text/css" href="style/style.css" />
  <link rel="icon" href="images/icon.ico" type="image/x-con">
  <style>
    .submit {
      width: 140px;
      padding: 10px;
      background: #ffcc00;
      border: none;
      font-weight: bold;
      cursor: pointer;
      transition: 0.3s;
    }
    .submit:hover {
      background: #e6b800;
      border-radius: 5px;
    }
    .contactform {
      width: 100%;
      padding: 8px;
      margin-top: 5px;
      border: 1px solid #ccc;
      border-radius: 4px;
    }
    #contactright {
      margin-top: 20px;
      background: #fafafa;
      padding: 20px;
      border-radius: 8px;
      box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    }
    #contactright h3 {
      margin-bottom: 15px;
      color: #222;
    }
  </style>
</head>
<body>
<div id="wrapper">

  <!-- Header -->
  <div id="header">
    <h1>
      <a href="index.php">
        <img src="images/logo.png" class="logo" alt="Dimple Star Transport" />
      </a>
    </h1>
    <ul id="mainnav">
      <li><a href="index.php">Home</a></li>
      <li><a href="about.php">About Us</a></li>
      <li><a href="terminal.php">Terminals</a></li>
      <li><a href="routeschedule.php">Routes / Schedules</a></li>
      <li class="current"><a href="contact.php">Contact</a></li>
      <li><a href="book.php">Book Now</a></li>
    </ul>
  </div>

  <!-- Content -->
  <div id="content">
    <div id="gallerycontainer">
      <div style="margin:0 auto; padding:30px 20px; width:820px;">

        <!-- Session Login Info -->
        <div class="login">
          <div id="right">
            <?php
              session_start();
              if(isset($_SESSION['email'])){
                $email = $_SESSION['email'];
                echo "Welcome, ". $email. "!";
                echo " <a href='logout.php'>Logout</a>";
              }
              if(empty($email)){
                echo "<a href='signlog.php'>Login</a>";
              }
            ?>
          </div>
        </div>

        <!-- Date/Time -->
        <div id="right">
          <h3><?php include_once("php_includes/date_time.php"); ?></h3>
        </div>

        <!-- Contact Section -->
        <div style="clear:both; margin-top:50px;">
          <h1>CONTACT US</h1>
          <br>
          <p>
            <strong>Dimple Star Transport</strong><br>
            Block 1 Lot 10, Southpoint Subd.<br>
            Brgy Banay-Banay, Cabuyao, Laguna<br>
            Phone: 0929 209 0712
          </p>

          <!-- Message Form -->
          <div id="contactright">
            <h3>Message Form</h3>
            <form class="validate" action="messageexec.php" method="POST">
              <p>
                <label for="name" class="required label">Name:</label><br>
                <input id="name" class="contactform" type="text" name="name" required />
              </p>
              <p>
                <label for="email" class="required label">Email:</label><br>
                <input id="email" class="contactform" placeholder="Example: aaron@gwaps.com" type="email" name="email" required />
              </p>
              <p>
                <label for="subject" class="required label">Subject:</label><br>
                <input id="subject" class="contactform" type="text" name="subject" required />
              </p>
              <p>
                <label id="message-label" for="message" class="required label">Message:</label><br>
                <textarea id="message" class="contactform" name="message" rows="5" required></textarea>
              </p>
              <p>
                <input class="submit" id="submit-button" type="submit" name="Submit" value="Submit" />
              </p>
            </form>
          </div>
        </div>

        <div class="column-clear"></div>
      </div>
      <div class="clearfix"></div>
    </div>
  </div>

  <!-- Footer -->
  <div id="footer">
    <a href="index.php">
      <img src="images/footer-logo.jpg" alt="Dimple Star Transport" />
    </a>
    <p>&copy; Dimple Star Transport<br /></p>
  </div>

</div>
</body>
</html>
