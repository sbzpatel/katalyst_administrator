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
		   $gst=$_POST['gst']; 
			 
		   $sql="insert into client (`person_name`,`person_designation`,`title_of_buisness`,`company_name`,`address`,`postol_code`,`city`,`state`,`email`,`mobile`,`gst`) values('$person_name','$person_designation','$title_of_buisness','$company_name','$address','$postol_code','$city','$state','$email','$mobile','$gst')";
		   
		   $query = mysql_query($sql);
		   echo '<script>window.location="view_clients.php";</script>';  
		   
		   $invoice_id=mysql_insert_id();
		   
?>
			