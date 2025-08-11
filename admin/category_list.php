<?php include 'db_connect.php' ?>
<div class="col-lg-12">
    <div class="card card-outline card-primary">
        <div class="card-header">
            <div class="card-tools">
                <a class="btn btn-block btn-sm btn-default btn-flat border-primary" href="./index.php?page=new_category">
                    <i class="fa fa-plus"></i> Add New
                </a>
            </div>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-hover table-bordered" id="list">
                    <colgroup>
                        <col width="10%">
                        <col width="30%">
                        <col width="50%">
                        <col width="10%">
                    </colgroup>
                    <thead>
                        <tr>
                            <th class="text-center">#</th>
                            <th>Name</th>
                            <th>Description</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        $i = 1;
                        $qry = $conn->query("SELECT * FROM categories ORDER BY unix_timestamp(date_created) DESC");
                        while ($row = $qry->fetch_assoc()):
                            $trans = get_html_translation_table(HTML_ENTITIES, ENT_QUOTES);
                            unset($trans["\""], $trans["<"], $trans[">"], $trans["<h2"]);
                            $desc = strtr(html_entity_decode($row['description']), $trans);
                            $desc = str_replace(array("<li>", "</li>"), array("", ", "), $desc);
                        ?>
                            <tr>
                                <th class="text-center"><?php echo $i++ ?></th>
                                <td><b><?php echo ucwords($row['name']) ?></b></td>
                                <td><b class="truncate"><?php echo strip_tags($desc) ?></b></td>
                                <td class="text-center">
                                    <div class="btn-group">
                                        <a href="./index.php?page=edit_category&id=<?php echo $row['id'] ?>" class="btn btn-primary btn-flat">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        <button type="button" class="btn btn-danger btn-flat delete_category" data-id="<?php echo $row['id'] ?>">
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
    $(document).ready(function(){
        $('#list').DataTable({
            pageLength: 100,
            lengthMenu: [[10, 25, 50, 100, -1], [10, 25, 50, 100, "All"]],
            ordering: true,
            responsive: true
        });

        // Use event delegation to work on paginated rows
        $('#list').on('click', '.delete_category', function(){
            _conf("Are you sure to delete this category?", "delete_category", [$(this).data('id')])
        });
    });

    function delete_category(id){
        start_load();
        $.ajax({
            url: 'ajax.php?action=delete_category',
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

<!-- Responsive & UI Enhancements -->
<style>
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
