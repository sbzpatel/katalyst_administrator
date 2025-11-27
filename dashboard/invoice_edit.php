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
		$invoice_id=$_POST['invoice_id'];

		$invoice_date=$_POST['invoice_date'];

		$client_id=$_POST['client_id'];

		$person_name=$_POST['person_name'];

		$person_designation=$_POST['person_designation'];

		$title_of_buisness=$_POST['title_of_buisness'];

		$company_name=$_POST['company_name'];

		$address=$_POST['address'];

		$postol_code=$_POST['postol_code']; 

		$city=$_POST['city']; 

		$state=$_POST['state'];

		$email=$_POST['email']; 

		$mobile=$_POST['mobile']; 

		$payment_mode=$_POST['payment_mode']; 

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
		$gst=$_POST['gst']; 
		 
		$sqll="update invoice set invoice_date='$invoice_date',client_id='$client_id',payment_mode='$payment_mode',service_description1='$service_description1',service_price1='$service_price1',service_description2='$service_description2',service_price2='$service_price2',service_description3='$service_description3',service_price3='$service_price3',service_description4='$service_description4',service_price4='$service_price4',service_description5='$service_description5',service_price5='$service_price5',gst='$gst' where id='$invoice_id'";
		  $query1=mysql_query($sqll); 
	   
		$sql="update client set person_name='$person_name',person_designation='$person_designation',title_of_buisness='$title_of_buisness',company_name='$company_name',address='$address',postol_code='$postol_code',city='$city',state='$state',email='$email',mobile='$mobile' where id='$client_id'";

		$query = mysql_query($sql);
		echo '<script>window.location="view_invoices.php";</script>';  
?>
			