<?php include("header.php");?>

<section class="section chirp-section mt-70">
  <div class="container">
    <div class="help-container">
      <div class="col-md-6 help-center">
        <p>How can we help?</p>
        <p></p>
        <div class="wp-block-search__inside-wrapper">
          <input type="search" placeholder="Search..." class="wp-block-search__input"><i class="fa fa-search search-help" aria-hidden="true"></i>
        </div>
      </div>
      <div class="col-md-6 help-center-right">
        <p> </p>
        <a href="raise"> <button class="raise-ticket">Raise Ticket</button> </a>
      </div>
    </div>
  </div>
</section>

<div class="section chirp-section-padding2">
  <div class="container">
    <div class="chirp-section-title center">
      <h2>Find all the answers to your confusion</h2>
    </div>
    <div class="chirp-accordion-wrap chirp-accordion-wrap2" id="chirp-accordion">
      <div class="chirp-accordion-item open">
        <div class="chirp-accordion-header">
          <p>Q: Accessing Chirp Portal</p>
          <div class="chirp-active-icon">
            <img src="images/plus.png" alt="">
          </div>
          <div class="chirp-inactive-icon">
            <img src="images/minus.png" alt="">
          </div>
        </div>
        <div class="chirp-accordion-body">
          <p> As user, you will be able to access the “Chirp Portal” by navigating to the below URL: <a href="https://chirp.digital/admin/"><b>https://chirp.digital/admin/</b></a></p>
        </div>
      </div>
      <div class="chirp-accordion-item">
        <div class="chirp-accordion-header">
          <p>Q: What is REQUEST_STATUS?</p>
          <div class="chirp-active-icon">
            <img src="images/plus.png" alt="">
          </div>
          <div class="chirp-inactive-icon">
            <img src="images/minus.png" alt="">
          </div>
        </div>
        <div class="chirp-accordion-body">
          <p>REQUEST_STATUS sends notifications regarding the status of a request whenever there is an update. These notifications can be customized at the entity, user, and profile levels.</p>
        </div>
      </div>
      <div class="chirp-accordion-item">
        <div class="chirp-accordion-header">
          <p>Q: How does REFRESH_STATUS work?</p>
          <div class="chirp-active-icon">
            <img src="images/plus.png" alt="">
          </div>
          <div class="chirp-inactive-icon">
            <img src="images/minus.png" alt="">
          </div>
        </div>
        <div class="chirp-accordion-body">
          <p>REFRESH_STATUS sends notifications regarding the refresh status of a request during bank refresh. This can be configured similarly to REQUEST_STATUS notifications.</p>
        </div>
      </div>
      <div class="chirp-accordion-item">
        <div class="chirp-accordion-header">
          <p>Q: How do UNSUPPORTED_BANK notifications function?</p>
          <div class="chirp-active-icon">
            <img src="images/plus.png" alt="">
          </div>
          <div class="chirp-inactive-icon">
            <img src="images/minus.png" alt="">
          </div>
        </div>
        <div class="chirp-accordion-body">
          <p>UNSUPPORTED_BANK sends notifications when a customer selects a bank that is not supported or has been blocked under Data Maintenance.</p>
        </div>
      </div>
      <div class="chirp-accordion-item">
        <div class="chirp-accordion-header">
          <p>Q: What is the purpose of EXPORT_DATA notifications?</p>
          <div class="chirp-active-icon plus">
            <img src="images/plus.png" alt="">
          </div>
          <div class="chirp-inactive-icon">
            <img src="images/minus.png" alt="">
          </div>
        </div>
        <div class="chirp-accordion-body">
          <p>EXPORT_DATA notifications are used to alert you when request data is exported as a CSV file. This helps in tracking and storing historical data for the past 60 days.</p>
        </div>
      </div>

      <div class="chirp-accordion-item">
        <div class="chirp-accordion-header">
          <p>Q. What triggers XTRAHISTORY_STATUS notifications?</p>
          <div class="chirp-active-icon plus">
            <img src="images/plus.png" alt="">
          </div>
          <div class="chirp-inactive-icon">
            <img src="images/minus.png" alt="">
          </div>
        </div>
        <div class="chirp-accordion-body">
          <p>XTRAHISTORY_STATUS notifications are triggered when a customer selects a financial institution that does not support Xtra History or when the Chirp Xtra History™ feature is not enabled on the Chirp Entity.</p>
        </div>
      </div>
      <div class="chirp-accordion-item">
        <div class="chirp-accordion-header">
          <p>Q. How can I set up REFRESH_STATUS notifications?</p>
          <div class="chirp-active-icon plus">
            <img src="images/plus.png" alt="">
          </div>
          <div class="chirp-inactive-icon">
            <img src="images/minus.png" alt="">
          </div>
        </div>
        <div class="chirp-accordion-body">
          <p>Follow the same steps as for REQUEST_STATUS, but select "REFRESH_STATUS" as the notification type.</p>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- End Section -->

<?php include("footer.php");?>