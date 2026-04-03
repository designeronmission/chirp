<?php include("header.php"); ?>
<div class="section chirp-extra-section">
  <div class="container">
    <div class="chirp-section-title center">
      <h2>Book a Free Demo</h2>
    </div>
    <div class="chirp-account-wrap">
      <form action="thankyoudemo" method="post">
        <div class="chirp-account-field">
          <label>Enter your full name</label>
          <input type="text" required placeholder="Adam Smith">
        </div>
        <div class="chirp-account-field">
          <label>Enter email address</label>
          <input type="email" required placeholder="example@gmail.com">
        </div>
        <div class="chirp-account-field">
          <label>Message</label>
          <textarea id="issue" name="issue" rows="5" cols="50" required placeholder="Describe"></textarea>
        </div>
        <form action="thankyoudemo" method="POST">
          <div action="https://api.form-data.com/f/bqtxth46icif4r4ot1p5qn" method="get">
            <div class="g-recaptcha" data-sitekey="6Lel4Z4UAAAAAOa8LO1Q9mqKRUiMYl_00o5mXJrR"></div>
          </div>
          <br />
          <a href="thankyoudemo"><button id="chirp-account-btn" class="submit-btn" type=""><span>Schedule a
                Demo</span></button></a>
          <a href=".">
            <p class="back-help">Back to Home Page</p>
          </a>
        </form>
      </form>
    </div>
  </div>
</div>

<?php include("footer.php"); ?>