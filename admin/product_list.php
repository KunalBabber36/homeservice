<?php include 'db_connect.php' ?>
<div class="col-lg-12">
    <div class="card card-outline card-primary">
        <div class="card-header">
            <div class="card-tools">
                <a class="btn btn-block btn-sm btn-default btn-flat border-primary" href="./index.php?page=new_product">
                    <i class="fa fa-plus"></i> Add New
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered" id="list">
                    <colgroup>
                        <col width="5%">
                        <col width="10%">
                        <col width="25%">
                        <col width="25%">
                        <col width="20%">
                        <col width="15%">
                    </colgroup>
                    <thead>
                        <tr>
                            <th class="text-center">#</th>
                            <th>Item Code</th>
                            <th>Product</th>
                            <th>Name</th>
                            <th>Price</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        $qry = $conn->query("SELECT p.*, c.name as cname FROM products p INNER JOIN categories c ON c.id = p.category_id ORDER BY p.name ASC");
                        while ($row = $qry->fetch_assoc()):
                        ?>
                            <tr>
                                <th class="text-center"><?php echo $i++ ?></th>
                                <td><b><?php echo $row['item_code']?></b></td>
                                <td><b><?php echo ucwords($row['cname']) ?></b></td>
                                <td><b><?php echo ucwords($row['name']) ?></b></td>
                                <td class="text-right"><b><?php echo number_format($row['price']) ?></b></td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="./index.php?page=edit_product&id=<?php echo $row['id'] ?>" class="btn btn-primary btn-flat">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <a href="./index.php?page=view_product&id=<?php echo $row['id'] ?>" class="btn btn-info btn-flat">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                        <button type="button" class="btn btn-danger btn-flat delete_product" data-id="<?php echo $row['id'] ?>">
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

<!-- JavaScript Section -->
<script>
    $(document).ready(function(){
        $('#list').DataTable({
            "pageLength": 100,
            "lengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
            "ordering": true,
            "responsive": true
        });

        // Delegate click event to all dynamically loaded rows
        $('#list').on('click', '.delete_product', function(){
            _conf("Are you sure to delete this product?", "delete_product", [$(this).attr('data-id')]);
        });
    });

    function delete_product(id){
        start_load();
        $.ajax({
            url: 'ajax.php?action=delete_product',
            method: 'POST',
            data: {id: id},
            success: function(resp){
                if (resp == 1){
                    alert_toast("Data successfully deleted", 'success');
                    setTimeout(function(){
                        location.reload();
                    }, 1500);
                }
            }
        });
    }
</script>

<!-- Responsive CSS Styling -->
<style>
    .table-responsive {
        margin-top: 1rem;
    }

    .truncate {
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .btn-sm {
        font-size: 12px;
        padding: 6px 12px;
    }

    @media (max-width: 768px) {
        table th, table td {
            font-size: 12px;
        }

        .btn-group button {
            font-size: 14px;
        }

        .card-body {
            padding: 1rem;
        }

        .card-header {
            font-size: 14px;
        }

        .table th, .table td {
            padding: 8px;
        }
    }

    @media (max-width: 576px) {
        .btn-group {
            display: block;
            width: 100%;
        }

        .btn-group .btn {
            width: 100%;
            margin-bottom: 0.5rem;
        }
    }
</style>
