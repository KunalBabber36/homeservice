<?php
include 'admin/db_connect.php';

$item_code = isset($_GET['c']) ? $_GET['c'] : '';
$product = null;

if (!empty($item_code)) {
  $qry = $conn->query("SELECT p.*, c.name as cname, c.description as cdesc, s.business_name as bname
  FROM products p 
  INNER JOIN categories c ON c.id = p.category_id 
  LEFT JOIN sellers s ON s.id = p.seller_id 
  WHERE p.item_code = '{$item_code}'");


    if ($qry && $qry->num_rows > 0) {
        $product = $qry->fetch_assoc();
    }
}

if (!$product) {
    echo "<div class='alert alert-danger'>Product not found!</div>";
    exit;
}

foreach($product as $k => $v){
	if($k == 'title') $k = 'ftitle';
	$$k = $v;
}

$img = [];
$upload_dir = 'assets/uploads/products/'.$item_code;

if (is_dir($upload_dir)) {
    $_fs = scandir($upload_dir);
    foreach($_fs as $v){
        if(is_file($upload_dir.'/'.$v) && !in_array($v,['.','..'])){
            $img[] = $upload_dir.'/'.$v;
        }
    }
}
?>
<style>
   input::-webkit-outer-spin-button,
   input::-webkit-inner-spin-button {
     -webkit-appearance: none;
     margin: 0;
   }
   #qty {
     width: 50px;
     text-align: center;
   }
</style>
<div class="col-lg-12">
  <div class="card card-solid">
    <div class="card-body">
      <div class="row">
        <div class="col-12 col-sm-6">
          <h3 class="d-inline-block d-sm-none"><?php echo $name ?></h3>
          <div class="col-12">
            <img src="<?php echo isset($img[0]) ? $img[0] : '' ?>" class="product-image img-thumbnail" alt="Product Image">
          </div>
          <div class="col-12 product-image-thumbs">
            <?php foreach($img as $k => $v): ?>
              <div class="product-image-thumb <?php echo $k == 0 ? 'active' : '' ?>"><img src="<?php echo $v ?>" alt="Product Image"></div>
            <?php endforeach; ?>
          </div>
        </div>
        <div class="col-12 col-sm-6">
          <h3 class="my-3"><?php echo ucwords($name) ?></h3>
          <?php if (!empty($bname)): ?>
  <p><strong>Seller:</strong> <?php echo ucwords($bname) ?></p>
<?php endif; ?>
          <p>Category: <?php echo ucwords($cname) ?></p>
          <hr>
          <h4>Available Parts</h4>
          <?php 
          $sizes = $conn->query("SELECT * FROM sizes WHERE product_id = $id");
          $size_arr = [];
          if ($sizes) {
              while($row = $sizes->fetch_assoc()){
                  $size_arr[$row['id']] = $row['size'];
              }
          }
          ?>
          <div class="form-group">
            <select name="size_id" id="size_id" class="custom-select">
              <?php if(count($size_arr) == 0): ?>
                <option value="0">N/A</option>
              <?php else: ?>
                <?php foreach($size_arr as $k => $v): ?>
                  <option value="<?php echo $k ?>"><?php echo $v ?></option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>

          <h4>Available Services</h4>
          <?php 
          $colours = $conn->query("SELECT * FROM colours WHERE product_id = $id");
          $colour_arr = [];
          if ($colours) {
              while($row = $colours->fetch_assoc()){
                  $colour_arr[$row['id']] = $row['color'];
              }
          }
          ?>
          <div class="form-group">
            <select name="colour_id" id="colour_id" class="custom-select">
              <?php if(count($colour_arr) == 0): ?>
                <option value="0">N/A</option>
              <?php else: ?>
                <?php foreach($colour_arr as $k => $v): ?>
                  <option value="<?php echo $k ?>"><?php echo $v ?></option>
                <?php endforeach; ?>
              <?php endif; ?>
            </select>
          </div>

          <div class="bg-gray disabled py-2 px-3 mt-4">
            <h2 class="mb-0"><?php echo number_format($price,2) ?></h2>
          </div>

          <div class="mt-4 d-flex w-100">
            <div class="d-flex col-sm-5">
              <span class="btn btn-primary btn-lg btn-flat btn-minus"><b><i class="fa fa-minus"></i></b></span>
              <input type="number" name="qty" id="qty" value="1">
              <span class="btn btn-primary btn-lg btn-flat btn-plus"><b><i class="fa fa-plus"></i></b></span>
            </div>
            <div class="btn btn-primary btn-lg btn-flat" id="add_to_cart">
              <i class="fas fa-cart-plus fa-lg mr-2"></i> Add to Cart
            </div>
          </div>
        </div>
      </div>
      <div class="row mt-4">
        <nav class="w-100">
          <div class="nav nav-tabs" id="product-tab" role="tablist">
            <a class="nav-item nav-link active" id="product-desc-tab" data-toggle="tab" href="#product-desc" role="tab">Description</a>
            <a class="nav-item nav-link" id="product-comments-tab" data-toggle="tab" href="#product-cat-desc" role="tab">Category Description</a>
          </div>
        </nav>
        <div class="tab-content p-3" id="nav-tabContent">
          <div class="tab-pane fade show active" id="product-desc" role="tabpanel"><?php echo html_entity_decode($description) ?></div>
          <div class="tab-pane fade" id="product-cat-desc" role="tabpanel"><?php echo html_entity_decode($cdesc) ?></div>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- Image Preview and Delete Section -->
<div id="default-preview">
  <?php
    if(isset($item_code) && !empty($item_code)):
        if(is_dir('../assets/uploads/products/'.$item_code)):
            $image_paths = unserialize($product['image_paths']); // Get image paths from the database
            foreach($image_paths as $path):
                ?>
                <div class="def-item">
                    <input type="hidden" class="inp-file" name="dname[]" value="<?php echo $path ?>" data-uuid="<?php echo uniqid() ?>">
                    <div class="row mt-2 dz-processing dz-success dz-complete">
                        <div class="col-auto">
                            <span class="preview">
                                <img src="<?php echo '../' . $path ?>" alt="Product Image" style="max-width: 100px">
                            </span>
                        </div>
                        <div class="col d-flex align-items-center">
                            <p class="mb-0">
                                <span class="lead"><?php echo basename($path) ?></span>
                                (<span><strong><?php echo filesize('../' . $path) ?></strong> Bytes</span>)
                            </p>
                        </div>
                        <div class="col-auto d-flex align-items-center">
                            <button class="btn btn-danger delete" type="button" data-uuid="<?php echo uniqid() ?>">
                                <i class="fas fa-trash"></i>
                                <span>Delete</span>
                            </button>
                        </div>
                    </div>
                </div>
                <?php
            endforeach;
        endif;
    endif;
  ?>
</div>

<script>
$(document).ready(function(){
  $('.btn-minus').click(function(){
    var qty = $(this).siblings('input').val()
    qty = qty > 1 ? parseInt(qty) - 1 : 1;
    $(this).siblings('input').val(qty).trigger('change')
  })

  $('.btn-plus').click(function(){
    var qty = $(this).siblings('input').val()
    qty = parseInt(qty) + 1;
    $(this).siblings('input').val(qty).trigger('change')
  })

  $('#add_to_cart').click(function(){
    if('<?php echo !isset($_SESSION['user_id']) ?>' == 1){
      location.href='login.php'
      return false
    }
    start_load()
    $.ajax({
      url: 'admin/ajax.php?action=add_to_cart',
      method: 'POST',
      data: {
        product_id: '<?php echo $id ?>',
        price: '<?php echo $price ?>',
        qty: $('#qty').val(),
        colour_id: $('#colour_id').val(),
        size_id: $('#size_id').val()
      },
      success: function(resp){
        if(resp == 1){
          alert_toast("Product successfully added to cart.","success")
          end_load()
          load_cart()
        }
      }
    })
  })
})
</script>
