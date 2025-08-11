<?php include('admin/db_connect.php') ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Urbanji</title>
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css" rel="stylesheet" />
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css" rel="stylesheet" />
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" />

  <style>
    .header-top {
      background-color: #274cea;
      color: #fff;
      font-size: 14px;
    }

    .header-top a {
      color: #fff;
      margin-right: 15px;
      transition: 0.3s;
    }

    .header-top a:hover {
      color: #f4c10f;
      text-decoration: none;
    }

    .navbar {
      background-color: #274cea;
    }

    .navbar-light .navbar-nav .nav-link {
      font-weight: 600;
      padding: 0.5rem 1rem;
      color: #fff;
    }

    .navbar-light .navbar-nav .nav-link:hover {
      color: #f4c10f;
      text-decoration: none;
    }
    

    .navbar-brand img {
      max-height: 60px;
      margin-left:-50px;
    }
    .nav-item{
      list-style: none;
    }

    .line {
      border: 0.1px solid #bce1f4;
    }

   .navbar {
      position: sticky;
      top: 0;
      z-index: 1030;
    }
    .header-top .dropdown-menu {
  z-index: 1050 !important; /* Higher than navbar (which is 1030) */
}

    #search-bar {
      width: 100%;
    }
    .dropdown-menu {
  background-color: #fff !important; /* black background */
}

.dropdown-menu .dropdown-item {
  color: #000 !important; /* white text */
}
/* .phoneno{
  color:#fff;
  display:block;
  font-size:11px;
} */
.header-contact{
    position: relative;
    color: #fff;
    letter-spacing: 0;
    line-height: 1.4;
    margin-left: 10px;
    /* padding-right: 3.6rem;
    margin-right: 3.2rem; */
}
.header-contact a{
    position: relative;
    color: #fff;
    letter-spacing: 0;
    line-height: 1.4;
    /* padding-right: 3.6rem;
    margin-right: 3.2rem; */
}
.header-contact a:hover{
  color: #f4c10f;
  text-decoration:none;
}
.badge{
  font-size:11px;
  position: absolute;
}
.cart-list{
overflow: auto;
}
.nav-container {
  display: flex;
  justify-content: space-between;
  align-items: center;
  
}
.nav-container ul li a{
  color: #7a7d82;
}


.logo {
  font-size: 1.5rem;
}

.menu-toggle {
  display: none;
  font-size: 1.5rem;
  background: none;
  border: none;
  color: #fff;
  cursor: pointer;
}

.nav-links {
  list-style: none;
  display: flex;
  gap: 20px;
}

.nav-links li {
  position: relative;
}

.nav-links a {
  color: #fff;
  text-decoration: none;
  padding: 8px 12px;
  display: block;
}

.submenu {
  display: none;
    position: absolute;
    left: 0px; /* Align submenu to the right of the parent menu item */
    top: 35px;
    background-color: #f8f8f8;
    border-radius: 5px;
    min-width: 200px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1); /* Soft shadow */
    z-index: 10;
    list-style: none;
  padding-left: 0;
  margin: 0;
}


/* Display submenu on hover of parent item */
.side-nav li.has-dropdown:hover > .submenu {
    display: block;
}

/* Submenu link styling */
.submenu a {
    padding: 10px 15px;
    background-color: #f8f8f8;
    color: #333;
    text-decoration: none;
    border-bottom: 1px solid #ddd;
    transition: background-color 0.3s ease;
}
/* Submenu link hover effect */
.submenu a:hover {
    background-color: #274cea;
    color: #fff;
}

/* Active submenu item */
.submenu a.active {
    background-color: #274cea;
    color: #fff;
}

.dropdown:hover > .submenu {
  display: block;
}
#secondaryNavbar {
  position: sticky;
  top: 0;
  z-index: 1020;
  background-color: #fff;
  transition: all 0.3s ease-in-out;
  box-shadow: 0 2px 5px rgba(0,0,0,0.1);
  transition: background-color 0.3s ease, padding 0.3s ease;
}
#secondaryNavbar ul li a:hover {
  color: #f4c10f;
}
/* When scrolled */
#secondaryNavbar.scrolled {
  background-color: #274cea;
  /* padding-top: 15px !important;
  padding-bottom: 15px !important; */
}
#secondaryNavbar.scrolled a{
  color:#fff;
}

#secondaryNavbar.scrolled .submenu a {
  color: #7a7d82 !important;
}

#secondaryNavbar.scrolled .submenu a:hover {
  color: #fff !important;
}
/* Sticky logo hidden by default */
.sticky-logo {
  opacity: 0;
  visibility: hidden;
  transition: opacity 0.3s ease-in-out;
}
.sticky-logo img{
  margin-left:-50px;
}

/* When visible on scroll */
.sticky-logo.visible {
  opacity: 1;
  visibility: visible;
}

#stickyCart {
  opacity: 0;
  visibility: hidden;
  transition: opacity 0.3s ease-in-out;
  margin-left: 35pc;
}
#search-results{
  margin-left: 60px;
  display: none;
  position: absolute;
  top: 100%; /* Ensures the dropdown appears just below the input */
  left: 0;
  width: 100%;
  z-index: 1040; /* Higher z-index than the navbar */
  max-height: 200px;
  overflow-y: auto;
  background-color: white; /* Add background color to make dropdown visible */
}
#search-bar {
  position: relative; /* To ensure the dropdown is positioned correctly */
}


/* Navbar and Dropdown Styling */
.navbar .dropdown-toggle {
  cursor: pointer;
  text-transform: capitalize;
}

/* Product Dropdown Styling (Right Aligned) */
.product-dropdown {
  display: none;
  position: absolute;
  top: 0;
  right: -200px; /* Adjust this value to move it further or closer to the right */
  background-color: #f8f9fa;
  min-width: 200px;
  z-index: 10;
}
/* 
.product-dropdown li {
  padding: 5px 15px;
} */

.product-dropdown a {
  color: #000;
  text-decoration: none;
}

.product-dropdown a:hover {
  color: #;
}

/* Show category submenu on hover */
.dropdown:hover .submenu {
  display: block;
}

/* Show product dropdown when hovering over category item */
.category-item:hover .product-dropdown {
  display: block;
}

/* Navbar Links and Layout */
.navbar .nav-links {
  display: flex;
  list-style-type: none;
}

.navbar .nav-links > li {
  position: relative;
}

.navbar .nav-links > li > a {
  color: #fff;
  padding: 8px 12px;
  text-decoration: none;
}

/* Mobile Menu */
.menu-toggle {
  display: none; /* Hide the toggle button */
}


/* General Styles */
.search-radius {
  border-radius: 40px;
}

.border-right {
  border-right: 1px solid rgba(255, 255, 255, 0.2) !important;
  }
  .border-left {
  border-left: 1px solid rgba(255, 255, 255, 0.2) !important;
  }
  .border-bottom {
  border-bottom: 1px solid rgba(255, 255, 255, 0.2) !important;
  }

/* Media Queries */

/* Max-width: 992px */
@media (max-width: 1080px) {
  .navbar-brand img {
      max-height: 50px;
      margin-left:0px;

    }
  /* .menu-toggle {
    display: block;
  }

  .nav-links {
    display: none;
    flex-direction: column;
  }

  .nav-links.d-block {
    display: block;
  }

  #search-bar {
    margin-top: 10px;
  } */
}

/* Max-width: 768px */
@media (max-width: 992px) {
  .navbar-brand img {
      max-height: 45px;
      margin-left:0px;
    }

  .header-top {
      background-color: #274cea;
      color: #fff;
      font-size: 14px;
    }

    .header-top a {
      color: #fff;
      margin-right: 15px;
      transition: 0.3s;
    }

  .nav-links {
    display: none;
    flex-direction: column;
    background-color: #222;
    width: 100%;
  }

  .nav-links.show {
    display: flex;
  }

  .submenu,
  .product-dropdown {
    position: static;
    background-color: #f8f9fa;
    width: 100%;
  }

  .dropdown.active > .submenu {
    display: block;
  }
  #secondaryNavbar {
    display: none !important;
  }
}


/* Max-width: 480px */
@media (max-width: 480px) {

  .navbar-brand img {
      max-height:45px;
      margin-left:0px;
    }
  .header-top .header-left a,
  .header-top .header-right a{
  }
    .header-left a,
    .header-right a {
    }

    .header-left a {
      padding-left:10px;
    }

    .header-right a {
    }
   
.header-top {
    background-color: #274cea;
    color: #fff;
    font-size: 10px;
  }

  .header-top a {
    color: #fff;
    margin-right: 0px;
    transition: 0.3s;
  }
}


  </style>
</head>
<body>
<div id="mainHeader">
  <!-- Header Top -->
  <div class="header-top border-bottom">
    <div class="container d-flex justify-content-between align-items-center">
      <div class="header-left d-flex align-items-center">
        <a class="border-right pr-3" href="https://www.facebook.com/ootsco/" target="_blank"><i class="fab fa-facebook-f"></i></a>
        <a class="border-right pr-3" href="https://twitter.com/ootsco/" target="_blank"><i class="fab fa-twitter"></i></a>
        <a class="border-right pr-3" href="https://www.linkedin.com/company/ootsco/" target="_blank"><i class="fab fa-linkedin-in"></i></a>
        <a class="border-right pr-3" href="https://www.instagram.com/ootsco/" target="_blank"><i class="fab fa-instagram"></i></a>
        <a class="" href="https://wa.me/918084342167" target="_blank"><i class="fab fa-whatsapp"></i></a>
      </div>
      <div class="header-right d-flex align-items-center">
        <a href="#">Join Us</a>

        <?php if(!isset($_SESSION['user_id'])): ?>
            <li class="nav-item"><a class="nav-link" href="signup_all.php">Signin</a></li>
          <?php else: ?>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown">
                <i class="fa fa-user"></i> <?php$user_email = $_SESSION['firstname'];echo "Welcome, " . htmlspecialchars($firstname); ?>
              </a>
            <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                <a class="dropdown-item" href="signup.php"><i class="fa fa-cog"></i> Manage Account</a>
                <a class="dropdown-item" href="admin/ajax.php?action=logout2"><i class="fa fa-power-off"></i> Logout</a>
              </div>
            </li>
          <?php endif; ?>

        </div>
    </div>
  </div>











<!-- 
  <nav class="navbar navbar-expand-lg navbar-light shadow-sm py-3" style="height: 80px;">
  <div class="container d-flex justify-content-between align-items-center h-100">

    <a class="navbar-brand text-white d-flex align-items-center" href="./">
      <img src="assets/wmremove-transformed-removebg-preview.png" alt="Logo" />
    </a>

    <div class="mobile-tools d-flex align-items-center d-lg-none">
      <button id="mobile-search-toggle" class="text-white bg-transparent border-0 mx-2" style="font-size: 1.4rem;">
        <i class="fa fa-search"></i>
      </button>
      <button id="mobile-menu-button" class="text-white bg-transparent border-0 mx-2" style="font-size: 1.6rem;">☰</button>
      <a class="nav-link text-white px-2 d-block position-relative" href="index.php?page=cart">
        <i class="fa fa-shopping-cart"></i>
        <div class="badge badge-danger cart-count position-absolute top-0 start-100 translate-middle">0</div>
      </a>
    </div>

    <div class="collapse navbar-collapse d-none d-lg-flex align-items-center" id="navbarNavDropdown">
      
      <div class="col-md-5 ml-4 border-left border-right">
        <form class="form-inline d-flex justify-content-center" id="search-bar" style="width: 100%;">
          <div class="input-group w-75 mx-auto">
            <input type="search" id="filter" class="form-control search-radius" placeholder="Search...">
            <div class="input-group-append">
              <button class="btn btn-warning search-radius" type="button" id="search"><i class="fa fa-search"></i></button>
            </div>
          </div>
        </form>
        <div id="search-results" class="dropdown-menu w-75 mx-auto" style="max-height: 200px; overflow-y: auto;"></div>
      </div>

      <div class="header-contact ml-4 text-white d-flex flex-column justify-content-center" style="min-width: 150px;">
        <span style="font-size: 0.9rem;">Call us now</span>
        <a href="tel:+918084342167" class="text-white" style="font-weight: 600; font-size: 1rem;">+91 808 434 2167</a>
      </div>

      <ul class="navbar-nav ml-auto d-flex align-items-center">
        <li class="nav-item mx-2">
          <a class="nav-link text-white" href="./">Home</a>
        </li>
        <?php if(isset($_SESSION['user_id'])): ?>
        <li class="nav-item mx-2">
          <a class="nav-link text-white" href="index.php?page=my_order">My Orders</a>
        </li>
        <li class="nav-item mx-2 position-relative">
          <a class="nav-link text-white" href="index.php?page=cart">
            <i class="fa fa-shopping-cart"></i>
            <div class="badge badge-danger cart-count position-absolute top-0 start-100 translate-middle">0</div>
          </a>
        </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>  -->




















<!-- Main Navbar -->
<nav class="navbar navbar-expand-lg navbar-light shadow-sm py-3">
  <div class="container d-flex justify-content-between align-items-center">
    <a class="navbar-brand text-white" href="./">
      <img src="assets/newlogo.jpg" alt="Logo"/>
    </a>

    <!-- Mobile Tools (Hamburger + Cart + Search) -->
<div class="mobile-tools d-flex align-items-center d-lg-none">
<!-- Mobile Search Icon -->
<button id="mobile-search-toggle" class="text-white bg-transparent border-0" style="font-size: 1.4rem;">
    <i class="fa fa-search"></i>
  </button>

  <button id="mobile-menu-button" class="text-white bg-transparent border-0" style="font-size: 1.6rem;">☰</button>


  <a class="nav-link text-white px-3 d-block" href="index.php?page=cart">
            <i class="fa fa-shopping-cart"></i>
            <div class="badge badge-danger cart-count">0</div>
          </a>
</div>


    <!-- Desktop Navigation -->
    <div class="collapse navbar-collapse d-none d-lg-flex" id="navbarNavDropdown">
      <!-- Search -->
      <div class="col-md-5 ml-5 border-left border-right">
        <form class="form-inline my-2 my-lg-0 w-100 d-flex justify-content-center" id="search-bar">
          <div class="input-group w-75">
            <input type="search" id="filter" class="form-control search-radius" placeholder="Search...">
            <div class="input-group-append">
              <button class="btn btn-warning form-control search-radius" type="button" id="search"><i class="fa fa-search"></i></button>
            </div>
          </div>
        </form>
        <div id="search-results" class="dropdown-menu w-75" style="max-height: 200px; overflow-y: auto;"></div>
      </div>

      <!-- Phone -->
      <div class="header-contact ml-3 text-white">
        <span>Call us now</span><br>
        <a href="tel:+91 8084342167" class="text-white"><strong>+91 7008891923</strong></a>
      </div>

      <!-- Nav Links -->
      <ul class="navbar-nav ml-auto mt-3 mt-lg-0">
        <li class="nav-item"><a class="nav-link text-white" href="./">Home</a></li>
        <?php if(isset($_SESSION['user_id'])): ?>
        <li class="nav-item"><a class="nav-link text-white" href="index.php?page=my_order">My Orders</a></li>
        <li class="nav-item dropdown">
          <a class="nav-link text-white px-3 d-block" href="index.php?page=cart">
            <i class="fa fa-shopping-cart"></i>
            <div class="badge badge-danger cart-count">0</div>
          </a>
        </li>
        <?php endif; ?>
      </ul>
    </div>
  </div>
</nav>
<!-- MOBILE SEARCH CONTAINER -->
<div id="mobile-search-container" class="d-lg-none px-3 py-2 bg-dark" style="display: none;">
  <form class="form-inline w-100" id="mobile-search-form">
    <div class="input-group w-100">
      <input type="search" id="mobile-filter" class="form-control" placeholder="Search...">
      <div class="input-group-append">
        <button class="btn btn-warning" type="submit" id="mobile-search"><i class="fa fa-search"></i></button>
      </div>
    </div>
  </form>

  <!-- DROPDOWN MUST BE INSIDE .dropdown -->
  <div class="dropdown w-100">
    <div id="search-results-mobile" class="dropdown-menu w-100 mt-1" style="max-height: 200px; overflow-y: auto;"></div>
  </div>
</div>


<!-- Mobile Offcanvas Menu -->
<div class="mobile-menu-container" id="mobileMenu">
  <div class="mobile-menu-wrapper p-3">
    <span class="mobile-menu-close" id="close-menu-btn">&times;</span>
    <nav class="mobile-nav mt-4">
      <ul class="mobile-menu list-unstyled">
        <li><a href="index.php"><i class="fa fa-home me-2"></i> Home</a></li>
        <li><a href="about.php"><i class="fa fa-info me-2"></i> About Us</a></li>

        <!-- Dynamic Services Dropdown -->
        <li class="dropdown">
          <a href="javascript:void(0)" class="d-block dropdown-toggle d-flex align-items-center toggle-submenu" data-target="services-submenu">
            <i class="fas fa-th-large me-2"></i> <span>Services</span>
          </a>
          <ul id="services-submenu" class="submenu list-unstyled bg-dark rounded">
            <?php
              $category = $conn->query("SELECT * FROM categories ORDER BY name ASC");
              while($row = $category->fetch_assoc()):
            ?>
              <li class="category-item">
                <a href="javascript:void(0)" class="d-flex align-items-center text-white toggle-submenu" data-target="products-<?php echo $row['id']; ?>">
                  <span><?php echo ucwords($row['name']); ?></span>
                </a>
                <ul id="products-<?php echo $row['id']; ?>" class="product-dropdown list-unstyled bg-secondary rounded">
                  <?php
                    $products = $conn->query("SELECT * FROM products WHERE category_id = ".$row['id']." ORDER BY rand()");
                    while($prod = $products->fetch_assoc()):
                  ?>
                    <li>
                      <a href="./index.php?page=view_product&c=<?php echo $prod['item_code']; ?>" target="_blank" class="d-flex align-items-center text-white">
                        <i class="fas fa-box-open me-2"></i> <?php echo $prod['name']; ?>
                      </a>
                    </li>
                  <?php endwhile; ?>
                </ul>
              </li>
            <?php endwhile; ?>
          </ul>
        </li>

        <li><a href="tel:+918084342167"><i class="fa fa-phone me-2"></i> Call Us</a></li>
        <?php if(isset($_SESSION['user_id'])): ?>
          <li><a href="index.php?page=my_order"><i class="fa fa-list me-2"></i> My Orders</a></li>
        <?php endif; ?>
      </ul>
    </nav>
  </div>
</div>
<div id="mobile-menu-overlay"></div>

<!-- Styles -->
<style>
  img {
  background-color: transparent;
}
  #mobile-search-container input {
  border-radius: 4px 0 0 4px;
}
#mobile-search-container button {
  border-radius: 0 4px 4px 0;
}

/* Base Styles */
.mobile-menu-container {
  position: fixed;
  top: 0;
  left: 0;
  width: 80%;
  max-width: 280px;
  height: 100%;
  background-color: #1d1e20;
  transform: translateX(-100%);
  transition: transform 0.3s ease-in-out;
  z-index: 9999;
  visibility: hidden;
  overflow-y: auto;
  color: white;
  font-size: 0.95rem;
  box-shadow: 2px 0 8px rgba(0, 0, 0, 0.3);
}

.mobile-menu-container.mmenu-active {
  visibility: visible;
  transform: translateX(0);
}

.mobile-menu-close {
  position: absolute;
  top: 12px;
  right: 14px;
  font-size: 2rem;
  color: #fff;
  cursor: pointer;
  z-index: 10000;
  background: none;
  border: none;
}

/* Overlay */
#mobile-menu-overlay {
  position: fixed;
  inset: 0;
  background-color: rgba(0, 0, 0, 0.6);
  z-index: 9998;
  display: none;
  transition: opacity 0.3s ease;
}

#mobile-menu-overlay.active {
  display: block;
}

/* Mobile Menu Items */
.mobile-menu {
  padding: 60px 0 20px;
  margin: 0;
}

.mobile-menu li {
  border-bottom: 1px solid #444;
}

.mobile-menu li > a {
  display: flex;
  align-items: center;
  padding: 12px 21px 12px 17px;
  font-size: 1rem;
  color: white;
  text-decoration: none;
  transition: background 0.2s ease;
}

.mobile-menu li > a:hover {
  background-color: #2a2a2a;
}

/* Submenu Styling */
.mobile-menu-container .submenu,
.mobile-menu-container .product-dropdown {
  max-height: 0;
  overflow: hidden;
  opacity: 0;
  transition: max-height 0.4s ease, opacity 0.3s ease;
}

.mobile-menu-container .submenu.show,
.mobile-menu-container .product-dropdown.show {
  opacity: 1;
  overflow: visible;
}


/* Dropdown Items */
.mobile-menu-container .submenu li > a,
.mobile-menu-container .product-dropdown li > a {
  font-size: 0.9rem;
  padding: 12px 18px;
  color: #fff;
  background-color: #1d1e20;
  transition: background 0.2s;
}

.mobile-menu-container .submenu li > a:hover,
.mobile-menu-container .product-dropdown li > a:hover {
  background-color: #2a2a2a;
}

.mobile-menu-container .product-dropdown {
  background-color: #444;
  border-radius: 8px;
}

.mobile-menu-container .product-dropdown li > a {
  background-color: #444;
}

.mobile-menu-container .product-dropdown li > a:hover {
  background-color: #555;
}

/* Responsive */
#mobile-menu-button {
  display: none;
}

@media screen and (max-width: 992px) {
  #mobile-menu-button {
    display: block;
    font-size: 1.8rem;
    color: #000;
    background: none;
    border: none;
    cursor: pointer;
    margin: 10px;
  }

  .navbar-collapse {
    display: none !important;
  }
}
</style>

<!-- Script -->
<script>
document.querySelectorAll('.toggle-submenu').forEach(toggle => {
  toggle.addEventListener('click', function (e) {
    e.preventDefault();
    const targetId = this.getAttribute('data-target');
    const targetMenu = document.getElementById(targetId);
    if (!targetMenu) return;

    const isProductDropdown = targetMenu.classList.contains('product-dropdown');

    // If it's a product dropdown, only toggle within its parent category
    if (isProductDropdown) {
      // Close other product-dropdowns under same category
      const parentCategory = this.closest('.category-item');
      parentCategory.querySelectorAll('.product-dropdown').forEach(menu => {
        if (menu !== targetMenu) {
          menu.classList.remove('show');
          menu.style.maxHeight = null;
        }
      });
    } else {
      // It's a category (submenu under Services) → close all other categories
      document.querySelectorAll('.submenu').forEach(menu => {
        if (menu !== targetMenu) {
          menu.classList.remove('show');
          menu.style.maxHeight = null;
        }
      });
    }

    // Toggle the selected menu
    if (targetMenu.classList.contains('show')) {
      targetMenu.classList.remove('show');
      targetMenu.style.maxHeight = null;
    } else {
      targetMenu.classList.add('show');
      targetMenu.style.maxHeight = targetMenu.scrollHeight + 'px';
    }
  });
});


// Mobile menu open/close
const mobileMenuBtn = document.getElementById("mobile-menu-button");
const mobileMenu = document.getElementById("mobileMenu");
const closeBtn = document.getElementById("close-menu-btn");
const overlay = document.getElementById("mobile-menu-overlay");

mobileMenuBtn?.addEventListener("click", () => {
  mobileMenu.classList.add("mmenu-active");
  overlay.classList.add("active");
});

closeBtn?.addEventListener("click", () => {
  mobileMenu.classList.remove("mmenu-active");
  overlay.classList.remove("active");
});

overlay?.addEventListener("click", () => {
  mobileMenu.classList.remove("mmenu-active");
  overlay.classList.remove("active");
});

 // Toggle mobile search
 const mobileSearchToggle = document.getElementById('mobile-search-toggle');
  const mobileSearchContainer = document.getElementById('mobile-search-container');

  mobileSearchToggle?.addEventListener('click', () => {
    mobileSearchContainer.style.display =
      mobileSearchContainer.style.display === 'none' ? 'block' : 'none';
  });

  $(document).ready(function () {
    function mobileSearch() {
      var query = $('#mobile-filter').val().trim();
      if (query.length > 0) {
        $.ajax({
          url: 'search_products.php',
          method: 'GET',
          data: { search: query },
          success: function (response) {
            try {
              var results = JSON.parse(response);
              var dropdownContent = '';
              if (results.products && results.products.length > 0) {
                results.products.forEach(function (product) {
                  dropdownContent +=
                    '<a href="' +
                    product.link +
                    '" class="dropdown-item">' +
                    product.name +
                    ' (' +
                    product.category +
                    ')</a>';
                });
              } else {
                dropdownContent =
                  '<a href="#" class="dropdown-item">No results found</a>';
              }
              $('#search-results-mobile')
                .html(dropdownContent)
                .addClass('show')
                .show();
            } catch (e) {
              console.error('JSON parse error:', e);
              $('#search-results-mobile')
                .html(
                  '<a href="#" class="dropdown-item text-danger">Error loading results</a>'
                )
                .addClass('show')
                .show();
            }
          },
          error: function () {
            $('#search-results-mobile')
              .html(
                '<a href="#" class="dropdown-item text-danger">Search failed</a>'
              )
              .addClass('show')
              .show();
          }
        });
      } else {
        $('#search-results-mobile').removeClass('show').hide();
      }
    }

    // Trigger search on input
    $('#mobile-filter').on('input', mobileSearch);

    // Prevent form reload
    $('#mobile-search-form').on('submit', function (e) {
      e.preventDefault();
      mobileSearch();
    });

    // Hide dropdown when clicking outside
    $(document).click(function (event) {
      if (
        !$(event.target).closest('#mobile-search-container, #search-results-mobile')
          .length
      ) {
        $('#search-results-mobile').removeClass('show').hide();
      }
    });
  });
</script>
</div>


<div id="secondaryNavbar" class="nav-container py-2 d-flex align-items-center justify-content-between">
  <div class="container d-flex align-items-center">
    <!-- Sticky Logo -->
    <div id="stickyLogo" class="sticky-logo">
      <a href="./">
        <img src="assets/newlogo.jpg" alt="Logo" style="height: 40px;" />
      </a>
    </div>

    <!-- Menu Toggle for mobile -->
    <button class="menu-toggle d-lg-none border-0 bg-transparent">&#9776;</button>

    <!-- Nav Links -->
    <ul class="nav-links d-lg-flex list-unstyled m-0 p-0">
      <li>
        <a href="index.php" class="px-3 d-block d-flex align-items-center">
          <i class="fas fa-home me-2"></i> <span class="ml-1">Home</span>
        </a>
      </li>

      <!-- Categories Dropdown -->
      <li class="dropdown">
        <a href="#" class="px-3 d-block dropdown-toggle d-flex align-items-center">
          <i class="fas fa-th-large me-2"></i> <span class="ml-1">Services</span>
        </a>
        <ul class="submenu list-unstyled bg-secondary mt-1">
          <?php
          $category = $conn->query("SELECT * FROM categories order by name asc");
          while($row = $category->fetch_assoc()):
          ?>
            <li class="category-item">
              <a href="#" class="px-3 py-2 d-block d-flex align-items-center">
                 <span><?php echo ucwords($row['name']); ?></span>
              </a>
              <!-- Product Dropdown -->
              <ul class="product-dropdown list-unstyled bg-light">
                <?php
                $products = $conn->query("SELECT * FROM products WHERE category_id = ".$row['id']." order by rand()");
                while($prod = $products->fetch_assoc()):
                ?>
                  <li>
                    <a href="./index.php?page=view_product&c=<?php echo $prod['item_code']; ?>" target="_blank" class="d-flex align-items-center">
                      <i class="fas fa-box-open me-2"></i> <?php echo $prod['name']; ?>
                    </a>
                  </li>
                <?php endwhile; ?>
              </ul>
            </li>
          <?php endwhile; ?>
        </ul>
      </li>

      <li>
        <a href="about.php" class="px-3 d-block d-flex align-items-center">
          <i class="fas fa-info-circle me-2"></i> <span class="ml-1">About</span>
        </a>
      </li>

      <li>
        <a href="contact.php" class="px-3 d-block d-flex align-items-center">
          <i class="fas fa-envelope me-2"></i> <span class="ml-1">Contact</span>
        </a>
      </li>

      <?php if(isset($_SESSION['user_id'])): ?>
      <li id="stickyCart" class="nav-item" style="opacity: 0; visibility: hidden; transition: opacity 0.3s ease-in-out;">
        <a class="nav-link px-3 d-block" href="index.php?page=cart">
          <i class="fas fa-shopping-cart me-2"></i>
          <div class="badge badge-danger cart-count ms-2">0</div>
        </a>
      </li>
      <?php endif; ?>
    </ul>
  </div>
</div>
  <!-- Bootstrap JS and dependencies -->
  <script src="https://code.jquery.com/jquery-3.5.1.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
  <script>
    $('.prod-item').hover(function () {
      $(this).find('.card').addClass('border border-info');
    });
    $('.prod-item').mouseleave(function () {
      $(this).find('.card').removeClass('border border-info');
    });
    $('.cat-filter').change(function () {
      _search();
    });

    function _search() {
      var _f = $('#filter').val().toLowerCase();
      $('.prod-item').each(function () {
        var txt = $(this).text().toLowerCase();
        if (txt.includes(_f)) {
          if ($('.cat-filter:checked').length > 0) {
            if ($('.cat-filter[value="' + $(this).attr('data-cat') + '"]').prop('checked')) {
              $(this).toggle(true);
            } else {
              $(this).toggle(false);
            }
          } else {
            $(this).toggle(true);
          }
        } else {
          $(this).toggle(false);
        }
      });
    }

    $('#search').click(_search);
    $('#filter').on('keypress', function (e) {
      if (e.which == 13) {
        _search();
        return false;
      }
    });
    $('#filter').on('search', _search);
    // Category Collapse Functionality
  $(document).ready(function() {
    $('[data-card-widget="collapse"]').click(function() {
        var cardBody = $(this).closest('.card').find('.card-body');
        // Toggle the collapse class for smooth transition
        cardBody.toggleClass('collapsed');
        
        // Change the icon based on the visibility state
        var icon = $(this).find('i');
        if (cardBody.hasClass('collapsed')) {
            icon.removeClass('fa-minus').addClass('fa-plus');
        } else {
            icon.removeClass('fa-plus').addClass('fa-minus');
        }
    });
  });
  // Toggle menu for mobile
const menuToggle = document.querySelector('.menu-toggle');
const navLinks = document.querySelector('.nav-links');

menuToggle.addEventListener('click', () => {
  navLinks.classList.toggle('show');
});

// Toggle submenu on mobile
const dropdowns = document.querySelectorAll('.dropdown > a');

dropdowns.forEach(drop => {
  drop.addEventListener('click', (e) => {
    if (window.innerWidth <= 768) {
      e.preventDefault(); // prevent link redirect
      drop.parentElement.classList.toggle('active');
    }
  });
});

// Extract and list all services (simple demo)
console.log("List of services:");
document.querySelectorAll('.submenu a').forEach(link => {
  console.log(link.textContent);
});


window.addEventListener('scroll', function () {
    const stickyLogo = document.getElementById('stickyLogo');
    const secondaryNavbar = document.getElementById('secondaryNavbar');
    const stickyCart = document.getElementById('stickyCart');

    if (window.scrollY > 150) {
      stickyLogo.classList.add('visible');
      stickyCart.style.opacity = '1';
      stickyCart.style.visibility = 'visible';
      secondaryNavbar.classList.add('scrolled');
    } else {
      stickyLogo.classList.remove('visible');
      stickyCart.style.opacity = '0';
      stickyCart.style.visibility = 'hidden';
      secondaryNavbar.classList.remove('scrolled');
    }
  });



  $(document).ready(function() {
  $('#filter').on('input', function() {
    var query = $(this).val();
    if (query.length > 0) {
      $.ajax({
        url: 'search_products.php',
        method: 'GET',
        data: { search: query },
        success: function(response) {
          var results = JSON.parse(response);
          var dropdownContent = '';
          if (results.products.length > 0) {
            results.products.forEach(function(product) {
              dropdownContent += '<a href="' + product.link + '" class="dropdown-item">' + product.name + ' (' + product.category + ')</a>';
            });
          } else {
            dropdownContent = '<a href="#" class="dropdown-item">No results found</a>';
          }
          $('#search-results').html(dropdownContent).show();
        }
      });
    } else {
      $('#search-results').hide();
    }
  });

  $(document).click(function(event) {
    if (!$(event.target).closest('#search-bar, #search-results').length) {
      $('#search-results').hide();
    }
  });
});
$(document).ready(function() {
  // Hover event for category dropdown to show products
  $('.category-item').hover(
    function() {
      $(this).find('.product-dropdown').stop(true, true).slideDown();
    },
    function() {
      $(this).find('.product-dropdown').stop(true, true).slideUp();
    }
  );

  // For mobile menu toggle
  $('.menu-toggle').click(function() {
    $('.nav-links').toggleClass('d-block');
  });
});

  </script>
</body>
</html>