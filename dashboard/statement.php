<?php include('header.php'); ?>

<link rel="stylesheet" href="plugins/datatables/dataTables.bootstrap.css">
  <!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
		<h1>
			View all Statement's
		</h1>
		<ol class="fa breadcrumb">
			<li><a href="home.php"><i class="fa fa-dashboard"></i>Home</a></li>
			<li><a href="home.php">Invoice's</a></li>
			<li class="active">View all Invoice's</li>
		</ol>
    </section>

    <!-- Main content -->
	
    <section class="content">
	<!-- export data -->
	<div class="col-md-12">
		<div class="btn-group col-md-4" style="float:right;">
			<a class="btn btn-warning btn-sm dropdown-toggle"   href="#" onclick="$('#example1').tableExport({type:'excel',escape:'false'});"> <img src="export/xls.png" width="24px"  >Export To XLS</a>
		</div>
		
		<div class="col-md-8">
			<form role="form" action="invoice_insert.php" method="post">
					<div class="form-group col-md-4">
						<input type="text" name="from_date" id="from_date" class="form-control" placeholder="From Date" />
					</div>
					<div class="form-group col-md-4">
						<input type="text" name="to_date" id="to_date" class="form-control" placeholder="To Date" />  
					</div>
					<div class="form-group col-md-4">
						<input type="button" name="filter" id="filter" value="Filter" class="btn btn-info" />  
					</div>
			</form>
		</div>
	</div>
		<!-- end -->
		
		<div class="row">
			<div class="col-xs-12">
			  <!-- /.box -->
				
				<div class="box">
				
				<!-- /.box-header -->
					<div class="box-body" style="overflow-x:scroll;" id="order_table">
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
							<tbody>
								<?php 
								$a = 1;
								$sql="select * from invoice order by id desc";
								$result = mysql_query($sql);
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
		
								?>
								<tr>
									<td ><?php echo $a; ?></td>
									<td ><?php echo $invoice_date; ?></td>
									<td><?php echo $service_description1; ?></td>
									<td><?php echo $service_price1; ?></td>
										<?php $gst= $service_price1 * (18/100);
										$gross_total = $service_price1 + $gst;
										?>
									<td><?php echo $gst; ?></td>
									<td><?php echo $gross_total; ?></td>
									
									<td ><?php echo $person_name; ?></td>
									<td ><?php echo $company_name; ?></td>
									<td ><?php echo $address; ?></td>
									<td ><?php echo $state; ?></td>
									<td ><?php echo $email; ?></td>
									<td ><?php echo $gst1; ?></td>
									
									<?php 
									if ($service_description2 != ''){
									?>
										<tr>
											<td ><?php echo $a; ?></td>
											<td ><?php echo $invoice_date; ?></td>
											<td><?php echo $service_description2; ?></td>
											<td><?php echo $service_price2; ?></td>
											<?php $gst= $service_price2 * (18/100);
											$gross_total = $service_price2 + $gst;
											?>
											<td><?php echo $gst; ?></td>
											<td><?php echo $gross_total; ?></td>
											
											<td ><?php echo $person_name; ?></td>
											<td ><?php echo $company_name; ?></td>
											<td ><?php echo $address; ?></td>
											<td ><?php echo $state; ?></td>
											<td ><?php echo $email; ?></td>
											<td ><?php echo $gst; ?></td>

										</tr>
									
									<?php 
									} if ($service_description3 != ''){
									?>
										<tr>
											<td ><?php echo $a; ?></td>
											<td ><?php echo $invoice_date; ?></td>
											<td><?php echo $service_description3; ?></td>
											<td><?php echo $service_price3; ?></td>
											<?php $gst= $service_price3 * (18/100);
											$gross_total = $service_price3 + $gst;
											?>
											<td><?php echo $gst; ?></td>
											<td><?php echo $gross_total; ?></td>
											<td ><?php echo $person_name; ?></td>
											<td ><?php echo $company_name; ?></td>
											<td ><?php echo $address; ?></td>
											<td ><?php echo $state; ?></td>
											<td ><?php echo $email; ?></td>
											<td ><?php echo $gst; ?></td>
										</tr>
										
									<?php 
									} if ($service_description4 != ''){
									?>
										<tr>
											<td ><?php echo $a; ?></td>
											<td ><?php echo $invoice_date; ?></td>
											<td><?php echo $service_description4; ?></td>
											<td><?php echo $service_price4; ?></td>
											<?php $gst= $service_price4 * (18/100);
											$gross_total = $service_price4 + $gst;
											?>
											<td><?php echo $gst; ?></td>
											<td><?php echo $gross_total; ?></td>
											<td ><?php echo $person_name; ?></td>
											<td ><?php echo $company_name; ?></td>
											<td ><?php echo $address; ?></td>
											<td ><?php echo $state; ?></td>
											<td ><?php echo $email; ?></td>
											<td ><?php echo $gst; ?></td>
										</tr>
										
									<?php 
									} if ($service_description5 != ''){
									?>
										<tr>
											<td ><?php echo $a; ?></td>
											<td ><?php echo $invoice_date; ?></td>
											<td><?php echo $service_description5; ?></td>
											<td><?php echo $service_price5; ?></td>
											<?php $gst= $service_price5 * (18/100);
											$gross_total = $service_price5 + $gst;
											?>
											<td><?php echo $gst; ?></td>
											<td><?php echo $gross_total; ?></td>
											<td ><?php echo $person_name; ?></td>
											<td ><?php echo $company_name; ?></td>
											<td ><?php echo $address; ?></td>
											<td ><?php echo $state; ?></td>
											<td ><?php echo $email; ?></td>
											<td ><?php echo $gst; ?></td>
										</tr>
									<?php } ?>
									
									
								</tr>
								
								
								<?php $a++; } ?>
							</tbody>
						</table>
					</div>
				<!-- /.box-body -->
				</div>
			  <!-- /.box -->
			</div>
		<!-- /.col -->
		</div>
      <!-- /.row -->
    </section>
    <!-- /.content -->
</div>
  
<?php include('footer.php'); ?>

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

 
  <!-- bootstrap datepicker -->
<script src="plugins/datepicker/bootstrap-datepicker.js"></script>


<script>
     
</script>

<script>  
      $(document).ready(function(){  
            $('#from_date').datepicker({
			   autoclose: true,
			   format: "yyyy-mm-dd",
			 });
			 
			  $('#to_date').datepicker({
			   autoclose: true,
			   format: "yyyy-mm-dd",
			 });
           $(function(){  
                $("#from_date").datepicker();  
                $("#to_date").datepicker();  
           });  
           $('#filter').click(function(){  
                var from_date = $('#from_date').val();  
                var to_date = $('#to_date').val();  
                if(from_date != '' && to_date != '')  
                {  
                     $.ajax({  
                          url:"filter.php",  
                          method:"POST",  
                          data:{from_date:from_date, to_date:to_date},  
                          success:function(data)  
                          {  
                               $('#order_table').html(data);  
                          }  
                     });  
                }  
                else  
                {  
                     alert("Please Select Date");  
                }  
           });  
      });  
 </script>
