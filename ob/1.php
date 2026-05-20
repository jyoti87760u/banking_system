<?php
session_start();
if(isset($_SESSION['username']))
{
?>
<?php
 include 'db_connect.php';

if(isset($_POST["username"]))
$cname=$_POST["username"];
else
$cname=$_SESSION["username"];


 $cust1=$_SESSION['username'];
$result = mysql_query("Select * from customer where custid='$cust1'",$link) or die("Database Error");
?>
<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Transitional//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-transitional.dtd">
<html xmlns="http://www.w3.org/1999/xhtml" xml:lang="EN" lang="EN" dir="ltr">
<head profile="http://gmpg.org/xfn/11">
<title>PhotoProwess | Style Demo</title>
<meta http-equiv="Content-Type" content="text/html; charset=iso-8859-1" />
<meta http-equiv="imagetoolbar" content="no" />
<?php include('include/scripts.php'); ?>
</head>
<body id="top">
<?php include('include/menus.php'); ?>

<!-- ####################################################################################################### -->
<div class="wrapper col4">
  <div id="container" class="clear">
    <!-- ####################################################################################################### -->
    <div id="shout" class="clear">
      <div class="fl_left">
        <h2>Need A Professional Photographer ?</h2>
        <p>Why not try our services today, you won't regret your choice !</p>
      </div>
      <p class="fl_right"><a href="#contact">Contact Us Today</a></p>
    </div>
    <!-- ####################################################################################################### -->
    <div id="content">

      <h1 style="color:#000 !important; "><?php
		$cust1=$_SESSION['username'];
		$cust=mysql_query("select first_name,last_name from customer where custid='$cust1'");
		while($res=mysql_fetch_array($cust))
		{
			$name=$res[0];
			$lname=$res[1];
		}
			print "<center>".$name." ".$lname." ONLINE </center>";

		?></h1>
	 <table width="75%" border="0" cellpadding="2" cellspacing="1" class="man_auth">           
<tr>             
<th>Customer Id </th>             
<th>First Name <th>             
<th>Last Name </th>             
<th>Email </th> 
<th>Sex </th> 
<th>Account Number </th>
<th>Balance</th>          
</tr>           
<tr>

<?php 	              
while($row = mysql_fetch_array($result, MYSQL_BOTH))
{
?>
</a></div></td>             
<td><div align="left">            

<?php 
echo $row['custid'];
?>

</a></div></td><td><div align="left">
<?php 
echo $row['first_name'];
?>
</div></td>             
<td>

<?php 
echo $row['last_name'];
?>

</a></div></td>             
<td><div align="left">

<?php 
echo $row['email'];
?>

</a></div></td>             
<td><div align="left">

<?php 
echo $row['sex'];
?>

</a></div></td>             
<td><div align="left">

<?php 
echo $row['acc_number'];
?>

</a></div></td>             
<td><div align="left">

<?php 
echo $row['balance'];
?>
</td>          
</tr>           

<?php 
}
?>      
  
 </table>        
 <p>&nbsp;</p>         
<p>&nbsp;</p>        
<p></p>       
 <p>&nbsp;</p>       
 <p>&nbsp;</p>        
<p>&nbsp;</p>        
<p>&nbsp;</p>        
<p>&nbsp;</p>      
</DIV>
</TD>    
</TR>  
</TBODY>
</TABLE>
</body>
</html>
<?php
}
else
{
echo "Please click here to login " . "<a href=index.php>Login Page</a>";
}
?>	  
	  
	  
	  
	  
	  
	  
	  
	  
	  
	  
	  
    </div>
    <div id="column">
      <?php include('include/navigation.php'); ?>
    </div>
    <!-- ####################################################################################################### -->
    <div class="clear"></div>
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