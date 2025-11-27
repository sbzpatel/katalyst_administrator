<?php include('header.php'); ?>

  <!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <section class="content-header">
		<ol class="breadcrumb">
			<li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
			<li><a href="doctor.php">Client's</a></li>
			<li class="active">View all Client's</li>
			<li class="active">Edit Client</li>
		</ol>
    </section>
    
   <?php 
		$client_id=$_GET['client_id'];
		$sql="select * from client where id='$client_id'";
		$query = mysql_query($sql);
		$row = mysql_fetch_assoc($query);
		
		$person_name=$row['person_name'];
		
		$person_designation=$row['person_designation'];
		
		$title_of_buisness=$row['title_of_buisness'];
		
		$company_name=$row['company_name'];
		
		$address=$row['address'];
		
		$postol_code=$row['postol_code'];
		
		$city=$row['city'];
		
		$state=$row['state'];
		
		$email=$row['email'];
		
		$mobile=$row['mobile'];	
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
						<h3 class="box-title">Edit Client</h3>
					</div>

				<!-- form start -->
					<form role="form" action="client_edit.php" method="post">
						<div class="box-body">
							<div class="form-group">
								<label for="exampleInputPassword1">Institution / Company Name</label>
								<input type="text" class="form-control" id="company_name" name="company_name" placeholder="Enter Company Name" required="required" value="<?php echo $company_name; ?>">
								<input type="hidden" class="form-control" id="" name="client_id" placeholder="" required="required" value="<?php echo $client_id; ?>">
							</div>
							
							<div class="form-group">
								<label for="exampleInputPassword1">Person Name</label>
								<input type="text" class="form-control" id="person_name" name="person_name" placeholder="Enter Person Name" required="required" value="<?php echo $person_name; ?>">
							</div>

							<div class="form-group">
								<label for="exampleInputPassword1">Person Designation</label>
								<input type="text" class="form-control" id="person_designation" name="person_designation" placeholder="Enter Person Designation" required="required" value="<?php echo $person_designation; ?>">
							</div>
							
							<div class="form-group">
								<label for="exampleInputPassword1">Title Of Buisness</label>
								<input type="text" class="form-control" id="title_of_buisness" name="title_of_buisness" placeholder="Enter Buisness Title" required="required" value="<?php echo $title_of_buisness; ?>">
							</div>
							
							<div class="form-group">
								<label for="exampleInputPassword1">Institution / Company Address</label>
								<input type="text" class="form-control" id="address" name="address" placeholder="Enter address" required="required" value="<?php echo $address; ?>">
							</div>
							
							<div class="form-group">
							<label for="exampleInputPassword1">Postol Code</label>
								<input type="text" class="form-control" id="postol_code" name="postol_code" placeholder="Enter Postol Code" required="required" value="<?php echo $postol_code; ?>">		
							</div>

							<div class="form-group">
								<label for="exampleInputPassword1">City</label>
								<input type="text" class="form-control" id="city" name="city" placeholder="Enter City" required="required" value="<?php echo $city; ?>">
							</div>

							<div class="form-group">
								<label for="exampleInputPassword1">State</label>
								<input type="text" class="form-control" id="state" name="state" placeholder="Enter State" required="required" value="<?php echo $state; ?>">
							</div>

							<div class="form-group">
								<label for="exampleInputPassword1">Email</label>
								<input type="email" class="form-control" id="email" name="email" placeholder="Enter Email" required="required" value="<?php echo $email; ?>">
							</div>

							<div class="form-group">
								<label for="exampleInputPassword1">Mobile No.</label>
								<input type="text" class="form-control" id="mobile" name="mobile" placeholder="Enter Mobile" required="required" value="<?php echo $mobile; ?>">
							</div>
							
							<div class="form-group">
								<label for="exampleInputPassword1">GST No.</label>
								<input type="text" class="form-control" id="gst" name="gst" placeholder="Enter GST" required="required" value="<?php echo $gst; ?>">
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
