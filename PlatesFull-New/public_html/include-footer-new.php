<?php
/**
 * PlatesFull — Shared Footer (New Frontend)
 * Pure HTML/CSS/JS version matching the React Footer component.
 */
?>
</main><!-- /.main-content -->
<footer class="site-footer">
    <div class="container">
        <div class="site-footer-grid">
            <div class="site-footer-brand">
                <a href="/" class="logo-text-footer">Platesfull</a>
                <p class="site-footer-tagline">Connecting chefs &amp; home cooks to consumers.</p>
                <div class="site-footer-contact">
                    <a href="mailto:info@platesfull.com">info@platesfull.com</a>
                    <a href="sms:+15122560732">+1 (512) 256-0732</a>
                </div>
            </div>
            <div class="site-footer-links">
                <p class="site-footer-heading">Explore</p>
                <a href="/">Home</a>
                <a href="/our-chefs">Our Chefs</a>
                <a href="/our-menus">Our Menus</a>
                <a href="/customer-enquiry">Book Now</a>
            </div>
            <div class="site-footer-links">
                <p class="site-footer-heading">Support</p>
                <a href="/faq">FAQ</a>
                <a href="/chef-signup">Become a Chef</a>
                <a href="/privacy">Privacy Policy</a>
                <a href="/terms">Terms of Use</a>
                <a href="/our-story">Our Story</a>
                <a href="https://giftup.app/place-order/985af9ca-623e-45dd-3a05-08dd210f130d?platform=hosted" target="_blank" rel="noopener noreferrer">Gift Card</a>
            </div>
            <div class="site-footer-cities">
                <p class="site-footer-heading">We're In</p>
                <p class="site-footer-cities-list">Austin, Cedar Park, Dripping Springs, Elgin, Georgetown, Leander, Liberty Hill, Pflugerville, Round Rock, Dallas, Houston, San Antonio, San Diego, New York</p>
                <div class="site-footer-social" aria-label="Social links">
                    <a href="https://www.facebook.com/profile.php?id=61561139441687" target="_blank" rel="noopener noreferrer" aria-label="Facebook">FB</a>
                    <a href="https://www.instagram.com/the.platesfull/" target="_blank" rel="noopener noreferrer" aria-label="Instagram">IG</a>
                    <a href="https://www.linkedin.com/company/platesfull/" target="_blank" rel="noopener noreferrer" aria-label="LinkedIn">LI</a>
                </div>
            </div>
        </div>
        <p class="site-footer-copy">
            &copy; <?php echo date('Y'); ?> Platesfull.com. All rights reserved.
        </p>
    </div>
</footer>
</div><!-- /.app-layout -->
<script src="/js/platesfull-app.js"></script>
<script>
(function() {
  var track = document.querySelector('.chef-carousel-track');
  if (!track) return;

  var slides = Array.from(track.querySelectorAll('.chef-carousel-slide'));
  var prevBtn = document.querySelector('.chef-carousel-prev');
  var nextBtn = document.querySelector('.chef-carousel-next');
  var dotsWrap = document.querySelector('.chef-carousel-dots');
  var current = 0;

  function getVisible() {
    if (window.innerWidth <= 600) return 1;
    if (window.innerWidth <= 999) return 2;
    return 4;
  }

  function getMaxIndex() {
    return Math.max(0, slides.length - getVisible());
  }

  function buildDots() {
    dotsWrap.innerHTML = '';
    var total = getMaxIndex() + 1;
    for (var i = 0; i < total; i++) {
      var dot = document.createElement('button');
      dot.className = 'chef-carousel-dot' + (i === current ? ' active' : '');
      dot.setAttribute('aria-label', 'Go to slide ' + (i + 1));
      (function(idx) {
        dot.addEventListener('click', function() { goTo(idx); });
      })(i);
      dotsWrap.appendChild(dot);
    }
  }

  function goTo(index) {
    current = Math.max(0, Math.min(index, getMaxIndex()));
    var slide = slides[0];
    if (!slide) return;
    var gap = parseFloat(getComputedStyle(track).gap) || 24;
    var slideWidth = slide.offsetWidth + gap;
    track.style.transform = 'translateX(-' + (current * slideWidth) + 'px)';
    prevBtn.disabled = current === 0;
    nextBtn.disabled = current >= getMaxIndex();
    dotsWrap.querySelectorAll('.chef-carousel-dot').forEach(function(d, i) {
      d.classList.toggle('active', i === current);
    });
  }

  prevBtn.addEventListener('click', function() { goTo(current - 1); });
  nextBtn.addEventListener('click', function() { goTo(current + 1); });

  // Touch swipe
  var startX = 0, startY = 0, isDragging = false;
  track.addEventListener('touchstart', function(e) {
    startX = e.touches[0].clientX;
    startY = e.touches[0].clientY;
    isDragging = true;
  }, { passive: true });
  track.addEventListener('touchend', function(e) {
    if (!isDragging) return;
    isDragging = false;
    var diffX = e.changedTouches[0].clientX - startX;
    var diffY = e.changedTouches[0].clientY - startY;
    if (Math.abs(diffX) > Math.abs(diffY) && Math.abs(diffX) > 40) {
      if (diffX < 0) goTo(current + 1);
      else goTo(current - 1);
    }
  }, { passive: true });

  function init() {
    if (current > getMaxIndex()) current = getMaxIndex();
    buildDots();
    goTo(current);
  }
  init();
  window.addEventListener('resize', init);
})();
</script>
<?php if (isset($extraScripts)) echo $extraScripts; ?>
</body>
</html>
