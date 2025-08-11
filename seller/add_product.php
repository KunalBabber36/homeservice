<head>
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>
<?php
session_start();
if (!isset($_SESSION['seller_id'])) {
    header("Location: seller_login.php");
    exit();
}

if (!isset($conn)) {
    include '../admin/db_connect.php';
}

$id = isset($_GET['id']) ? intval($_GET['id']) : 0;

// Initialize default values
$product_name = $price = $category_id = $description = '';
$img = [];

// If editing, fetch existing product data
if ($id > 0) {
    $product = $conn->query("SELECT * FROM products WHERE id = $id")->fetch_assoc();
    if ($product) {
        $product_name = $product['name'];
        $price = $product['price'];
        $category_id = $product['category_id'];
        $description = $product['description'];
        $img[] = $product['image']; // assuming 'image' column stores image path
    }
}
?>

<style>
body {
    font-family: Arial, sans-serif;
    background-color: #f4f6f9;
    margin: 0;
    padding: 0;
}

.container {
    max-width: 600px;
    margin: 50px auto;
    background-color: #fff;
    padding: 20px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

h2 {
    text-align: center;
    color: #333;
}

form input, form select {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #ccc;
    border-radius: 4px;
}

form button {
    width: 100%;
    padding: 10px;
    background-color: #3399cc;
    color: #fff;
    border: none;
    border-radius: 4px;
    cursor: pointer;
}

form button:disabled {
    background-color: #ccc;
    cursor: not-allowed;
}

.alert {
    background-color: #e7f3fe;
    border-left: 6px solid #2196F3;
    padding: 10px;
    margin-top: 20px;
}
</style>


<div class="container py-4">
  <div class="card shadow rounded-4 border-0">
    <div class="card-header bg-primary text-white rounded-top-4">
      <h3 class="mb-0 text-center"><?= $id > 0 ? "Edit Product" : "Add New Product" ?></h3>
    </div>
    <div class="card-body">
      <form action="add_product_backend.php" method="POST" enctype="multipart/form-data" id="manage-product">
        <input type="hidden" name="id" value="<?= $id ?>">

        <div class="row mb-4">
          <!-- Product Image -->
          <div class="col-md-6">
  <label class="form-label">Product Image <span class="text-danger">*</span></label>

  <div id="image-inputs">
    <input type="file" name="image[]" accept="image/*" class="form-control mb-2" <?= $id == 0 ? "required" : "" ?>>
  </div>

  <button type="button" class="btn btn-sm btn-outline-primary mb-2" onclick="addImageInput()">Add More Images</button>

  <?php if (!empty($img)): ?>
    <div class="mt-2">
      <strong><?= count($img) ?> image(s) uploaded</strong>
    </div>
    <div id="image-preview" class="mt-2 d-flex flex-wrap gap-2">
      <?php foreach ($img as $image): ?>
        <div class="border p-1" style="width: 100px; height: 100px;">
          <img src="<?= $image ?>" class="img-thumbnail w-100 h-100" style="object-fit: cover;">
        </div>
      <?php endforeach; ?>
    </div>
  <?php endif; ?>
</div>




          <!-- Category -->
          <div class="col-md-6">
            <label class="form-label">Category <span class="text-danger">*</span></label>
            <select name="category_id" class="form-select select2" required>
              <option value="">Select Category</option>
              <?php $qry = $conn->query("SELECT * FROM categories ORDER BY name ASC");
              while ($row = $qry->fetch_assoc()): ?>
                <option value="<?= $row['id'] ?>" <?= $row['id'] == $category_id ? 'selected' : '' ?>><?= ucwords($row['name']) ?></option>
              <?php endwhile; ?>
            </select>
          </div>
        </div>

        <div class="row mb-4">
          <!-- Product Name -->
          <div class="col-md-6">
            <label class="form-label">Product Name <span class="text-danger">*</span></label>
            <input type="text" name="name" class="form-control" value="<?= htmlspecialchars($product_name) ?>" required>
          </div>

          <!-- Price -->
          <div class="col-md-6">
            <label class="form-label">Price (₹) <span class="text-danger">*</span></label>
            <input type="number" name="price" step="0.01" class="form-control" value="<?= htmlspecialchars($price) ?>" required>
          </div>
        </div>

        <div class="row mb-4">
          <!-- Available Parts -->
          <div class="col-md-6">
            <label class="form-label">Available Parts</label>
            <select name="size[]" class="form-select select2" id="parts-select" multiple required>
              <?php
              if ($id > 0) {
                $sizes = $conn->query("SELECT * FROM sizes WHERE product_id = $id");
                while ($row = $sizes->fetch_assoc()) {
                  echo "<option value='{$row['size']}' selected>{$row['size']}</option>";
                }
              }
              ?>
            </select>
            <input type="text" id="new-part" class="form-control mt-2" placeholder="Add new part">
            <button type="button" class="btn btn-sm btn-outline-secondary mt-1" onclick="addPart()">Add Part</button>
          </div>

          <!-- Available Services -->
          <div class="col-md-6">
            <label class="form-label">Available Services</label>
            <select name="color[]" class="form-select select2" id="services-select" multiple required>
              <?php
              if ($id > 0) {
                $colors = $conn->query("SELECT * FROM colours WHERE product_id = $id");
                while ($row = $colors->fetch_assoc()) {
                  echo "<option value='{$row['color']}' selected>{$row['color']}</option>";
                }
              }
              ?>
            </select>
            <input type="text" id="new-service" class="form-control mt-2" placeholder="Add new service">
            <button type="button" class="btn btn-sm btn-outline-secondary mt-1" onclick="addService()">Add Service</button>
          </div>
        </div>

        <div class="mb-4">
          <label class="form-label">Description</label>
          <textarea name="description" class="form-control summernote" rows="5"><?= htmlspecialchars($description) ?></textarea>
        </div>

        <div class="text-center">
          <button type="submit" class="btn btn-success px-4 py-2 rounded-pill shadow"> <?= $id > 0 ? "Update Product" : "Add Product" ?> </button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- JS -->
<script>

function addImageInput() {
    const container = document.getElementById('image-inputs');
    const input = document.createElement('input');
    input.type = 'file';
    input.name = 'image[]';
    input.accept = 'image/*';
    input.className = 'form-control mb-2';
    container.appendChild(input);
  }

function addPart() {
    const input = document.getElementById('new-part');
    const value = input.value.trim();
    if (value) {
        const select = document.getElementById('parts-select');
        const option = new Option(value, value, true, true);
        select.add(option);
        input.value = '';
        $(select).trigger('change');
    }
}

function addService() {
    const input = document.getElementById('new-service');
    const value = input.value.trim();
    if (value) {
        const select = document.getElementById('services-select');
        const option = new Option(value, value, true, true);
        select.add(option);
        input.value = '';
        $(select).trigger('change');
    }
}

$(document).ready(function() {
    $('.select2').select2({
        tags: true,
        width: '100%',
        placeholder: "Select or add options",
        allowClear: true
    });
});

// Image preview
document.getElementById('product-image').addEventListener('change', function (e) {
    const previewDiv = document.getElementById('image-preview');
    const file = e.target.files[0];

    if (file) {
        const reader = new FileReader();
        reader.onload = function (event) {
            const imgElement = document.createElement('img');
            imgElement.src = event.target.result;
            imgElement.classList.add('img-thumbnail');
            imgElement.style.width = '100px';
            imgElement.style.height = '100px';
            previewDiv.innerHTML = '';
            previewDiv.appendChild(imgElement);
        };
        reader.readAsDataURL(file);
    }
});
</script>
