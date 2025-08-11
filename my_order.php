<?php include 'admin/db_connect.php' ?>
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
			<!-- Responsive table wrapper -->
			<div class="table-responsive">
				<table class="table table-hover table-bordered table-striped">
					<thead class="thead-secondary text-center">
						<tr>
							<th>#</th>
							<th>Date Ordered</th>
							<th>Order Code</th>
							<th>Delivery Address</th>
							<th>Status</th>
							<th>Action</th>
						</tr>
					</thead>
					<tbody>
						<?php 
						$i = 1;
						$query = $conn->query("SELECT * FROM orders where user_id = '{$_SESSION['user_id']}' order by unix_timestamp(date_created)");
						while($row= $query->fetch_assoc()):
						?>
						<tr>
							<td class="text-center"><?php echo $i++ ?></td>
							<td><?php echo date("M d, Y",strtotime($row['date_created'])) ?></td>
							<td><?php echo $row['ref_id'] ?></td>
							<td><?php echo $row['delivery_address'] ?></td>
							<td class="text-center align-middle">
	<div class="d-flex justify-content-center">
		<?php if($row['status'] == 0): ?>
			<span class="badge badge-secondary text-center">Pending</span>
		<?php elseif($row['status'] == 1): ?>
			<span class="badge badge-primary text-center">Verified</span>
		<?php elseif($row['status'] == 2): ?>
			<span class="badge badge-info text-center">Shipped</span>
		<?php elseif($row['status'] == 3): ?>
			<span class="badge badge-success text-center">Delivered</span>
		<?php else: ?>
			<span class="badge badge-danger text-center">Cancelled</span>
		<?php endif; ?>
	</div>
</td>

							<td class="text-center">
								<a href="javascript:void(0)" data-id="<?php echo $row['id'] ?>" data-code="<?php echo $row['ref_id'] ?>" class="btn btn-primary btn-sm view_order mb-1">
									<i class="fas fa-eye"></i> View
								</a>
								<?php if($row['status'] == 0): ?>
								<a href="javascript:void(0)" data-id="<?php echo $row['id'] ?>" class="btn btn-danger btn-sm cancel_order ml-1 mb-1">
									<i class="fas fa-times-circle"></i> Cancel
								</a>
								<?php endif; ?>
							</td>
						</tr>
						<?php endwhile; ?>
					</tbody>
				</table>
			</div>
			<!-- End table responsive -->
		</div>
	</div>
</div>
<script>
	$(document).ready(function(){
		$('table').DataTable();

		$('.view_order').click(function(){
			uni_modal("My Order " + $(this).attr('data-code'), "view_order.php?id=" + $(this).attr('data-id'), "large");
		});

		$('.cancel_order').click(function(){
			var id = $(this).attr('data-id');
			if(confirm("Are you sure you want to cancel this order?")) {
				$.ajax({
					url: 'admin/ajax.php?action=cancel_order',
					method: 'POST',
					data: { id: id },
					success: function(resp){
						if(resp == 1){
							alert_toast("Order successfully cancelled.", 'success');
							setTimeout(function(){
								location.reload();
							}, 1500);
						} else {
							alert_toast("Failed to cancel the order.", 'error');
						}
					}
				});
			}
		});
	});
</script>
