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

   <div class="chirp-preloader-wrap">
      <div class="scene">
         <div class="bird">
            <div class="bird__head">
               <div class="bird__head--hairs"></div>
               <div class="bird__head--eye"></div>
               <div class="bird__head--beak"></div>
               <div class="bird__head--reflection">
                  <div class="bird__head--reflection--dot"></div>
                  <div class="bird__head--reflection--dot"></div>
                  <div class="bird__head--reflection--dot"></div>
                  <div class="bird__head--reflection--dot"></div>
                  <div class="bird__head--reflection--dot"></div>
                  <div class="bird__head--reflection--dot"></div>
                  <div class="bird__head--reflection--dot"></div>
                  <div class="bird__head--reflection--dot"></div>
                  <div class="bird__head--reflection--dot"></div>
                  <div class="bird__head--reflection--dot"></div>
                  <div class="bird__head--reflection--dot"></div>
                  <div class="bird__head--reflection--dot"></div>
                  <div class="bird__head--reflection--dot"></div>
                  <div class="bird__head--reflection--dot"></div>
                  <div class="bird__head--reflection--dot"></div>
                  <div class="bird__head--reflection--dot"></div>
                  <div class="bird__head--reflection--dot"></div>
                  <div class="bird__head--reflection--dot"></div>
                  <div class="bird__head--reflection--dot"></div>
                  <div class="bird__head--reflection--dot"></div>
               </div>
            </div>
            <div class="bird__body"></div>
            <div class="bird__wing"></div>
            <div class="bird__legs">
               <div class="bird__leg bird__leg--left"></div>
               <div class="bird__leg bird__leg--right"></div>
            </div>
         </div>
      </div>
   </div>


   <header class="site-header chirp-header-section" id="sticky-menu">
      <div class="container">
         <nav class="navbar site-navbar">
            <!-- Brand Logo-->
            <div class="brand-logo">
               <a href='.'>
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

                     <li class="nav-link-item <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>">
                        <a class="nav-link-item <?php echo basename($_SERVER['PHP_SELF']) == 'index.php' ? 'active' : ''; ?>" href=".">Home </a>
                     </li>
                     <li class="nav-link-item">
                        <a class="nav-link-item <?php echo basename($_SERVER['PHP_SELF']) == 'about.php' ? 'active' : ''; ?>" href="about">About us</a>
                     </li>
                     <?php $menus = array('solution.php','zones','centretypes','centres','activities','tags','projecttypes','programtypes','colleges','exams','subjects'); ?>

                     <li class="nav-item nav-item-has-children">
                        <a href="#" class="nav-link-item drop-trigger  <?php echo in_array(basename($_SERVER['PHP_SELF']),$menus)  ? 'active' : ''; ?>">Solutions <i class="fas fa-angle-down"></i></a>
                        <div class="sub-menu" id="submenu-2">
                           <div class="row">
                              <div class="col-md-6 row card-2">
                                 <div class="common-line" style="display:contents">
                                    <h1 class="i-1">Solutions</h1>
                                    <span class="line-1"></span>
                                 </div>

                                 <div class="col-md-6 menu-1">
                                    <ul class="sol-sub">
                                       <li class="sub-menu--item"><a  href='solution' class=" <?php echo basename($_SERVER['PHP_SELF']) == 'solution.php' ? 'active' : ''; ?>"><span class="menu-item-text ifv-one" >Instant Financial Verification (IFV)</span></a></li>
                                       <li class="sub-menu--item "><a href='#'><span class="menu-item-text sub-one">ChirpSelect™</span></a></li>
                                       <li class="sub-menu--item "><a href='#'><span class="menu-item-text sub-one">ChirpLocus™</span></a></li>
                                       <li class="sub-menu--item "><a href='#'><span class="menu-item-text sub-one">ChirpLink™</span></a></li>
                                       <li class="sub-menu--item "><a href='#'><span class="menu-item-text sub-one">ChirpBalanceCheck™</span></a></li>
                                    </ul>
                                 </div>
                                 <div class="col-md-6 menu-1">
                                    <ul class="">
                                       <li class="sub-menu--item "><a href='#'><span class="menu-item-text sub-one">ChirpXtraHistory™</span></a></li>
                                       <li class="sub-menu--item "><a href='#'><span class="menu-item-text sub-one">ChirpDebitCardX™</span></a></li>
                                       <li class="sub-menu--item "><a href='#'><span class="menu-item-text sub-one">ChirpAccountVerify™</span></a></li>
                                       <li class="sub-menu--item "><a href='#'><span class="menu-item-text sub-one">ChirpAcctOwner™</span></a></li>
                                       <!--  <li class="sub-menu--item "><a href='#'><span class="menu-item-text">Pay Day Loans</span></a></li> -->
                                    </ul>
                                 </div>
                              </div>
                              <div class="col-md-5 row card-1">
                                 <div class="common-line" style="display:contents">
                                    <h1 class="i-1">Reach Us</h1>
                                    <span class="line-10 use-line"></span>
                                 </div>
                                 <div class="col-md-6 menu-1 menu-11">
                                    <ul class="right-reach">
                                       <li class="sub-menu--item"><a href='#'><span class="menu-item-text">Support</span></a></li>
                                       <li class="sub-menu--item"><a href='#'><span class="menu-item-text">Contact sale</span></a></li>
                                       <li class="sub-menu--item"><a href='#'><span class="menu-item-text">Contact support</span></a></li>
                                       <li class="sub-menu--item"><a class="<?php echo basename($_SERVER['PHP_SELF']) == 'requestdemo.php' ? 'active' : ''; ?>" href='requestdemo'><span class="menu-item-text">Request Demo</span></a></li>
                                       <li>&nbsp;</li>
                                    </ul>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </li>

                     <?php $menus = array('help.php','zones','centretypes','centres','activities','tags','projecttypes','programtypes','colleges','exams','subjects'); ?>

                     <li class="nav-item nav-item-has-children">
                        <a href="#" class="nav-link-item drop-trigger  <?php echo in_array(basename($_SERVER['PHP_SELF']),$menus)  ? 'active' : ''; ?>">Resources<i class="fas fa-angle-down"></i></a>
                        <div class="sub-menu" id="submenu-3">
                           <div class="row">
                              <div class="col-md-6  row card-2">
                                 <div class="common-line" style="display:contents">
                                    <h1 class="i-1">Resources</h1>
                                    <span class="line-1"></span>
                                 </div>
                                 <div class="col-md-6 menu-1">
                                    <ul class="card-div">
                                       <li class="sub-menu--item ">
                                          <a href='#'><span class="menu-item-text">Developer Portal</span></a>
                                          <p class="p-1">If available, the Chirp Developer Portal will have technical documentation, guides, and sample code to help you get started with their APIs.</p>
                                       </li>
                                       <li class="sub-menu--item ">
                                          <a href='#'><span class="menu-item-text">Community Forums</span></a>
                                          <p class="p-1">Join the Chirp Open Banking community forums or discussion groups to connect with other users, share experiences, and get answers to your questions.</p>
                                       </li>
                                       <li>&nbsp;</li>
                                    </ul>
                                 </div>
                                 <div class="col-md-6 menu-1">
                                    <ul class="card-div">
                                       <li class="sub-menu--item ">
                                          <a href='#'><span class="menu-item-text">APIs for Development </span></a>
                                          <p class="p-1">The Chirp Sandbox environment allows you to use the “Sandbox API token” for development and testing.</p>
                                       </li>
                                       <li class="sub-menu--item ">
                                          <a href='#'><span class="menu-item-text">Chirp Test Bank</span></a>
                                          <p class="p-1">This allows for quick testing of different scenarios without creating real financial institution requests.</p>
                                       </li>
                                       <li>&nbsp;</li>
                                    </ul>
                                 </div>
                              </div>
                              <div class="col-md-3  row card-1">
                                 <div class="common-line" style="display:contents">
                                    <h1 class="i-1">Support</h1>
                                    <span class="line-8"></span>
                                 </div>
                                 <div class="col-md-6 menu-1">
                                    <ul class="ul-1">
                                       <li class="sub-menu--item "><a href='contact'> <span class="menu-item-text"><img src="images/i1.png" alt="">Contact</span></a></li>
                                       <li class="sub-menu--item "><a href='help' class="<?php echo basename($_SERVER['PHP_SELF']) == 'help.php' ? 'active' : ''; ?>"><span class="menu-item-text"><img src="images/i2.png" alt=""> Help Center</span></a></li>
                                       <li class="sub-menu--item "><a href='verification'><span class="menu-item-text"><img src="images/i3.png" alt="">Documents</span></a></li>
                                       <li class="sub-menu--item "><a href='verification'><span class="menu-item-text"><img src="images/i4.png" alt="">Guides</span></a></li>
                                       <!--     <li class="sub-menu--item "><a href='document/document'><span class="menu-item-text"><img src="images/i5.png" alt=""> Documents</span></a></li> -->
                                       <li class="sub-menu--item "><a href="./status/status"  class="<?php echo basename($_SERVER['PHP_SELF']) == 'status.php' ? 'active' : ''; ?>"><span class="menu-item-text"><img src="images/i8.png" alt=""> Status</span></a></li>
                                    </ul>
                                 </div>
                              </div>
                              <div class="col-md-3  row card-3">
                                 <h1 class="i-2">Content</h1>
                                 <span class="line-9"></span>
                                 <div class="col-md-6 cont-1">
                                    <ul class="ul-2">
                                       <li class="sub-menu--item "><a href='#'><span class="menu-item-text"> Case Studies</span></a></li>
                                       <li class="sub-menu--item "><a href='blog' class="<?php echo basename($_SERVER['PHP_SELF']) == 'blog.php' ? 'active' : ''; ?>"><span class="menu-item-text"> Blogs</span></a></li>
                                       <li class="sub-menu--item "><a href='about' ><span class="menu-item-text">Videos</span></a></li>
                                       <li class="sub-menu--item "><a href='faq'  class="<?php echo basename($_SERVER['PHP_SELF']) == 'faq.php' ? 'active' : ''; ?>"><span class="menu-item-text">FAQ</span></a></li>
                                    </ul>
                                 </div>
                              </div>
                           </div>
                        </div>
                     </li>
                     <li class="nav-link-item">
                        <a class="nav-link-item <?php echo basename($_SERVER['PHP_SELF']) == 'contact.php' ? 'active' : ''; ?>" href="contact">Contact Us</a>
                     </li>
                  </ul>
               </nav>
            </div>
            <div class="header-btn header-btn-l1 ms-auto d-none d-xs-inline-flex sub-btn">
               <a class='chirp-default-btn chirp-header-btn pill' href='contact'>
                  <span>Get Started</span>
               </a>
            </div>
            <!-- mobile menu trigger -->
            <div class="mobile-menu-trigger light">
               <span></span>
            </div>
         </nav>
      </div>
   </header>

   <style>
      a.active{
         color: #f7953e !important;
      }
      a.active span{
         color: #f7953e !important;
      }
   </style>