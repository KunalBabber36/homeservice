<?php include 'db_connect.php' ?>
<div class="col-lg-12">
	<div class="card card-outline card-primary">
		<div class="card-body">
			<div class="table-responsive">
				<table class="table table-hover table-bordered">
					<thead>
						<tr>
							<th class="text-center">#</th>
							<th class="text-center">Date Ordered</th>
							<th class="text-center">Order Code</th>
							<th class="text-center">Delivery Address</th>
							<th class="text-center">Username</th>
							<th class="text-center">Email</th>
							<th class="text-center">ContactNo</th>
							<th class="text-center">Status</th>
							<th class="text-center">Action</th>
						</tr>
					</thead>
					<tbody>
						<?php 
						$i = 1;
						$query = $conn->query("SELECT o.*, 
												CONCAT(u.lastname, ', ', u.firstname, ' ', u.middlename) AS name, 
												u.email, u.contact 
												FROM orders o 
												INNER JOIN users u ON u.id = o.user_id 
												ORDER BY unix_timestamp(o.date_created)");

						if (!$query) {
						    die("Query failed: " . $conn->error);
						}

						while ($row = $query->fetch_assoc()):
						?>
						<tr>
							<td class="text-center"><?php echo $i++ ?></td>
							<td><?php echo date("M d, Y", strtotime($row['date_created'])) ?></td>
							<td><?php echo $row['ref_id'] ?></td>
							<td><?php echo $row['delivery_address'] ?></td>
							<td><?php echo $row['name'] ?></td>
							<td><?php echo $row['email'] ?></td>
							<td><?php echo $row['contact'] ?></td>
							<td class="text-center">
								<?php if ($row['status'] == 0): ?>
									<span class="badge badge-secondary">Pending</span>
								<?php elseif ($row['status'] == 1): ?>
									<span class="badge badge-primary">Verified</span>
								<?php elseif ($row['status'] == 2): ?>
									<span class="badge badge-info">Shipped</span>
								<?php elseif ($row['status'] == 3): ?>
									<span class="badge badge-success">Delivered</span>
								<?php else: ?>
									<span class="badge badge-danger">Cancelled</span>
								<?php endif; ?>
							</td>
							<td class="text-center">
								<div class="btn-group">
									<a href="javascript:void(0)" class="btn btn-primary btn-flat update_order" data-id="<?php echo $row['id'] ?>" data-code="<?php echo $row['ref_id'] ?>">
										<i class="fas fa-edit"></i>
									</a>
									<a href="javascript:void(0)" data-id="<?php echo $row['id'] ?>" data-code="<?php echo $row['ref_id'] ?>" class="btn btn-info btn-flat view_order">
										<i class="fas fa-eye"></i>
									</a>
									<button type="button" class="btn btn-danger btn-flat delete_order" data-id="<?php echo $row['id'] ?>">
										<i class="fas fa-trash"></i>
									</button>
								</div>
							</td>
						</tr>
						<?php endwhile; ?>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<script>
	$(document).ready(function() {
		// Enhance DataTables to show more rows and allow "All" option
		$('table').dataTable({
			"pageLength": 100,
			"lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]]
		});

		// View Order Button
		$('.view_order').click(function() {
			uni_modal("Order " + $(this).attr('data-code'), "view_order.php?id=" + $(this).attr('data-id'), "large");
		});

		// Update Order Button
		$('.update_order').click(function() {
			uni_modal("Update Order " + $(this).attr('data-code') + ' Status', "manage_order.php?id=" + $(this).attr('data-id'));
		});

		// Delete Order Button
		$('.delete_order').click(function() {
			_conf("Are you sure to delete this order?", "delete_order", [$(this).attr('data-id')]);
		});
	});

	// AJAX Delete Function
	function delete_order($id) {
		start_load();
		$.ajax({
			url: 'ajax.php?action=delete_order',
			method: 'POST',
			data: { id: $id },
			success: function(resp) {
				if (resp == 1) {
					alert_toast("Data successfully deleted", 'success');
					setTimeout(function() {
						location.reload();
					}, 1500);
				}
			}
		});
	}
</script>
