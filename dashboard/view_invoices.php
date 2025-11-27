<?php include('header.php'); ?>

<link rel="stylesheet" href="plugins/datatables/dataTables.bootstrap.css">
  <!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
		<h1>
			View all Invoice's
		</h1>
		<ol class="fa breadcrumb">
			<li><a href="home.php"><i class="fa fa-dashboard"></i>Home</a></li>
			<li><a href="home.php">Invoice's</a></li>
			<li class="active">View all Invoice's</li>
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
									<th>Invoice_date</th>
									<th>Person Name</th>
									<th>Company Name</th>
									<!--th>address</th>
									<th>City</th>
									<th>State</th>
									<th>Email</th-->
									<th>payment_mode</th>
									<th>Action</th>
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
										$invoice_date=$row['invoice_date'];
										$client_id=$row['client_id'];
										$sql="select * from client where id='$client_id'";
										$query=mysql_query($sql);
										$rows=mysql_fetch_assoc($query);
										
										$person_name=$rows['person_name'];
										
										$company_name=$rows['company_name'];
										
										$address=$rows['address'];
										
										$city=$rows['city'];
										
										$state=$rows['state'];
										
										$email=$rows['email'];
										
										$payment_mode=$row['payment_mode'];
									?>
								<tr>
									<td><?php echo $a; ?></td>
									<td><?php echo $invoice_date; ?></td>
									<td><?php echo $person_name; ?></td>
									<td><?php echo $company_name; ?></td>
									<?php /*?><td><?php echo $address; ?></td>
									<td><?php echo $city; ?></td>
									<td><?php echo $state; ?></td>
									<td><?php echo $email; ?></td><?php */?>
									<td><?php echo $payment_mode; ?></td>
									
									<td>
										<div class="btn">
											<a href="view_invoice.php?invoice_id=<?php echo $invoice_id; ?>" class="btn btn-link btn-sm" target="_blank">View</a>
											<a href="edit_invoice.php?invoice_id=<?php echo $invoice_id; ?>" class="btn btn-link btn-sm">Edit</a> 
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
