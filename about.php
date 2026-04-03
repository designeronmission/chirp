<?php include("header.php");?>

<section class="about-head cont-hov">
  <div class="container" style="text-align: center;">
    <h1 class="welcome-head">Welcome to Chirp</h1>
    <div class="mockup mockup-macbook loaded opened">
      <div class="part top">
        <img src="images/frame/lap-top.svg" alt="" class="top">
        <img src="images/frame/lap-cover-1.svg" alt="" class="cover">
        <video controls autoplay>
          <source src="images/ChirpWhiteboard.mp4" type="video/mp4">
          <source src="images/ChirpWhiteboard.webm" type="video/webm">
        </video>
      </div>
      <div class="part bottom">
        <img src="images/frame/lap-cover-1.svg" alt="" class="cover">
        <img src="images/frame/lap-bot-2.svg" alt="" class="bottom">
      </div>
    </div>
  </div>
</section>
<!-- End section -->

<section class="section chirp-section-padding4">
  <div class="container">
    <div class="row">
      <div class="col-lg-7 order-lg-2">
        <div class="chirp-v2-thumb thumb-ml">
          <img src="images/about-1.png" alt="">
        </div>
      </div>
      <div class="col-lg-5">
        <div class="chirp-default-content">
          <h2>Millions of financial connections</h2>
          <p>The financial ecosystem is expanding every day, and we at Chirp are proud to be at the forefront of this growth. Our innovative products and services are integral to many of the apps and platforms that consumers use to enhance their financial well-being.</p>

        </div>
      </div>
    </div>
  </div>
</section>
<!-- End section -->

<section class="chirp-section-padding2 bg-light">
  <div class="container">

    <div class="tg-heading-subheading animation-style3">
      <h2 class=" data-one">How We Handle Your Financial Data</h2>
    </div>
    <p class="flow-p">
      At Chirp, we empower you to Flawless share your data with the apps and services you choose, ensuring robust protection against fraud and abuse, while enhancing your overall digital finance experience. When you use Chirp to connect your financial accounts to an app, the process is both simple and secure. Here’s what happens on our end.</p>
    <img src="images/data-flow-2.svg" class="flow-img" />
  </div>
</section>
<!-- End section -->


<div class="section chirp-section-padding2" style="background-color:aliceblue;">
  <div class="container">
    <div class="row">
      <div class="col-lg-5 order-lg-2">
        <div class="chirp-v2-thumb thumb-ml">
          <img src="images/login-1.png" alt="">
        </div>
      </div>
      <div class="col-lg-7">
        <div class="chirp-default-content">
          <h2>Secure Connection</h2>
          <p>To link a financial account, first verify your ownership by using your username and password. We provide clear and transparent information upfront regarding the financial accounts being shared, enabling you to make informed decisions.</p>
          <p>Once your account ownership is verified, we securely retrieve your authorized account information from your financial institution.</p>
          <p>We collect the data necessary to power the services you have selected. Upon your request, we securely share this information with the app you are using and establish a secure connection that remains under your control.</p>
        </div>
        <div class="chirp-title-btn extra-mt wow fadeInUpX data-btn">
          <a class='chirp-default-btn pill' data-text='Learn More' href="verification">
            <span class="button-wraper">Learn More</span>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- End section -->

<div class="section chirp-section-padding2">
  <div id="chirp-counter"></div>
  <div class="container">
    <div class="row">
      <div class="col-lg-5">
        <div class="chirp-v2-thumb thumb-mr">
          <img src="images/data-png.svg" alt="">
          <div class="chirp-v2-thumb-shape">
            <img src="images/shapes/shape-2.png" alt="">
          </div>
        </div>
      </div>
      <div class="col-lg-7">
        <div class="chirp-default-content">
          <h2>We design our products to limit data collection</h2>
          <p>Adhering to our principle of collecting only what is necessary to deliver the services you desire. We maintain transparency regarding the data we collect and invest in tools that empower you to choose the information you wish to share.</p>
          <p>Visit the Chirp Portal to view the types of data you’ve shared through Chirp and manage ongoing access to that data.</p>
        </div>
      </div>
    </div>
  </div>
</div>

<section class="chirp-section-padding2 dark-bg">
  <div class="container">
    <div class="row">
      <div class="col-lg-6">
        <div class="integration-social-icon wow fadeInUpX">
          <img src="images/finance.png" alt="" class="call-to-img">
        </div>
      </div>
      <div class="col-lg-6">
        <div class="chirp-default-content tac light-color">
          <div class="tg-heading-subheading animation-style3">
            <h2 class="sol-h2">Trusted by Millions</h2>
          </div>
          <p class="sol-p">Chirp is trusted by millions of customers across the United States, providing a reliable and secure platform for managing financial connections. We take pride in offering seamless integration and comprehensive support for a wide array of financial services, ensuring that our users can confidently navigate their financial lives.</p>

          <ul class="sol-p ul-sol">
            <li><i class="fa fa-user sol-li"></i> Extensive Coverage</li>
            <li><i class="fa fa-globe sol-li"></i> Secure and Reliable</li>
            <li> <i class="fa fa-coins sol-li"></i>Versatile Integration </li>
            <li> <i class="fa fa-money-bill sol-li"></i>Empowering Financial Health</li>
          </ul>
        </div>
      </div>
    </div>
  </div>
</section>
<!-- end integration section -->

<?php include("footer.php");?>


<style>
  .mockup {
    display: inline-block;
    position: relative;
    z-index: 3;
    text-align: center;
    font-size: 0;
    perspective: 2400px;
    perspective-origin: 50% 100%;
    opacity: 0;
    transition: 500ms opacity;
  }

  .mockup.loaded {
    opacity: 1;
  }

  .mockup .part .top,
  .mockup .part .bottom {
    position: absolute;
    top: 0;
    left: 0;
  }

  .mockup .part.top {
    transform: translate3d(0, 0, 0) rotateX(-90deg);
  }

  .mockup:hover .part.top {
    transform: translate3d(0, 0, 0) rotateX(0deg);
  }


  .cont-hov:hover .part.top {
    transform: translate3d(0, 0, 0) rotateX(0deg);
  }

  .cont-hov {
    background-color: white;
  }

  .mockup .part {
    display: inline-block;
    position: relative;
    -webkit-transform-style: preserve-3d;
    transform-style: preserve-3d;
    transform-origin: 50% 100%;
    transition: 900ms;
  }

  .mockup.opened .part .top {
    transform: translate3d(0, 0, -11px) rotateX(90deg) scale(1, 1);
  }

  .mockup .part .top {
    transform-origin: 50% 0;
    transform: translate3d(0, 0, -11px) rotateX(90deg);
    transition: 900ms;
  }

  .mockup img {
    display: block;
    max-width: 100%;
    backface-visibility: hidden;
  }

  .mockup .part .cover {
    position: relative;
  }

  .mockup video {
    display: block;
    position: absolute;
    top: 8%;
    left: 4%;
    width: 92%;
    border-radius: 6px;
    backface-visibility: hidden;
    transform: translate3d(0, 0, 1px);
  }

  .mockup .part.bottom {
    position: absolute;
    top: 0;
    left: 0;
    transform: translate3d(0, 0, 0) rotateX(-90deg);
  }

  .mockup .part .bottom {
    transform-origin: 50% 0;
    transform: translate3d(0, 0, 0) rotateX(90deg);
  }
</style>
