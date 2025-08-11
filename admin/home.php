<head>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<?php include('db_connect.php'); ?>

<?php if($_SESSION['admin_type'] == 1): ?>
  <!-- Dashboard for Admin -->
  <div class="row">
    <!-- Info Boxes Row 1 -->
    <div class="col-12 col-sm-6 col-md-3 mb-3">
      <div class="info-box">
        <span class="info-box-icon bg-info elevation-1"><i class="fas fa-users"></i></span>
        <div class="info-box-content">
          <span class="info-box-text">Total Users</span>
          <span class="info-box-number">
            <?php
              $result = $conn->query("SELECT * FROM users WHERE type = 2");
              echo $result ? $result->num_rows : 'Query failed: ' . $conn->error;
            ?>
          </span>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3 mb-3">
      <div class="info-box">
        <span class="info-box-icon bg-warning elevation-1"><i class="fas fa-store"></i></span>
        <div class="info-box-content">
          <span class="info-box-text">Total Sellers</span>
          <span class="info-box-number">
            <?php
              $result = $conn->query("SELECT * FROM sellers");
              echo $result ? $result->num_rows : 'Query failed: ' . $conn->error;
            ?>
          </span>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3 mb-3">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-gem"></i></span>
        <div class="info-box-content">
          <span class="info-box-text">Total Products</span>
          <span class="info-box-number">
            <?php
              $result = $conn->query("SELECT * FROM products");
              echo $result ? $result->num_rows : 'Query failed: ' . $conn->error;
            ?>
          </span>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3 mb-3">
      <div class="info-box">
        <span class="info-box-icon bg-success elevation-1"><i class="fas fa-box"></i></span>
        <div class="info-box-content">
          <span class="info-box-text">Seller Products</span>
          <span class="info-box-number">
            <?php
              $result = $conn->query("SELECT * FROM products WHERE seller_id IS NOT NULL");
              echo $result ? $result->num_rows : 'Query failed: ' . $conn->error;
            ?>
          </span>
        </div>
      </div>
    </div>

    <!-- Info Boxes Row 2 -->
    <div class="col-12 col-sm-6 col-md-3 mb-3">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-th-list"></i></span>
        <div class="info-box-content">
          <span class="info-box-text">Pending Orders</span>
          <span class="info-box-number">
            <?php
              $result = $conn->query("SELECT * FROM orders WHERE status = 0");
              echo $result ? $result->num_rows : 'Query failed: ' . $conn->error;
            ?>
          </span>
        </div>
      </div>
    </div>

    <div class="col-12 col-sm-6 col-md-3 mb-3">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-check"></i></span>
        <div class="info-box-content">
          <span class="info-box-text">Delivered Orders</span>
          <span class="info-box-number">
            <?php
              $result = $conn->query("SELECT * FROM orders WHERE status = 3");
              echo $result ? $result->num_rows : 'Query failed: ' . $conn->error;
            ?>
          </span>
        </div>
      </div>
    </div>
  </div>

  <!-- Seller Product Count Section -->
  <div class="row">
    <!-- Scrollable Seller List -->
    <div class="col-md-4 mb-4">
      <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
          <i class="fas fa-store"></i> Sellers & Product Count
        </div>
        <div class="card-body p-2" style="max-height: 500px; overflow-y: auto;">
          <?php
            $result = $conn->query("
              SELECT s.name AS seller_name, COUNT(p.id) AS product_count 
              FROM sellers s 
              LEFT JOIN products p ON s.id = p.seller_id 
              GROUP BY s.id
            ");
            while($row = $result->fetch_assoc()):
          ?>
            <div class="card mb-2 border-left-info shadow-sm">
              <div class="card-body py-2 px-3">
                <h6 class="mb-1 text-dark">
                  <i class="fas fa-user-tag me-2"></i><?php echo htmlspecialchars($row['seller_name']); ?>
                </h6>
                <small class="text-muted">Products: <strong><?php echo $row['product_count']; ?></strong></small>
              </div>
            </div>
          <?php endwhile; ?>
        </div>
      </div>
    </div>

    <!-- Right Column: Dashboard Overview or Future Content -->
    <div class="col-md-8 mb-4">
      <div class="card shadow-sm">
        <div class="card-body">
          <h4 class="card-title">Dashboard Overview</h4>
          <p class="card-text">Select a seller or see overall stats.</p>
        </div>
      </div>
    </div>
  </div>

<?php else: ?>
  <!-- For Non-Super Admin Users -->
  <div class="col-12">
    <div class="card mb-3">
      <div class="card-body">
        Welcome <?php echo $_SESSION['admin_name']; ?>!
      </div>
    </div>
  </div>

  <div class="row">
    <div class="col-12 col-sm-6 col-md-3">
      <div class="info-box">
        <span class="info-box-icon bg-primary elevation-1"><i class="fas fa-folder"></i></span>
        <div class="info-box-content">
          <span class="info-box-text">Total Documents</span>
          <span class="info-box-number">
            <?php
              $result = $conn->query("SELECT * FROM documents WHERE user_id = {$_SESSION['admin_id']}");
              echo $result ? $result->num_rows : 'Query failed: ' . $conn->error;
            ?>
          </span>
        </div>
      </div>
    </div>
  </div>
<?php endif; ?>
