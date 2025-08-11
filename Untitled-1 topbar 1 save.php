<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Urbanji</title>
  <!-- Bootstrap CSS -->
  <link
    href="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/css/bootstrap.min.css"
    rel="stylesheet"
  />
  <!-- Font Awesome -->
  <link
    href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css"
    rel="stylesheet"
  />
  <style>
    .header-top {
      background-color: #0e95d9;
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
    .navbar{
      background-color: #0e95d9;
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
      max-height: 45px;
    }
    .line{
      border: 0.1px solid #bce1f4;
    }
    .header-top, .navbar {
     position: sticky;
    top: 0;
    z-index: 1030;
}
/* .search{
  width: 300px;
  height:30px;
  margin:auto;
}
#search{
  display:block;
}
.item-img{
    height: 13rem;
    overflow:hidden;
  } */
  </style>
</head>
<body>

  <!-- Header Top -->
  <div class="header-top py-2">
    <div class="container d-flex justify-content-between align-items-center">
      <div class="header-left d-flex align-items-center">
        <a href="https://www.facebook.com/ootsco/" target="_blank"><i class="fab fa-facebook-f"></i></a>
        <a href="https://twitter.com/ootsco/" target="_blank"><i class="fab fa-twitter"></i></a>
        <a href="https://www.linkedin.com/company/ootsco/" target="_blank"><i class="fab fa-linkedin-in"></i></a>
        <a href="https://www.instagram.com/ootsco/" target="_blank"><i class="fab fa-instagram"></i></a>
        <a href="https://wa.me/918084342167" target="_blank"><i class="fab fa-whatsapp"></i></a>
      </div>
      <div class="header-right d-flex align-items-center">
        <a href="#">Join Us</a>
        <a href="login.php">Log In</a>
        <a href="signup.php">Sign Up</a>
      </div>
    </div>
  </div>
  <div class='line'></div>

  <!-- Main Navbar -->
  <nav class="navbar navbar-expand-lg navbar-light shadow-sm py-3">
    <div class="container">
      <a class="navbar-brand" href="./">
        <img src="your-logo-path.png" alt="Logo" />
      </a>

      <!-- seach bar -->
      <div class="col-md-9 border-left">
      <div class="container-fluid">
        <div class="col-md-12">

          <div class="input-group">
              <input type="search" id="filter" class="form-control form-control-lg" placeholder="Type your keywords here">
              <div class="input-group-append">
                  <button type="button" id="search" class="btn btn-lg btn-default">
                      <i class="fa fa-search"></i>
                  </button>
              </div>
          </div>
    
      <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarNav">
        <span class="navbar-toggler-icon"></span>
      </button>
      <div class="collapse navbar-collapse" id="navbarNav">
        <ul class="navbar-nav ml-auto align-items-center">
          <li class="nav-item"><a class="nav-link" href="./">Home</a></li>
          <?php if(!isset($_SESSION['login_id'])): ?>
            <li class="nav-item"><a class="nav-link" href="login.php">Signin</a></li>
          <?php else: ?>
            <li class="nav-item"><a class="nav-link" href="index.php?page=my_order">My Orders</a></li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="cartDropdown" role="button" data-toggle="dropdown">
                Cart <span class="badge badge-danger">0</span>
              </a>
              <div class="dropdown-menu dropdown-menu-right" aria-labelledby="cartDropdown">
                <div id="cart_product"></div>
                <a href="index.php?page=cart" class="dropdown-item text-center">View Cart</a>
              </div>
            </li>
            <li class="nav-item dropdown">
              <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-toggle="dropdown">
                <i class="fa fa-user"></i> <?php echo ucwords($_SESSION['login_firstname']) ?>
              </a>
              <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                <a class="dropdown-item" href="signup.php">Manage Account</a>
                <a class="dropdown-item" href="admin/ajax.php?action=logout2">Logout</a>
              </div>
            </li>
          <?php endif; ?>
        </ul>
      </div>
    </div>
  </nav>

  <!-- Bootstrap JS and dependencies -->
  <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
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
</script>
</body>
</html>
