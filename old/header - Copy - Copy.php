<!DOCTYPE html>
<html lang="en" dir="ltr">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Chirp</title>

  <link rel="shortcut icon" href="images/icon-logo.png" type="image/x-icon">
  <link rel="icon" href="images/icon-logo.png" type="image/x-icon">
  <!--- End favicon-->

  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600&family=Raleway:wght@600;700&display=swap" rel="stylesheet">
  <!-- End google font  -->

  <link rel="stylesheet" href="css/bootstrap.min.css">
  <link rel="stylesheet" href="css/magnific-popup.css">
  <link rel="stylesheet" href="css/slick.css">
  <link rel="stylesheet" href="css/animate.css">
  <link rel="stylesheet" href="css/fontawesome.css">
 


  <!-- Code Editor  -->

  <link rel="stylesheet" href="css/main.css">
  <link rel="stylesheet" href="css/app.min.css">
</head>

<body id="body" class="light-mode">

  <div class="zubuz-preloader-wrap">
    <div class="zubuz-preloader">
      <div></div>
      <div></div>
      <div></div>
      <div></div>
    </div>
  </div>



  <header class="site-header zubuz-header-section" id="sticky-menu">
    <div class="container">
      <nav class="navbar site-navbar">
        <!-- Brand Logo-->
        <div class="brand-logo">
          <a href='/'>
            <img src="images/logo.png" alt="" class="light-version-logo">
          </a>
        </div>
        <div class="menu-block-wrapper">
          <div class="menu-overlay"></div>
          <nav class="menu-block" id="append-menu-header">
            <div class="mobile-menu-head">
              <div class="go-back">
                <i class="fa fa-angle-left"></i>
              </div>
              <div class="current-menu-title"></div>
              <div class="mobile-menu-close">&times;</div>
            </div>
            <ul class="site-menu-main">
              <li class="nav-item nav-item-has-children">
                <a href="#" class="nav-link-item drop-trigger ">Home <i class="fas fa-angle-down"></i></a>
                <ul class="sub-menu" id="submenu-1">
                  <li class="sub-menu--item">
                    <a href='/'>
                      <span class="menu-item-text">Finance App</span>
                    </a>
                  </li>
                  <li class="sub-menu--item">
                    <a href='/index-02'>
                      <span class="menu-item-text">CRM Platform</span>
                    </a>
                  </li>
                  <li class="sub-menu--item">
                    <a href='/index-03'>
                      <span class="menu-item-text">SaaS Startups</span>
                    </a>
                  </li>
                </ul>
              </li>
              <li class="nav-item">
                <a class='nav-link-item' href='/about-us'>About Us</a>
              </li>
              <li class="nav-item nav-item-has-children">
                <a href="#" class="nav-link-item drop-trigger">Solutions <i class="fas fa-angle-down"></i></a>
                <ul class="sub-menu" id="submenu-2">
                  <li class="sub-menu--item">
                    <a href='/about-us'>
                      <span class="menu-item-text">About Us</span>
                    </a>
                  </li>
                  <li class="sub-menu--item">
                    <a href='/pricing'>
                      <span class="menu-item-text">Solutions</span>
                    </a>
                  </li>
                  <li class="sub-menu--item nav-item-has-children">
                    <a href="#" data-menu-get="h3" class="drop-trigger">blog <i class="fas fa-angle-down"></i></a>
                    <ul class="sub-menu shape-none" id="submenu-3">
                      <li class="sub-menu--item">
                        <a href='/blog'>
                          <span class="menu-item-text">Our Blog</span>
                        </a>
                      </li>
                      <li class="sub-menu--item">
                        <a href='/blog-column-one'>
                          <span class="menu-item-text">blog column one</span>
                        </a>
                      </li>
                      <li class="sub-menu--item">
                        <a href='/blog-column-two'>
                          <span class="menu-item-text">blog column two</span>
                        </a>
                      </li>
                      <li class="sub-menu--item">
                        <a href='/single-blog'>
                          <span class="menu-item-text">blog details</span>
                        </a>
                      </li>
                    </ul>
                  </li>
                  <li class="sub-menu--item nav-item-has-children">
                    <a href="#" data-menu-get="h3" class="drop-trigger">Use case<i class="fas fa-angle-down"></i>
                    </a>
                    <ul class="sub-menu shape-none" id="submenu-4">
                      <li class="sub-menu--item">
                        <a href='/service'>
                          <span class="menu-item-text">service</span>
                        </a>
                      </li>
                      <li class="sub-menu--item">
                        <a href='/single-service'>
                          <span class="menu-item-text">service details</span>
                        </a>
                      </li>
                    </ul>
                  </li>
                  <li class="sub-menu--item nav-item-has-children">
                    <a href="#" data-menu-get="h3" class="drop-trigger">Resources<i class="fas fa-angle-down"></i>
                    </a>
                    <ul class="sub-menu shape-none" id="submenu-5">
                      <li class="sub-menu--item">
                        <a href='/team'>
                          <span class="menu-item-text">team</span>
                        </a>
                      </li>
                      <li class="sub-menu--item">
                        <a href='/single-team'>
                          <span class="menu-item-text">team details</span>
                        </a>
                      </li>
                    </ul>
                  </li>
                  <li class="sub-menu--item nav-item-has-children">
                    <a href="#" data-menu-get="h3" class="drop-trigger">Company<i class="fas fa-angle-down"></i>
                    </a>
                    <ul class="sub-menu shape-none" id="submenu-6">
                      <li class="sub-menu--item">
                        <a href='/career'>
                          <span class="menu-item-text">Career</span>
                        </a>
                      </li>
                      <li class="sub-menu--item">
                        <a href='/single-career'>
                          <span class="menu-item-text">Career details</span>
                        </a>
                      </li>
                    </ul>
                  </li>
                  <li class="sub-menu--item nav-item-has-children">
                    <a href="#" data-menu-get="h3" class="drop-trigger">Guides<i class="fas fa-angle-down"></i>
                    </a>
                    <ul class="sub-menu shape-none" id="submenu-7">
                      <li class="sub-menu--item">
                        <a href='/portfolio-grid'>
                          <span class="menu-item-text">portfolio gird</span>
                        </a>
                      </li>
                      <li class="sub-menu--item">
                        <a href='/portfolio-classic'>
                          <span class="menu-item-text">portfolio classic</span>
                        </a>
                      </li>
                      <li class="sub-menu--item">
                        <a href='/single-portfolio'>
                          <span class="menu-item-text">Single Portfolio</span>
                        </a>
                      </li>
                    </ul>
                  </li>
                  <li class="sub-menu--item nav-item-has-children">
                    <a href="#" data-menu-get="h3" class="drop-trigger">Utility<i class="fas fa-angle-down"></i>
                    </a>
                    <ul class="sub-menu shape-none" id="submenu-8">
                      <li class="sub-menu--item">
                        <a href='/faq'>
                          <span class="menu-item-text">faq</span>
                        </a>
                      </li>
                      <li class="sub-menu--item">
                        <a href='/errors-404'>
                          <span class="menu-item-text">Error 404</span>
                        </a>
                      </li>
                      <li class="sub-menu--item">
                        <a href='/integrations'>
                          <span class="menu-item-text">integrations</span>
                        </a>
                      </li>
                      <li class="sub-menu--item">
                        <a href='/testimonials'>
                          <span class="menu-item-text">testimonials</span>
                        </a>
                      </li>
                      <li class="sub-menu--item">
                        <a href='/coming-soon'>
                          <span class="menu-item-text">Coming Soon</span>
                        </a>
                      </li>
                    </ul>
                  </li>
                  <li class="sub-menu--item nav-item-has-children">
                    <a href="#" data-menu-get="h3" class="drop-trigger">Account<i class="fas fa-angle-down"></i>
                    </a>
                    <ul class="sub-menu shape-none" id="submenu-9">
                      <li class="sub-menu--item">
                        <a href='/sign-up'>
                          <span class="menu-item-text">sign up</span>
                        </a>
                      </li>
                      <li class="sub-menu--item">
                        <a href='/sign-in'>
                          <span class="menu-item-text">sign in</span>
                        </a>
                      </li>
                      <li class="sub-menu--item">
                        <a href='/reset-password'>
                          <span class="menu-item-text">reset password</span>
                        </a>
                      </li>
                    </ul>
                  </li>
                </ul>
              </li>
              <li class="nav-item nav-item-has-children">
                <a href="#" class="nav-link-item drop-trigger">Use case <i class="fas fa-angle-down"></i></a>
                <ul class="sub-menu" id="submenu-10">
                  <li class="sub-menu--item">
                    <a href='/blog'>
                      <span class="menu-item-text">Our Blog</span>
                    </a>
                  </li>
                  <li class="sub-menu--item">
                    <a href='/blog-column-one'>
                      <span class="menu-item-text">blog column one</span>
                    </a>
                  </li>
                  <li class="sub-menu--item">
                    <a href='/blog-column-two'>
                      <span class="menu-item-text">blog column two</span>
                    </a>
                  </li>
                  <li class="sub-menu--item">
                    <a href='/single-blog'>
                      <span class="menu-item-text">blog details</span>
                    </a>
                  </li>
                </ul>
              </li>

              <li class="nav-item">
                <a class='nav-link-item' href='/contact-us'>Resources</a>
              </li>

              <li class="nav-item">
                <a class='nav-link-item' href='/contact-us'>Company</a>
              </li>




              <li class="nav-item">
                <a class='nav-link-item' href='/contact-us'>Contact Us</a>
              </li>
            </ul>
          </nav>
        </div>

        <div class="header-btn header-btn-l1 ms-auto d-none d-xs-inline-flex">
          <!-- <div class="zubuz-header-btn-wrap">
            <a class='zubuz-login-btn' href='/sign-up'>Login</a>
          </div> -->
          <a class='zubuz-default-btn zubuz-header-btn pill' href='/contact-us'>
            <span>Get Started</span>
          </a>
        </div>
        <!-- mobile menu trigger -->
        <div class="mobile-menu-trigger light">
          <span></span>
        </div>
        <!--/.Mobile Menu Hamburger Ends-->
      </nav>
    </div>
  </header>
  <!--End landex-header-section -->