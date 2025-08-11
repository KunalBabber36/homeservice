<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Image Popup</title>
  <style>
    body {
      font-family: 'Arial', sans-serif;
      margin: 0;
      padding: 0;
    }

    /* Overlay */
    .popup-overlay {
      position: fixed;
      top: 0;
      left: 0;
      width: 100%;
      height: 100%;
      background: rgba(0, 0, 0, 0.7);
      display: flex;
      align-items: center;
      justify-content: center;
      z-index: 9999;
      visibility: hidden;
      opacity: 0;
      transition: visibility 0s, opacity 0.4s ease;
    }

    .popup-overlay.show {
      visibility: visible;
      opacity: 1;
    }

    /* Popup Box */
    .popup-box {
      background: #fff;
      border-radius: 15px;
      overflow: hidden;
      max-width: 500px;
      width: 90%;
      animation: fadeIn 0.5s ease;
      position: relative;
    }

    .popup-box img {
      width: 100%;
      height: auto;
      display: block;
    }

    /* Close Button */
    .close-btn {
      position: absolute;
      top: 10px;
      right: 15px;
      background: #fff;
      border: none;
      font-size: 1.5rem;
      color: #333;
      cursor: pointer;
      z-index: 10000;
    }

    @keyframes fadeIn {
      from {
        transform: scale(0.9);
        opacity: 0;
      }
      to {
        transform: scale(1);
        opacity: 1;
      }
    }
  </style>
</head>
<body>

<!-- Popup Overlay -->
<div class="popup-overlay" id="popup">
  <div class="popup-box">
    <button class="close-btn" onclick="closePopup()">×</button>
    <img src="https://www.oots.in/uploads/media/17f80eeb5de4ef4eeba77caa7ed0a32ad80c8e21b4c47184ced4a5bf09f59ad7.jpeg" alt="Beautiful Image">
  </div>
</div>

<!-- Optional: Trigger Button (if needed) -->
<!-- <button onclick="showPopup()">Show Popup</button> -->

<script>
  // Auto-show popup on page load
  window.addEventListener('load', () => {
    document.getElementById('popup').classList.add('show');
  });

  function closePopup() {
    document.getElementById('popup').classList.remove('show');
  }

  // Optional manual trigger:
  // function showPopup() {
  //   document.getElementById('popup').classList.add('show');
  // }
</script>

</body>
</html>
