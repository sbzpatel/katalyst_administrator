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
<link rel="stylesheet" href="plugins/datatables/dataTables.bootstrap.css">
<?php  
	//filter.php  
	if(isset($_POST["from_date"], $_POST["to_date"]))  
	{  
		// $connect = mysqli_connect("localhost", "root", "", "testing");  
		$output = '';  
		$a = 1;
		$query = "SELECT * FROM invoice WHERE invoice_date BETWEEN '".$_POST["from_date"]."' AND '".$_POST["to_date"]."'";  
		$result = mysql_query($query);  
		$output .= '  
			<table id="example1" class="table table-bordered table-striped" >
				<thead>
					<tr>
						<th>Id</th>
						<th>Invoice_date</th>
						<th>Service</th>
						<th>Price</th>
						<th>GST (18%)</th>
						<th>Total</th>
						<th>Person Name</th>
						<th>Company Name</th>
						<th>address</th>
						<th>State</th>
						<th>Email</th>
						<th>GST</th>
					</tr>
				</thead>
      ';  
		if(mysql_num_rows($result) > 0)  
		{  
			while($row = mysql_fetch_assoc($result))  
			{  
				$invoice_id=$row['id'];
									
				$client_id=$row['client_id'];
				$sql1="select * from client where id='$client_id'";
				$query1=mysql_query($sql1);
				$rows=mysql_fetch_assoc($query1);							
				$person_name=$rows['person_name'];										
				$company_name=$rows['company_name'];										
				$address=$rows['address'];							
				$city=$rows['city'];								
				$state=$rows['state'];									
				$email=$rows['email'];
				$gst1=$rows['gst'];
				
				$payment_mode=$row['payment_mode'];									
				$invoice_date=$row['invoice_date'];		
				$service_description1=$row['service_description1'];
				$service_description2=$row['service_description2'];
				$service_description3=$row['service_description3'];
				$service_description4=$row['service_description4'];
				$service_description5=$row['service_description5'];
				$service_price1=$row['service_price1'];
				$service_price2=$row['service_price2'];
				$service_price3=$row['service_price3'];
				$service_price4=$row['service_price4'];
				$service_price5=$row['service_price5'];

				
                $output .= '  
                    <tr>
						<td>'.$a.'</td>
						<td>'. $row["invoice_date"] .'</td>  
						<td>'. $row["service_description1"] .'</td>
						<td>'. $row["service_price1"] .'</td>';
						$gst= $service_price1 * (18/100);
						$gross_total = $service_price1 + $gst;
						
						$output .= '
							<td>'.$gst.'</td>
							<td>'.$gross_total.'</td>
			
							<td >'. $rows["person_name"] .'</td>
							<td >'. $rows["company_name"] .'</td>
							<td >'. $rows["address"] .'</td>
							<td >'. $rows["state"] .'</td>
							<td >'. $rows["email"] .'</td>
							<td >'. $rows["gst1"] .'</td>';
					
				
						if ($service_description2 != '')
						{
							$output .= '
							<tr>
								<td>'.$a.'</td>
								<td>'. $row["invoice_date"] .'</td>  
								<td>'. $row["service_description2"] .'</td>
								<td>'. $row["service_price2"] .'</td>';
								$gst= $service_price2 * (18/100);
								$gross_total = $service_price2 + $gst;
							
								$output .= '
									<td>'.$gst.'</td>
									<td>'.$gross_total.'</td>
					
									<td >'. $rows["person_name"] .'</td>
									<td >'. $rows["company_name"] .'</td>
									<td >'. $rows["address"] .'</td>
									<td >'. $rows["state"] .'</td>
									<td >'. $rows["email"] .'</td>
									<td >'. $rows["gst1"] .'</td>

							</tr>';
						} 
						if ($service_description3 != '')
						{
							$output .= '
							<tr>
								<td>'.$a.'</td>
								<td>'. $row["invoice_date"] .'</td>  
								<td>'. $row["service_description3"] .'</td>
								<td>'. $row["service_price3"] .'</td>';
								$gst= $service_price3 * (18/100);
								$gross_total = $service_price3 + $gst;
								
								$output .= '
									<td>'.$gst.'</td>
									<td>'.$gross_total.'</td>
					
									<td >'. $rows["person_name"] .'</td>
									<td >'. $rows["company_name"] .'</td>
									<td >'. $rows["address"] .'</td>
									<td >'. $rows["state"] .'</td>
									<td >'. $rows["email"] .'</td>
									<td >'. $rows["gst1"] .'</td>

							</tr>';
						 
						} 
						if ($service_description4 != '')
						{
							$output .= '
							<tr>
								<td>'.$a.'</td>
								<td>'. $row["invoice_date"] .'</td>  
								<td>'. $row["service_description4"] .'</td>
								<td>'. $row["service_price4"] .'</td>';
								$gst= $service_price4 * (18/100);
								$gross_total = $service_price4 + $gst;
							
								$output .= '
									<td>'.$gst.'</td>
									<td>'.$gross_total.'</td>
					
									<td >'. $rows["person_name"] .'</td>
									<td >'. $rows["company_name"] .'</td>
									<td >'. $rows["address"] .'</td>
									<td >'. $rows["state"] .'</td>
									<td >'. $rows["email"] .'</td>
									<td >'. $rows["gst1"] .'</td>

							</tr>';
	 
						}
						if ($service_description5 != '')
						{
							$output .= '
							<tr>
								<td>'.$a.'</td>
								<td>'. $row["invoice_date"] .'</td>  
								<td>'. $row["service_description5"] .'</td>
								<td>'. $row["service_price5"] .'</td>';
								$gst= $service_price5 * (18/100);
								$gross_total = $service_price5 + $gst;
							
								$output .= '
									<td>'.$gst.'</td>
									<td>'.$gross_total.'</td>
					
									<td >'. $rows["person_name"] .'</td>
									<td >'. $rows["company_name"] .'</td>
									<td >'. $rows["address"] .'</td>
									<td >'. $rows["state"] .'</td>
									<td >'. $rows["email"] .'</td>
									<td >'. $rows["gst1"] .'</td>

							</tr>';
							
						} 
						
				$output .='</tr>
                ';  
			} 
			$a++; 
		}  
		else  
		{  
			$output .= '  
                <tr>  
                    <td colspan="5">No Order Found</td>  
                </tr>  
           ';  
		}  
		$output .= '</table>';  
		echo $output;  
	}  
 ?>
 
 
 
<!-- DataTables -->
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables/dataTables.bootstrap.min.js"></script>
<!-- page script -->

<script>
  $(function () {
    $("#example1").DataTable();
  });
</script>

<!-- for  export table data -->
<script type="text/javascript" src="export/jquery.base64.js"></script>
<script type="text/javascript" src="export/tableExport.js"></script>
<!-- end -->

 
			