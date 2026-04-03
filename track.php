<?php include("header.php");?>
<div class="section chirp-extra-section">
  <div class="container">
    <div class="chirp-section-title center">
      <h2>Track Your Ticket</h2>
    </div>
    <div class="chirp-account-wrap">
      <form action="#">
        <div class="chirp-account-field">
          <label>Enter Track ID</label>
          <input type="number" placeholder="1234555">
        </div>
        <a href="list" class="track-btn">Show Ticket Status</a>
        <div class="chirp-account-bottom mt-20">
          <p>If you have not yet raised a ticket, click here <a href="raise"><b>Raise Ticket</b></a></p>
        </div>
      </form>
    </div>
  </div>
</div>
<?php include("footer.php");?>