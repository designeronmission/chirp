<?php include ("header.php");?>

<script src="https://www.google.com/recaptcha/api.js" async defer></script>

<div class="chirp-breadcrumb">
  <div class="container">
    <h1 class="post__title">Contact Us</h1>
    <nav class="breadcrumbs">
      <ul>
        <li><a href='.'>Home</a></li>
        <li aria-current="page"> Contact Us</li>
      </ul>
    </nav>

  </div>
</div>
<!-- End breadcrumb -->

<div class="section chirp-section-padding2 white-bg">
  <div class="container">
    <div class="row">
      <div class="col-lg-6">
        <div class="chirp-default-content m-right">
          <h2>We are here for you 24/7</h2>
          <p>If you'd like to get in touch with us please fill out the form.</p>
          <div class="chirp-extara-mt">
            <div class="col-md-12 links-contact">
              <div class="chirp-iconbox-wrap-left d-block col-md-6 help-box-1">
                <span><img src="images/i2.png" alt=""><a href="help" class="help-contact">Help Center</a> </span>
              </div>
              <div class="chirp-iconbox-wrap-left d-block col-md-6 help-box-1">
                <div class="chirp-iconbox-data data-small">
                  <span><img src="images/icon/ticket.png" alt="">
                    <a href="raise" class="help-contact">Raise Ticket</a> </span>
                </div>
              </div>
            </div>

            <div class="chirp-iconbox-wrap-left d-block">
              <div class="chirp-iconbox-data data-small">
                <span>Social Media:</span>
                <div class="chirp-social-icon social-box">
                  <ul>
                    <li>
                      <a href="https://www.linkedin.com/company/chirp-digital/" target="_blank">
                        <i class="fab fa-linkedin"></i>
                      </a>
                    </li>
                  </ul>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
      <div class="col-lg-6">
        <div class="chirp-form-wrap">
          <h3>Fill the general enquiry form below</h3>
          <form action="thankyou" class="contact-form" method="post">
            <div class="row">
              <div class="col-lg-6">
                <div class="chirp-main-form">
                  <input type="text" required placeholder="First Name*">
                </div>
              </div>
              <div class="col-lg-6">
                <div class="chirp-main-form">
                  <input type="text" required placeholder="Last Name*">
                </div>
              </div>
              <div class="col-lg-6">
                <div class="chirp-main-form">
                  <input type="email" required placeholder="Email Address*">
                </div>
              </div>

              <div class="col-lg-6">
                <div class="chirp-main-form">
                  <input type="text" optional placeholder="Phone Number">
                </div>
              </div>

            </div>
            <div class="col-lg-12">
              <div class="chirp-main-form">
                <select id="options" class="selec" onchange="showFields()">
                  <option value="" required selected="true" disabled="disabled">Select</option>
                  <option value="Sales">Report an issue</option>
                  <option value="Support">Request an feature</option>
                </select>
              </div>
            </div>
            <div class="chirp-main-form">
              <textarea name="textarea" placeholder="Message"></textarea>
            </div>
            <div class="col-lg-6">
              <div action="https://api.form-data.com/f/bqtxth46icif4r4ot1p5qn" method="get">
                <div class="g-recaptcha" data-sitekey="6Lel4Z4UAAAAAOa8LO1Q9mqKRUiMYl_00o5mXJrR"></div>
              </div>
            </div>
            <div class="col-lg-12">
              <button id="chirp-submit-btn" style="float:right;" type="submit"><span>Submit</span></button>
            </div>
          </form>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- end section -->


<?php include ("footer.php");?>



<style>
  .selec {
    margin: 0;
    height: 60px;
    width: 100%;
    color: var(--body-color);
    font-size: 16px;
    border-radius: 10px;
    background-color: var(--white-bg);
    padding: 15px 24px !important;
    transition: all .4s;
    letter-spacing: .5px;
    border: 1px solid var(--light-color) !important;
  }
</style>

