<?php include("header.php"); ?>

<div class="section chirp-extra-section">
  <div class="container">
    <div class="chirp-section-title center">
      <h2>Raise Your Issue</h2>
    </div>
    <div class="chirp-account-wrap">
      <form action="raisemessage" method="post">
        <div class="chirp-account-field">
          <label>Enter your full name</label>
          <input type="text" required placeholder="Adam Smith">
        </div>
        <div class="chirp-account-field">
          <label>Enter email address</label>
          <input type="email" required placeholder="example@gmail.com">
        </div>
        <div class="chirp-account-field">
          <label>Describe Your Issues</label>
          <textarea id="issue" name="issue" rows="5" cols="50" required placeholder="Describe"></textarea>
        </div>
        <form action="raisemessage" method="POST">
          <div action="https://api.form-data.com/f/bqtxth46icif4r4ot1p5qn" method="get">
            <div class="g-recaptcha" data-sitekey="6Lel4Z4UAAAAAOa8LO1Q9mqKRUiMYl_00o5mXJrR"></div>
          </div>
          <br/>
          <a href="raisemessage"><button id="chirp-account-btn" class="submit-btn" type=""><span>Submit Ticket</span></button></a>
          <a href="help">
            <p class="back-help">Back to Help Center</p>
          </a>
        </form>
      </form>
    </div>
  </div>
</div>



<?php include("footer.php"); ?>