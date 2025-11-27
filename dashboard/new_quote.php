<?php include('header.php'); ?>

  <!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <ol class="breadcrumb">
			<li><a href="home.php"><i class="fa fa-dashboard"></i> Home</a></li>
			<li><a href="home.php">Quotations</a></li>
			<li class="active">Create Quotation</li>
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
						<h3 class="box-title">Create Quotation</h3>
					</div>

				<!-- form start -->
					<form role="form" action="quote_insert.php" method="post">
						<div class="box-body">
							<div class="form-group">
								<label for="exampleInputPassword1">Enter Quotation Date</label>
								<input type="text" class="form-control" id="quotation_date" name="quotation_date" placeholder="YYYY-MM-DD" required readonly>
							</div>
							
							<div class="form-group">
								<label for="exampleInputPassword1">Enter Quotation Title</label>
								<input type="text" class="form-control" id="quotation_title" name="quotation_title" placeholder="Quotation Title" required>
							</div>
					
							<div class="form-group">
								<label for="exampleInputPassword1">Enter Quotation Description</label>
								<textarea name="quotation_description" id="editor1" name="editor1" rows="10" cols="80"></textarea>
							</div>
							
							<div class="form-group">
								<label for="exampleInputPassword1">Enter Payment Terms</label>
								<input type="text" class="form-control" id="payment_terms" name="payment_terms" placeholder="Payment Terms" required>
							</div>
							
							<div class="form-group">
								<label for="exampleInputPassword1">Total Cost</label>
								<input type="text" class="form-control" id="total_cost" name="total_cost" placeholder="Total Cost" required>
							</div>
							
							<div class="form-group">
								<label for="exampleInputPassword1">Enter Required Duration</label>
								<input type="text" class="form-control" id="required_duration" name="required_duration" placeholder="Required Duration" required>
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
