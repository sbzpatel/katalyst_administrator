<?php include('header.php'); ?>

  <!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
		<ol class="breadcrumb">
			<li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
			<li><a href="doctor.php">Invoice's</a></li>
			<li class="active">View all Invoice's</li>
			<li class="active">Edit Invoice</li>
		</ol>
    </section>
    
    <?php 
		$invoice_id=$_GET['invoice_id'];
		$sql="select * from invoice where id='$invoice_id'";
		$query = mysql_query($sql);
		$row = mysql_fetch_assoc($query);
		
		$invoice_date=$row['invoice_date'];
		$client_id=$row['client_id'];
		$sql="select * from client where id='$client_id'";
		$query=mysql_query($sql);
		$rows=mysql_fetch_assoc($query);
		
		
		$person_name=$rows['person_name'];
		
		$person_designation=$rows['person_designation'];
		
		$title_of_buisness=$rows['title_of_buisness'];
		
		$company_name=$rows['company_name'];
		
		$address=$rows['address'];
		
		$postol_code=$rows['postol_code'];
		
		$city=$rows['city'];
		
		$state=$rows['state'];
		
		$email=$rows['email'];
		
		$mobile=$rows['mobile'];
		
		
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
    ?> 
    <!-- Main content -->
    <section class="content">
		<div class="row">
		<!-- left column -->
			<div class="col-md-7">
			<!-- general form elements -->
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">Edit Invoice</h3>
					</div>

				<!-- form start -->
					<form role="form" action="invoice_edit.php" method="post">
						<div class="box-body">
							<div class="form-group">
							<label for="exampleInputPassword1">Invoice Date</label>
							<input type="text" class="form-control" id="invoice_date" name="invoice_date" value="<?php echo $invoice_date ?>" placeholder="YYYY-MM-DD" required readonly>
							<input type="hidden" name="invoice_id" value="<?php echo $invoice_id;?>">
							<input type="hidden" name="client_id" value="<?php echo $client_id;?>">
							</div>

							<div class="form-group">
							<label for="exampleInputPassword1">Person Name</label>
							<input type="text" class="form-control" id="person_name" name="person_name" placeholder="Enter Person Name" required="required" value="<?php echo $person_name?>" readonly>
							</div>

							<div class="form-group">
							<label for="exampleInputPassword1">Person Designation</label>
							<input type="text" class="form-control" id="person_designation" name="person_designation" placeholder="Enter Person Designation" required="required" value="<?php echo $person_designation?>" readonly>
							</div>

							<div class="form-group">
							<label for="exampleInputPassword1">Title Of Buisness</label>
							<input type="text" class="form-control" id="title_of_buisness" name="title_of_buisness" placeholder="Enter Buisness Title" required="required" value="<?php echo $title_of_buisness?>" readonly>
							</div>

							<div class="form-group">
							<label for="exampleInputPassword1">Institution / Company Name</label>
							<input type="text" class="form-control" id="company_name" name="company_name" placeholder="Enter Company Name" required="required" value="<?php echo $company_name?>" readonly>
							</div>

							<div class="form-group">
							<label for="exampleInputPassword1">Institution / Company Address</label>
							<input type="text" class="form-control" id="address" name="address" placeholder="Enter address" required="required" value="<?php echo $address?>" readonly>
							</div>

							<div class="form-group">
							<label for="exampleInputPassword1">Postol Code</label>
							<input type="text" class="form-control" id="postol_code" name="postol_code" placeholder="Enter Postol Code" required="required" value="<?php echo $postol_code;?>" readonly>
							</div>

							<div class="form-group">
							<label for="exampleInputPassword1">City</label>
							<input type="text" class="form-control" id="city" name="city" placeholder="Enter City" required="required" value="<?php echo $city;?>" readonly>
							</div>

							<div class="form-group">
							<label for="exampleInputPassword1">State</label>
							<input type="text" class="form-control" id="state" name="state" placeholder="Enter State" required="required" value="<?php echo $state;?>" readonly>
							</div>

							<div class="form-group">
							<label for="exampleInputPassword1">Email</label>
							<input type="email" class="form-control" id="email" name="email" placeholder="Enter Email" required="required" value="<?php echo $email?>" readonly>
							</div>

							<div class="form-group">
							<label for="exampleInputPassword1">Mobile No.</label>
							<input type="text" class="form-control" id="mobile" name="mobile" placeholder="Enter Mobile" required="required" value="<?php echo $mobile;?>" readonly>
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
											<textarea name="service_description1" class="form-control"><?php echo $service_description1; ?></textarea><br>
										</td>
										<td>
											<input type="number" class="form-control" id="service_price1" name="service_price1" placeholder="Enter Price" value="<?php echo $service_price1;?>">
										</td>
									</tr>
									
									<tr>
									<td class="col-md-9">
										<textarea name="service_description2" class="form-control"><?php echo $service_description2; ?></textarea><br>
									</td>
									<td>
										<input type="number" class="form-control" id="service_price2" name="service_price2" placeholder="Enter Price" value="<?php echo $service_price2 ?>">
									</td>
									</tr>
									
									<tr>
									<td class="col-md-9">
										<textarea name="service_description3" class="form-control"><?php echo $service_description3; ?></textarea><br>
									</td>
									<td>
										<input type="number" class="form-control" id="service_price3" name="service_price3" placeholder="Enter Price" value="<?php echo $service_price3?>">
									</td>
									</tr>
									
									<tr>
									<td class="col-md-9">
										<textarea name="service_description4" class="form-control"><?php echo $service_description4; ?></textarea><br>
									</td>
									<td>
										<input type="number" class="form-control" id="service_price4" name="service_price4" placeholder="Enter Price" value="<?php echo $service_price4?>">
									</td>
									</tr>
									
									<tr>
									<td class="col-md-9">
										<textarea name="service_description5" class="form-control"><?php echo $service_description5; ?></textarea><br>
									</td>
									<td>
										<input type="number" class="form-control" id="service_price5" name="service_price5" placeholder="Enter Price" value="<?php echo $service_price5?>">
									</td>
									</tr>
									
								</tbody>
								</table>
							</div>
							
							<div class="form-group">
								<label for="exampleInputPassword1">GST</label>
								<p><input type="radio" id="gst" name="gst" value="Yes" <?php if($gst=='Yes'){ echo 'checked'; } ?>>Yes</p>
								<p><input type="radio" id="gst" name="gst" value="No" <?php if($gst=='No'){ echo 'checked'; } ?>>No</p>
							</div>
					
							<div class="form-group">
								<label for="exampleInputPassword1">Payment Mode</label>
								<p><input type="radio" id="payment_mode" name="payment_mode" value="Paid By Cheque" <?php if($payment_mode=='Paid By Cheque'){ echo 'checked'; }  else {echo 'unchecked';} ?>>Paid By Cheque</p>
								<p><input type="radio" id="payment_mode" name="payment_mode" value="Successful Online Transfer" <?php if($payment_mode=='Successful Online Transfer'){ echo 'checked'; }  else {echo 'unchecked';} ?>>Successful Online Transfer</p>
								<p><input type="radio" id="payment_mode" name="payment_mode" value="Paid in Cash" <?php if($payment_mode=='Paid in Cash'){ echo 'checked'; }  else {echo 'unchecked';} ?>>Paid in Cash</p>
								<p><input type="radio" id="payment_mode" name="payment_mode" value="Pending" <?php if($payment_mode=='Pending'){ echo 'checked'; }  else {echo 'unchecked';} ?>>Pending</p>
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
