<?php include('header.php'); ?>

<link rel="stylesheet" href="plugins/datatables/dataTables.bootstrap.css">
  <!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
		<h1>
			View all Quotation's
		</h1>
		<ol class="fa breadcrumb">
			<li><a href="home.php"><i class="fa fa-dashboard"></i>Home</a></li>
			<li><a href="home.php">Quotation</a></li>
			<li class="active">View Quotations</li>
		</ol>
    </section>

    <!-- Main content -->
    <section class="content">
		<div class="row">
			<div class="col-xs-12">
			  <!-- /.box -->

				<div class="box">
				<!-- /.box-header -->
					<div class="box-body">
						<table id="example1" class="table table-bordered table-striped">
							<thead>
								<tr>
									<th>Id</th>
									<th>Quotation_date</th>
									<th>Quotation Title</th>
									<th>Total Cost</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
									<?php 
									$a = 1;
									$sql="select * from quotations order by quotation_id desc";
									$result = mysql_query($sql);
									while($row = mysql_fetch_assoc($result))
									{
										$quotation_id=$row['quotation_id'];
										$quotation_date=$row['quotation_date'];
										$quotation_title=$row['quotation_title'];
										$quotation_description=$row['quotation_description'];
										$quotation_payment_terms=$row['quotation_payment_terms'];
										$quotation_total_cost=$row['quotation_total_cost'];
										$quotation_required_duration=$row['quotation_required_duration'];
									
									?>
								<tr>
									<td><?php echo $a; ?></td>
									<td><?php echo $quotation_date; ?></td>
									<td><?php echo $quotation_title; ?></td>
									<td><?php echo $quotation_total_cost; ?></td>
									<td>
										<div class="btn">
											<a href="view_quote.php?quote_id=<?php echo $quotation_id; ?>" class="btn btn-link btn-sm" target="_blank">View</a>
											<a href="edit_quote.php?quote_id=<?php echo $quotation_id; ?>" class="btn btn-link btn-sm">Edit</a> 
										</div>	
									</td>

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
