<?php 
	require('libs/library_fnc.php');
	session_start();

	$username=$_SESSION['username'];
	if(isset($_SESSION['username'])=='')
	{
		header('Location:index.php');
		exit();
	}

		$todo=$_POST['todo'];
		$status=$_POST['status'];
		mysql_query("insert into todo_list (`task`,`time`,`block`) VALUES('$todo',NOW(),'unblock')" );
		header('location:home.php');
?>