<head>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">

</head>
<footer class="footer mt-5 pt-5">
  <div class="footer-wrapper position-relative">
    <div class="footer-ribbon">
      Get in touch
    </div>

    <div class="footer-middle py-4">
      <div class="container">
        <div class="row">
          <!-- Contact Us -->
          <div class="col-lg-3 col-md-6 mb-4">
            <div class="widget">
              <h5 class="widget-title mb-3">Contact Us</h5>
              <ul class="contact-info list-unstyled">
                <li><strong>Address:</strong><br>Aasha Palace,<br> Rajendra Nagar, Ulidih,<br> Mango, Jamshedpur 831012</li>
                <li><strong>Phone:</strong><br><a href="tel:+918084342167">+91 808 434 2167</a><br><a href="tel:+919031497393">+91 903 149 7393</a></li>
                <li><strong>Email:</strong><br><a href="mailto:enquiry@oots.in">enquiry@oots.in</a><br><a href="mailto:contact@oots.in">contact@oots.in</a></li>
              </ul>
            </div>
          </div>

          <!-- Know About Us -->
          <div class="col-lg-3 col-md-6 mb-4">
            <div class="widget">
              <h5 class="widget-title mb-3">Know About Us</h5>
              <ul class="links list-unstyled">
                <li><a href="term-condition.php">Terms & Conditions</a></li>
                <li><a href="privacy-policy.php">Privacy Policy</a></li>
                <li><a href="certifications-service-standards.php">Certifications & Service Standards</a></li>
                <li><a href="customer-term-condition.php">Customer Terms & Conditions (Home Service Now)</a></li>
              </ul>
            </div>
          </div>

          <!-- Trending Services -->
          <div class="col-lg-3 col-md-6 mb-4">
            <div class="widget">
              <h5 class="widget-title mb-3">Trending Services</h5>
              <ul class="links list-unstyled">
                <li><a href="http://localhost/urbanji/index.php?page=view_product&c=3ZKgJlzpjSn0D4a8">AC</a></li>
                <li><a href="https://www.oots.in/dev1/oots/page/electrical">Electrical</a></li>
                <li><a href="https://www.oots.in/dev1/oots/page/plumber">Plumber</a></li>
                <li><a href="https://www.oots.in/dev1/oots/page/sanitization">Sanitization</a></li>
                <li><a href="https://www.oots.in/dev1/oots/page/laundry">Laundry</a></li>
                <li><a href="https://www.oots.in/dev1/oots/page/appliance">Appliance Repair</a></li>
              </ul>
            </div>
          </div>

          <!-- Follow Us -->
          <div class="col-lg-3 col-md-6 mb-4 text-center">
            <div class="widget">
              <h5 class="widget-title mb-3">Follow Us</h5>
              <div class="footer-social">
                <a href="https://www.facebook.com" target="_blank" class="mx-2"><i class="fab fa-facebook-f"></i></a>
                <a href="https://twitter.com" target="_blank" class="mx-2"><i class="fab fa-twitter"></i></a>
                <a href="https://www.instagram.com" target="_blank" class="mx-2"><i class="fab fa-instagram"></i></a>
                <a href="https://wa.me/918084342167" target="_blank" class="mx-2"><i class="fab fa-whatsapp"></i></a>
                <a href="https://www.linkedin.com" target="_blank" class="mx-2"><i class="fab fa-linkedin-in"></i></a>
              </div>
            </div>
          </div>

        </div> <!-- End row -->
      </div> <!-- End container -->
    </div> <!-- End footer-middle -->
  </div> <!-- End wrapper -->
</footer>

<footer class="main-footer">
    <strong>Copyright &copy; 2025 <a href="/">urbanji</a>.</strong>
    All rights reserved.
    <div class="float-right d-none d-sm-inline-block">
      <!-- <b>UrbanJi</b> -->
    </div>
  </footer>

  <div class="mob-footer-icon">
    <ul>
        <li><a href="https://www.oots.in/"><i class="fa fa-home"></i><center>Home</center></a></li>
        <li><a href="https://www.oots.in/page/rate-card"><i class="fa fa-money-bill-alt"></i><center>Rate Card</center></a></li>
        <li><a href="https://www.oots.in/page/coupons-and-offers"><i class="fa fa-gift"></i><center>Offers</center></a></li>
        <li><a href="https://www.oots.in/page/contact-us"><i class="fa fa-phone"></i><center>Contact</center></a></li>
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
          <?php endif; ?>    </ul>
</div>



  <style>
      @import url('https://fonts.googleapis.com/css2?family=Shadows+Into+Light&display=swap');
      footer {
  background-color: #272723;
  color: #a8a8a8;
  font-size: 1rem;
  line-height: 1.7;
  padding-top: 3rem;
  padding-bottom: 2rem;
}

.footer-middle-wrapper {
  position: relative;
}

.footer-middle {
  padding-top: 2rem;
  padding-bottom: 2rem;
  display: flex;
  flex-wrap: wrap;
  gap: 2rem;
  justify-content: flex-start;
  align-items: flex-start;
}

.footer .widget-title {
  font-size: 1.3rem;
  font-weight: 600;
  margin-bottom: 1.2rem;
  color: #fff;
  text-align: left;
}

.footer ul {
  padding-left: 0;
  list-style: none;
}

.footer ul li {
  margin-bottom: 0.6rem;
  font-size: 1rem;
}

.footer ul li a {
  color: #a8a8a8;
  text-decoration: none;
  transition: color 0.3s;
}

.footer ul li a:hover {
  color: #fff;
}

.footer-social {
  display: flex;
  justify-content: flex-start;
  align-items: center;
  gap: 16px;
  margin-top: 1.5rem;
  flex-wrap: wrap;
}

.footer-social a {
  color: #a8a8a8;
  font-size: 1.6rem;
  transition: color 0.3s ease;
}

.footer-social a:hover {
  color: #fff;
}

.footer-ribbon {
  position: absolute;
  padding: 1rem;
  left: 1.5rem;
  top: -3.5rem;
  color: #fff;
  font-size: 2rem;
  min-width: 13rem;
  font-family: 'Shadows Into Light', cursive;
  line-height: 1;
  letter-spacing: .01em;
  background-color: #274cea;
  text-align: center;
  border-radius: 0.5rem;
  box-shadow: 0 5px 15px rgba(0,0,0,0.2);
}

.main-footer {
  background-color: #1e1e1a;
  color: #a8a8a8;
  font-size: 0.95rem;
  padding: 1.2rem 0;
  text-align: left;
}

.main-footer a {
  color: #a8a8a8;
  text-decoration: none;
}

.main-footer a:hover {
  color: #fff;
}




.mob-footer-icon {
    display: none;
    position: fixed;
    bottom: 0;
    left: 0;
    width: 100%;
    background-color: #274cea;
    z-index: 999;
    box-shadow: 0 -2px 10px rgba(0, 0, 0, 0.2);
}

.mob-footer-icon ul {
    display: flex;
    justify-content: space-around;
    align-items: center;
    width: 100%;
    margin: 0;
    padding: 8px 0;
    list-style: none;
}

.mob-footer-icon li {
    text-align: center;
    flex: 1;
}

.mob-footer-icon li a {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-decoration: none;
    color: white;
    font-size: 13px;
    transition: color 0.3s ease;
}

.mob-footer-icon li a:hover {
    color: #ff9900;
}

.mob-footer-icon i {
    font-size: 20px;
    margin-bottom: 3px;
}

.mob-footer-icon .dropdown-menu {
    position: absolute;
    top: -100px; /* adjusted so it appears above footer */
    background-color: white;
    color: black;
    border-radius: 6px;
    box-shadow: 0 2px 10px rgba(0, 0, 0, 0.2);
}

.mob-footer-icon .dropdown-menu a {
    color: black;
    padding: 10px 15px;
    display: block;
    text-decoration: none;
}

.mob-footer-icon .dropdown-menu a:hover {
    background-color: #f2f2f2;
}

  /* -------------------------- */
/* RESPONSIVE MEDIA QUERIES */
/* -------------------------- */

@media (max-width: 992px) {
  .footer .widget-title {
    font-size: 1.2rem;
  }
  .footer ul li {
    font-size: 0.95rem;
  }
  .footer-ribbon {
    font-size: 1.6rem;
    min-width: 10rem;
    top: -4.8rem;
  }
}

@media (max-width: 768px) {
  .mob-footer-icon {
        display: block;
    }
  .footer-middle {
    flex-direction: column;
    align-items: flex-start;
    text-align: left;
  }
  .footer .widget-title {
    font-size: 1.15rem;
    text-align: left;
  }
  .footer-ribbon {
    left: 1rem;
    top: -4.5rem;
  }
  .footer-social {
    justify-content: flex-start;
  }
}

@media (max-width: 576px) {
  footer {
    padding-top: 2rem;
    padding-bottom: 1.5rem;
    font-size: 0.95rem;
  }
  .footer .widget-title {
    font-size: 1rem;
  }
  .footer ul li {
    font-size: 0.85rem;
  }
  .footer-social a {
    font-size: 1.4rem;
  }
  .footer-ribbon {
    font-size: 1.3rem;
    min-width: 9rem;
    padding: 0.8rem;
    left: 1rem;
    top: -4rem;
  }
  .main-footer {
    font-size: 0.9rem;
    padding: 0.8rem 0;
    text-align: left;
  }
}
</style>
<!-- SweetAlert2 -->
<script src="assets/plugins/sweetalert2/sweetalert2.min.js"></script>
<!-- Toastr -->
<script src="assets/plugins/toastr/toastr.min.js"></script>
<!-- Select2 -->
<script src="assets/plugins/select2/js/select2.full.min.js"></script>
<!-- Summernote -->
<script src="assets/plugins/summernote/summernote-bs4.min.js"></script>
<!-- dropzonejs -->
<script src="assets/plugins/dropzone/min/dropzone.min.js"></script>
<script src="assets/plugins/bs-custom-file-input/bs-custom-file-input.min.js"></script>
<script>
	$(document).ready(function(){
	  $('.select2').select2({
	    placeholder:"Please select here",
	    width: "100%"
	  });
  })
	 window.start_load = function(){
	    $('body').prepend('<div id="preloader2"></div>')
	  }
	  window.end_load = function(){
	    $('#preloader2').fadeOut('fast', function() {
	        $(this).remove();
	      })
	  }
	 window.viewer_modal = function($src = ''){
	    start_load()
	    var t = $src.split('.')
	    t = t[1]
	    if(t =='mp4'){
	      var view = $("<video src='"+$src+"' controls autoplay></video>")
	    }else{
	      var view = $("<img src='"+$src+"' />")
	    }
	    $('#viewer_modal .modal-content video,#viewer_modal .modal-content img').remove()
	    $('#viewer_modal .modal-content').append(view)
	    $('#viewer_modal').modal({
	            show:true,
	            backdrop:'static',
	            keyboard:false,
	            focus:true
	          })
	          end_load()  

	}
	  window.uni_modal = function($title = '' , $url='',$size=""){
	      start_load()
	      $.ajax({
	          url:$url,
	          error:err=>{
	              console.log()
	              alert("An error occured")
	          },
	          success:function(resp){
	              if(resp){
	                  $('#uni_modal .modal-title').html($title)
	                  $('#uni_modal .modal-body').html(resp)
	                  if($size != ''){
	                      $('#uni_modal .modal-dialog').addClass($size)
	                  }else{
	                      $('#uni_modal .modal-dialog').removeAttr("class").addClass("modal-dialog modal-md")
	                  }
	                  $('#uni_modal').modal({
	                    show:true,
	                    backdrop:'static',
	                    keyboard:false,
	                    focus:true
	                  })
	                  end_load()
	              }
	          }
	      })
	  }
	  window._conf = function($msg='',$func='',$params = []){
	     $('#confirm_modal #confirm').attr('onclick',$func+"("+$params.join(',')+")")
	     $('#confirm_modal .modal-body').html($msg)
	     $('#confirm_modal').modal('show')
	  }
	   
	   window.alert_toast= function($msg = 'TEST',$bg = 'success' ,$pos=''){
	   	var Toast = Swal.mixin({
	      toast: true,
	      position: $pos || 'top-end',
	      showConfirmButton: false,
	      timer: 5000
	    });
	      Toast.fire({
	        icon: $bg,
	        title: $msg
	      })
	  }
  window.load_cart = function(){
    $.ajax({
      url:'admin/ajax.php?action=get_cart_count',
      success:function(resp){
        if(resp){
          resp =JSON.parse(resp)
          $('.cart-count').html(resp.count)
          if(Object.keys(resp.list).length > 0 ){
            var ul = $('<ul class="list-group"></ul>')
            Object.keys(resp.list).map(k=>{
              var li = $('<li class="list-group-item"><div class="item d-flex justify-content-between align-items-center"></div></li>')
               li.find('.item').append('<div class="cart-img"><img src="'+resp.list[k].img_path+'" alt=""></div>')
               li.find('.item').append('<div class="cart-title"><b>'+resp.list[k].pname+'</b></div>')
               li.find('.item').append('<span><span class="badge badge-primary cart-qty"><b>'+resp.list[k].qty+'</b></span></span>')
               ul.append(li)
            })
            $('#cart_product').html(ul)
          }else{
            $('#cart_product').html('<div class="d-block text-center bg-light"><b>No items.</b></div>')
          }
        }
      }
    })
  }
$(function () {
  bsCustomFileInput.init();
load_cart()
    $('.summernote').summernote({
        height: 300,
        toolbar: [
            [ 'style', [ 'style' ] ],
            [ 'font', [ 'bold', 'italic', 'underline', 'strikethrough', 'superscript', 'subscript', 'clear'] ],
            [ 'fontname', [ 'fontname' ] ],
            [ 'fontsize', [ 'fontsize' ] ],
            [ 'color', [ 'color' ] ],
            [ 'para', [ 'ol', 'ul', 'paragraph', 'height' ] ],
            [ 'table', [ 'table' ] ],
            [ 'view', [ 'undo', 'redo', 'fullscreen', 'codeview', 'help' ] ]
        ]
    })

  })
$('.number').on('input keyup keypress',function(){
        var val = $(this).val()
        val = val.replace(/[^0-9]/, '');
        val = val.replace(/,/g, '');
        val = val > 0 ? parseFloat(val).toLocaleString("en-US") : 0;
        $(this).val(val)
    })
</script>
<script src="assets/plugins/bootstrap/js/bootstrap.bundle.min.js"></script>
<!-- overlayScrollbars -->
<script src="assets/plugins/overlayScrollbars/js/jquery.overlayScrollbars.min.js"></script>
<!-- AdminLTE App -->
<script src="assets/dist/js/adminlte.js"></script>

<!-- PAGE assets/plugins -->
<!-- jQuery Mapael -->
<script src="assets/plugins/jquery-mousewheel/jquery.mousewheel.js"></script>
<script src="assets/plugins/raphael/raphael.min.js"></script>
<script src="assets/plugins/jquery-mapael/jquery.mapael.min.js"></script>
<script src="assets/plugins/jquery-mapael/maps/usa_states.min.js"></script>
<!-- ChartJS -->
<script src="assets/plugins/chart.js/Chart.min.js"></script>

<!-- AdminLTE for demo purposes -->
<script src="assets/dist/js/demo.js"></script>
<!-- AdminLTE dashboard demo (This is only for demo purposes) -->
<script src="assets/dist/js/pages/dashboard2.js"></script>
<!-- DataTables  & Plugins -->
<script src="assets/plugins/datatables/jquery.dataTables.min.js"></script>
<script src="assets/plugins/datatables-bs4/js/dataTables.bootstrap4.min.js"></script>
<script src="assets/plugins/datatables-responsive/js/dataTables.responsive.min.js"></script>
<script src="assets/plugins/datatables-responsive/js/responsive.bootstrap4.min.js"></script>
<script src="assets/plugins/datatables-buttons/js/dataTables.buttons.min.js"></script>
<script src="assets/plugins/datatables-buttons/js/buttons.bootstrap4.min.js"></script>
<script src="assets/plugins/jszip/jszip.min.js"></script>
<script src="assets/plugins/pdfmake/pdfmake.min.js"></script>
<script src="assets/plugins/pdfmake/vfs_fonts.js"></script>
<script src="assets/plugins/datatables-buttons/js/buttons.html5.min.js"></script>
<script src="assets/plugins/datatables-buttons/js/buttons.print.min.js"></script>
<script src="assets/plugins/datatables-buttons/js/buttons.colVis.min.js"></script>

