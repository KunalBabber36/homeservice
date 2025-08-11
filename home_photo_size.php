<?php include('admin/db_connect.php') ?>
<!-- <div class="col-lg-12">
<div class="row">


 
 <aside class="sidebar-home col-lg-3 order-lg-first margintp">
    <div class="side-menu-container">

        <nav class="side-nav">
            <ul class="menu menu-vertical sf-arrows sf-js-enabled">
            <h2> 
                <div href="/" class="menucolor">
                    <i class="fas fa-bars"></i>
                    MENU 						
                </div>
            </h2>
                <li>
                    <a href="/index.php/page/home">
                        <i class="fa fa-home"></i> Home
                    </a>
                </li>
                <li>
                    <a href="/index.php/page/about-us">
                        <i class="fa fa-info"></i> About Us
                    </a>
                </li>
                <li class="dropdown">
                    <a href="#" class="px-3 d-block dropdown-toggle"><i class="fa fa-th-large"></i>Services</a>
                    <ul class="submenu list-unstyled bg-secondary mt-1">
                        <?php
                        $category = $conn->query("SELECT * FROM categories ORDER BY name ASC");
                        while($row = $category->fetch_assoc()):
                        ?>
                            <li class="category-item">
                                <a href="#" class="px-3 py-2 d-block"><?php echo ucwords($row['name']); ?></a>
                                <ul class="product-dropdown list-unstyled bg-light mt-1">
                                    <?php
                                    $products = $conn->query("SELECT * FROM products WHERE category_id = ".$row['id']." ORDER BY rand()");
                                    while($prod = $products->fetch_assoc()):
                                    ?>
                                        <li><a href="./index.php?page=view_product&c=<?php echo $prod['item_code']; ?>" target="_blank"><?php echo $prod['name']; ?></a></li>
                                    <?php endwhile; ?>
                                </ul>
                            </li>
                        <?php endwhile; ?>
                    </ul>
                </li>
                <li>
                    <a href="/index.php/page/contact-us">
                        <i class="fa fa-address-book"></i> Contact Us
                    </a>
                </li>
                <li>
                    <a href="/index.php/page/our-service-provider">
                        <i class="fa fa-users"></i> Our Service Provider
                    </a>
                </li>
                <li>
                    <a href="/index.php/page/rate-card">
                        <i class="fas fa-rupee-sign"></i> Rate Card
                    </a>
                </li>
                <li>
                    <a href="/index.php/page/coupons-and-offers">
                        <i class="fa fa-gift"></i> Coupons & Offers
                    </a>
                </li>
            </ul>
        </nav>
    </div>
</aside>

  <div class="col-lg-9 margintp">
    <div class="home-slider owl-carousel owl-theme">

    <div class="home-slide">
        <div class="slide-bg" style="background-image: url('assets/download (1).jpg');"></div>
        <div class="home-slide-content text-white">
          <h3>GET WALL PAINTING AT <span>RS 2/Sq.Ft.</span></h3>
          <h1>PAINTING SERVICE</h1>
          <p>Painting Service In Jamshedpur</p>
          <a href="https://www.oots.in/page/distemper" target="_blank" class="btn btn-dark">Book Now</a>
        </div>
      </div>


      <div class="home-slide">
        <div class="slide-bg" style="background-image: url('assets/download.jpg');"></div>
        <div class="home-slide-content text-white">
          <h3>GET DISCOUNT UPTO <span>RS 150</span></h3>
          <h1>PEST CONTROL</h1>
          <p>Pest Control Service In Jamshedpur</p>
          <a href="https://www.oots.in/page/general-pest-control" target="_blank" class="btn btn-dark">Book Now</a>
        </div>
      </div>


      <div class="home-slide">
        <div class="slide-bg" style="background-image: url('assets/images.jpg');"></div>
        <div class="home-slide-content text-white">
          <h3>GET DISCOUNT UPTO <span>RS 150</span></h3>
          <h1>CAR RENTAL</h1>
          <p>Car Rental & Cab Service In Jamshedpur</p>
          <a href="https://www.oots.in/page/sedan" target="_blank" class="btn btn-dark">Book Now</a>
        </div>
      </div>


    </div>
  </div>
</div>


</div> -->



<div class="home-slider">

  <div class="home-slide active">
    <div class="slide-bg" style="background-image: url('images/12.webp');"></div>
    <div class="home-slide-content">
      <h3>GET HOUSE APPLIANCE AT <span>RS 150</span></h3>
      <h1>HOME APPLIANCE</h1>
      <p>Home Appliance Service In Jamshedpur</p>
      <a href="#" target="_blank" class="btn">Book Now</a>
    </div>
  </div>
  
  <div class="home-slide">
    <div class="slide-bg" style="background-image: url('assets/plumbing23.jpg');"></div>
    <div class="home-slide-content">
      <h3>GET HOUSE & OFFICE PLUMBING SERVICE AT <span>RS 150</span></h3>
      <h1>PLUMBING</h1>
      <p>Plumbing Service In Jamshedpur</p>
      <a href="#" target="_blank" class="btn">Book Now</a>
    </div>
  </div>

  <div class="home-slide">
    <div class="slide-bg" style="background-image: url('assets/electrical.jpg');"></div>
    <div class="home-slide-content">
      <h3>GET DISCOUNT UPTO <span>RS 150</span></h3>
      <h1>ELECTRICIAN</h1>
      <p>Electrician Service In Jamshedpur</p>
      <a href="#" target="_blank" class="btn">Book Now</a>
    </div>
  </div>

  <div class="home-slide">
    <div class="slide-bg" style="background-image: url('assets/homeservice.jpg');"></div>
    <div class="home-slide-content">
      <h3>GET DISCOUNT UPTO <span>RS 150</span></h3>
      <h1>HOME SERVICE</h1>
      <p>Home Service In Jamshedpur</p>
      <a href="#" target="_blank" class="btn">Book Now</a>
    </div>
  </div>

  <!-- Navigation Arrows -->
  <button class="prev">&#10094;</button>
  <button class="next">&#10095;</button>

</div>

 
 
<!-- Dynamic Category Display -->
<div id="mobhide">
  <div class="mg40">
    <div class="services-slider owl-carousel owl-theme owl-dots-top">
      <?php
      // Fetch categories from the database
      $category_query = $conn->query("SELECT * FROM categories ORDER BY name ASC");
      while ($category = $category_query->fetch_assoc()) {
        $icon = isset($category['icon']) ? $category['icon'] : 'fas fa-cogs'; // Default icon

        // Dynamically create clickable categories
        echo '<a href="javascript:void(0);" onclick="openModal(\'' . strtolower($category['name']) . '\')">
                <div class="maincat">
                  <i class="' . $icon . '"></i><br>' . ucwords($category['name']) . '
                </div>
              </a>';
      }
      ?>
    </div>
  </div>
</div>

<!-- Category Modals for Dynamic Product Display -->
<?php
$category_query = $conn->query("SELECT * FROM categories ORDER BY name ASC");
while ($category = $category_query->fetch_assoc()) {
  echo '<div id="' . strtolower($category['name']) . '" class="custom-modal">
          <div class="custom-modal-dialog">
            <div class="custom-modal-content">
              <div class="custom-modal-header">
                <h3>' . ucwords($category['name']) . '</h3>
                <button type="button" class="close-btn" onclick="closeModal(\'' . strtolower($category['name']) . '\')">&times;</button>
              </div>

              <div class="custom-modal-body">
                <ul>';

  // Fetch products inside this category
  $product_query = $conn->query("SELECT * FROM products WHERE category_id = " . $category['id']);
  while ($prod = $product_query->fetch_assoc()) {
    echo '<div class="box">
            <a href="./index.php?page=view_product&c=' . $prod['item_code'] . '" target="_blank">
              <i class="' . (!empty($prod['icon']) ? $prod['icon'] : 'fas fa-box') . '"></i>
              <p>' . ucwords($prod['name']) . '</p>
            </a>
          </div>';
  }

  echo '      </ul>
            </div>
          </div>
        </div>
      </div>';
}
?>


  <div class="row">
  <div class="col-md-3">
  <div class="card card-outline card-primary">
    <div class="card-header">
      <h3 class="card-title">Categories</h3>
      <div class="card-tools">
        <button type="button" class="btn btn-tool" data-card-widget="collapse">
          <i class="fas fa-minus"></i>
        </button>
      </div>
    </div>
    <div class="card-body categories-list">
      <ul class="list-group">
        <?php 
          $category = $conn->query("SELECT * FROM categories ORDER BY name ASC");
          while($row = $category->fetch_assoc()):
            $cname[$row['id']] = ucwords($row['name']);
        ?>
        <li class="list-group-item">
          <div class="icheck-primary d-inline">
            <input type="checkbox" id="chk<?php echo $row['id'] ?>" class="cat-filter" value="<?php echo $row['id'] ?>">
            <label for="chk<?php echo $row['id'] ?>"><i class="fas fa-tag text-primary mr-1"></i><small><?php echo ucwords($row['name']) ?></small></label>
          </div>
        </li>
        <?php endwhile; ?>
      </ul>
    </div>
  </div>
</div>

    <div class="col-md-9 border-left">
  <div class="container-fluid">
    <div class="scroll-products p-2">
      <div class="d-flex flex-wrap justify-content-start">
        <?php
          $products = $conn->query("SELECT * FROM products ORDER BY rand()");
          while($row = $products->fetch_assoc()):
            $img = array();
            if(isset($row['item_code']) && !empty($row['item_code'])):
              if(is_dir('assets/uploads/products/'.$row['item_code'])):
                $_fs = scandir('assets/uploads/products/'.$row['item_code']);
                foreach($_fs as $k => $v):
                  if(is_file('assets/uploads/products/'.$row['item_code'].'/'.$v) && !in_array($v,array('.','..'))):
                    $img[] = 'assets/uploads/products/'.$row['item_code'].'/'.$v;
                  endif;
                endforeach;
              endif;
            endif;
            $trans = get_html_translation_table(HTML_ENTITIES,ENT_QUOTES);
            unset($trans["\""], $trans["<"], $trans[">"], $trans["<h2"]);
            $desc = strtr(html_entity_decode($row['description']),$trans);
            $desc = str_replace(array("<li>","</li>"), array("",", "), $desc);
        ?>
        <a class="prod-item text-dark m-2" href="./index.php?page=view_product&c=<?php echo $row['item_code'] ?>" target="_blank" data-cat='<?php echo $row['category_id'] ?>'>
          <div class="card shadow-sm border-0 product-card" style="width: 13rem;">
            <div class="card-img-top item-img bg-light d-flex justify-content-center align-items-center" style="height:180px;">
              <img src="<?php echo isset($img[0]) ? $img[0] : '' ?>" class="img-fluid" alt="Product Image" style="max-height: 100%; max-width: 100%;">
            </div>
            <div class="card-body text-center p-2">
              <h6 class="mb-1 text-truncate"><?php echo $row['name'] ?></h6>
              <small class="text-muted"><?php echo isset($cname[$row['category_id']]) ? $cname[$row['category_id']] : '' ?></small>
              <p class="small text-muted mt-1 mb-2 truncate"><?php echo strip_tags($desc) ?></p>
              <div class="text-danger font-weight-bold">₹<?php echo number_format($row['price'], 2) ?></div>
            </div>
          </div>
        </a>
        <?php endwhile; ?>
      </div>
    </div>
  </div>
</div>

  </div>



  <div class="row1">
  <h2 class="sub-title">Latest Offers</h2>
  <div class="clearfix"></div>

  <div class="featured-products owl-carousel owl-theme owl-dots-top">
    <!-- Start Slide -->
    <div class="col-md-31">
      <div class="banner banner-image">
        <a target="_blank" href="https://yourwebsite.com/page/offer1">
          <img src="assets/lo1.jpeg" alt="Offer 1">
        </a>
      </div>
    </div>

    <!-- Repeat Slide -->
    <div class="col-md-31">
      <div class="banner banner-image">
        <a target="_blank" href="https://yourwebsite.com/page/offer2">
          <img src="assets/lo2.jpeg" alt="Offer 2">
        </a>
      </div>
    </div>

    <div class="col-md-31">
      <div class="banner banner-image">
        <a target="_blank" href="https://yourwebsite.com/page/offer2">
          <img src="assets/lo3.jpeg" alt="Offer 3">
        </a>
      </div>
    </div>

    <!-- Add more slides as needed -->
  </div>
</div>
</div>


<section class="service-features py-5">
  <div class="container">
    <div class="row mb-4">
      <div class="col-12 text-center">
        <h2 class="title">Service Features</h2>
      </div>
    </div>
    <div class="row">
      
      <!-- Feature Box -->
      <div class="col-md-4 mb-4">
  <div class="image-card">
    <a href="https://www.oots.in/page/about-us" target="_blank" class="card-link">
      <div class="card-image-wrapper">
        <img src="images/Payment 3.webp" alt="Easy Payment" class="img-fluid">
        <div class="card-overlay">
          <h3>Easy Payment</h3>
          <p>We always ensure that you always have easy payment option to choose.</p>
        </div>
      </div>
    </a>
  </div>
</div>


<div class="col-md-4 mb-4">
  <div class="image-card">
    <a href="https://www.oots.in/page/about-us" target="_blank" class="card-link">
      <div class="card-image-wrapper">
        <img src="images/EASY BOOKING.jpeg" alt="Easy Payment" class="img-fluid">
        <div class="card-overlay">
          <h3>Easy Booking</h3>
          <p>Simple way of booking by using Mobile or PC through our official website at your premises.</p>
        </div>
      </div>
    </a>
  </div>
</div>


<div class="col-md-4 mb-4">
  <div class="image-card">
    <a href="https://www.oots.in/page/about-us" target="_blank" class="card-link">
      <div class="card-image-wrapper">
        <img src="images/warranty123.webp" alt="Easy Payment" class="img-fluid">
        <div class="card-overlay">
          <h3>Service Warranty</h3>
          <p>Service warranty covers only the issue that was resolved during initial task.</p>
        </div>
      </div>
    </a>
  </div>
</div>



<div class="col-md-4 mb-4">
  <div class="image-card">
    <a href="https://www.oots.in/page/about-us" target="_blank" class="card-link">
      <div class="card-image-wrapper">
        <img src="assets/sf4.jpeg" alt="Easy Payment" class="img-fluid">
        <div class="card-overlay">
          <h3>On Time</h3>
          <p>From booking to payment, everything is carried out within strict timeline and guideline.</p>
        </div>
      </div>
    </a>
  </div>
</div>


<div class="col-md-4 mb-4">
  <div class="image-card">
    <a href="#" target="_blank" class="card-link">
      <div class="card-image-wrapper">
        <img src="images/ecommerce-business-growth-retail-tax-260nw-2173814509.jpg" alt="Easy Payment" class="img-fluid">
        <div class="card-overlay">
          <h3>Transparent Pricing</h3>
          <p>No hidden charge. Service charge will be charged according to your work and rate card.</p>
        </div>
      </div>
    </a>
  </div>
</div>


<div class="col-md-4 mb-4">
  <div class="image-card">
    <a href="https://www.oots.in/page/about-us" target="_blank" class="card-link">
      <div class="card-image-wrapper">
        <img src="assets/sf6.jpeg" alt="Easy Payment" class="img-fluid">
        <div class="card-overlay">
          <h3>Verified Professional</h3>
          <p>Our professionals are background checked and verified to ensure your complete safety.</p>
        </div>
      </div>
    </a>
  </div>
</div>


      <!-- Repeat similar blocks for each feature -->
    </div>
  </div>
</section>


<div class="banner-slider owl-carousel owl-theme">
<a href="https://www.oots.in/service/hindi-language" target="_blank">
    <div class="banner-slide" style="background-image: url('assets/footer-banner1.jpg');"></div>
  </a>
  <a href="https://www.oots.in/service/residential-move" target="_blank">
    <div class="banner-slide" style="background-image: url('assets/footer-banner2.jpg');"></div>
  </a>
  <a href="https://www.oots.in/service/residential-cctv" target="_blank">
    <div class="banner-slide" style="background-image: url('assets/footer-banner3.jpg');"></div>
  </a>
  <a href="https://www.oots.in/service/hindi-language" target="_blank">
    <div class="banner-slide" style="background-image: url('assets/footer-banner.avif');"></div>
  </a>
</div>

<div class="container-fluid work-wrap py-5">
  <div class="container">
    <div class="row">
      <div class="col-md-12">
        <h2 class="title text-center mb-5">How It Works</h2>
      </div>

      <div class="col-12 col-md-4 mb-4">
        <div class="howwork text-center p-4 shadow-sm rounded">
          <div class="numberbox mb-3">1.</div>
          <div class="icon mb-3">
            <i class="fas fa-concierge-bell fa-3x text-primary"></i>
          </div>
          <h4>Choose Your Service</h4>
          <p>Select your desired service, schedule it, and specify details as needed.</p>
        </div>
      </div>

      <div class="col-12 col-md-4 mb-4">
        <div class="howwork text-center p-4 shadow-sm rounded">
          <div class="numberbox mb-3">2.</div>
          <div class="icon mb-3">
            <i class="fas fa-clipboard-check fa-3x text-success"></i>
          </div>
          <h4>Place Service Request</h4>
          <p>Fill in your address and service requirements, then place your request securely.</p>
        </div>
      </div>

      <div class="col-12 col-md-4 mb-4">
        <div class="howwork text-center p-4 shadow-sm rounded">
          <div class="numberbox mb-3">3.</div>
          <div class="icon mb-3">
            <i class="fas fa-check-circle fa-3x text-info"></i>
          </div>
          <h4>Confirm & Relax</h4>
          <p>Verify your booking through OTP and sit back while we take care of the rest.</p>
        </div>
      </div>
    </div>
  </div>
</div>


 <section class="commitment-section">
    <div class="container">
      <h2>🏅 Our Commitment</h2>
      <p class="commitment-quote">
        “Every technician wears a badge, but more importantly — they carry our reputation.”
      </p>

      <div class="partners">
        <h3>For Partners</h3>
        <ul class="partner-list">
          <li>Express</li>
          <li>Seller</li>
          <li>Warehouse</li>
          <li>Deliver</li>
          <li>Partner</li>
        </ul>
      </div>
    </div>
  </section>


<section class="offers-section">
    <div class="container">
      <h2>🎉Special Offers – Home Service Now</h2>

      <div class="offer-card">
        <h3>🛠️ First Time Offer – <span class="highlight">20% OFF</span></h3>
        <p>Book your first service and get flat 20% discount on any home maintenance or repair job!</p>
        <!-- <div class="code">Use Code: <strong>WELCOME20</strong></div> -->
      </div>

      <div class="offer-card">
        <h3>💡 Combo Service Deal – <span class="highlight">Save ₹150</span></h3>
        <p>Book any 2 services together (e.g., Electrical + Plumbing) and get ₹150 off instantly.</p>
        <!-- <div class="code">Use Code: <strong>COMBO150</strong></div> -->
      </div>

      <div class="offer-card">
        <h3>🎁 Refer & Earn</h3>
        <p>Refer your friends and family – they get ₹100 OFF, and you earn ₹100 credit for every successful referral!</p>
        <!-- <div class="code">Use Code: <strong>REFER100</strong></div> -->
      </div>

      <div class="offer-card">
        <h3>🎨 Festival Offer – <span class="highlight">Flat ₹200 OFF</span></h3>
        <p>Get your home festive-ready! Enjoy ₹200 OFF on painting, carpentry, or appliance installation.</p>
        <!-- <div class="code">Use Code: <strong>FESTIVE200</strong></div> -->
      </div>

      <div class="offer-card">
        <h3>🖥️ QuickFix Offer – <span class="highlight">₹50 OFF</span></h3>
        <p>Book within 10 minutes of site/app visit and get ₹50 OFF on any single service.</p>
        <!-- <div class="code">Use Code: <strong>QUICK50</strong></div> -->
      </div>
    </div>
  </section>


<div class="container-fluid offer-block" style="background-image:url('https://www.oots.in/uploads/media/af8d78a288c82083018333d2f1e0c06f7c80ed0ade6734033dbbb5925e2739f6.jpeg'); position:relative;">
  <div class="overlaybg">&nbsp;</div>
  <div class="row">
    <div class="col-lg-12 text-center">
      <h1 class="hsoed">Special Offers Every Day</h1>
      <p>Get exclusive discount up to Rs. 200 on service booking. Apply coupon code at the time of service booking. Coupon is available for both new customers & regular customers.</p>
      <br>
      <a class="btn btn-primary" href="https://www.oots.in/page/coupons-and-offers">Coupon Code</a>
    </div>
  </div>
</div>

<section class="info-banner">
  <div class="container">
    <div class="info-item">
      <i class="fas fa-user-check"></i>
      <div class="text">
        <h4>VERIFIED PROFESSIONALS</h4>
        <p>Documents are checked &amp; verified</p>
      </div>
    </div>
    <div class="info-item">
      <i class="fas fa-rupee-sign"></i>
      <div class="text">
        <h4>TRANSPARENT PRICE</h4>
        <p>No any hidden charges</p>
      </div>
    </div>
    <div class="info-item">
      <i class="fas fa-headset"></i>
      <div class="text">
        <h4>CUSTOMER SUPPORT 12/7</h4>
        <p>Available chat, email &amp; call support</p>
      </div>
    </div>
  </div>
</section>

<section class="promise-section">
    <div class="container">
      <h2>🛠️ Our Promise</h2>
      <p class="promise-quote">
        “We don’t just send technicians. We send trusted problem-solvers who care about your home like it’s their own.”
      </p>
    </div>
  </section>

<style>
  .offers-section {
  background-color: #ffffff;
  padding: 60px 20px;
}

.offers-section h2 {
  font-size: 2.2rem;
  /* color: #274cea; */
  margin-bottom: 40px;
  text-align: center;
}

.offer-card {
  border: 2px solid #274cea;
  border-radius: 10px;
  padding: 20px;
  margin-bottom: 30px;
  background-color: #f4f8fb;
  transition: transform 0.2s ease;
}

.offer-card:hover {
  transform: scale(1.02);
}

.offer-card h3 {
  font-size: 1.3rem;
  color: #274cea;
  margin-bottom: 10px;
}

.offer-card .highlight {
  font-weight: bold;
  color: #d00000;
}

.offer-card p {
  font-size: 1.05rem;
  margin-bottom: 10px;
  color: #333;
}

.code {
  background-color: #274cea;
  color: white;
  display: inline-block;
  padding: 8px 14px;
  border-radius: 5px;
  font-weight: bold;
  margin-top: 5px;
}

  .commitment-section {
  background-color: #ffffff;
  padding: 60px 20px;
  text-align: center;
}

.commitment-section h2 {
  font-size: 2.2rem;
  /* color: #274cea; */
  margin-bottom: 20px;
}

.commitment-quote {
  font-size: 1.3rem;
  font-style: italic;
  color: #333;
  max-width: 700px;
  margin: 0 auto 40px auto;
  line-height: 1.6;
  border-left: 4px solid #274cea;
  padding-left: 16px;
  text-align: left;
}

.partners h3 {
  font-size: 1.5rem;
  color: #274cea;
  margin-bottom: 15px;
}

.partner-list {
  display: flex;
  justify-content: center;
  flex-wrap: wrap;
  gap: 15px;
  padding-left: 0;
  list-style: none;
}

.partner-list li {
  background-color: #274cea;
  color: #fff;
  padding: 10px 20px;
  border-radius: 25px;
  font-size: 1rem;
  transition: background 0.3s ease;
}

.partner-list li:hover {
  background-color: #0056b3;
}

  .promise-section {
  background-color: #ffffff;
  padding: 60px 20px;
  text-align: center;
}

.promise-section h2 {
  font-size: 2.2rem;
  /* color: #274cea; */
  margin-bottom: 20px;
}

.promise-quote {
  font-size: 1.4rem;
  font-style: italic;
  color: #333;
  max-width: 700px;
  margin: 0 auto;
  line-height: 1.6;
  padding: 0 15px;
  border-left: 4px solid #274cea;
}

.image-card {
  margin:auto;
  width: 350px;
  height: 350px;
  overflow: hidden;
  border-radius: 15px;
  box-shadow: 0 4px 15px rgba(0, 0, 0, 0.3);
}

.card-link {
  display: block;
  position: relative;
  text-decoration: none;
  color: inherit;
}

.card-image-wrapper {
  
  width: 350px;
  height: 350px;
  position: relative;
  overflow: hidden;
  border-radius: 15px;
  transition: transform 0.3s ease;
}

.card-image-wrapper img {
  width: 350px;
  height: 350px;
  display: block;
  transition: transform 0.4s ease;
}

.card-image-wrapper:hover img {
  transform: scale(1.05);
}

.card-overlay {
  position: absolute;
  bottom: 0;
  left: 0;
  right: 0;
  background: rgba(0, 0, 0, 0.75); /* Darker transparent background */
  color: #fff;
  padding: 15px;
  backdrop-filter: blur(4px); /* Optional: slight blur for a modern look */
}

.card-overlay h3 {
  font-size: 1.2rem;
  margin-bottom: 5px;
  color: #fff;
}

.card-overlay p {
  font-size: 0.9rem;
  color: #ddd;
  margin: 0;
}

.categories-list {
  max-height: 600px;
  overflow-y: auto;
}

.card-body.categories-list {
  height: 600px; /* Ensures fixed height inside card */
}
.col-md-3 {
  max-height: 100%;
}
.scroll-products {
  max-height: 600px;
  overflow-y: auto;
}
.categories-list::-webkit-scrollbar,
.scroll-products::-webkit-scrollbar {
  width: 6px;
}

.categories-list::-webkit-scrollbar-thumb,
.scroll-products::-webkit-scrollbar-thumb {
  background-color: rgba(0,0,0,0.2);
  border-radius: 3px;
}

.categories-list::-webkit-scrollbar-track,
.scroll-products::-webkit-scrollbar-track {
  background-color: transparent;
}


.scroll-products {
  max-height: 600px;
  overflow-y: auto;
}

/* Optional scroll styling */
.categories-list::-webkit-scrollbar,
.scroll-products::-webkit-scrollbar {
  width: 6px;
}

.categories-list::-webkit-scrollbar-thumb,
.scroll-products::-webkit-scrollbar-thumb {
  background-color: rgba(0,0,0,0.2);
  border-radius: 3px;
}
.card-body.categories-list {
  height: 600px;
  overflow-y: auto;
}

.categories-list ul {
  padding-right: 10px; /* Prevents scrollbar overlay */
}

.card-body.categories-list::-webkit-scrollbar {
  width: 6px;
}

.card-body.categories-list::-webkit-scrollbar-thumb {
  background: rgba(0, 0, 0, 0.2);
  border-radius: 3px;
}


.home-slider {
  position: relative;
  overflow: hidden;
  width: 100%;
  height: 60vh;
  max-height: 700px;
}

.home-slide {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  opacity: 0;
  transition: opacity 1s ease;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
}

.home-slide.active {
  opacity: 1;
  z-index: 1;
}

.slide-bg {
  position: absolute;
  top: 0;
  left: 0;
  width: 100%;
  height: 100%;
  background-size: cover;
  background-position: center;
  filter: brightness(0.6);
}

.home-slide-content {
  position: relative;
  color: white;
  z-index: 2;
  padding: 20px;
}

.home-slide-content h3 {
  font-size: 24px;
  margin-bottom: 10px;
}

.home-slide-content h3 span {
  color: yellow;
}

.home-slide-content h1 {
  font-size: 48px;
  margin-bottom: 20px;
}

.home-slide-content p {
  font-size: 18px;
  margin-bottom: 20px;
}

.home-slide-content .btn {
  background: #000;
  color: #fff;
  padding: 10px 25px;
  border: none;
  text-decoration: none;
  font-weight: bold;
  border-radius: 5px;
}

.home-slide-content .btn:hover {
  background: #333;
}

/* Navigation Buttons */
.prev, .next {
  display:none;
  position: absolute;
  top: 50%;
  transform: translateY(-50%);
  background: rgba(0,0,0,0.5);
  color: white;
  border: none;
  padding: 10px 15px;
  font-size: 30px;
  cursor: pointer;
  border-radius: 50%;
  z-index: 5;
}

.prev {
  left: 20px;
}

.next {
  right: 20px;
}


/* Default styling (desktop-first approach) */
.info-banner {
  background-color: #f4f4f4;
  color: #4b4b4b;
  padding: 30px 0;
  font: normal 400 1.4rem / 1.8 "Open Sans", sans-serif;
}

.info-banner .container {
  display: flex;
  justify-content: space-around;
  align-items: center;
  flex-wrap: wrap;
  gap: 20px;
  max-width: 1200px;
  margin: 0 auto;
}

.info-item {
  display: flex;
  align-items: center;
  gap: 15px;
  min-width: 280px;
}

.info-item i {
  color: #4b4b4b;
  font-size: 3.7rem;
  margin-right: 1.9rem;
  min-width: 3.5rem;
  text-align: center;
}

.info-item .text h4 {
  margin: 0;
  font-size: 16px;
  font-weight: bold;
  text-transform: uppercase;
}

.info-item .text p {
  margin: 4px 0 0;
  font-size: 13px;
  color: #ccc;
}

.offer-block {
  position: relative;
  background-size: cover;
  background-position: center;
  color: white;
  height: 440px;
  display: flex;
  align-items: center;
  justify-content: center;
  text-align: center;
}

.offer-block .overlaybg {
  position: absolute;
  top: 0;
  left: 0;
  right: 0;
  bottom: 0;
  background: rgba(0, 0, 0, 0.5);
  z-index: 1;
}

.offer-block .row {
  position: relative;
  z-index: 2;
  width: 100%;
}

.offer-block .hsoed {
  font-size: 36px;
  font-weight: bold;
  margin-bottom: 20px;
}

.offer-block p {
  font-size: 18px;
  margin-bottom: 20px;
}

.offer-block .btn {
  font-size: 16px;
  padding: 10px 20px;
  background-color: #274cea;
  color: white;
  text-decoration: none;
  border-radius: 5px;
}

.offer-block .btn:hover {
  background-color: #0056b3;
}

.banner-slider .owl-prev, .banner-slider .owl-next {
  display: none !important;
}

.banner-slider {
  width: 100%;
  position: relative;
  overflow: hidden;
}
.banner-slide {
  transition: background 0.5s ease-in-out;
}
.banner-slide {
  width: 100%;
  height: 400px;
  background-size: cover;
  background-position: center;
}


.howwork {
  background-color: #fff;
  box-shadow: 0 8px 30px rgba(0, 0, 0, 0.2); /* Increased spread and opacity */
  transition: 0.3s ease-in-out;
}

.howwork:hover {
  box-shadow: 0 6px 25px rgba(0, 0, 0, 0.15);
}

.numberbox {
  font-size: 1.5rem;
  font-weight: bold;
  color: #444;
}

.zoom img {
  transition: transform 0.3s ease;
}

.zoom:hover img {
  transform: scale(1.05);
}

.margintp{}

.item-img {
  height: 13rem;
  overflow: hidden;
}

/* Add smooth transition for card-body */
.card-body {
  transition: max-height 0.5s ease-out, padding 0.5s ease-out;
  overflow: hidden;
  max-height: 1000px; /* Ensure it is large enough to show content */
}

.card-body.collapsed {
  max-height: 0;
  padding: 0;
}

.carousel-inner img {
  width: 100%;
  height: 400px;
}

.mg40 {
  margin: 40px;
}

.services-slider a {
  text-decoration: none; /* removes underline */
  font-size: 19px;
}

.maincat {
  width: 100%;
  background: #ffffff;
  padding: 31px 0;
  border-radius: 8px;
  border: 1px solid #274cea;
}

.maincat:hover {
  background: #274cea;
  color: #fff;
  border-color: #274cea;
}

.maincat i {
  font-size: 45px;
  margin-bottom: 10px;
}

.owl-dots-top {
  margin-top: 20px;
  text-align: center;
}

.owl-nav {
  position: absolute;
  top: 30%;
  width: 109%;
  display: flex;
  justify-content: space-between;
  transform: translateY(-50%);
  pointer-events: none;
  margin-left: -42px;
}

.owl-nav button.owl-prev,
.owl-nav button.owl-next {
  font-size: 20px;
  padding: 8px 10px;
}


/* resposive arrows needed */
@media (max-width: 600px) {
  .owl-nav button.owl-prev,
  .owl-nav button.owl-next {
    font-size: 16px;
    padding: 6px 8px;
  }
}

/* Medium screens: tablets */
@media (max-width: 992px) {
  .owl-nav {
    width: 104%;
    margin-left: -25px;
    top: 28%;
  }
}

/* Small screens: phones */
@media (max-width: 600px) {
  .owl-nav {
    width: 100%;
    margin-left: -15px;
    top: 25%;
  }
}

@media (max-width: 375px) {
  .owl-nav {
    width: 100%;
    margin-left: 0;
    top: 25%;
    display: flex;
    justify-content: space-between;
    padding: 0 10px;
    position: absolute;
    left: 0;
    right: 0;
  }

  .owl-nav button.owl-prev,
  .owl-nav button.owl-next {
    font-size: 14px;
    padding: 5px 8px;
    background: #f5f5f5;
    border-radius: 50%;
    border: none;
  }

}

.owl-nav button {
  pointer-events: auto;
  border: none;
  background: transparent;
  font-size: 32px;
  color: #274cea;
  cursor: pointer;
  transition: transform 0.3s ease, color 0.3s ease;
}

.owl-nav button:hover {
  transform: scale(1.3);
  color: #006699;
}

.sub-title {
  font-size: 28px;
  color: #333;
  margin-bottom: 20px;
  text-align: center;
}

.banner-image img {
  width: 100%;
  height: auto;
  border-radius: 10px;
  transition: transform 0.3s ease;
}

.banner-image img:hover {
  transform: scale(1.05);
}

.sidebar-home {
  background-color: #fff;
  padding: 0px 0px;
  position: static;
  overflow-y: revert;
  box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
  display: flex;
  flex-direction: column;
  margin: 0px 0px;
  height: fit-content;
}

.menucolor {
  color: #465157;
  font: 700 1.3rem / 1 "Open Sans", sans-serif;
  text-transform: uppercase;
  padding: 0.5rem 1.5rem;
  background-color: #f4f4f4;
  border-bottom: 1px solid #dae2e6;
  margin: 0;
}

.menucolor:hover {
  background-color: #f4f4f4;
}

.side-menu-container {
  font-family: Arial, sans-serif;
  flex-grow: 1;
}

.side-nav ul.menu-vertical {
  list-style: none;
  padding-left: 0;
  margin: 0;
  flex-grow: 1;
}

.side-nav li {
  position: relative;
  margin-bottom: 0;
  border-bottom: 1px solid #ddd;
}

.side-nav a {
  text-decoration: none;
  color: #333;
  font-size: 16px;
  display: flex;
  align-items: center;
  padding: 12px 20px;
  border-radius: 4px;
  transition: background-color 0.3s ease, padding-left 0.3s ease;
  border-left: 4px solid transparent;
  height: 50px;
}

.side-nav a:hover {
  background-color: #274cea;
  color: #fff;
  padding-left: 25px;
  border-left-color: #fff;
}

.side-nav i {
  margin-right: 10px;
  font-size: 18px;
}

.submenu {
  display: none;
  position: absolute;
  left: 0px;
  top: 35px;
  background-color: #f8f8f8;
  border-radius: 5px;
  min-width: 200px;
  box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
  z-index: 10;
  list-style: none;
  padding-left: 0;
  margin: 0;
}

.side-nav li.has-dropdown:hover > .submenu {
  display: block;
}

.submenu a {
  padding: 10px 15px;
  background-color: #f8f8f8;
  color: #333;
  text-decoration: none;
  border-bottom: 1px solid #ddd;
  transition: background-color 0.3s ease;
}

.submenu a:hover {
  background-color: #274cea;
  color: #fff;
}

.submenu a.active {
  background-color: #274cea;
  color: #fff;
}

.side-nav {
  display: flex;
  flex-direction: column;
  justify-content: space-between;
}

.custom-modal {
  display: none; /* Show this with JS when needed */
  position: fixed;
  top: 0; left: 0; right: 0; bottom: 0;
  background: rgba(0, 0, 0, 0.7);
  z-index: 9999;
  overflow-y: auto;
  padding: 40px 20px;
}

.custom-modal-dialog {
  max-width: 800px;
  margin: auto;
  background: #fff;
  border-radius: 10px;
  overflow: hidden;
}

.custom-modal-header {
  display: flex;
  justify-content: space-between;
  align-items: center;
  padding: 20px;
  border-bottom: 1px solid #ddd;
}

.custom-modal-header h3 {
  margin: 0;
  font-size: 24px;
}

.close-btn {
  font-size: 28px;
  background: none;
  border: none;
  cursor: pointer;
}

.custom-modal-body {
  display: flex;
  flex-wrap: wrap;
  padding: 20px;
  gap: 20px;
  justify-content: center;
}

.box {
  width: 120px;
  text-align: center;
  transition: all 0.3s ease;
  display: inline-flex;
}

.box a {
  text-decoration: none;
  color: #333;
}

.box i {
  font-size: 48px;
  color: #274cea;
  margin-bottom: 10px;
}

.box p {
  margin: 5px 0 0;
  font-weight: 500;
}

.box:hover i {
  color: #274cea;
  transform: scale(1.1);
}



.custom-modal-body ul {
  list-style: none;
  padding: 0;
  margin: 30px;
}

.custom-modal-body ul li {
  display: flex;
  align-items: center;
  padding: 10px 15px;
  margin-bottom: 8px;
  background: #f9f9f9;
  border-radius: 8px;
  transition: all 0.3s ease;
}

.custom-modal-body ul li a {
  display: flex;
  align-items: center;
  color: #333;
  text-decoration: none;
  width: 100%;
  font-weight: 500;
}

.custom-modal-body ul li i {
  font-size: 30px;
  margin-right: 12px;
  color: #274cea;
}

.custom-modal-body ul li:hover {
  background: #e0e0e0;
  transform: translateY(-2px);
}

.custom-modal-body ul li:hover a {
  color: #000;
}

.custom-modal-body ul li:hover i {
  color: #000;
}

.fas.fa-chevron-right,
.fas.fa-chevron-left {
  /* display: none !important; */
}
/* ✅ Option 2: Hide only in a specific container (recommended for scoped control)
If you only want to hide them inside a specific section (like .owl-nav):
.owl-nav .fas.fa-chevron-right,
.owl-nav .fas.fa-chevron-left {
  display: none !important;
} */

@media (max-width: 1024px) {

  .home-slider {
    height: 50vh; /* Reduce slider height on smaller screens */
  }

  .home-slide-content h1 {
    font-size: 36px; /* Adjust heading size */
  }

  .home-slide-content h3 {
    font-size: 20px; /* Adjust subheading size */
  }

  .home-slide-content p {
    font-size: 16px; /* Adjust paragraph size */
  }

  .home-slide-content .btn {
    padding: 8px 20px; /* Adjust button padding */
    font-size: 14px; /* Adjust button font size */
  }

 /* Adjust font size for links */
 .services-slider a {
    font-size: 16px;
  }

  /* Adjust padding for main category box */
  .maincat {
    padding: 25px 0;
  }

  .maincat i {
    font-size: 28px;
  }

  /* Adjust button size for owl navigation */
  .owl-nav button {
    font-size: 28px;
  }

  .owl-dots-top {
    margin-top: 15px;
  }

  /* Adjust modal dialog width */
  .custom-modal-dialog {
    max-width: 700px;
  }



  .info-banner .container {
    flex-direction: column;
    align-items: flex-start;
  }

  .info-item {
    min-width: 100%;
  }

  .offer-block {
    height: 300px;
  }

  .howwork {
    margin-bottom: 40px;
  }

  .card-body {
    padding: 15px;
  }

  .numberbox {
    font-size: 1.3rem;
  }

  .sidebar-home {
    width: 100%;
    box-shadow: none;
  }

  .side-nav a {
    font-size: 14px;
  }

  .submenu {
    width: 100%;
    top: 0;
  }
}
@media (max-width: 768px) {

  .home-slider {
    height: 40vh; /* Reduce slider height for mobile */
  }

  .home-slide-content h1 {
    font-size: 28px; /* Smaller heading for mobile */
  }

  .home-slide-content h3 {
    font-size: 18px; /* Smaller subheading */
  }

  .home-slide-content p {
    font-size: 14px; /* Smaller paragraph text */
  }

  .home-slide-content .btn {
    padding: 8px 15px; /* Smaller button padding */
    font-size: 13px; /* Smaller button font size */
  }
/* Adjust font size for links */
.services-slider a {
    font-size: 14px;
  }

  /* Adjust padding for main category box */
  .maincat {
    padding: 20px 0;
  }

  .maincat i {
    font-size: 24px;
  }

  /* Adjust button size for owl navigation */
  .owl-nav button {
    font-size: 24px;
  }

  .custom-modal-body {
    flex-direction: column;
    padding: 15px;
  }

  .box {
    width: 100px;
  }

  .custom-modal-dialog {
    margin: 20px auto;
    width: 95%;
  }

  .custom-modal-header h3 {
    font-size: 20px;
  }

  .custom-modal-body ul {
    margin: 20px 0;
  }
}


  .offer-block .btn {
    font-size: 14px;
    padding: 8px 16px;
  }

  .info-item i {
    font-size: 2.5rem;
  }

  .banner-image img {
    height: auto;
    width: 100%;
  }

  .custom-modal-dialog {
    padding: 20px;
  }

  .carousel-inner img {
    height: 200px;
  }
  .offer-block {
    height: auto;
    padding: 40px 20px;
    text-align: center;
  }
  .offer-block .hsoed {
    font-size: 24px;
  }
  .offer-block p {
    font-size: 15px;
  }


@media (max-width: 480px) {

  .home-slider {
    height: 35vh; /* Further reduce slider height */
  }

  .home-slide-content h1 {
    font-size: 24px; /* Even smaller heading for small screens */
  }

  .home-slide-content h3 {
    font-size: 16px; /* Even smaller subheading */
  }

  .home-slide-content p {
    font-size: 12px; /* Smaller paragraph text */
  }

  .home-slide-content .btn {
    padding: 8px 12px; /* Even smaller button */
    font-size: 12px; /* Smaller button text */
  }


   /* Adjust font size for links */
   .services-slider a {
    font-size: 12px;
  }

  /* Adjust padding for main category box */
  .maincat {
    padding: 15px 0;
  }

  .maincat i {
    font-size: 20px;
  }

  /* Adjust button size for owl navigation */
  .owl-nav button {
    font-size: 20px;
  }

  .box {
    width: 80px;
  }

  .box i {
    font-size: 36px;
  }

  .box p {
    font-size: 12px;
  }

  .custom-modal-header h3 {
    font-size: 18px;
  }

  .close-btn {
    font-size: 24px;
  }

  .custom-modal-body ul li i {
    font-size: 24px;
  }
}

  .offer-block .hsoed {
    font-size: 24px;
  }

  .info-item {
    font-size: 14px;
  }

  .howwork {
    padding: 20px;
  }

  .sub-title {
    font-size: 22px;
  }

  .banner-slider .owl-prev, .banner-slider .owl-next {
    display: block !important;
  }



/* Responsive adjustments */
@media (max-width: 992px) {
  .banner-slide {
    height: 300px;
  }
  .offer-block {
    height: 360px;
  }
  .offer-block .hsoed {
    font-size: 28px;
  }
  .offer-block p {
    font-size: 16px;
  }
}

@media (max-width: 576px) {
  .banner-slide {
    height: 200px;
  }
  .offer-block .hsoed {
    font-size: 20px;
  }
  .offer-block p {
    font-size: 14px;
  }
  .offer-block .btn {
    font-size: 14px;
    padding: 8px 16px;
  }
}


</style>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">



<script>
  $('.prod-item').hover(function(){
    $(this).find('.card').addClass('border border-info')
  })
  $('.prod-item').mouseleave(function(){
    $(this).find('.card').removeClass('border border-info')
  })
  $('.cat-filter').change(function(){
    _search()
  })
  function _search(){
    var _f = $('#filter').val()
        _f = _f.toLowerCase();
    $('.prod-item').each(function(){
        var txt = $(this).text().toLowerCase()
        if(txt.includes(_f) == true){
          if($('.cat-filter:checked').length > 0){
            if($('.cat-filter[value="'+$(this).attr('data-cat')+'"]').prop('checked') == true){
              $(this).toggle(true)
            }else{
              $(this).toggle(false)

            }
          }else{
            $(this).toggle(true)
          }

        }else{
            $(this).toggle(false)

        }
    })
  }
  $('#search').click(function(){
    _search()
  })
  $('#filter').on('keypress',function(e){
    if(e.which ==13){
    _search()
     return false; 
    }
  })
  $('#filter').on('search', function () {
      _search()
  });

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

  $(document).ready(function(){
  $('.services-slider').owlCarousel({
    items: 6, // default for largest screens
    margin: 10,
    nav: true,
    dots: true,
    rtl: false, // slides left-to-right
    responsive: {
      0: { items: 2 },       // extra small devices
      480: { items: 3 },     // small devices
      768: { items: 4 },     // tablets
      992: { items: 5 },     // small laptops
      1200: { items: 6 }     // desktops and above
    }
  });
});


$(document).ready(function(){
    $(".featured-products").owlCarousel({
      loop: true,
      margin: 30,
      nav: true,
      dots: true,
      navText: [
        '<i class="fas fa-chevron-left"></i>',
        '<i class="fas fa-chevron-right"></i>'
      ],
      responsive: {
        0: { items: 1 },
        600: { items: 2 },
        1000: { items: 3 }
      }
    });
  });

//   $(document).ready(function(){
//   $(".home-slider").owlCarousel({
//     loop: true,
//     margin: 10,
//     nav: true,
//     autoplay: true,
//     autoplayTimeout: 2000,
//     autoplayHoverPause: true,
//     responsive: {
//       0: {
//         items: 1
//       },
//       768: {
//         items: 1
//       },
//       1024: {
//         items: 1
//       }
//     }
//   });
// });

document.querySelectorAll('.side-nav li.has-dropdown').forEach(item => {
  item.addEventListener('mouseenter', () => {
    const submenu = item.querySelector('.submenu');
    submenu.style.display = 'block'; // Show the submenu on hover
  });

  item.addEventListener('mouseleave', () => {
    const submenu = item.querySelector('.submenu');
    submenu.style.display = 'none'; // Hide the submenu when hover ends
  });
});

$(document).ready(function() {
  $('.dropdown-toggle').click(function(e) {
    $(this).next('.dropdown-menu').toggle();
    e.stopPropagation();
  });

  // Hide dropdown on outside click
  $(document).click(function() {
    $('.dropdown-menu').hide();
  });
});

function openModal(id) {
  document.getElementById(id).style.display = "block";
}

function closeModal(id) {
  document.getElementById(id).style.display = "none";
}



const slides = document.querySelectorAll(".home-slide");
let current = 0;

function showSlide(index) {
  slides.forEach(slide => slide.classList.remove("active"));
  slides[index].classList.add("active");
}

document.querySelector(".prev").addEventListener("click", () => {
  current = (current - 1 + slides.length) % slides.length;
  showSlide(current);
});

document.querySelector(".next").addEventListener("click", () => {
  current = (current + 1) % slides.length;
  showSlide(current);
});

// Auto-slide every 5 seconds
setInterval(() => {
  current = (current + 1) % slides.length;
  showSlide(current);
}, 5000);

$(document).ready(function(){
  $('.banner-slider').owlCarousel({
    items: 1,
    loop: true,
    autoplay: true,
    autoplayTimeout: 4000,
    nav: false,
    dots: true
  });
});



  </script>
