<?php include('header.php'); ?>

<link rel="stylesheet" href="plugins/datatables/dataTables.bootstrap.css">
  <!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
		<h1>
			View all Client's
		</h1>
		<ol class="fa breadcrumb">
			<li><a href="home.php"><i class="fa fa-dashboard"></i>Home</a></li>
			<li><a href="home.php">Client's</a></li>
			<li class="active">View all Client's</li>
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
									<th>Person Name</th>
									<th>Company Name</th>
									<th>address</th>
									<th>City</th>
									<th>State</th>
									<th>Email</th>
									<th>Action</th>
								</tr>
							</thead>
							<tbody>
									<?php 
									$a = 1;
									$sql="select * from client order by id desc";
									$result = mysql_query($sql);
									while($row = mysql_fetch_assoc($result))
									{
										$client_id=$row['id'];
										$person_name=$row['person_name'];
										$company_name=$row['company_name'];
										$address=$row['address'];
										$city=$row['city'];
										$state=$row['state'];
										$email=$row['email'];
									?>
								<tr>
									<td><?php echo $a; ?></td>
									<td><?php echo $person_name; ?></td>
									<td><?php echo $company_name; ?></td>
									<td><?php echo $address; ?></td>
									<td><?php echo $city; ?></td>
									<td><?php echo $state; ?></td>
									<td><?php echo $email; ?></td>
									<td>
										<div class="btn btn-group-vertical">
											<a href="view_client.php?client_id=<?php echo $client_id; ?>" class="btn btn-warning btn-sm"><i class="fa fa-eye" aria-hidden="true"></i>
											view</a>  <br>
											<a href="edit_client.php?client_id=<?php echo $client_id; ?>" class="btn btn-success btn-sm"> <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
											Edit</a><br>
											<a href="client_delete.php?client_id=<?php echo $client_id; ?>" class="btn btn-danger btn-sm"> <i class="fa fa-pencil-square-o" aria-hidden="true"></i>
											Delete</a>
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
