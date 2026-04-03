<?php include("header.php"); ?>

<div class="chirp-hero-section2 chirp-guide">
  <div class="container">
    <div class="row">
      <div class="col-lg-12">
        <h2 class="guide-head">Welcome to the Chirp Guides</h2>
      </div>
      <div class="col-lg-12  guide-subhead">
        <p>Discover all the resources you need to learn about Chirp, quickly integrate with it, and get started using it efficiently.</p>
      </div>
    </div>
    <div class="books-container">

      <div class="books-one">
        <div class="book">
          <div class="book-front">
            <div>
              <img src="images/notifi-2.png" alt="Chirp Notifications Guide" class="book-cover" />
            </div>
            <div></div>
          </div>
          <div class="book-pages">
            <div></div>
            <div>
              <p class="title">Chirp Notifications Guide</p>
              <!--    <h4 class="author"></h4> -->
              <p class="summary">
                Chirp Notifications are a collection of financial activities Powered by Chirp's Instant Financial product
              </p>
              <h6 class="year"><a href="./document/document">Go To Notification Guides <i class="fas fa-angle-right"></i></a></h6>
            </div>

            <div></div>
            <div></div>
            <div></div>
          </div>
          <div class="book-back"></div>
        </div>
        <div class="books-link">
          <a href="./document/document">
            <p>Chirp Notification Guides</p>
          </a>
        </div>
      </div>
      <div class="books-one">
        <div class="book">
          <div class="book-front">
            <div>
              <img src="images/portal-1.png" alt="Chirp Portal Guide" class="book-cover" />
            </div>
            <div></div>
          </div>
          <div class="book-pages">
            <div></div>
            <div>
              <p class="title">Chirp Portal Guide</p>
              <!--  <h4 class="author"></h4> -->
              <p class="summary">
                Chirp solutions provide you with features and data you need to build Instant Financial, Auto and Employment Verification processes and associated workflows.
              </p>
              <h6 class="year"><a href="./document/document">Go To Portal Guides <i class="fas fa-angle-right"></i></a></h6>
            </div>
            <div></div>
            <div></div>
            <div></div>
          </div>
          <div class="book-back"></div>

        </div>
        <div class="books-link">
          <a href="./document/document">
            <p>Chirp Portal Guides</p>
          </a>
        </div>
      </div>
      <div class="books-one">
        <div class="book">
          <div class="book-front">
            <div>
              <img src="images/IFV.png" alt="Chirp IFV Guides" class="book-cover" />
            </div>
            <div></div>
          </div>
          <div class="book-pages">
            <div></div>
            <div class="note-book">
              <p class="title">Chirp IFV Guides</p>
              <!--  <h4 class="author"></h4> -->
              <p class="summary">
                Chirp solutions provide you with features and data you need to build an Instant Financial Verification process and associated workflows for your unique underwriting process. Chirp makes it easy for you to connect to your customers' financial accounts.
              </p>
              <h6 class="year "><a href="./document/document">Go To IFV Portal Guides <i class="fas fa-angle-right"></i></a></h6>
              <h6 class="year "><a href="./document/document">Go To IFV Developer Guides <i class="fas fa-angle-right"></i></a></h6>
            </div>
            <div></div>
            <div></div>
            <div></div>
          </div>
          <div class="book-back"></div>
        </div>
        <div class="books-link">
          <a href="./document/document">
            <p>Chirp IFV Guides</p>
          </a>
        </div>
      </div>
    </div>
  </div>
</div>
<!-- End Section -->

</div>
</div>

<?php include("footer.php"); ?>




<style>
  .chirp-guide {
    padding: 180px 0 10px;
  }

  .notifi-img {
    width: 100px;
  }

  .guide-head {
    font-size: 100px;
    letter-spacing: -3px;
    line-height: 1em;
    text-align: center;

  }

  .guide-subhead {
    text-align: center;
    margin-top: 20px;
    color: #939393;
  }

  .books-container {
    align-items: center;
    display: inline-flex;
    grid-gap: 14rem;
    grid-template-columns: repeat(2, 1fr);
    justify-items: center;
    margin: 0px 0 0px 95px;
    /* max-width: 995px; */
    min-height: 70vh;
    width: 100%;
  }

  .book {
    height: 272px;
    perspective: 1000px;
    width: 216px;
  }

  .book:hover>.book-front {
    transform: rotateY(-145deg) translateZ(0);
    z-index: 0;
  }

  .book:hover>.book-pages div:nth-child(1) {
    transform: rotateY(-30deg);
    transition-duration: 1.5s;
  }

  .book:hover>.book-pages div:nth-child(2) {
    transform: rotateY(-35deg);
    transition-duration: 1.8s;
  }

  .book:hover>.book-pages div:nth-child(3) {
    transform: rotateY(-118deg);
    transition-duration: 1.6s;
  }

  .book:hover>.book-pages div:nth-child(4) {
    transform: rotateY(-130deg);
    transition-duration: 1.4s;
  }

  .book:hover>.book-pages div:nth-child(5) {
    transform: rotateY(-140deg);
    transition-duration: 1.2s;
  }

  .book-cover {
    height: 100%;
    width: 100%;
  }

  .book-front {
    height: 100%;
    left: 0;
    position: absolute;
    top: 0;
    transform-style: preserve-3d;
    width: 100%;
    transform: rotateY(-34deg) translateZ(-6px);
    transform-origin: 0 100%;
    transition: all 800ms ease;
    z-index: 10;
  }

  .book-front div {
    height: 100%;
    left: 0;
    position: absolute;
    top: 0;
    transform-style: preserve-3d;
    width: 100%;
  }

  .book-front div:first-child,
  .book-front div:last-child::before {
    background-color: #999;
    content: '';
    left: 0;
    position: absolute;
    top: 0;
  }

  .book-front div:first-child {
    backface-visibility: hidden;
    background-color: #FFF;
    transform: translateZ(2px);
    user-select: none;
  }

  .book-front div:first-child::after {
    background-color: #999;
    content: '';
    height: 100%;
    left: -4px;
    position: absolute;
    top: 0;
    width: 4px;
  }

  .book-front div:first-child::before {
    height: 100%;
    transform: rotateY(90deg) translateZ(214px);
    width: 6px;
  }

  .book-front div:last-child {
    background-color: #FFFBEC;
    transform: rotateY(180deg) translateZ(2px);
  }

  .book-front div:last-child::before {
    box-shadow: 0 -30px 30px 14px rgba(0, 0, 0, 0.3);
    height: 80%;
    transform: rotateX(90deg) rotateZ(90deg) translateZ(-170px) translateX(-20px) translateY(-70px);
  }

  .book-pages {
    height: 100%;
    left: 0;
    position: absolute;
    top: 0;
    transform-style: preserve-3d;
    width: 100%;
    left: 3%;
    max-height: 98%;
    top: 1%;
    z-index: 5;
  }

  .book-pages div {
    background: linear-gradient(to right, #E1DDD8, #FFFBF6);
    border-radius: 0 8px 8px 0;
    box-shadow: inset 0 -1px 2px rgba(50, 50, 50, 0.1), inset -1px 0 1px rgba(150, 150, 150, 0.2);
    height: 100%;
    left: 0;
    position: absolute;
    top: 0;
    transform-style: preserve-3d;
    width: 100%;
    transform-origin: left center;
    transition-property: transform;
    transition-timing-function: ease;
  }

  .book-pages div:nth-child(1) {
    transform: rotateY(-28deg);
  }

  .book-pages div:nth-child(2) {
    transform: rotateY(-30deg);
  }

  .book-pages div:nth-child(3) {
    transform: rotateY(-32deg);
  }

  .book-pages div:nth-child(4) {
    transform: rotateY(-34deg);
  }

  .book-pages div:nth-child(5) {
    transform: rotateY(-36deg);
  }

  .book-pages div:nth-child(1),
  .book-pages div:nth-child(2),
  .book-pages div:nth-child(5) {
    transition-duration: 600ms;
  }

  .book-pages div:nth-child(3) {
    transition-duration: 400ms;
  }

  .book-pages div:nth-child(4) {
    transition-duration: 500ms;
  }

  .book-pages div:nth-child(2) {
    display: flex;
    flex-direction: column;
    overflow-y: auto;
    padding: 16px;
  }

  .book-back {
    background-color: #FFFBEC;
    height: 100%;
    left: 0;
    position: absolute;
    top: 0;
    transform-style: preserve-3d;
    width: 100%;
    transform: rotateY(-15deg) translateZ(-8px);
    transform-origin: 0 100%;
  }

  .book-back::after,
  .book-back::before {
    background-color: #999;
    content: '';
    left: 0;
    position: absolute;
    top: 0;
  }

  .book-back::before {
    height: 100%;
    transform: rotateY(90deg) translateZ(210px) translateX(2px);
    width: 15px;
  }

  .book-back::after {
    box-shadow: 10px 1px 80px 20px #666;
    top: 100%;
    transform: rotateX(90deg) rotateZ(18deg) translateZ(8px) translateX(34px) translateY(82px);
    width: 90%;
  }

  .title {
    font-size: 22px;
    font-weight: 700;
    margin-bottom: 6px;
  }

  .author {
    font-size: 16px;
    font-weight: 700;
    margin-bottom: 6px;
  }

  .summary {
    font-size: 16px;
    font-weight: 400;
    overflow-y: auto;
  }

  .year {
    font-size: 12px;
    font-weight: 300;
    margin-bottom: 6px;
  }

  .books-link {
    position: relative;
    top: 60px;
    border: 1px solid grey;
    padding: 10px;
    border-radius: 10px;
    border-bottom: 2px solid orangered;

  }

  .books-link p {
    font-size: 15px;
    text-align: center;
    font-weight: 600;
    color: grey;
  }





  @media (max-width: 1024px) {


    .books-container {
      align-items: center;
      display: grid;
      grid-gap: 6rem;
      grid-template-columns: repeat(2, 1fr);
      justify-items: center;
      margin: 81px 0 0px 95px;
      /* max-width: 995px; */
      min-height: 100vh;
      width: 100%;

    }


  }





  @media (min-width: 320px) and (max-width: 768px) {

    .books-container {
      align-items: center;
      display: flow;
      grid-gap: 14rem;
      grid-template-columns: repeat(2, 1fr);
      position: relative;
      margin: 74px 0 0px 0px;
      /* max-width: 995px; */
      min-height: 100vh;
      width: 100%;
      left: 0%;
    }

    .book {
      position: relative;
      left: 33%;
      margin: 90px 0 0 0;
    }



  }
</style>