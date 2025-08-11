<?php include 'db_connect.php' ?>
<div class="col-lg-12">
    <div class="card card-outline card-success">
        <div class="card-header">
            <div class="card-tools">
                <a class="btn btn-block btn-sm btn-default btn-flat border-primary" href="./index.php?page=new_user"><i class="fa fa-plus"></i> Add New User</a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive"> <!-- Make the table scrollable on small devices -->
                <table class="table table-hover table-bordered" id="list">
                    <thead>
                        <tr>
                            <th class="text-center">#</th>
                            <th>Name</th>
                            <th>Contact #</th>
                            <th>Role</th>
                            <th>Email</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        $type = array('',"Admin","User");
                        $qry = $conn->query("SELECT *, concat(lastname, ', ', firstname, ' ', middlename) as name FROM users ORDER BY concat(lastname, ', ', firstname, ' ', middlename) ASC");
                        while ($row = $qry->fetch_assoc()):
                        ?>
                        <tr>
                            <th class="text-center"><?php echo $i++ ?></th>
                            <td><b><?php echo ucwords($row['name']) ?></b></td>
                            <td><b><?php echo $row['contact'] ?></b></td>
                            <td><b><?php echo $type[$row['type']] ?></b></td>
                            <td><b><?php echo $row['email'] ?></b></td>
                            <td class="text-center">
                                <div class="btn-group">
                                    <button type="button" class="btn btn-default btn-sm btn-flat border-info wave-effect text-info dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
                                        Action
                                    </button>
                                    <div class="dropdown-menu">
                                        <a class="dropdown-item view_user" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">View</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item" href="./index.php?page=edit_user&id=<?php echo $row['id'] ?>">Edit</a>
                                        <div class="dropdown-divider"></div>
                                        <a class="dropdown-item delete_user" href="javascript:void(0)" data-id="<?php echo $row['id'] ?>">Delete</a>
                                    </div>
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
    $(document).ready(function(){
        $('#list').dataTable();
        $('.view_user').click(function(){
            uni_modal("<i class='fa fa-id-card'></i> User Details", "view_user.php?id=" + $(this).attr('data-id'));
        });
        $('.delete_user').click(function(){
            _conf("Are you sure to delete this user?", "delete_user", [$(this).attr('data-id')]);
        });
    });

    function delete_user($id){
        start_load();
        $.ajax({
            url: 'ajax.php?action=delete_user',
            method: 'POST',
            data: {id: $id},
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

<!-- Add custom CSS for better responsiveness -->
<style>
    /* Ensure the table is scrollable on smaller screens */
    .table-responsive {
        margin-top: 1rem;
    }

    /* Adjust button sizes for mobile screens */
    .btn-sm {
        font-size: 12px;
        padding: 6px 12px;
    }

    /* Media queries for small screens */
    @media (max-width: 768px) {
        table th, table td {
            font-size: 12px; /* Smaller font size for smaller devices */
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

        /* Adjust table padding */
        .table th, .table td {
            padding: 8px;
        }

        /* Stack buttons vertically on very small screens */
        .btn-group {
            display: block;
            width: 100%;
        }

        .btn-group .btn {
            width: 100%;
            margin-bottom: 0.5rem;
        }
    }

    @media (max-width: 576px) {
        /* Stack buttons vertically on smaller screens */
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
