<?php 
require('libs/library_fnc.php');
session_start();

  $username=$_SESSION['username'];
if(isset($_SESSION['username'])=='')
{
header('Location:index.php');
	exit();

}
if($user_type=='subuser')
{
	if(in_array('Invoice',$_SESSION['userrights'])==0)
	{
	  echo "<script>window.location.href='index.php';</script>";
	}
} 
if(isset($_POST['sendmail'])==1)
{
$vendoirid=$_GET['vendoirid'];
$invoiceproduct_id=$_GET['invoiceproduct_id'];
//getting vendor personal detail
							   $invoicesql=mysql_query("select * from invoice_detail where orderedproduct_id='$invoiceproduct_id'");
		                        
								$row=mysql_fetch_array($invoicesql);
								$invoiceno=$row['invoice_id'];
								$invoicedate=$row['invoice_date'];
								$order_id=$row['order_id'];
								$vendor_company_name=$row['vendor_company_name'];	
								$vendor_company_contact_no=$row['vendor_company_contact_no'];	
								$vendor_company_emailid=$row['orderedvendorcompanymailid'];
								$shipping_address=$row['shipping_address'];
                                $created_at=date("j F Y, g:i a", strtotime($invoicedate));
	
          $query=mysql_query("SELECT checkout_product.*,vendor_orderdetail.* FROM checkout_product,vendor_orderdetail where checkout_product.product_id=vendor_orderdetail.orderedproduct_id  and product_id='$invoiceproduct_id'");
					//$query=mysql_query("select * from checkout_product where product_id='$p_id'  and block='unblock'");  
						
				             $fetch_product=mysql_fetch_array($query);
					
							$product_id=$fetch_product['product_id'];
						
						
							$vendor_id=$fetch_product['vendor_id'];
							$vendor_designno=$fetch_product['vendor_designno'];
							$vendor_barcodeno=$fetch_product['vendor_barcodeno'];
							$vendor_manufacturing_time=$fetch_product['vendor_manufacturing_time'];
							
							
							//getting vendor personal detail
							  /* $vendorsql=mysql_query("select * from vendor_detail where vendor_id='$vendor_id'");
		                        
								$row=mysql_fetch_array($vendorsql);
								$vendor_company_name=$row['vendor_company_name'];
								$vendor_company_location=$row['vendor_company_location'];
								$vendor_company_cellno=$row['vendor_company_cellno'];
								$vendor_company_emailid=$row['vendor_company_emailid'];
								$vendor_name=$row['vendor_name'];
								$vendor_mno=$row['vendor_mno'];
								$vendor_location=$row['vendor_location'];
								 $vendor_image=$row['vendor_image'];*/
								
							$uname=$fetch_product['username'];
						    $order_of_quotation=$fetch_product['quotation_id'];
							$orderno=$fetch_product['orderedvendor_id'];
							$main_categroy_id=$fetch_product['main_categroy_id'];
							$pname=$fetch_product['pname'];
							$product_image=$fetch_product['pimage'];
							$product_designno=$fetch_product['style'];
							$select_option=$fetch_product['select_option'];
							$metal_type=$fetch_product['metal_type'];
							$metal_purity=$fetch_product['metal_purity'];
							$metal_color=$fetch_product['metal_color'];
							$diamond_quality=$fetch_product['diamond_quality'];
							$certification=$fetch_product['certification'];
							$lab=$fetch_product['lab'];
							$color_stone_type=$fetch_product['color_stone_type'];
							$color_stone_quality=$fetch_product['color_stone_quality'];
							$color_stone_color=$fetch_product['color_stone_color'];
							$quantity=$fetch_product['quantity'];
							
							$total_price=$fetch_product['total_price'];
							$order_total_price=$fetch_product['ordered_product_price'];
							
							$metal_gross_weight=$fetch_product['metal_gross_weight'];
							
							$metalnet_weight=$fetch_product['metalnet_weight'];
							$order_metalnetweight=$fetch_product['metal_net_weight'];
							
							$metal_rate=$fetch_product['metal_rate'];
							
							$metal_amt=$fetch_product['metal_amt'];
							$order_metal_amt=$fetch_product['metal_amount'];
							
							$metal_measurement=$fetch_product['metal_measurement'];
							$diamond_shape=$fetch_product['diamond_shape'];
							$diamond_seive=$fetch_product['diamond_seive'];
							$diamond_weight=$fetch_product['diamond_weight'];
							$diamond_piece=$fetch_product['diamond_piece'];
							$diamond_amt=$fetch_product['diamond_amt'];
							$colorstone_shape=$fetch_product['colorstone_shape'];
							$colorstone_size=$fetch_product['colorstone_size'];
							$colorstone_weight=$fetch_product['colorstone_weight'];
							$colorstone_amt=$fetch_product['colorstone_amt'];
							$labour_rate=$fetch_product['labour_rate'];
							$miniumlabour_rate=$fetch_product['miniumlabour_rate'];
							$labour_amt=$fetch_product['labour_amt'];
							$quotation_status=$fetch_product['quotation_status'];
							$exchange_return=$fetch_product['exchange_return'];
				           
		                    $ordered_status=$fetch_product['ordered_status'];
					
	                        $certificate=$fetch_product['certificate'];
							$certification=$fetch_product['certification'];
							$lab=$fetch_product['lab'];
							$shipping_addre=$fetch_product['shipping_address'];
                            $vendor_certificate=$fetch_product['vendor_certificate'];
							$metalpolish=$fetch_product['metalpolish'];
							
							
	

$html = '
<style>
@page {
     margin: 80px;
    }
.cart-product-info
{
	font-family:calibri;
	font-size:13px;
	font-weight:normal;
}	
</style>
<html>
<head>
<style>
body {font-family:calibri;
	font-size: 9pt;
}
p {	margin: 0pt; }
table.items {
	border: 0.1mm solid #999;
}
td { vertical-align: top; }
.items td {
	border-left: 0.1mm solid #ccc;
	border-right: 0.1mm solid #ccc;
	border-bottom: 0.1mm solid #ccc;
}
table thead td { background-color: #EEEEEE;
	text-align: center;
	border: 0.1mm solid #999;
	
}
.items td.blanktotal {
	background-color: #EEEEEE;
	border: 0.1mm solid #999;
	background-color: #FFFFFF;
	border: 0mm none #000000;
	border-top: 0.1mm solid #999;
	border-right: 0.1mm solid #999;
}
.items td.totals {
	text-align: right;
	border: 0.1mm solid #999;
}
.items td.cost {
	text-align: "." center;
}
</style>
</head>
<body>


<htmlpageheader name="myheader">
<table width="100%" style="border-bottom:1px solid;"><tr>
<td  style="color:#0000BB; ">
	<span style="font-weight: bold; font-size: 14pt;">
	<a href="http://www.tanikajewels.com/">
	<img src="../assets/images/logo.png" width="200" height="auto" alt="">
	</span></a>
	
</td><br>


</tr></table>
</htmlpageheader>


<htmlpagefooter name="myfooter">
<div style="border-top: 1px solid #000000; font-size: 9pt; text-align: center; padding-top: 3mm; ">
Page {PAGENO} of {nb}
</div>
</htmlpagefooter>

<sethtmlpageheader name="myheader" value="on" show-this-page="1" />
<sethtmlpagefooter name="myfooter" value="on" />

<br><br><br>
<h3 align="center"><u>Invoice</u></h3>
<table width="100%" style="font-family: calibri;" cellpadding="10">
<tr>
<td width="45%" style="border: 0.1mm solid #888888; ">
   <span style="font-size:10pt; color: #555555; font-family: calibri;">Company Name :</span> '.$vendor_company_name.'<br /><br />
   <span style="font-size:10pt; color: #555555; font-family: calibri;">Email : </span>'.$vendor_company_emailid.'<br /><br>
   <span style="font-size:10pt; color: #555555; font-family: calibri;">Shipping address :</span>'.$shipping_address.'<br /><br>
   <span style="font-size:10pt; color: #555555; font-family: calibri;">Contact No :</span>'.$vendor_company_contact_no.'<br />
</td>
<td width="10%">&nbsp;</td>
<td width="45%" style="border: 0.1mm solid #888888;">
  <span style="font-size:10pt; color: #555555; font-family: calibri;">Invoice No :</span> INVNO-'.$invoiceno.'<br /><br/>
  <span style="font-size:10pt; color: #555555; font-family: calibri;">Invoice Date : </span>'.$created_at.'<br />
</td>
</tr>
</table>

<br />
<table class="items" width="100%" style="font-size:10pt; border-collapse: collapse;" cellpadding="8">
			<thead>
				<tr>
					
					<td>Image</td>
					<td width="15%">Product Details</td>
					<td style="width:12%;">Metal</td>					
					<td>Shape</td>
					<td>Sieve Size</td>
					<td>Pcs</td>
					<td>Wt.</td>
					<td>Rate</td>
					<td>Metal Amt</td>
					<td>Dia Amt</td>
					<td>CS Amt</td>
					<td>Lbr Amt</td>
					<td>Price<img src="../assets/images/INR.png" style="width:auto;height:10px;"/></td>
					<td>Qty</td>
					<td>Total Price</td>

				</tr>
				
				
			</thead>	
			
			<tbody>';
			

					$html.='<tr>
					<td rowspan="4" class="cart-image">
						<a class="entry-thumbnail">
						    <img src="'.$product_image.'" width="80" height="auto" alt="">
						</a>
					</td>
					<td rowspan="4" class="cart-product-name-info">
					<div class="col-sm-12">
						<h4 class="cart-product-description"><u>'.$pname.'</u></h4>
						<div class="cart-product-info">
						
							<h6>Design no -  #'.$product_designno.'</h6>
							
							<h6>Option - <span>'.$select_option.'</span></h6>
						
							<h6>Dia Qlty - <span>'.$diamond_quality.'</span></h6>
							<h6>W x H - <span>'.$metal_measurement.'</span></h6>
							<h6>CS Color - <span>'.$color_stone_color.'</span></h6>
							<h6>CS Qlty - <span>'.$color_stone_quality.'</span></h6>
						</div>
					</td>
					<td rowspan="4" class="cart-product-name-info"> 
					<div class="cart-product-info col-sm-12">
					<h6>Rate - <span>'.$metal_rate.'/-</span></h6>
					<h6>'.$metal_type.' -'.$metal_purity.'</h6>
					<h6>Color - <span>'.$metal_color.'</span></h6>
					<h6>Gross Wt. - <span>'.$metal_gross_weight.'</span></h6>
					<h6>Net Wt. - <span>'.$metal_gross_weight.'</span></h6>
					<h6>Lbr Rate / Gm. - <span>'.$labour_rate.'</span></h6>
					<h6>Min Lbr - <span>'.$miniumlabour_rate.'</span></h6>
					
					</div>
					</td>
					<td colspan="5"> <h5><center>Diamond Details</center></h5></td>
					<td rowspan="4" class="cart-product-name-info"> 
					<div class="cart-product-info col-sm-12">'.$metal_amt.'</div>
					</td>
					
					<td rowspan="4" class="cart-product-grand-total">'.$diamond_amt.'</td>
					
					<td rowspan="4" class="cart-product-grand-total">'.$colorstone_amt.'</td>
					
					<td rowspan="4"><span >'.$labour_amt.'</span></td>
					
					<td rowspan="4" class="cart-product-grand-total"><span class="cart-grand-total-price">'.$product_price.'</span></td>
					
					<td rowspan="4" class="cart-product-edit">
					<div class="input-group center">
					'.$quantity.'
					</div>
					</td>
					
					<td rowspan="4"><span>'.$total_price.'</span></td>
				
					</tr>
				<tr >
					<td>';
					
					$dia_shape=explode(",",$diamond_shape);
					for($i=0;$i<count($dia_shape);$i++)
						{
							 $html.='<h6><span>'.$dia_shape[$i].'</span></h6>';
						}
					
					$html.='</td>
					<td>';
					$dia_seive=explode(",",$diamond_seive);
					for($i=0;$i<count($dia_seive);$i++)
						{
							 $html.='<h6><span>'.$dia_seive[$i].'</span></h6>';
						}
					
					$html.='</td>
					<td>';
					$dia_piece=explode(",",$diamond_piece);
					for($i=0;$i<count($dia_piece);$i++)
						{
							 $html.='<h6><span>'.$dia_piece[$i].'</span></h6>';
						}	
					$html.='</td>
					<td>';
					$dia_weight=explode(",",$diamond_weight);
					for($i=0;$i<count($dia_weight);$i++)
						{
							 $html.='<h6><span>'.$dia_weight[$i].'</span></h6>';
						}
					$html.='</td>
					<td>
					<h6> <span>'.$diamond_amt.'</span></h6>
					</td>
					
					
					
					
				</tr>
				
					<tr>
				
				<td colspan="5"> <h5><center>Color Stone Details</center></h5></td>
				
				</tr>
				<tr >
					<td>';
					$colstone_shape=explode(",",$colorstone_shape);
					for($i=0;$i<count($colstone_shape);$i++)
						{
							 $html.='<h6><span>'.$colstone_shape[$i].'</span></h6>';
						}
				
				
					$html.='</td>
					<td>';
					$colstone_size=explode(",",$colorstone_size);
					for($i=0;$i<count($colstone_size);$i++)
						{
							  $html.='<h6><span>'.$colstone_size[$i].'</span></h6>';
						}
					
					$html.='</td>
					<td>
					----
						
					</td>
					<td>';
					
					$colstone_weight=explode(",",$colorstone_weight);
					for($i=0;$i<count($colstone_weight);$i++)
						{
							 $html.='<h6><span>'.$colstone_weight[$i].'</span></h6>';
						}
				
					$html.='</td>
					
					<td class="cart-product-name-info"> 
					<div class="cart-product-info col-sm-12">
                     <h6><span>'.$colorstone_amt.'</span></h6>
					</div>
					</td>	
				</tr>';
					
					}
				$html.=' <tr>
				        <td colspan="15"><span><b>Certification:</b></span>'.ucfirst($certification).'&nbsp;&nbsp;&nbsp;<span><b>Lab: </b></span>'.$lab.'&nbsp;&nbsp;&nbsp;
				        <span><b>Certificate: </b></span>'.$certificate.'&nbsp;&nbsp;&nbsp;';
						 
						if($vendor_certificate!=NULL)
						{
							
                        $html.='<img src="'.$vendor_certificate.'" style="width:80px;height:auto;"/>&nbsp;&nbsp;&nbsp;';
                      
						}
					
						$html.='<span><b>Metal Polish: </b></span>'.$metalpolish.'&nbsp;&nbsp;&nbsp;<br><br>';
						
						$dia_weight=explode(",",$diamond_weight);
						$dweightcount=count($dia_weight);
						$certification_rate=0;
						for ($i=0; $i < $dweightcount; $i++)
						{
							if($dia_weight[$i] > 0.25 )
							{
								$certificationrate= round($dia_weight[$i] * 685);
							}
							else
							{
								$certificationrate= 150;
							}
							$certification_rate=$certification_rate + $certificationrate;
						}
						    $total_certification_rate=$certification_rate*$quantity;
							
						$html.='<span><b>(+) Certification Charges &nbsp;<img src="../assets/images/INR.png" style="width:auto;height:10px;"/></b></span>'. $total_certification_rate.'&nbsp;&nbsp;&nbsp;';
						
						
							if($pname=='Earring')
								{
									  $hallmarking_rate=80;
								}
								else{
									 $hallmarking_rate=40;
								}
						 $total_hallmarking_rate=$hallmarking_rate*$quantity;
						
						$html.='<span><b>(+) Hallmarking Charges &nbsp;<img src="../assets/images/INR.png" style="width:auto;height:10px;"/></b></span>'.$total_hallmarking_rate.'&nbsp;&nbsp;&nbsp;';
						
						
						
					//calcualte vAT
			 $totalpricewv= round(($order_total_price+$total_certification_rate+$total_hallmarking_rate)/ 100 * 1.2);
					   //final total		
			 $finaltotal = $order_total_price + $totalpricewv+$total_certification_rate+$total_hallmarking_rate;
				
						$html.='<span><b>(+) VAT (1.2%) &nbsp;<img src="../assets/images/INR.png" style="width:auto;height:10px;"/></b></span>'.$totalpricewv.'&nbsp;&nbsp;&nbsp;';
                       
					    $html.='</tr>';
			
		$html.='<tr>
		<td class="totals"  colspan="13">Total Amount:</td>
		<td class="totals cost" colspan="2"><img src="../assets/images/INR.png" style="width:auto;height:10px;"/>'.$finaltotal.'</td>
		
		</tr>
        <tr>
		<td colspan="15">
		
				
					<div class="col-md-12">
					<h6><u>Terms & Conditions:</u> </h6>
					<p style="font-size:9px;"> &rarr; Actual Metal, diamond and gems stone wt may vary 5 to 8 % in case of order items.<br>
					&rarr; Gold rate will be applicable as on date of delivery at 76 % for 18 Kt, 92 % for 22 Kt, 59.3 % for 14 Kt, 38.5 % for 9 Kt and 95 % for Platinum.<br>
					&rarr; Chain wt is not included in Necklace or Pendnet metal wt unless it'.'s mentioned in product.<br>
					&rarr; Delivery : 3 to 5 weeks from the Date of confirmation of order.<br>
					&rarr; Courier Charges : Extra as Applicable.<br>
					&rarr; Tax :  Extra as Applicable.</p>
					<h6><u>Payment Terms :</u> </h6>';
				
					
					$useridsql=mysql_query("select id from member where email='$vendor_company_emailid'");
					$userrow=mysql_fetch_array($useridsql);
					$user_id=$userrow['id'];
					
					$sql=mysql_query("select gold,labour,diamond from member_rate where member_id='$user_id'");
					$row=mysql_fetch_array($sql);
					$golddays=$row['gold'];
					$lbrdays=$row['labour'];
					$diamonddays=$row['diamond'];
					
					$html.='<p  style="font-size:9px;"> Gold :'.$golddays.' Days &nbsp;&nbsp;|&nbsp;&nbsp;
					Labour :'.$lbrdays.' Days &nbsp;&nbsp;|&nbsp;&nbsp;
					Diamonds  :'.$diamonddays.' Days</p>
					<h6><u>Exchange Policy :</u> </h6>
					<p  style="font-size:9px;"> 
					&rarr; Customer can exchange goods within 180 days from the date of Order.<br>
					&rarr; Labour, Tax, Certification, Hallmarking & Offers will be deducted on exchange.<br>
					&rarr; Only Unused items will be accepted.<br>
					&rarr; Used items will be accepted on 10% Diamond Value plus above mentioned deductions.<br>
					&rarr; Management reserves final call on exchange.<br>
					&rarr; For more details Click here.
					</p>
					</div>
				
	
		</td>
		</tr>
	
</tbody></table>';


include("mpdf/mpdf.php");
$mpdf=new mPDF('c', 'A4-L'); 

//$mpdf->WriteHTML($html);
//$mpdf->Output();

$mpdf->WriteHTML(utf8_encode($html)); 
$content = $mpdf->Output('', 'S');
$content = chunk_split(base64_encode($content));
$filename = "yourfilename-".date("d-m-Y_H-i",time()); //Your Filename with local date and time
//for email*/
$to ='dharmesh@katalystcorp.in';
$from='laxman@katalystcorp.in';
$subject="Tanika Jewels";


$message = 'Vendor Product';
$filename = "Vendor Product"; //Your Filename with local date and time

//Headers of PDF and e-mail
$boundary = "XYZ-" . date("dmYis") . "-ZYX"; 

$header = "--$boundary\r\n"; 
$header .= "Content-Transfer-Encoding: 8bits\r\n"; 
$header .= "Content-Type: text/html; charset=ISO-8859-1\r\n\r\n"; // or utf-8
$header .= "$message\r\n";
$header .= "--$boundary\r\n";
$header .= "Content-Type: application/pdf; name=\"".$filename."\"\r\n";
$header .= "Content-Disposition: attachment; filename=\"".$filename."\"\r\n";
$header .= "Content-Transfer-Encoding: base64\r\n\r\n";
$header .= "$content\r\n"; 
$header .= "--$boundary--\r\n";

$header2 = "MIME-Version: 1.0\r\n";
$header2 .= "From: ".$from." \r\n"; 
$header2 .= "Return-Path: $from_mail\r\n";
$header2 .= "Content-type: multipart/mixed; boundary=\"$boundary\"\r\n";
$header2 .= "$boundary\r\n";

@mail($to,$subject,$header,$header2, "-r".$from);


 
 $mpdf->Output($filename ,'I');
 /*echo  "<script>alert('Email Sent Successfully');</script>";
  echo "<script>window.location.href='invoice.php';</script>";*/

  exit;

?>