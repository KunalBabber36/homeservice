<?php include 'header.php'; ?>


<nav aria-label="breadcrumb" class="breadcrumb-nav">
    <div class="container1">
        <ol class="breadcrumb">
            <li class="breadcrumb-item">
                <a href="index.php"><i class="fas fa-home"></i></a>
            </li>
            <li class="breadcrumb-item active" aria-current="page">Contact Us</li>
        </ol>
    </div><!-- End .container -->
</nav>

<main class="main">
  <div class="container">
    <div class="row inpgsec">
      <style>
        .container1 {
  max-width: 1140px;
  margin: 0 auto;
  padding: 2rem 1rem;
}
        #msg {
          color: green;
        }
        .contact-info {
    margin-bottom: 3rem;
    padding-top: .5rem;
}

.contact-info .contact-item {
    display: flex;
    align-items: center;
    margin-bottom: 1.5rem;
}

.contact-info i {
    display: flex;
    align-items: center;
    justify-content: center;
    width: 4.3rem;
    height: 4.3rem;
    color: #fff;
    background-color: #08c;
    text-align: center;
    font-size: 1.8rem;
    border-radius: 50%;
    margin-right: 1.5rem;
}

.contact-info p {
    margin-bottom: 0.5rem;
    line-height: 1.4;
}

.contact-info p a {
    color: #333;
    text-decoration: none;
    font-weight: 500;
}

.contact-info p a:hover {
    color: #08c;
}

        .contact-card {
          display: flex;
          align-items: center;
          /* background-color: #fff; */
          border-radius: 8px;
          padding: 15px;
          /* box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); */
        }
        .contact-icon {
          font-size: 40px;
          color: #274cea;
          margin-right: 15px;
        }
        .contact-text p {
          margin: 5px 0;
          font-size: 16px;
        }
        .contact-text a {
          color: #274cea;
          text-decoration: none;
        }
        .contact-text a:hover {
          text-decoration: underline;
        }
        .contact-card p strong {
          font-weight: bold;
          font-size: 18px;
        }
        .contact-card:hover {
          /* box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15); */
        }
        iframe {
          margin-top: 30px;
          border-radius: 8px;
          width: 100%;
          height: 300px;
        }
      </style>

      <div class="col-md-7">
        <h2 class="light-title">Write <strong>Us</strong></h2>
        <form action="submit_contact.php" method="POST">
        <div class="form-group required-field">
        <label for="name">Name</label>
        <input type="text" class="form-control" id="name" name="name" required="">
    </div><!-- End .form-group -->

    <div class="form-group">
        <label for="email">Email</label>
        <input type="email" class="form-control" id="email" name="email">
    </div><!-- End .form-group -->

    <div class="form-group required-field">
        <label for="phone">Phone Number</label>
        <input type="tel" class="form-control" id="phone" name="phone" required="">
        <input type="hidden" name="type" value="0">
        <input type="hidden" name="city" value="">
    </div><!-- End .form-group -->

    <div class="form-group required-field">
        <label for="comment">What's on your mind?</label>
        <textarea cols="30" rows="1" id="comment" class="form-control" name="comment" required=""></textarea>    </div><!-- End .form-group -->

    <div class="form-footer">
        <button type="submit" class="btn btn-primary">Submit</button>
        <span id="msg" style="margin-left:0;"></span>
    </div><!-- End .form-footer -->
</form>

      </div><!-- End .col-md-7 -->

      <div class="col-md-5">
        <h2 class="light-title">Contact <strong>Details</strong></h2>

        <div class="contact-info">
    <div class="contact-item">
        <i class="fab fa-whatsapp"></i>
        <p><a href="https://wa.me/918084342167?text=Hello,%20OOTS!!%20I%20have%20some%20inquiries.%20Please%20help%20me%20out.">For Any Inquiry</a></p>
        <p><a href="https://wa.me/918084342167?text=Hello,%20OOTS!!%20I%20need%20technical%20support.%20Please%20help%20me%20out.">For Any Support</a></p>
    </div>
    
    <div class="contact-item">
        <i class="fas fa-mobile-alt"></i>
        <p><a href="tel:+91 808 434 2167">+91 808 434 2167</a></p>
        <p><a href="tel:+91 903 149 7393">+91 903 149 7393</a></p>
    </div>
    
    <div class="contact-item">
        <i class="far fa-envelope"></i>
        <p><a href="mailto:contact@oots.in">contact@oots.in</a></p>
        <p><a href="mailto:support@oots.in">support@oots.in</a></p>
    </div>
</div>

        <iframe frameborder="0" src="https://www.google.com/maps/embed?pb=!1m14!1m8!1m3!1d14707.723643573778!2d86.22185867724609!3d22.842045474818903!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0xf296ecccedf49337!2sOOTS!5e0!3m2!1sen!2sin!4v1603917959363!5m2!1sen!2sin" style="border:0; width: 100%;" height="300"></iframe>
      </div><!-- End .col-md-5 -->
    </div><!-- End .row -->
  </div><!-- End .container -->
  <div class="mb-8"></div><!-- margin -->
</main>

<?php include 'footer.php'; ?>


<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- <script>
  var APPURL = "https://www.oots.in//ajax/";
  $("form#contact").submit(function(e) {
    e.preventDefault();
    var formData = new FormData(this);

    $.ajax({
      url: APPURL + 'contact',
      type: 'POST',
      data: formData,
      success: function (result) {
        var obj = jQuery.parseJSON(result);
        if (obj.msg === "success") {
          $("#msg").addClass("success").html(obj.resmsg);
        } else {
          $("#msg").addClass("danger").html(obj.resmsg);
        }
      },
      cache: false,
      contentType: false,
      processData: false
    });
  });
</script> -->




<style>
 /* Custom Styles */
body {
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
  /* background-color: #f5f5f5; */
  margin: 0;
  padding: 0;
}

.main {
  padding-top: 50px;
}

/* General form styles */
form {
  display: block;
  margin: 0 auto;
  border-radius: 10px;
  width: 100%;
  max-width: 600px;
  font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
}

/* Form groups */
.form-group {
  margin-bottom: 1.8rem;
}

/* Labels */
label {
  display: block;
  font-weight: 600;
  margin-bottom: 0.6rem;
  color: #333;
}

/* Inputs */
input[type="text"],
input[type="email"],
input[type="tel"],
textarea {
  width: 100%;
  padding: 16px 18px; /* Increased height */
  margin-top: 5px;
  border: 1px solid #ccc;
  border-radius: 6px;
  font-size: 16px;
  background-color: #f9f9f9;
  transition: border-color 0.3s ease, background-color 0.3s ease;
}

/* More height for textarea */
textarea {
  resize: vertical;
  min-height: 180px; /* Increased height */
}

/* Focus state */
input[type="text"]:focus,
input[type="email"]:focus,
input[type="tel"]:focus,
textarea:focus {
  border-color: #274cea;
  background-color: #fff;
  outline: none;
}

/* Button */
button {
  background-color: #274cea;
  color: white;
  padding: 14px 24px;
  border: none;
  border-radius: 6px;
  cursor: pointer;
  font-size: 17px;
  font-weight: 600;
  transition: background-color 0.3s ease;
}

button:hover {
  background-color: #0056b3;
}

/* comment */
#msg {
  color: green;
  font-size: 15px;
  margin-left: 10px;
}

/* Footer section */
.form-footer {
  display: flex;
  justify-content: space-between;
  align-items: center;
  margin-top: 25px;
}

/* Contact card styles */
.contact-info {
  margin-bottom: 3rem;
  padding-top: .5rem;
}

.contact-item {
  display: flex;
  align-items: center;
  margin-bottom: 1.5rem;
}

.contact-info i {
  display: flex;
  align-items: center;
  justify-content: center;
  width: 4.3rem;
  height: 4.3rem;
  color: #fff;
  background-color: #08c;
  text-align: center;
  font-size: 1.8rem;
  border-radius: 50%;
  margin-right: 1.5rem;
}

.contact-info p {
  margin-bottom: 0.5rem;
  line-height: 1.4;
}

.contact-info p a {
  color: #333;
  text-decoration: none;
  font-weight: 500;
}

.contact-info p a:hover {
  color: #08c;
}

.contact-card {
  display: flex;
  align-items: center;
  /* background-color: #fff; */
  border-radius: 8px;
  padding: 15px;
  /* box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1); */
  width: 48%;
  margin-bottom: 20px;
}

.contact-card .contact-icon {
  font-size: 40px;
  color: #274cea;
  margin-right: 15px;
}

.contact-text p {
  margin: 5px 0;
  font-size: 16px;
}

.contact-text a {
  color: #274cea;
  text-decoration: none;
}

.contact-text a:hover {
  text-decoration: underline;
}

.contact-card p strong {
  font-weight: bold;
  font-size: 18px;
}

.contact-card:hover {
  /* box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15); */
}

iframe {
  margin-top: 30px;
  border-radius: 8px;
  width: 100%;
  height: 300px;
}

/* Responsive Design */
@media screen and (max-width: 768px) {
  .container {
    display: block;
  }

  form {
    padding: 15px;
    width: 100%;
  }

  .col-md-7, .col-md-5 {
    width: 100%;
    margin-bottom: 20px;
  }

  .contact-info {
    display: block;
  }

  .contact-card {
    flex-direction: column;
    align-items: flex-start;
    width: 100%;
  }

  .contact-icon {
    margin-bottom: 10px;
  }

  iframe {
    height: 250px;
  }
}

/* Icon styles */
.contact-info i {
  font-size: 20px;
  margin-right: 10px;
}

.contact-info p {
  margin: 5px 0;
}

</style>