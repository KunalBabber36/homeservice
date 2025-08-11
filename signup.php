<!-- Begin Registration Page -->
<!DOCTYPE html>
<html lang="en">
<?php include 'header.php'; ?>
<body class="hold-transition register-page bg-light">
<?php 
session_start(); 
include('admin/db_connect.php'); 

if(isset($_SESSION['user_id'])){
	$qry = $conn->query("SELECT * FROM users WHERE id = {$_SESSION['user_id']}");
	foreach($qry->fetch_array() as $k => $v){
		$$k = $v;
	}
}
?>
<div class="container py-5">
  <div class="row justify-content-center align-items-center">
    <div class="col-md-6">
      <img src="assets/registration.png" class="img-fluid" alt="Signup Illustration">
    </div>
    <div class="col-md-6">
      <div class="card border-0">
        <div class="card-body p-4">
          <h2 class="text-center font-weight-bold mb-1">Sign Up as Customer</h2>
          <p class="text-center text-muted mb-4">Please enter all valid credentials to sign up</p>
          <form id="signup-form" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?= isset($id) ? $id : '' ?>">
            
            <div class="form-row">
              <div class="form-group col-md-6">
                <label>First Name</label>
                <input type="text" class="form-control" name="firstname" required value="<?= isset($firstname) ? $firstname : '' ?>">
              </div>
              <div class="form-group col-md-6">
                <label>Middle Name</label>
                <input type="text" class="form-control" name="middlename" value="<?= isset($middlename) ? $middlename : '' ?>">
              </div>
            </div>
            <div class="form-group">
              <label>Last Name</label>
              <input type="text" class="form-control" name="lastname" required value="<?= isset($lastname) ? $lastname : '' ?>">
            </div>
            <div class="form-group">
              <label>Contact Number</label>
              <input type="text" class="form-control" name="contact" required value="<?= isset($contact) ? $contact : '' ?>">
            </div>
            <div class="form-group">
              <label>Address</label>
              <textarea class="form-control" name="address" rows="2" required><?= isset($address) ? $address : '' ?></textarea>
            </div>
            <div class="form-group">
              <label>Email</label>
              <input type="email" class="form-control" name="email" required value="<?= isset($email) ? $email : '' ?>">
              <small id="msg"></small>
            </div>
            <div class="form-row">
              <div class="form-group col-md-6">
                <label>Password</label>
                <input type="password" class="form-control" name="password" <?= isset($id) ? '' : "required" ?> placeholder="Password">
              </div>
              <div class="form-group col-md-6">
                <label>Retype Password</label>
                <input type="password" class="form-control" name="cpass" <?= isset($id) ? '' : "required" ?> placeholder="Retype password">
              </div>
            </div>
            <small id="pass_match" data-status=""></small>
            <?php if(!isset($id)): ?>
            <div class="form-group form-check mt-2">
              <input type="checkbox" class="form-check-input" id="agreeTerms" name="terms" value="agree">
              <label class="form-check-label" for="agreeTerms">I agree to the <a href="#">terms</a></label>
              <div id="terms-error" class="text-danger mt-1 d-none">You must agree to the terms and conditions.</div>
            </div>
            <?php endif; ?>
            <button type="submit" class="btn btn-primary btn-block mb-3"><?= !isset($id) ? 'Register' : 'Update Account' ?></button>
            <?php if(!isset($id)): ?>
            <p class="text-center">Already user? <a href="login.php">Log In</a></p>
            <p class="text-muted text-center"><small>By signing up, you agree to our <a href="#">Terms and Conditions</a> and <a href="#">Privacy Policy</a></small></p>
			<hr>
            <p class="text-center font-weight-bold">or, Signup with your social account</p>
            <div class="text-center">
              <button type="button" class="btn btn-outline-primary mx-1"><i class="fab fa-facebook-f"></i></button>
              <button type="button" class="btn btn-outline-danger mx-1"><i class="fab fa-google"></i></button>
              <button type="button" class="btn btn-outline-info mx-1"><i class="fab fa-twitter"></i></button>
            </div>
            <?php endif; ?>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>

<!-- JavaScript: Validations and Submission -->
<script>
document.addEventListener("DOMContentLoaded", function () {
  const signupForm = document.getElementById("signup-form");
  const password = signupForm.querySelector("[name='password']");
  const confirmPass = signupForm.querySelector("[name='cpass']");
  const emailField = signupForm.querySelector("[name='email']");
  const passMatch = document.getElementById("pass_match");
  const emailMsg = document.getElementById("msg");
  const termsCheckbox = document.getElementById("agreeTerms");

  // Password Validation
  function validatePasswordStrength(value) {
    const strongRegex = /^(?=.*[A-Z])(?=.*\d)(?=.*[!@#$%^&*])[A-Za-z\d!@#$%^&*]{8,}$/;
    if (!strongRegex.test(value)) {
      passMatch.innerHTML = `<small class="text-danger">Password must be at least 8 characters, include 1 uppercase letter, 1 number, and 1 special character.</small>`;
      passMatch.setAttribute("data-status", "0");
    } else {
      passMatch.innerHTML = `<small class="text-success">Strong password.</small>`;
      passMatch.setAttribute("data-status", "1");
    }
  }

  password.addEventListener("keyup", () => validatePasswordStrength(password.value));

  confirmPass.addEventListener("keyup", () => {
  if (password.value && confirmPass.value) {
    // Clear previous message first
    passMatch.innerHTML = "";

    if (password.value === confirmPass.value) {
      passMatch.innerHTML = `<small class="text-success">Password matched.</small>`;
      passMatch.setAttribute("data-match", "1");
    } else {
      passMatch.innerHTML = `<small class="text-danger">Passwords do not match.</small>`;
      passMatch.setAttribute("data-match", "0");
    }
  } else {
    // Optional: clear message if fields are empty
    passMatch.innerHTML = "";
    passMatch.setAttribute("data-match", "0");
  }
});


  // Email Check
  emailField.addEventListener("blur", function () {
    if (!emailField.value.trim()) return;
    fetch("admin/ajax.php?action=check_email&email=" + encodeURIComponent(emailField.value))
      .then(res => res.text())
      .then(resp => {
        if (resp === "1") {
          emailMsg.innerHTML = `<span class="text-danger">Email already registered.</span>`;
          emailField.classList.add("border-danger");
          emailField.setAttribute("data-exists", "1");
        } else {
          emailMsg.innerHTML = `<span class="text-success">Email is available.</span>`;
          emailField.classList.remove("border-danger");
          emailField.setAttribute("data-exists", "0");
        }
      });
  });

  // Final Submit
  signupForm.addEventListener("submit", function (e) {
    e.preventDefault();
    const passwordValid = passMatch.getAttribute("data-status") === "1";
    const passwordsMatch = passMatch.getAttribute("data-match") === "1";
    const emailTaken = emailField.getAttribute("data-exists") === "1";
    const agreed = termsCheckbox ? termsCheckbox.checked : true;

    if (emailTaken) return alert_toast("Email already registered.", "error");
    if (!passwordValid) return alert_toast("Please enter a strong password.", "error");
    if (!passwordsMatch) return alert_toast("Passwords do not match.", "error");
    if (!agreed) {
      document.getElementById("terms-error").classList.remove("d-none");
      return;
    }

    const formData = new FormData(signupForm);
    fetch("admin/ajax.php?action=signup", {
      method: "POST",
      body: formData
    })
    .then(res => res.json())
    .then(data => {
      if (data.status === "success") {
        alert_toast("Signup successful!", "success");
        window.location.href = "login.php";
      } else {
        alert_toast("Error: " + data.message, "error");
      }
    })
    .catch(() => alert_toast("An unexpected error occurred.", "error"));
  });
});
</script>

<!-- SweetAlert2 -->
<script src="assets/plugins/sweetalert2/sweetalert2.min.js"></script>
<script>
  window.alert_toast = function(msg = 'TEST', bg = 'success') {
    Swal.fire({
      toast: true,
      position: 'top-end',
      icon: bg,
      title: msg,
      showConfirmButton: false,
      timer: 3000
    });
  }
</script>

<!-- <script>
document.getElementById("signup-form").addEventListener("submit", function(e) {
    e.preventDefault();

    const form = e.target;
    const formData = new FormData(form);

    fetch("admin/ajax.php?action=signup", {
        method: "POST",
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        if (data.status === "success") {
            alert("Signup successful!");
            window.location.href = "login.php";
        } else {
            alert("Error: " + data.message);
        }
    })
    .catch(err => {
        console.error(err);
        alert("An unexpected error occurred.");
    });
});
</script>


<script>
	$(document).ready(function(){
		
	$('#manage-signup').submit(function(e){
		e.preventDefault()
		$('input').removeClass("border-danger")
		start_load()
		$('#msg').html('')
		if($('#pass_match').attr('data-status') != 1){
			if($("[name='password']").val() !=''){
				$('[name="password"],[name="cpass"]').addClass("border-danger")
				end_load()
				return false;
			}
		}
		$.ajax({
			url:'admin/ajax.php?action=signup',
			data: new FormData($(this)[0]),
		    cache: false,
		    contentType: false,
		    processData: false,
		    method: 'POST',
		    type: 'POST',
			success:function(resp){
				if(resp == 1){
					alert_toast('Data successfully saved.',"success");
					setTimeout(function(){
						location.replace('index.php?page=home')
					},750)
				}else if(resp == 2){
					$('#msg').html("<div class='alert alert-danger'>Email already exist.</div>");
					$('[name="email"]').addClass("border-danger")
					end_load()
				}
			}
		})
	})
		$('[name="password"],[name="cpass"]').keyup(function(){
			var pass = $('[name="password"]').val()
			var cpass = $('[name="cpass"]').val()
			if(cpass == '' ||pass == ''){
				$('#pass_match').attr('data-status','')
			}else{
				if(cpass == pass){
					$('#pass_match').attr('data-status','1').html('<i class="text-success">Password Matched.</i>')
				}else{
					$('#pass_match').attr('data-status','2').html('<i class="text-danger">Password does not match.</i>')
				}
			}
		})
	})

</script> -->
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


</body>
</html>
