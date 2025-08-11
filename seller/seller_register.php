<?php session_start(); ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Seller Registration - Urbanji</title>
  <script src="https://checkout.razorpay.com/v1/checkout.js"></script>
  <style>
    body {
      font-family: 'Segoe UI', sans-serif;
      background-color: #f4f6f9;
      margin: 0;
      padding: 0;
    }
    .container {
      max-width: 900px;
      margin: 40px auto;
      padding: 20px;
      background: #fff;
      box-shadow: 0 4px 10px rgba(0,0,0,0.1);
      border-radius: 10px;
    }
    h2 {
      text-align: center;
      color: #333;
      margin-bottom: 30px;
    }
    form input, form select, form button {
      width: 100%;
      padding: 12px;
      margin: 10px 0;
      border-radius: 5px;
      border: 1px solid #ccc;
      box-sizing: border-box;
      font-size: 16px;
    }
    button {
      background-color: #3399cc;
      color: white;
      border: none;
      cursor: pointer;
      transition: 0.3s ease;
    }
    button:hover {
      background-color: #287ba0;
    }
    .membership-cards {
      display: flex;
      gap: 20px;
      flex-wrap: wrap;
      justify-content: space-between;
      margin-bottom: 20px;
    }
    .card {
      flex: 1 1 200px;
      background: #f9fafb;
      border: 1px solid #ddd;
      padding: 20px;
      border-radius: 8px;
      cursor: pointer;
      transition: all 0.3s ease;
    }
    .card:hover, .card.active {
      border-color: #3399cc;
      background-color: #e6f4fa;
    }
    .card h4 {
      margin: 0 0 10px;
      color: #222;
    }
    .card p {
      font-size: 14px;
      color: #666;
    }
    .price {
      font-weight: bold;
      font-size: 18px;
      margin-top: 10px;
      color: #000;
    }
  </style>
</head>
<body>
<div class="container">
    <h2>Register as Professional / Seller</h2>
    <form id="sellerForm">
      <input type="text" name="name" placeholder="Full Name" required>
      <input type="email" name="email" placeholder="Email" required>
<p id="emailStatus" style="color: red; font-weight: bold;"></p>
      <input type="password" name="password" placeholder="Password" required>
      <input type="text" name="mobile" placeholder="Mobile" required>
      <input type="text" name="business_name" placeholder="Business Name" required>

      <label><strong>Select Membership Duration:</strong></label>
      <div class="membership-cards">
        <div class="card" onclick="selectDuration(1)" data-duration="1">
          <h4>Basic - 1 Month</h4>
          <p>Perfect for trying out the platform.</p>
          <div class="price">₹1000</div>
        </div>
        <div class="card" onclick="selectDuration(3)" data-duration="3">
          <h4>Standard - 3 Months</h4>
          <p>Ideal for seasonal sellers.</p>
          <div class="price">₹3000</div>
        </div>
        <div class="card" onclick="selectDuration(6)" data-duration="6">
          <h4>Premium - 6 Months</h4>
          <p>Boost your business for half a year.</p>
          <div class="price">₹6000</div>
        </div>
        <div class="card" onclick="selectDuration(12)" data-duration="12">
          <h4>Elite - 12 Months</h4>
          <p>Best value for long-term sellers.</p>
          <div class="price">₹12000</div>
        </div>
      </div>

      <input type="hidden" name="duration" id="duration" value="1">
      <p><strong>Total Price:</strong> ₹<span id="totalPrice">1000</span></p>
      <button type="button" onclick="payAndRegister()" disabled>Pay & Register</button>
    </form>
    
    <!-- Login Button -->
    <div class="login-container" style="text-align: center; margin-top: 20px;">
      <p>Already have an account? <a href="seller_login.php"><button type="button">Login</button></a></p>
    </div>
</div>

  <script>
    function updatePrice() {
    const duration = document.getElementById("duration").value;
    document.getElementById("totalPrice").innerText = duration * 1000;
    validateForm();
  }

  function selectDuration(months) {
    document.getElementById("duration").value = months;
    updatePrice();

    const cards = document.querySelectorAll('.card');
    cards.forEach(card => card.classList.remove('active'));
    document.querySelector(`.card[data-duration="${months}"]`).classList.add('active');
  }

  function validateForm() {
    const name = document.querySelector('[name="name"]').value.trim();
    const email = document.querySelector('[name="email"]').value.trim();
    const password = document.querySelector('[name="password"]').value.trim();
    const mobile = document.querySelector('[name="mobile"]').value.trim();
    const business = document.querySelector('[name="business_name"]').value.trim();
    const duration = document.getElementById("duration").value;

    const button = document.querySelector('button[onclick="payAndRegister()"]');
    
    if (name && email && password && mobile && business && duration) {
      button.disabled = false;
    } else {
      button.disabled = true;
    }
  }

  // Add event listeners to validate on input change
  window.onload = () => {
    selectDuration(1);
    document.querySelectorAll('input').forEach(input => {
      input.addEventListener('input', validateForm);
    });
  }

    function payAndRegister() {
      const form = document.getElementById('sellerForm');
      const formData = new FormData(form);
      const name = formData.get("name");
      const email = formData.get("email");
      const mobile = formData.get("mobile");
      const duration = formData.get("duration");
      const amount = duration * 1000 * 100; // in paise

      var options = {
        "key": "rzp_test_k8YtiLfoA2rXm3",
        "amount": amount,
        "currency": "INR",
        "name": "Urbanji",
        "description": `Membership for ${duration} month(s)`,
        "handler": function (response) {
          formData.append("razorpay_payment_id", response.razorpay_payment_id);
          fetch('seller_register_backend.php', {
            method: 'POST',
            body: formData
          })
          .then(res => res.text())
          .then(msg => {
            alert(msg);
            window.location.href = "seller_login.php";
          });
        },
        "prefill": {
          "name": name,
          "email": email,
          "contact": mobile
        },
        "theme": {
          "color": "#3399cc"
        }
      };
      var rzp = new Razorpay(options);
      rzp.open();
    }

document.querySelector('input[name="email"]').addEventListener('blur', function () {
    const email = this.value.trim();
    const emailStatus = document.getElementById('emailStatus');
    const payButton = document.querySelector('button[onclick="payAndRegister()"]');

    if (email) {
        fetch('check_email.php', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/x-www-form-urlencoded'
            },
            body: 'email=' + encodeURIComponent(email)
        })
        .then(res => res.json())
        .then(data => {
            if (data.status === 'exists') {
                emailStatus.textContent = data.message;
                payButton.disabled = true;
            } else {
                emailStatus.textContent = '';
                payButton.disabled = false;
            }
        })
        .catch(() => {
            emailStatus.textContent = 'Something went wrong. Try again.';
            payButton.disabled = true;
        });
    }
});

  </script>
</body>
</html>
