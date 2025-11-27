<?php include('header.php'); ?>

  <!-- Content Wrapper. Contains page content -->
<div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
		<ol class="breadcrumb">
			<li><a href="home.php"><i class="fa fa-dashboard"></i>Home</a></li>
			<li><a href="view_sellers.php">Client's</a></li>
			<li class="active">View all Client's</li>
			<li class="active">Client's Detail</li>
		</ol>
    </section>

    <br><br>

    <!-- Main content -->
    <section class="invoice">
      <!-- title row -->
		<div class="row">
			<div class="col-xs-12">
				<h2 class="page-header">
					<i class="fa fa-globe"></i> Client's Detail
				</h2>
			</div>
		<!-- /.col -->
		</div>
      <!-- info row -->
		 <?php
			$client_id=$_GET['client_id'];
			$view_product_sql="select * from client where id='$client_id'";
			$view_product_query=mysql_query($view_product_sql);
			$view_product_row=mysql_fetch_array($view_product_query);
		 ?>
		<div class="row">
		<!-- accepted payments column -->

		<!-- /.col -->
			<div class="col-xs-6">
				<div class="table-responsive">
					<table class="table">
						<tr>
							<th style="width:50%">Institution / Company Name</th>
							<td><?php echo $view_product_row['company_name'];?></td>
						</tr>

						<tr>
							<th>Person Name</th>
							<td><?php echo $view_product_row['person_name'];?></td>
						</tr>
						<tr>
							<th>Person Designation</th>
							<td><?php echo $view_product_row['person_designation'];?></td>
						</tr>

						<tr>
							<th>Title Of Buisness</th>
							<td><?php echo $view_product_row['title_of_buisness'];?></td>
						</tr>

						<tr>
							<th>City</th>
							<td><?php echo $view_product_row['city'];?></td>
						</tr>
						<tr>
							<th>State</th>
							<td><?php echo $view_product_row['state'];?></td>
						</tr>
						<tr>
							<th>Email</th>
							<td><?php echo $view_product_row['email'];?></td>
						</tr>
						<tr>
							<th>Mobile No.</th>
							<td><?php echo $view_product_row['mobile'];?></td>
						</tr>
					</table>
				</div>
			</div>
		<!-- /.col -->
		</div>
      <!-- /.row -->
      <!-- this row will not appear when printing --> 
    </section>

    <!-- /.content -->
    <div class="clearfix">
	</div>
</div>

<?php include('footer.php'); ?>
