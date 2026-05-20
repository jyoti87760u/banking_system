<?php 
session_start();
include 'db_connect.php';	  

$result = "";
$type = "";
$_SESSION["tp"] = $type;

if (isset($_POST['Submit'])) {
    // Get username and password from form
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Use mysqli_query instead of mysql_query
    $sql = "SELECT * FROM login WHERE user_name = '$username'";
    $result = mysqli_query($link, $sql);

    if (!$result) {
        die("Database query failed: " . mysqli_error($link));
    }

    $count = mysqli_num_rows($result);

    if ($count == 0) {
        $msg = "Username Does Not Exist...";
    } else {
        while ($row = mysqli_fetch_array($result, MYSQLI_BOTH)) {
            $usr_pwd = $row['user_password'];
            $type = $row['user_type'];

            if ($usr_pwd != $password) {
                $msg = "Incorrect Password...";
            } else {
                if ($type == 'Customer') {
                    $_SESSION['username'] = $username;
                    header("Location: cust_data.php");
                    exit(0);
                } else {
                    $_SESSION['username'] = "Administrator";
                    header("Location: admin_data.php");
                    exit(0);
                }
            }
        }
    }
}
?>


<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="EN" lang="EN" dir="ltr">
<head profile="http://gmpg.org/xfn/11">
<title>::Online Banking::</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<meta http-equiv="imagetoolbar" content="no" />
<script type="text/javascript">
function validateform()
{
	if(document.forms.form1.username.value=="")
	{
	 alert("Please Enter user Name.");
	 document.forms.form1.password.focus();
	 return false;
	}
	if(document.forms.form1.password.value=="")
	{
	 alert("Please Enter Valid Password.");
	 document.forms.form1.password.focus();
	 return false;
	}
}
</script>
<?php include('include/scripts.php'); ?>
<!-- Homepage Only Scripts -->
<?php include('include/home-scripts.php'); ?>
<!-- End Homepage Only Scripts -->
</head>
<body id="top">
<?php include('include/menus.php'); ?>
<!-- ####################################################################################################### -->
<div class="wrapper col3">
  <div id="featured_slide">
    <!-- ####################################################################################################### -->
    <div id="piecemaker"> <img src="images/demo/piecemaker/960x360.gif" alt="" /> </div>
    <!-- ####################################################################################################### -->
  </div>
</div>
<!-- ####################################################################################################### -->
<div class="wrapper col4">
  <div id="container" class="clear">
    <!-- ####################################################################################################### -->
    <div id="shout" class="clear">
      <div class="fl_left">
        <h2>Need A Professional Guidence ?</h2>
        <p>Why not try our services today, you won't regret your choice !</p>
      </div>
      <p class="fl_right"><a href="#contact">Contact Us Today</a></p>
    </div>
    <!-- ####################################################################################################### -->
    <div id="homepage" class="clear">
      <div class="fl_left">
		<h2 style="color:blue; font-size:30px; font-weight:bold;">About Us</h2>
		<p>Sewa Bank Internet Banking Service, is a state of the art facility, which allows you to do virtually all your banking activities from comforts of your home/ office over a mouse click. With Fantastic Bank Internet Banking Services you can access all your banking accounts with the Bank*, 24 hours a day, 365 days a year, from anywhere in the world.</p>

		<p>A host of features* like your banking transaction details, viewing/ printing of account statement, transferring funds,  ticket booking, etc. among others will definitely make it the most convenient way for you to conduct your banking activities.</p>
		<p>If you have already availed the services, please click on the respective link to log on :</p>

		<p>If you have not yet availed our Fantastic Bank Internet Banking Services facility, please contact your nearest branch to register!!</p>
		<ul>
			<li>Apply for Fantastic Bank Internet Banking Services (for Core Banking Branches) with Fund Transfer Facility.</li><br />
			<li>Fill it and submit the same to your Branch.</li><br />
			<li>You shall receive your User ID and Password directly by Post/ Courier..</li><br />
			<li>For more information on our Fantastic Bank Internet Banking Service, please write to us at ssiyab@sewabank.com or 
			call us on 9035083062.</li><br /><br />

 
		<p class="readmore"><a href="about-us.php"><strong>Read More &raquo;</strong></a></p>
        
      </div>
      <div class="fl_right">
        <h2 style="color:blue; font-size:30px; font-weight:bold;">Online Services</h2>
		<marquee direction="up" height="141" scrolldelay="150" onmouseover="function1();" onmouseout="function2();" id="myMarquee" >
		<ul>
		<li><a href="#">24 hrs INTERNET BANKING FACILITY</a></li><br/>
		<li><a href="#">ONLINE MONEY TRANSFER</a></li><br />
		<li><a href="#">BALANCE ENQUIRY</a></li><br />
		<li><a href="#">EASY MONEY TRANSFER</a></li><br />
		<li><a href="#">REQUEST FOR LOANS</a></li><br />
		<li><a href="#">CUSTOMER FEEDBACK FORM</a></li><br />
		</li><a href="#">EASY AND FLEXIBLE</a></li><br />
		</ul>
		</marquee>
       
		<br />
		<a href="Loan%20Application.doc"><img src="images/home-loan.jpg" width="400px" height="200px"></a>
        <h2>Online Banking</h2>
        <form action="" method="post" name="form1" onsubmit="return validateform();">
          <fieldset>
            <legend>Login:</legend>
            Enter Username:<input type="text" id="newsletter" name="username" value="Enter Username Here&hellip;" onfocus="this.value=(this.value=='Enter Username Here&hellip;')? '' : this.value ;" /><br /><br />
			Enter Password :<input type="password" id="newsletter" name="password" value="Enter Password Here&hellip;" onfocus="this.value=(this.value=='Enter Password Here&hellip;')? '' : this.value ;" /><br /><br />
            <input type="submit" id="subscribe"  name="Submit" value="Login" />
          </fieldset>
        </form>
        <p class="form_hint"><a href="forgotten.php">Forgot Password ?</a></p>
      </div>
    </div>
    <!-- ####################################################################################################### -->
  </div>
</div>
<!-- ####################################################################################################### -->
<div class="wrapper">
<?php include('include/footer.php'); ?>
</div>
<!-- ####################################################################################################### -->
<div class="wrapper">
  <div id="copyright" class="clear">
    <?php include('include/bottom.php'); ?>
  </div>
</div>
</body>
</html>