<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Signup Options</title>
  <style>
    * {
      margin: 0;
      padding: 0;
      box-sizing: border-box;
    }

    body {
      font-family: 'Arial', sans-serif;
      background-color: #f8f9fa;
      color: #333;
      padding: 2rem 0;
    }

    .container {
      width: 100%;
      max-width: 1200px;
      margin: 0 auto;
      padding: 0 15px;
    }

    .heading {
      text-align: center;
      margin-bottom: 3rem;
    }

    .heading h2 {
      font-size: 2.5rem;
      color: #333;
    }

    .row {
      display: flex;
      justify-content: center;
      gap: 2rem;
      flex-wrap: wrap;
      margin-top: 2rem;
    }

    .card {
      width: 300px;
      border: 1px solid #ddd;
      border-radius: 10px;
      overflow: hidden;
      transition: box-shadow 0.3s ease;
      margin-bottom: 2rem;
    }

    .card:hover {
      box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
    }

    .card-img-top {
      width: 100%;
      height: 200px;
      object-fit: cover;
      border-bottom: 1px solid #ddd;
    }

    .card-body {
      text-align: center;
      padding: 1.5rem;
    }

    .card-title {
      font-size: 1.25rem;
      font-weight: bold;
      margin-bottom: 1rem;
      text-transform: uppercase;
      letter-spacing: 1px;
    }

    .card-body p {
      font-size: 1rem;
      color: #555;
    }

    .or {
        position: absolute;
  top: 0px;
  background: #ababab;
  border-radius: 50%;
  width: 40px;
  height: 40px;
  text-align: center;
  line-height: 40px;
  color: #fff;
  z-index: 9;
  margin: 270px;
    }

    .btn-primary {
      background-color: #007bff;
      border: none;
      padding: 0.75rem 1rem;
      font-size: 1rem;
      text-transform: uppercase;
      letter-spacing: 1px;
      border-radius: 5px;
      color: white;
      text-decoration: none;
    }

    .btn-primary:hover {
      background-color: #0056b3;
      color: white;
    }

    @media (max-width: 768px) {
      .card {
        width: 90%;
      }
    }
  </style>
</head>
<body>

  <div class="container">
    <div class="heading">
      <h2 class="title">Are you looking for sign up?</h2>
    </div>

    <div class="row">
      <!-- Customer Signup -->
      <div class="card">
        <a href="signup.php">
          <img class="card-img-top" src="https://www.oots.in/uploads/media/17f80eeb5de4ef4eeba77caa7ed0a32ad80c8e21b4c47184ced4a5bf09f59ad7.jpeg" alt="Customer">
        </a>
        <div class="card-body">
          <p class="card-title">I am a Customer</p>
          <div class="or">OR</div>
          <a class="btn-primary" href="signup.php">Customer Signup</a>
        </div>
      </div>

      <!-- Professional Signup -->
      <div class="card">
        <a href="./seller/seller_register.php">
          <img class="card-img-top" src="https://www.oots.in/uploads/media/4502fe1e5f6f17f823e994c0fb10fcbf13dd89c522f93e796a71e9d243311988.jpeg" alt="Professional">
        </a>
        <div class="card-body">
          <p class="card-title">I am a Professional</p>
          <!-- <div class="or">OR</div> -->
          <a class="btn-primary" href="./seller/seller_register.php">Professional Signup</a>
        </div>
      </div>

      <!-- Company Signup -->
      <!-- <div class="card">
        <a href="./admin/login.php">
          <img class="card-img-top" src="https://www.oots.in/uploads/media/7f8aa890b6b70cfdb84348c1cef8fa4fd1bece45911d3d152ca0577eaf5a73fe.jpeg" alt="Company">
        </a>
        <div class="card-body">
          <p class="card-title">I am a Business Owner</p>
          <a class="btn-primary" href="./admin/login.php">Company/Firm Signup</a>
        </div>
      </div>
    </div>
  </div> -->

</body>
</html>
