
<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>About Us - OOTS</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Bootstrap CSS -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome for icons -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
  <!-- Owl Carousel CSS -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.theme.default.min.css">
  <style>
    .about-section, .features-section {
      padding: 60px 0;
      background-color: #f9f9f9;
    }
    .subtitle {
      font-size: 28px;
      font-weight: bold;
      margin-bottom: 20px;
    }
    .abimg {
      max-width: 100%;
      height: auto;
      border-radius: 8px;
    }
    .lead {
      font-weight: bold;
      margin-top: 20px;
      color: #274cea;
    }
    .feature-box {
      background: #fff;
      padding: 20px;
      border-radius: 8px;
      text-align: center;
      box-shadow: 0 2px 8px rgba(0,0,0,0.1);
      height: 100%;
    }
    .feature-box i {
      font-size: 40px;
      margin-bottom: 15px;
      color: #274cea;
    }
    .owl-carousel .owl-item {
      padding: 15px;
    }

    /* Reset and base styles */
body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  margin: 0;
  padding: 0;
  background-color: #f8f9fc;
  color: #333;
}

h2.subtitle {
  font-size: 2.2rem;
  font-weight: 600;
  margin-bottom: 1.5rem;
  color: #222;
}

/* Container */
.container {
  max-width: 1140px;
  margin: 0 auto;
  padding: 2rem 1rem;
}

/* Testimonials Section */
.testimonials-section {
  background: #fff;
  padding: 60px 0;
  text-align: center;
  box-shadow: 0 4px 20px rgba(0,0,0,0.05);
  border-radius: 12px;
  margin-bottom: 40px;
}

.testimonial {
  background: #ffffff;
  border-radius: 12px;
  padding: 30px;
  box-shadow: 0 6px 16px rgba(0,0,0,0.1);
  transition: transform 0.3s ease;
  margin: 10px;
}

.testimonial:hover {
  transform: translateY(-5px);
}

.testimonial-team {
  display: flex;
  align-items: center;
  gap: 15px;
  margin-bottom: 1rem;
}

.testimonial-team figure img {
  border-radius: 50%;
  width: 64px;
  height: 64px;
  object-fit: cover;
  border: 3px solid #ddd;
}

.testimonial-title {
  font-size: 1.1rem;
  font-weight: 600;
  color: #333;
  margin-bottom: 0.25rem;
}

.testimonial span {
  font-size: 0.95rem;
  color: #666;
}

.testimonial blockquote {
  font-style: italic;
  color: #444;
  margin: 0;
  padding-top: 10px;
  border-top: 1px solid #eee;
}

/* Counters Section */
.counters-section {
  background-color: #f0f2f5;
  padding: 60px 0;
  text-align: center;
}

.count-container {
  margin-bottom: 2rem;
}

.count-wrapper {
  font-size: 2rem;
  font-weight: 700;
  color: #274cea;
  margin-bottom: 0.5rem;
}

.count-title {
  font-size: 1.1rem;
  font-weight: 500;
  color: #333;
}

/* Sponsors Section */
.sponsors-section {
  background: #fff;
  padding: 60px 0;
  text-align: center;
  border-top: 1px solid #ddd;
}

.owl-carousel .owl-item {
  transition: transform 0.3s ease;
}

.owl-carousel .owl-item:hover {
  transform: scale(1.05);
}

/* Owl Carousel arrows */
.owl-nav button {
  background: #274cea;
  border: none;
  color: #fff;
  font-size: 1.5rem;
  width: 40px;
  height: 40px;
  border-radius: 50%;
  margin: 0 5px;
  transition: background 0.3s ease;
}

.owl-nav button:hover {
  background: #0056b3;
}

.owl-dots .owl-dot span {
  width: 10px;
  height: 10px;
  background: #ccc;
  display: block;
  margin: 5px;
  border-radius: 50%;
  transition: background 0.3s ease;
}

.owl-dots .owl-dot.active span,
.owl-dots .owl-dot:hover span {
  background: #274cea;
}


.founder-section {
  background-color: #ffffff;
  padding: 60px 20px;
  box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
}

h1 {
  font-size: 2.5rem;
  margin-bottom: 20px;
  color: #274cea;
}

p {
  font-size: 1.1rem;
  line-height: 1.7;
  margin-bottom: 20px;
}

strong {
  color: #1d3557;
}

em {
  color: #457b9d;
}



.mission-section {
  background-color: #ffffff;
  padding: 60px 20px;
}



h2 {
  font-size: 2.2rem;
  color: #274cea;
  margin-bottom: 20px;
}

.quote {
  font-size: 1.2rem;
  font-style: italic;
  margin-bottom: 30px;
  color: #444;
  border-left: 4px solid #274cea;
  padding-left: 16px;
}

.mission-list {
  list-style: none;
  padding-left: 0;
}

.mission-list li {
  font-size: 1.1rem;
  margin-bottom: 15px;
  padding-left: 0.5rem;
  line-height: 1.6;
  color: #333;
}

.mission-list li::marker {
  color: #274cea;
}



.team-section {
  background-color: #fff;
  padding: 60px 20px;
}


h2 {
  font-size: 2.3rem;
  color: #274cea;
  margin-bottom: 10px;
}

.subheading {
  font-size: 1.5rem;
  color: #333;
  margin-bottom: 20px;
}

.intro {
  font-size: 1.1rem;
  line-height: 1.6;
  margin-bottom: 30px;
}

.divider {
  border: none;
  border-top: 2px solid #274cea;
  margin: 30px 0;
}

.team-list {
  list-style: decimal;
  padding-left: 20px;
}

.team-list li {
  margin-bottom: 20px;
  font-size: 1.05rem;
  line-height: 1.6;
}

.team-list li strong {
  color: #274cea;
}



/* Responsive Design */
@media (max-width: 768px) {
  .testimonial-team {
    flex-direction: column;
    align-items: center;
    text-align: center;
  }

  .testimonial-team div {
    margin-top: 10px;
  }

  .count-container {
    flex: 0 0 100%;
    max-width: 100%;
  }
}

  </style>
</head>
<body>

<nav aria-label="breadcrumb" class="breadcrumb-nav">
    <div class="container">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="index.php"><i class="fas fa-home"></i></a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">About Us</li>
        </ol>
    </div><!-- End .container -->
</nav>

<!-- About Section -->
<div class="about-section">
  <div class="container">
    <div class="row">
      <div class="col-lg-8">
        <h2 class="subtitle">About Us</h2>

        <p>**Home Service Now** is proud to be one of the fastest growing home service platforms in India. We are an online marketplace connecting users with reliable and professional local service providers. Whether it's a minor repair or full-scale home maintenance, **Home Service Now** is your one-stop solution—quick, hassle-free, and trustworthy. Our goal is to simplify your life by bringing expert services right to your doorstep.</p> 
        <p>We offer a wide range of home services including Plumbing, Electrical Repairs, Laundry, Carpentry, Appliance Repairs, and Pest Control. In addition to this, we also provide top-tier IT Solutions such as Website Development (CMS & WordPress), Mobile App Development, Software Development, SEO, Digital Marketing, Graphic Designing, Event Planning, and Holiday Planning. All services are delivered by verified and qualified professionals to ensure complete customer satisfaction.</p> 
        <p class="lead">Trusted by over 2,000+ happy customers. Book your service today and enjoy daily exclusive deals and discounts with **Home Service Now**!</p>
      </div>

      <div class="col-lg-4">
        <img class="abimg img-responsive" src="https://www.oots.in/uploads/media/3084af3443dbf3235eb17da3cec4e7b8f64693453af7487b6a44c79c0179ac7d.jpeg" alt="About OOTS">
      </div>
    </div>
  </div>
</div>


<section class="founder-section">
    <div class="container">
      <h1>Founder’s Story – Home Service Now</h1>
      <p>
        As the founder of <strong>Home Service Now</strong>, I come from a background where I’ve seen countless families struggle with small but urgent home maintenance issues — a leaking tap, a broken fan, a non-working socket, or a delayed AC installation.
      </p>
      <p>
        What seemed like “simple fixes” often turned into stressful situations — either because there was no reliable help nearby or the local service providers were unavailable or unskilled.
      </p>
      <p>
        I started <strong>Home Service Now</strong> with a simple idea: <em>“Maintenance should be easy, fast, and trustworthy.”</em> No more calling five different technicians. No more wondering if the electrician will show up. No more guessing about service quality or pricing.
      </p>
    </div>
  </section>



  <section class="mission-section">
    <div class="container">
      <h2>🎯 Our Mission</h2>
      <p class="quote">
        "To solve everyday home maintenance problems by providing reliable, skilled, and fast doorstep services — anytime, anywhere."
      </p>
      <ul class="mission-list">
        <li>📲 Provide seamless online booking for all home services.</li>
        <li>🧑‍🔧 Offer certified and verified technicians with real-time support.</li>
        <li>🛠️ Cover a complete range of services like electrical, plumbing, appliance repair, welding, carpentry, painting, computer repair, and more.</li>
        <li>🏡 Build trust with transparent pricing and service guarantees.</li>
        <li>🤝 Empower local technicians with technology and training.</li>
      </ul>
    </div>
  </section>



  <section class="team-section">
    <div class="container">
      <h2>👨‍🔧 Team & Technician Highlights</h2>
      <h3 class="subheading">Skilled Hands. Trusted Experts. Reliable Results.</h3>
      <p class="intro">
        At <strong>Home Service Now</strong>, our greatest strength lies in our team. We have built a network of certified, experienced, and background-verified technicians who specialize in delivering high-quality home maintenance and repair services.
        Whether it’s a leaking tap, faulty wiring, appliance installation, or wall painting — our professionals handle each job with precision, care, and professionalism.
      </p>

      <hr class="divider"/>

      <h3 class="subheading">🔧 What Sets Our Team Apart</h3>
      <ol class="team-list">
        <li><strong>Professionally Trained Technicians</strong><br>Each technician undergoes hands-on training and skill evaluation before joining our platform.</li>
        <li><strong>Verified & Background Checked</strong><br>100% police-verified and ID-authenticated professionals you can trust to enter your home.</li>
        <li><strong>Specialists for Every Service</strong><br>We have dedicated teams for electrical work, plumbing, AC servicing, computer repairs, carpentry, painting, welding, and more.</li>
        <li><strong>On-Time Service Guarantee</strong><br>Our team values your time. Every technician is trained to arrive punctually and complete the task efficiently.</li>
        <li><strong>Customer-Rated Performance</strong><br>Continuous feedback and ratings help maintain quality and promote the best-performing professionals.</li>
        <li><strong>Fully Equipped with Tools & Materials</strong><br>Our technicians arrive with the necessary tools and basic parts to complete most jobs on the first visit.</li>
        <li><strong>Safety-First Approach</strong><br>All service staff follow safety protocols, including use of masks, gloves, and sanitized equipment.</li>
        <li><strong>Multi-Language Support</strong><br>Local language speakers ensure clear communication and comfort for our customers.</li>
        <li><strong>Respectful & Friendly Service</strong><br>Polite, well-groomed, and respectful behavior is a standard we strictly maintain.</li>
        <li><strong>Problem-Solvers, Not Just Workers</strong><br>Our technicians don’t just fix problems — they explain, educate, and prevent future issues.</li>
      </ol>
    </div>
  </section>

<!-- Why Choose Us Section -->
<div class="features-section">
  <div class="container">
    <h2 class="subtitle text-center mb-5">WHY CHOOSE US</h2>
    <div class="owl-carousel owl-theme">
      <div class="col-lg-12">
        <div class="feature-box">
          <i class="far fa-handshake"></i>
          <div class="feature-box-content">
            <h3>Verified Professional</h3>
            <p>Our professionals are background checked and verified to ensure your complete safety.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-12">
        <div class="feature-box">
          <i class="far fa-thumbs-up"></i>
          <div class="feature-box-content">
            <h3>Service Warranty</h3>
            <p>We provide service warranty covers only the issue that was resolved during initial task.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-12">
        <div class="feature-box">
          <i class="far fa-check-circle"></i>
          <div class="feature-box-content">
            <h3>Easy Booking</h3>
            <p>Simple way of booking by using Mobile or PC through our official website at your premises.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-12">
        <div class="feature-box">
          <i class="far fa-clock"></i>
          <div class="feature-box-content">
            <h3>On Time</h3>
            <p>From booking to payment, everything is carried out within strict timeline and guideline.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-12">
        <div class="feature-box">
          <i class="far fa-money-bill-alt"></i>
          <div class="feature-box-content">
            <h3>Transparent Pricing</h3>
            <p>No hidden charge. Service charge will be charged according to your work and rate card.</p>
          </div>
        </div>
      </div>
      <div class="col-lg-12">
        <div class="feature-box">
          <i class="far fa-credit-card"></i>
          <div class="feature-box-content">
            <h3>Easy Payment</h3>
            <p>Pay your bills conveniently. We always ensure that you always have easy payment option to choose.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</div>

<main class="main">

  <!-- OUR TEAM SECTION -->
  <div class="testimonials-section">
    <div class="container">
      <h2 class="subtitle text-center">OUR TEAM</h2>
      <div class="testimonials-carousel owl-carousel owl-theme">
        <div class="testimonial">
          <div class="testimonial-team">
            <figure>
              <img src="/uploads/team/be82a1e0ed964be1a45af0e4d2b339caca43534b68865024a56e0a7fdb31ac25.jpeg" alt="client">
            </figure>
            <div>
              <h4 class="testimonial-title">Sarika Kumari</h4>
              <span>Co-Founder/Partner</span>
            </div>
          </div>
          <blockquote>
            <p>Responsibility of management, service or product growth and service provider on-boarding at OOTS.</p>
          </blockquote>
        </div>

        <div class="testimonial">
          <div class="testimonial-team">
            <figure>
              <img src="/uploads/team/deab50aa59f70b0bd9fd88e6131206f2eea4c2e05231b18d747592e2fbcb9187.jpeg" alt="client">
            </figure>
            <div>
              <h4 class="testimonial-title">Amit Kumar</h4>
              <span>Founder/Partner</span>
            </div>
          </div>
          <blockquote>
            <p>Responsibility of technology improvement, service or product quality and marketing at OOTS.</p>
          </blockquote>
        </div>
      </div>
    </div>
  </div>

  <!-- COUNTERS SECTION -->
  <div class="counters-section">
    <div class="container">
      <div class="row">
        <div class="col-6 col-md-4 count-container">
          <div class="count-wrapper">2003+</div>
          <h4 class="count-title">Happy Customers</h4>
        </div>
        <div class="col-6 col-md-4 count-container">
          <div class="count-wrapper">95+</div>
          <h4 class="count-title">Verified Service Providers</h4>
        </div>
        <div class="col-6 col-md-4 count-container">
          <div class="count-wrapper">1+</div>
          <h4 class="count-title">Cities</h4>
        </div>
        <div class="col-6 col-md-4 count-container">
          <div class="count-wrapper">4/5</div>
          <h4 class="count-title">Ratings</h4>
        </div>
        <div class="col-6 col-md-4 count-container">
          <div class="count-wrapper">101%</div>
          <h4 class="count-title">Support Available</h4>
        </div>
      </div>
    </div>
  </div>

  <!-- SPONSORS SECTION -->
  <div class="sponsors-section">
    <div class="container">
      <!-- <h2 class="subtitle text-center">OUR SPONSORS</h2> -->
      <div class="row">
        <div class="owl-carousel owl-theme sponsors-carusel"></div>
      </div>
    </div>
  </div>

</main>
<?php include 'footer.php'; ?>



<!-- JS Libraries -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js"></script>
<script>
  $(document).ready(function(){
    $(".owl-carousel").owlCarousel({
      loop:true,
      margin:10,
      nav:true,
      dots: true,
      autoplay:true,
      autoplayTimeout:3000,
      responsive:{
        0:{ items:1 },
        600:{ items:2 },
        1000:{ items:3 }
      }
    });
  });

  $(document).ready(function () {
    $(".testimonials-carousel").owlCarousel({
      items: 2,
      margin: 30,
      loop: true,
      nav: true,
      dots: true,
      autoplay: true,
      responsive: {
        0: { items: 1 },
        768: { items: 2 }
      }
    });

    $(".sponsors-carusel").owlCarousel({
      items: 4,
      loop: true,
      margin: 20,
      autoplay: true,
      responsive: {
        0: { items: 2 },
        768: { items: 4 }
      }
    });
  });
</script>

</body>
</html>
