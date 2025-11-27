<?php 
session_start();
include_once('header.php') ;

$username=$_SESSION['username'];
if(isset($_SESSION['username'])=='')
{
header('Location:index.php');
	exit();

}
?>

        
