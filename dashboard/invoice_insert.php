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
		  
			$invoice_date=$_POST['invoice_date'];
			$client_id=$_POST['client'];
			$payment_mode=$_POST['payment_mode'];
			$gst=$_POST['gst'];

			$service_description1=$_POST['service_description1']; 
			$service_price1=$_POST['service_price1']; 

			$service_description2=$_POST['service_description2']; 
			$service_price2=$_POST['service_price2']; 

			$service_description3=$_POST['service_description3']; 
			$service_price3=$_POST['service_price3']; 

			$service_description4=$_POST['service_description4']; 
			$service_price4=$_POST['service_price4'];

			$service_description5=$_POST['service_description5']; 
			$service_price5=$_POST['service_price5']; 
			 
			$sql="insert into invoice (`invoice_date`,`client_id`,`payment_mode`,`service_description1`,`service_price1`,`service_description2`,`service_price2`,`service_description3`,`service_price3`,`service_description4`,`service_price4`,`service_description5`,`service_price5`,`gst`) values('$invoice_date','$client_id','$payment_mode','$service_description1','$service_price1','$service_description2','$service_price2','$service_description3','$service_price3','$service_description4','$service_price4','$service_description5','$service_price5','$gst')";

			$query = mysql_query($sql);
			echo '<script>window.location="view_invoices.php";</script>';  

			$invoice_id=mysql_insert_id();
		   

		   
		   
?>
			