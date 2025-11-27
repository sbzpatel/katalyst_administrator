<?php
session_start();
require('libs/library_fnc.php');
$username =mysql_real_escape_string($_POST['username']);
//exit;
$pass =mysql_real_escape_string($_POST['pass']);

//ob_start(); // Turn on output buffering
//system('ipconfig /all'); //Execute external program to display output
//$mycom=ob_get_contents(); // Capture the output into a variable
//ob_clean(); // Clean (erase) the output buffer
//$findme = "Physical";
//$pmac = strpos($mycom, $findme); // Find the position of Physical text
//$mac_add=substr($mycom,($pmac+36),17); // Get Physical Address
//echo $username;
$result = mysql_query("select * from admin_login where admin_username='$username' and admin_password='$pass'");
$user_sess=mysql_fetch_array($result);
$admin=$user_sess['admin_username'];
//$usertype=$user_sess['user_type'];
$row1 = mysql_num_rows($result);
if($row1 == '1')
{
 $_SESSION['username'] = $admin;  
 
	//session_write_close();

	header('location:dashboard/home.php');
}
else
{
	header('location:index.php?mess=error');
}
?>


