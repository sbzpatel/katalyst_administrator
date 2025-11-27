<?php
//require('emailmessage.php');
$servername='localhost';     // Your MySql Server Name or IP address here
$dbusername='root';                // katalyst_dhwanih
$dbpassword='';                // eb*l4JIksKXv
$dbname='katalyst_admin';     // 	hetaservices

connecttodb1($servername,$dbname,$dbusername,$dbpassword);
function connecttodb1($servername,$dbname,$dbuser,$dbpassword)
{
global $link;
$link=mysql_connect ("$servername","$dbuser","$dbpassword");
if(!$link){die("Could not connect to MySQL");}

mysql_select_db("$dbname",$link) or die ("could not open db".mysql_error());
}

function setcookies_for_php($name,$value)
{
	
	
	setcookie($name, $value, time()+60*60*24*100);
	setcookie($name, $value, time()+60*60*24*100);
}
?>