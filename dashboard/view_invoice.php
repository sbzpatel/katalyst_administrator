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

		$invoice_id=$_GET['invoice_id'];
		$sql="select * from invoice where id='$invoice_id'";
		$query = mysql_query($sql);
		$row = mysql_fetch_assoc($query);
		
		$invoice_date=$row['invoice_date'];
		
		$client_id=$row['client_id'];
		
		$payment_mode=$row['payment_mode'];
		
		$service_description1=$row['service_description1']; 
		
		$service_price1=$row['service_price1']; 
		
		$service_description2=$row['service_description2']; 
		
		$service_price2=$row['service_price2']; 
		
		$service_description3=$row['service_description3']; 
		
		$service_price3=$row['service_price3'];
		
		$service_description4=$row['service_description4']; 
		
		$service_price4=$row['service_price4'];
		
		$service_description5=$row['service_description5']; 
		
		$service_price5=$row['service_price5'];
		$gst=$row['gst'];
		
		
		
		
		$sqll="select * from client where id='$client_id'";
		$queryy = mysql_query($sqll);
		$roww = mysql_fetch_assoc($queryy);
		
		
		
		
		
		$person_name=$roww['person_name'];
		
		$person_designation=$roww['person_designation'];
		
		$title_of_buisness=$roww['title_of_buisness'];
		
		$company_name=$roww['company_name'];
		
		$address=$roww['address'];
		
		$postol_code=$roww['postol_code'];
		
		$city=$roww['city'];
		
		$state=$roww['state'];
		
		$email=$roww['email'];
		
		$mobile=$roww['mobile'];
		$gst1=$roww['gst'];
		
		$hidden='display:none';
		
		
		 

$html.='
<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Example 2</title>
    <link rel="stylesheet" href="style.css" media="all" />
  </head>
  <body>
    <header class="clearfix">
      <div id="logo">
        <img src="images/logo1.png" style="align:center;">
      </div>
    </header>
    <main>
      <div id="details" class="clearfix">
        <div id="client">
          <div class="to">INVOICE TO:</div>
          <h2 class="name" style="color:#0087C3;">'.$company_name.'</h2>
          <div style="font-size:10px;" class="address"> <b>Address</b> - '.$address.' - '.$postol_code.'</div>
          <div style="font-size:10px;" class="email" style="color:#0087C3;"><b>Email</b> - '.$email.'</div>
          <div style="font-size:12px;" class="Mobile"><b>Mobile</b> - '.$mobile.'</div>
		  <div style="font-size:10px;" class="Mobile"><b>GST No.</b> - '.$gst1.'</div>
        </div>
        <div id="invoice">
          <div class="date">Date of Invoice: '.$invoice_date.'</div>
          <h2 style="color:#57B223;">Invoice-No.'.$invoice_id.'</h2>
          <h5 style="color:#555555;">GSTIN - 27BVSPS9376R1ZV</h5>
        </div>
      </div>
      <table border="0" cellspacing="0" cellpadding="0">
        <thead>
          <tr>
            <th class="no">#</th>
            <th class="desc"><center>PARTICULARS</center></th>
            <th class="unit"><center>AMOUNT (<img src="images/rupee.png" style="width:8px;">)</center></th>
          </tr>
        </thead>
        <tbody>';
		if($service_description1!=='' && $service_price1!=='')
			{
          $html.='<tr>
            <td class="no">01</td>
            <td class="desc"><h3>'.$service_description1.'</h3></td>
            <td class="unit">'.$service_price1.'.00</td>
          </tr>';
			}
			if($service_description2!=='' && $service_price2!=='')
			{
		  
          $html.='<tr>
            <td class="no">02</td>
            <td class="desc"><h3>'.$service_description2.'</h3></td>
            <td class="unit">'.$service_price2.'.00</td>
          </tr>';
			}
			if($service_description3!=='' && $service_price3!=='')
			{
		  
         $html.='<tr>
            <td class="no">03</td>
            <td class="desc"><h3>'.$service_description3.'</h3></td>
            <td class="unit">'.$service_price3.'.00</td>
          </tr>';
			}
		  if($service_description4!=='' && $service_price4!=='')
			{
				
		  $html .='<tr>
					<td class="no">04</td>
					<td class="desc"><h3>'.$service_description4.'</h3></td>
					<td class="unit">'.$service_price4.'.00</td>
				   </tr>';
			}
			if($service_description5!=='' && $service_price5!=='')
			{
		  $html .='<tr>
            <td class="no">05</td>
            <td class="desc"><h3>'.$service_description5.'</h3></td>
            <td class="unit">'.$service_price5.'.00</td>
          </tr>';
			}
        $html .='</tbody>
        <tfoot>';
		   if($gst== 'Yes')
			{
		   $html .='
		   <tr>
            <td colspan="1"></td>
            <td colspan="1">Grand Total</td>
            <td> '.($total=$service_price1+$service_price2+$service_price3+$service_price4+$service_price5).'.00</td>
          </tr>
		   <tr>
            <td colspan="1"></td>
            <td colspan="1">CGST (9%)</td>
            <td> '.($tax=(($total*9)/100)).'.00</td>
          </tr>
		  <tr>
            <td colspan="1"></td>
            <td colspan="1">SGST (9%)</td>
            <td> '.($tax=(($total*9)/100)).'.00</td>
          </tr>
		  <tr>
            <td colspan="1"></td>
            <td colspan="1">TOTAL</td>
            <td> '.($tax=($total+($total*18)/100)).'.00</td>
          </tr>';
			} else {
			 $html .='<tr>
				<td colspan="1"></td>
				<td colspan="1">Grand Total</td>
				<td> '.($total=$service_price1+$service_price2+$service_price3+$service_price4+$service_price5).'.00</td>
            </tr>';	
			}
          $html .='  
        </tfoot>
      </table>
	  <br><br>
	  <div style="width:100%">
	  <div style="border:1px solid #ccc; width:300px; height:100px; float:right; text-align:center;">
		<h3>Signatures</h3>
		<p style="color:#990000;">This is an automatic generated bill.<br> So, doesnt require any signature</p>
	  </div>
	  
	  <!--div style="border:1px solid #ccc; background-color:#ccc; width:300px; height:50px; margin-top:25px; float:left; text-align:center;">
		<p style="color:#999; ">Payment Status - <b>'.$payment_mode.'<b></p>
	  </div-->
	  
	  </div>
	  <br><br>
      
    </main>
	
    <footer>
	<div id="notices" style="text-align:left; border-bottom: 1px solid #999; padding-bottom:10px;">
        <div style="font-size:9px;">Terms & Conditions:</div>
        <div class="notice" style="font-size:7px;">1. Any invoice amounts remaining unpaid beyond sixty (60) days of invoice date are subject to a late-penalty charge of 1.5 % interest per month, or the maximum rate allowed by law, whichever is less.<br>
		2. Any discrepancies relating to this invoice must be reported to Katalyst Corp. within five (5) working days of invoice date. <br>
		3. All payments to invoices must be made with reference to invoice number to ensure proper account credit.</div>
      </div><br><br>
      Office No. 249, V-Mall, Thakur Complex, Near Sai Dham Temple, W.E. Highway, Kandivali(East), Mumbai-400101<br>
	  Email - chirag@katalystcorp.in | Website - www.katalystcorp.in
    </footer>
  </body>
</html>
';

$mpdf=new mPDF('c', 'A4-P'); 


$filename=$company_name.'.pdf';
$mpdf->WriteHTML($html);
$mpdf->Output($filename,'I');


?>