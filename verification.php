<?php include("header.php");?>

<div class="section chirp-extra-section">
  <div class="container">
    <div class="chirp-section-title center">
      <h2>Document Request Form</h2>
    </div>
    <div class="chirp-account-wrap">
      <form action="verifythankyou" method="post">
        <div class="chirp-account-field">
          <label>Enter your full name</label>
          <input type="text" required placeholder="Adam Smith">
        </div>
        <div class="chirp-account-field">
          <label>Enter email address</label>
          <input type="email" required placeholder="example@gmail.com">
        </div>
        <form action="verifythankyou" method="POST">
          <div action="https://api.form-data.com/f/bqtxth46icif4r4ot1p5qn" method="get">
            <div class="g-recaptcha" data-sitekey="6Lel4Z4UAAAAAOa8LO1Q9mqKRUiMYl_00o5mXJrR"></div>
          </div>
          <br />
          <a href="verifythankyou"><button id="chirp-account-btn" class="submit-btn" type=""><span>Submit</span></button></a>
        </form>
      </form>
    </div>
  </div>
</div>

<?php include("footer.php");?>