<aside class="main-sidebar sidebar-dark-primary elevation-4">
    <div class="dropdown">
        <a href="javascript:void(0)" class="brand-link dropdown-toggle" data-toggle="dropdown" aria-expanded="true">
            <?php if(empty($_SESSION['admin_avatar'])): ?>
            <span class="brand-image img-circle elevation-3 d-flex justify-content-center align-items-center bg-primary text-white font-weight-500" style="width: 38px;height:50px">
                <?php echo strtoupper(substr($_SESSION['admin_firstname'], 0,1).substr($_SESSION['admin_lastname'], 0,1)) ?>
            </span>
            <?php else: ?>
            <span class="image">
                <img src="assets/uploads/<?php echo $_SESSION['admin_avatar'] ?>" style="width: 38px;height:38px" class="img-circle elevation-2" alt="User Image">
            </span>
            <?php endif; ?>
            <span class="brand-text font-weight-light"><?php echo ucwords($_SESSION['admin_firstname'].' '.$_SESSION['admin_lastname']) ?></span>
        </a>
        <div class="dropdown-menu">
            <a class="dropdown-item manage_account" href="javascript:void(0)" data-id="<?php echo $_SESSION['admin_id'] ?>">Manage Account</a>
            <div class="dropdown-divider"></div>
            <a class="dropdown-item" href="ajax.php?action=logout">Logout</a>
        </div>
    </div>
    <div class="sidebar">
        <nav class="mt-2">
            <ul class="nav nav-pills nav-sidebar flex-column nav-flat" data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-item dropdown">
                    <a href="./" class="nav-link nav-home">
                        <i class="nav-icon fas fa-tachometer-alt"></i>
                        <p>Dashboard</p>
                    </a>
                </li>    
                <!-- Categories Section -->
                <li class="nav-item">
                    <a href="#" class="nav-link nav-is-tree nav-edit_category nav-view_category">
                        <i class="nav-icon fa fa-th-list"></i>
                        <p>Categories <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="./index.php?page=new_category" class="nav-link nav-new_category tree-item">
                                <i class="fas fa-angle-right nav-icon"></i><p>Add New</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="./index.php?page=category_list" class="nav-link nav-category_list tree-item">
                                <i class="fas fa-angle-right nav-icon"></i><p>List</p>
                            </a>
                        </li>
                    </ul>
                </li>
                <!-- Orders Section -->
                <li class="nav-item dropdown">
                    <a href="./index.php?page=orders" class="nav-link nav-orders">
                        <i class="nav-icon fas fa-list-alt"></i><p>Orders</p>
                    </a>
                </li>
                <!-- Products Section -->
                                            <?php
                            include("db_connect.php"); // make sure $conn is defined

                            // Count products from the DB
                            $productCount = 0;
                            $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");
                            if ($row = mysqli_fetch_assoc($result)) {
                                $productCount = $row['total'];
                            }
                            ?>
                <li class="nav-item">
                    <a href="#" class="nav-link nav-is-tree nav-edit_product nav-view_product">
                        <i class="nav-icon fa fa-gem"></i><p>Products <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="./index.php?page=new_product" class="nav-link nav-new_product tree-item">
                                <i class="fas fa-angle-right nav-icon"></i><p>Add New</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="./index.php?page=product_list" class="nav-link nav-product_list tree-item">
                                <i class="fas fa-angle-right nav-icon"></i><p>List  <span class="badge badge-info right ml-2"><?= $productCount ?></span></p>
                            </a>
                        </li>
                    </ul>
                </li>
                <!-- Sellers Management Section -->
                <li class="nav-item dropdown">
                    <a href="#" class="nav-link nav-is-tree nav-manage_sellers">
                        <i class="nav-icon fa fa-store"></i><p>Sellers <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="./index.php?page=admin_manage_sellers" class="nav-link nav-manage_sellers_list tree-item">
                                <i class="fas fa-angle-right nav-icon"></i><p>Manage Sellers</p>
                            </a>
                        </li>

                                                    <?php
                            include("db_connect.php"); // make sure $conn is defined

                            // Count products from the DB
                            $productCount = 0;
                            $result = mysqli_query($conn, "SELECT COUNT(*) AS total FROM products");
                            if ($row = mysqli_fetch_assoc($result)) {
                                $productCount = $row['total'];
                            }
                            ?>

                            <li class="nav-item">
                                <a href="./index.php?page=seller_all_products" class="nav-link nav-seller_all_products tree-item">
                                    <i class="fas fa-angle-right nav-icon"></i>
                                    <p>All Seller Products</p>
                                </a>
                            </li>

                            <!-- 
                        <li class="nav-item">
                            <a href="./index.php?page=seller_delete_product" class="nav-link nav-delete_seller_products tree-item">
                                <i class="fas fa-angle-right nav-icon"></i><p>Delete Seller Products</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="./index.php?page=seller_edit_product" class="nav-link nav-seller_edit_product tree-item">
                                <i class="fas fa-angle-right nav-icon"></i><p>Edit Seller Products</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="./index.php?page=edit_seller" class="nav-link nav-edit_seller tree-item">
                                <i class="fas fa-angle-right nav-icon"></i><p>Edit Seller</p>
                            </a>
                        </li>
                    </ul>
                </li> -->
                <!-- Users Section -->
                 </ul>
                <li class="nav-item">
                    <a href="#" class="nav-link nav-edit_user">
                        <i class="nav-icon fas fa-users"></i><p>Users <i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="./index.php?page=new_user" class="nav-link nav-new_user tree-item">
                                <i class="fas fa-angle-right nav-icon"></i><p>Add New</p>
                            </a>
                        </li>
                        <li class="nav-item">
                            <a href="./index.php?page=user_list" class="nav-link nav-user_list tree-item">
                                <i class="fas fa-angle-right nav-icon"></i><p>List</p>
                            </a>
                        </li>
                    </ul>
                </li>
                


                <!-- Contacts Messages -->
                <li class="nav-item">
                    <a href="#" class="nav-link nav-is-tree nav-edit_category nav-view_category">
                        <i class="nav-icon fa fa-th-list"></i>
                        <p>Contacts Messages<i class="right fas fa-angle-left"></i></p>
                    </a>
                    <ul class="nav nav-treeview">
                        <li class="nav-item">
                            <a href="./index.php?page=view_contacts" class="nav-link nav-new_category tree-item">
                                <i class="fas fa-angle-right nav-icon"></i><p>View Messages</p>
                            </a>
                        </li>
                    </ul>
                </li>



            </ul>
        </nav>
    </div>
</aside>

<script>
    $(document).ready(function(){
        var page = '<?php echo isset($_GET['page']) ? $_GET['page'] : 'home' ?>';
        if($('.nav-link.nav-'+page).length > 0){
            $('.nav-link.nav-'+page).addClass('active');
            if($('.nav-link.nav-'+page).hasClass('tree-item') == true){
                $('.nav-link.nav-'+page).closest('.nav-treeview').siblings('a').addClass('active');
                $('.nav-link.nav-'+page).closest('.nav-treeview').parent().addClass('menu-open');
            }
            if($('.nav-link.nav-'+page).hasClass('nav-is-tree') == true){
                $('.nav-link.nav-'+page).parent().addClass('menu-open');
            }
        }
        $('.manage_account').click(function(){
            uni_modal('Manage Account', 'manage_user.php?id='+$(this).attr('data-id'));
        });
    });
</script>
