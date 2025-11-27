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
		$quotation_id=$_POST['quotation_id'];

		$quotation_date=$_POST['quotation_date'];

		$quotation_title=$_POST['quotation_title'];

		$quotation_description=$_POST['quotation_description'];

		$payment_terms=$_POST['payment_terms'];

		$total_cost=$_POST['total_cost'];
		
		$required_duration=$_POST['required_duration'];

		 
		$sqll="update quotations set quotation_date='$quotation_date',quotation_title='$quotation_title',quotation_description='$quotation_description',quotation_payment_terms='$payment_terms',quotation_total_cost='$total_cost', quotation_required_duration='$required_duration' where quotation_id='$quotation_id'";
		$query1=mysql_query($sqll); 
	   
		
		echo '<script>window.location="view_quotes.php";</script>';  
?>
			