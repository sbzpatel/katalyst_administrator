<?php 
	require('libs/library_fnc.php');
	session_start();

	$username=$_SESSION['username'];
	if(isset($_SESSION['username'])=='')
	{
		header('Location:index.php');
		exit();

	}
?>

<?php 
		$client_id=$_GET['client_id'];
		$sql="delete from client where id=$client_id";

		$query = mysql_query($sql);
		echo '<script>window.location="view_clients.php";</script>';
?>