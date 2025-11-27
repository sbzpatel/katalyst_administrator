<?php include('header.php'); ?>

  <!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <ol class="breadcrumb">
			<li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
			<li><a href="home.php">Invoice's</a></li>
			<li class="active">Create New Invoice</li>
      </ol>
    </section>
	
    <!-- Main content -->
    <section class="content">
		<div class="row">
		<!-- left column -->
			<div class="col-md-7">
			<!-- general form elements -->
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">Create New Invoice</h3>
					</div>

				<!-- form start -->
					<form role="form" action="invoice_insert.php" method="post">
						<div class="box-body">
							<div class="form-group">
								<label for="exampleInputPassword1">Invoice Date</label>
								<input type="text" class="form-control" id="invoice_date" name="invoice_date" placeholder="YYYY-MM-DD" required readonly>
							</div>
							
							<div class="form-group">
								<label for="exampleInputPassword1">Select Institution / Company</label>
								<select class="form-control" name="client" required>
								<option selected>Select Client</option>
									<?php 
										$sql="select * from client";
										$query=mysql_query($sql);
										while($row=mysql_fetch_assoc($query))
										{
											$client_id=$row['id'];
											$company_name=$row['company_name'];
											
									?>
										<option value="<?php echo $client_id; ?>"><?php echo $company_name; ?></option>
									<?php 
										}
									?>
								</select>
							</div>

							<div class="form-group">
								<label for="exampleInputPassword1">Services</label>
								<table class="table table-bordered table-stripped">
								<thead>
								<th class="col-md-9">Description</th><th>Price</th>
								</thead>
								<tbody>
									<tr>
										<td class="col-md-9">
											<textarea name="service_description1" class="form-control"></textarea><br>
										</td>
										<td>
											<input type="number" class="form-control" id="service_price1" name="service_price1" placeholder="Enter Price">
										</td>
									</tr>
									<tr>
									<td class="col-md-9">
										<textarea name="service_description2" class="form-control"></textarea><br>
									</td>
									<td>
										<input type="number" class="form-control" id="service_price2" name="service_price2" placeholder="Enter Price" >
									</td>
									</tr>
									<tr>
									<td class="col-md-9">
										<textarea name="service_description3" class="form-control"></textarea><br>
									</td>
									<td>
										<input type="number" class="form-control" id="service_price3" name="service_price3" placeholder="Enter Price">
									</td>
									</tr>
									<tr>
									<td class="col-md-9">
										<textarea name="service_description4" class="form-control"></textarea><br>
									</td>
									<td>
										<input type="number" class="form-control" id="service_price4" name="service_price4" placeholder="Enter Price">
									</td>
									</tr>
									<tr>
									<td class="col-md-9">
										<textarea name="service_description5" class="form-control"></textarea><br>
									</td>
									<td>
										<input type="number" class="form-control" id="service_price5" name="service_price5" placeholder="Enter Price">
									</td>
									</tr>
								</tbody>
								</table>
							</div>
							
							<div class="form-group">
								<label for="exampleInputPassword1">GST</label>
								<p><input type="radio" id="gst" name="gst" value="Yes">Yes</p>
								<p><input type="radio" id="gst" name="gst" value="No">No</p>
							</div>
							
							<div class="form-group">
								<label for="exampleInputPassword1">Payment Mode</label>
								<p><input type="radio" id="payment_mode" name="payment_mode" value="Paid By Cheque">Paid By Cheque</p>
								<p><input type="radio" id="payment_mode" name="payment_mode" value="Successful Online Transfer">Successful Online Transfer</p>
								<p><input type="radio" id="payment_mode" name="payment_mode" value="Paid in Cash">Paid in Cash</p>
								<p><input type="radio" id="payment_mode" name="payment_mode" value="Pending">Pending</p>
							</div>
						</div>
						
						<div class="box-footer">
							<input type="submit" class="btn btn-primary" name="submit" value="SUBMIT">
						</div>
					</form>
				</div>
			</div>
		</div>
</div>	
    </section>
</div>
  
<?php include('footer.php');?>
  
  
  <!-- bootstrap datepicker -->
<script src="plugins/datepicker/bootstrap-datepicker.js"></script>
<script src="plugins/datatables/jquery.dataTables.min.js"></script>
<script src="plugins/datatables/dataTables.bootstrap.min.js"></script>


<script>
      $('#invoice_date').datepicker({
       autoclose: true,
       format: "yyyy-mm-dd",
     });
</script>
