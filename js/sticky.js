
/************** Smooth Scroll Intialisation start **************/
// Create a media condition that targets viewports at least 768px wide
const mediaQuery = window.matchMedia('(min-width: 768px)')
// Check if the media query is true
if (mediaQuery.matches) { 
  let smoother = ScrollSmoother.create({ 
    smooth: 3,
    normalizeScroll: true, 
    effects: true, 
  });
}
/************** Smooth Scroll Intialisation end **************/

ScrollTrigger.matchMedia({
  // desktop
    "(min-width: 768px)": function() {
    /************** Animation on scroll for ipad and dekstop view start **************/
    gsap.utils.toArray('.animate-child').forEach(animateChild => {
    gsap.to(animateChild, { 
      scrollTrigger: {
          trigger: animateChild, 
          start: 'top 80%', 
          once: true,
          toggleClass:'trigger', 
        }
      });
    });
    /************** Animation on scroll for ipad and dekstop view end **************/
    /************** Service page animation on scroll for Services blocks start **************/
    const headerHeight  = document.getElementById("header.php").offsetHeight - 1;
    gsap.utils.toArray(".service-details-container:not(.last)").forEach((serviceBlock) => {
      ScrollTrigger.create({
        trigger: serviceBlock,
        start: `top ${headerHeight}`,
        end: `bottom ${headerHeight}`, 
        pin: true, 
        pinSpacing: false,
        scrub: true,
        toggleClass: 'active',
        toggleActions: "play none reverse none",
        invalidateOnRefresh: true, 
      });
    });
    /************** Service page animation on scroll for Services blocks end **************/



  }, 
  // mobile
  "(max-width: 767px)": function() {
    /************** Animation on scroll for mobile view start **************/
    gsap.utils.toArray('.animate-child').forEach(animateChild => {
      gsap.to(animateChild, { 
      scrollTrigger: {
          trigger: animateChild, 
          start: 'top 100%', 
          once: true,
          toggleClass:'trigger',
        }
      });
    });
    /************** Animation on scroll for mobile view end **************/


  
  }
});




/************** Add class to body when user start to scroll**************/
window.onscroll = function() {
  fixHeader()
};
var body = document.getElementsByTagName("body")[0];
var sticky = body.offsetTop + 10;

function fixHeader() {
  if (window.pageYOffset > sticky) {
      body.classList.add("fixed");
  } else {
      body.classList.remove("fixed");
  }
}
/************** Add class to body when user start to scroll**************/

