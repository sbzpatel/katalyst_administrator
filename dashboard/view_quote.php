<?php 
	require("mpdf/mpdf.php");
	require('libs/library_fnc.php');
	session_start();

	$username=$_SESSION['username'];
	if(isset($_SESSION['username'])=='')
	{
		header('Location:index.php');
		exit();
	}

$html.='';

		$quotation_id=$_GET['quote_id'];
		$sql="select * from quotations where quotation_id='$quotation_id'";
		$query = mysql_query($sql);
		$roww = mysql_fetch_assoc($query);
		
		$quotation_date=$roww['quotation_date'];
		
		$quotation_title=$roww['quotation_title'];
		
		$quotation_description=$roww['quotation_description'];
		
		$quotation_payment_terms=$roww['quotation_payment_terms'];
		
		$quotation_total_cost=$roww['quotation_total_cost'];
		
		$quotation_required_duration=$roww['quotation_required_duration'];		
		 

$html.='
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Example 2</title>
    <link rel="stylesheet" href="style.css" media="all" />
	<style>
		body{
			background-image:url("images/bg.jpg");
		}
		
	</style>
  </head>
  <body>
  
    <header class="clearfix" >
      <div id="logo" style="float:right; margin-top:-30px;">
        <img src="images/logo3.png" >
      </div>
    </header>
	
    <main>';
     
      $html.='<h2 style="text-align:center; background-color:#ccc; font-family:calibri; padding:5px;">'.$quotation_title.'</h2>';
	  
	  $html.='<div style="color:#fff; text-align:right; text-decoration:underline;">Dated - '.$quotation_date.'</div>';
	  
	  $html.='<div style="color:#fff; font-size:11px;">'.$quotation_description.'</div>';
	  
	  $html.='<p style="color:white;">The Cost for the above project will be <b>'.$quotation_total_cost.'</b></p>';
	  
	  $html.='<p style="color:white;">The Payment Terms will be <b>'.$quotation_payment_terms.'</b></p>';
	  
	  $html.='<p style="color:white;">Project Duration - <b>'.$quotation_required_duration.'</b></p>';
	  
	  $html.='<p style="color:white;">We hope to see a positive reply from your side.</p>';
	  $html.='<p style="color:white;">For any other queries, please contact <b>Mr.Chirag Sheth - 9970601333</b></p>';
	  
	  $html.='<p style="color:white; float:right; text-align:right;">Thanks & Regards<br>Chirag Sheth<br>Katalyst Corp.</b></p>';
	  
    $html.='</main>
	
    <footer style="background-color:#ccc; margin-bottom:30px; padding:10px; font-size:13px; font-family:calibri; color:#222;">
      Office No. 249, V-Mall, Thakur Complex, Near Sai Dham Temple, W.E. Highway, Kandivali(East), Mumbai-400101<br>
	  Email - chirag@katalystcorp.in | Website - www.katalystcorp.in
    </footer>
  </body>
</html>
';

$filename=$quotation_title.'.pdf';

$mpdf=new mPDF('c', 'A4'); 
//echo $html;
$mpdf->SetTitle('My title');
$mpdf->WriteHTML($html);
$mpdf->Output($filename, 'I');

?>