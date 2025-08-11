<?php
session_start();
$error = '';
include 'admin/db_connect.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
  $email = $_POST['email'] ?? '';
  $password = $_POST['password'] ?? '';

  $stmt = $conn->prepare("SELECT * FROM users WHERE email = ?");
  $stmt->bind_param("s", $email);
  $stmt->execute();
  $result = $stmt->get_result();

  if ($result->num_rows === 0) {
    $error = 'Please enter a registered email.';
  } else {
    $user = $result->fetch_assoc();
    if (!password_verify($password, $user['password'])) {
      $error = 'Incorrect password.';
    } else {
      $_SESSION['user_id'] = $user['id'];
      header("Location: index.php");
      exit();
    }
  }
}
?>

<!DOCTYPE html>
<html lang="en">
<?php include 'header.php'; ?>
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Login - Urbanji</title>
  <link rel="stylesheet" href="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/css/bootstrap.min.css">
  <link rel="stylesheet" href="https://use.fontawesome.com/releases/v5.15.4/css/all.css">

  <style>
    body {
      background-color: #f4f6f9;
    }

    .error-notification {
      position: fixed;
      top: 20px;
      right: 20px;
      background-color: #fff;
      border-left: 6px solid #d9534f;
      color: #333;
      padding: 12px 18px;
      border-radius: 4px;
      box-shadow: 0 0 10px rgba(0,0,0,0.15);
      font-size: 16px;
      font-weight: 500;
      z-index: 9999;
      display: flex;
      align-items: center;
      gap: 10px;
    }

    .error-notification .icon {
      color: #d9534f;
      font-size: 22px;
    }

    .login-illustration img {
      width: 100%;
      max-width: 500px;
    }

    .login-form-container {
      background-color: #fff;
      padding: 30px;
      border-radius: 8px;
      border: 1px solid #ddd;
      box-shadow: 0 0 10px rgba(0,0,0,0.05);
    }

    @media (max-width: 767.98px) {
      .login-illustration {
        margin-bottom: 30px;
        text-align: center;
      }
    }
  </style>
</head>
<body>

<?php if ($error): ?>
  <div class="error-notification">
    <span class="icon">❌</span>
    <span><?php echo htmlspecialchars($error); ?></span>
  </div>
  <script>
    setTimeout(() => {
      const notify = document.querySelector('.error-notification');
      if (notify) notify.style.display = 'none';
    }, 4000);
  </script>
<?php endif; ?>

<div class="container py-5">
  <div class="row justify-content-center align-items-center">
    
    <!-- Illustration -->
    <div class="col-lg-6 login-illustration text-center">
      <img src="assets/registration.png" class="img-fluid" alt="Login Illustration">
    </div>

    <!-- Login Form -->
    <div class="col-lg-6">
      <div class="login-form-container">
        <div class="text-center mb-4">
          <h2><b>Login</b> to Urbanji</h2>
          <p class="text-muted">Welcome back! Please enter your credentials</p>
        </div>

        <form action="login.php" method="POST" id="login-form">
          <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <div class="input-group">
              <input type="email" class="form-control" name="email" required placeholder="Email"
                value="<?= htmlspecialchars($_POST['email'] ?? '') ?>">
              <span class="input-group-text"><i class="fas fa-envelope"></i></span>
            </div>
          </div>

          <div class="mb-3">
            <label for="password" class="form-label">Password</label>
            <div class="input-group">
              <input type="password" class="form-control" name="password" required placeholder="Password">
              <span class="input-group-text"><i class="fas fa-lock"></i></span>
            </div>
          </div>

          <div class="d-flex justify-content-between align-items-center mb-3">
            <div class="form-check">
              <input class="form-check-input" type="checkbox" id="remember">
              <label class="form-check-label" for="remember">Remember Me</label>
            </div>
            <button type="submit" class="btn btn-primary">Login</button>
          </div>
        </form>

        <p class="text-center mt-3 mb-2">
          Don't have an account? <a href="signup.php" class="text-primary">Sign Up</a>
        </p>

        <p class="text-center text-muted" style="font-size: 14px;">
          By logging in, you agree to our <a href="#" class="text-primary">Terms</a> &
          <a href="#" class="text-primary">Privacy Policy</a>
        </p>

        <hr>
        <div class="text-center">
          <p>- OR -</p>
          <a href="#" class="btn btn-block btn-primary mb-2">
            <i class="fab fa-facebook mr-2"></i> Login using Facebook
          </a>
          <a href="#" class="btn btn-block btn-danger">
            <i class="fab fa-google-plus mr-2"></i> Login using Google+
          </a>
        </div>
      </div>
    </div>

  </div>
</div>

<script src="https://stackpath.bootstrapcdn.com/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
</body>
</html>
