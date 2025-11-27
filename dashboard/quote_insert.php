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
		  
			$quotation_date=$_POST['quotation_date'];
			$quotation_title=$_POST['quotation_title'];
			$quotation_description=$_POST['quotation_description'];
			$quotation_payment_terms=$_POST['payment_terms']; 
			$quotation_total_cost=$_POST['total_cost'];  
			$quotation_required_duration=$_POST['required_duration'];  
			 
			$sql="insert into quotations (`quotation_date`,`quotation_title`,`quotation_description`,`quotation_payment_terms`,`quotation_total_cost`,`quotation_required_duration`) values('$quotation_date','$quotation_title','$quotation_description','$quotation_payment_terms','$quotation_total_cost','$quotation_required_duration')";
	
			$query = mysql_query($sql);
			echo '<script>window.location="view_quotes.php";</script>';  

			//$invoice_id=mysql_insert_id();
		   

		   
		   
?>
			