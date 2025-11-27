<?php include('header.php'); ?>

  <!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
		<ol class="breadcrumb">
			<li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
			<li><a href="doctor.php">Quotations</a></li>
			<li class="active">View all Quotations's</li>
			<li class="active">Edit Quotation</li>
		</ol>
    </section>
    
    <?php 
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
    ?> 
    <!-- Main content -->
    <section class="content">
		<div class="row">
		<!-- left column -->
			<div class="col-md-7">
			<!-- general form elements -->
				<div class="box box-primary">
					<div class="box-header with-border">
						<h3 class="box-title">Edit Quotation</h3>
					</div>

				<!-- form start -->
					<form role="form" action="quote_edit.php" method="post">
						<div class="box-body">
							<div class="form-group">
								<label for="exampleInputPassword1">Enter Quotation Date</label>
								<input type="text" class="form-control" id="quotation_date" name="quotation_date" placeholder="YYYY-MM-DD" required value="<?php echo $quotation_date; ?>" readonly>
								<input type="hidden" name="quotation_id" value="<?php echo $quotation_id; ?>">
							</div>
							
							<div class="form-group">
								<label for="exampleInputPassword1">Enter Quotation Title</label>
								<input type="text" class="form-control" id="quotation_title" name="quotation_title" placeholder="Quotation Title" required value="<?php echo $quotation_title; ?>">
							</div>
					
							<div class="form-group">
								<label for="exampleInputPassword1">Enter Quotation Description</label>
								<textarea name="quotation_description" id="editor1" name="editor1" rows="10" cols="80"><?php echo $quotation_description; ?></textarea>
							</div>
							
							<div class="form-group">
								<label for="exampleInputPassword1">Enter Payment Terms</label>
								<input type="text" class="form-control" id="payment_terms" name="payment_terms" placeholder="Payment Terms" required value="<?php echo $quotation_payment_terms; ?>">
							</div>
							
							<div class="form-group">
								<label for="exampleInputPassword1">Enter Total Cost</label>
								<input type="text" class="form-control" id="total_cost" name="total_cost" placeholder="Total Cost" required value="<?php echo $quotation_total_cost;?>">
							</div>
							<div class="form-group">
								<label for="exampleInputPassword1">Enter Required Duration</label>
								<input type="text" class="form-control" id="required_duration" name="required_duration" placeholder="Required Duration" required value="<?php echo $quotation_required_duration;?>">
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
      $('#quotation_date').datepicker({
       autoclose: true,
       format: "yyyy-mm-dd",
     });
</script>
  
  
  <!-- CK Editor -->
<script src="https://cdn.ckeditor.com/4.5.7/standard/ckeditor.js"></script>
<!-- Bootstrap WYSIHTML5 -->
<script src="../../plugins/bootstrap-wysihtml5/bootstrap3-wysihtml5.all.min.js"></script>
<script>
  $(function () {
    // Replace the <textarea id="editor1"> with a CKEditor
    // instance, using default configuration.
    CKEDITOR.replace('editor1');
    //bootstrap WYSIHTML5 - text editor
    $(".textarea").wysihtml5();
  });
</script>

