<?php
include("includes/header.php");
?>

<!-- Advanced Contact Hero -->
<section class="hero-canvas" style="padding: 120px 0 80px;">
  <div class="blob" style="top: -100px; left: -100px; background: var(--primary);"></div>
  <div class="blob" style="bottom: -100px; right: -100px; background: var(--secondary);"></div>

  <div class="container text-center reveal">
    <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary px-4 py-2 mb-4 fs-6">
      ✨ 24/7 Global Support
    </span>
    <h1 class="display-3 fw-bold text-white mb-4">
      Let's Start a <span class="text-primary italic">Conversation</span>
    </h1>
    <p class="lead text-secondary opacity-75 mx-auto mb-5" style="max-width: 700px;">
      Whether you're a visionary company looking for talent or a candidate seeking your dream role, our team is ready to
      accelerate your journey.
    </p>
  </div>
</section>

<!-- Contact Info Cards -->
<section class="py-5 mt-n5">
  <div class="container">
    <div class="row g-4 justify-content-center">
      <div class="col-lg-4 col-md-6 reveal">
        <div class="location-card text-center">
          <div class="category-icon mx-auto mb-4"
            style="width: 70px; height: 70px; background: rgba(99, 102, 241, 0.1); color: var(--primary); font-size: 1.5rem;">
            <i class="fas fa-headset"></i>
          </div>
          <h4 class="text-white fw-bold mb-2">Talk to Us</h4>
          <p class="text-secondary small mb-4">Immediate assistance via our dedicated career hotline.</p>
          <h5 class="text-primary fw-bold">+1 (888) PERIZIA-01</h5>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="location-card text-center">
          <div class="category-icon mx-auto mb-4"
            style="width: 70px; height: 70px; background: rgba(168, 85, 247, 0.1); color: var(--secondary); font-size: 1.5rem;">
            <i class="fas fa-envelope-open-text"></i>
          </div>
          <h4 class="text-white fw-bold mb-2">Message Support</h4>
          <p class="text-secondary small mb-4">Send us an email and we'll get back to you within 2 hours.</p>
          <h5 class="text-primary fw-bold">support@periziahub.com</h5>
        </div>
      </div>
      <div class="col-lg-4 col-md-6 reveal">
        <div class="location-card text-center">
          <div class="category-icon mx-auto mb-4"
            style="width: 70px; height: 70px; background: rgba(244, 63, 94, 0.1); color: var(--accent); font-size: 1.5rem;">
            <i class="fas fa-map-marked-alt"></i>
          </div>
          <h4 class="text-white fw-bold mb-2">Global HQ</h4>
          <p class="text-secondary small mb-4">198 Fintech Valley, Innovation Drive, New York, NY 10016</p>
          <h5 class="text-primary fw-bold">Get Directions</h5>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Contact Form & Map -->
<section class="py-5 bg-dark" style="background: rgba(255,255,255,0.01) !important;">
  <div class="container py-lg-5">
    <div class="row g-5 align-items-center">
      <!-- Form Side -->
      <div class="col-lg-7 reveal">
        <div class="stat-card p-5" style="border: 2px solid var(--glass-border);">
          <div class="mb-5">
            <span class="quick-contact-tag">Direct Inquiry</span>
            <h2 class="text-white fw-bold mt-2">Send us a <span class="text-primary italic">Message</span></h2>
          </div>

          <form id="premiumContactForm">
            <div class="row g-4">
              <div class="col-md-6">
                <label class="text-secondary small fw-bold mb-2">LEGAL NAME</label>
                <input type="text" class="form-control contact-input" placeholder="e.g. Alexander Pierce">
              </div>
              <div class="col-md-6">
                <label class="text-secondary small fw-bold mb-2">EMAIL ADDRESS</label>
                <input type="email" class="form-control contact-input" placeholder="alex@company.com">
              </div>
              <div class="col-12">
                <label class="text-secondary small fw-bold mb-2">INQUIRY TYPE</label>
                <select class="form-select contact-input">
                  <option selected disabled class="bg-dark">Select Purpose</option>
                  <option class="bg-dark">Job Seeker Support</option>
                  <option class="bg-dark">Corporate Partnership</option>
                  <option class="bg-dark">Media Inquiry</option>
                  <option class="bg-dark">Other Assistance</option>
                </select>
              </div>
              <div class="col-12">
                <label class="text-secondary small fw-bold mb-2">YOUR MESSAGE</label>
                <textarea class="form-control contact-input" rows="6"
                  placeholder="How can we help you achieve your goals?"></textarea>
              </div>
              <div class="col-12">
                <button type="submit" class="btn btn-primary w-100 py-3 rounded-pill fw-bold fs-5 shadow-lg">
                  Send Mission Message <i class="fas fa-bolt ms-2"></i>
                </button>
              </div>
            </div>
          </form>
        </div>
      </div>

      <!-- Info & Social Side -->
      <div class="col-lg-5 reveal">
        <div class="ps-lg-5">
          <h2 class="text-white fw-bold mb-4">Connect with our <span class="text-primary">Social Hub</span></h2>
          <p class="text-secondary mb-5 opacity-75">Follow our global updates and join the 2 million+ professionals
            already in our network.</p>

          <div class="d-flex gap-3 mb-5">
            <a href="#" class="social-hub-btn"><i class="fab fa-linkedin-in"></i></a>
            <a href="#" class="social-hub-btn"><i class="fab fa-twitter"></i></a>
            <a href="#" class="social-hub-btn"><i class="fab fa-instagram"></i></a>
            <a href="#" class="social-hub-btn"><i class="fab fa-youtube"></i></a>
          </div>

          <div class="map-container mb-4">
            <!-- Dark Themed Map Placeholder -->
            <div class="w-100 h-100 d-flex align-items-center justify-content-center bg-dark"
              style="background: url('https://images.pexels.com/photos/3182812/pexels-photo-3182812.jpeg?auto=compress&cs=tinysrgb&w=1260') center/cover opacity 0.2;">
              <div class="text-center p-4"
                style="background: rgba(15, 23, 42, 0.8); backdrop-filter: blur(10px); border-radius: 20px; border: 1px solid var(--primary);">
                <i class="fas fa-map-marked-alt fa-3x text-primary mb-3"></i>
                <h6 class="text-white fw-bold mb-1">Interactive Map Preview</h6>
                <p class="text-secondary small mb-0">Visit our Innovation Hub in NYC</p>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Global Branches -->
<section class="py-5 mb-5">
  <div class="container">
    <div class="text-center mb-5 reveal">
      <h2 class="display-5 fw-bold text-white">Our <span class="text-primary italic">Global</span> Presence</h2>
      <p class="text-secondary">Strategic hubs supporting talent across every timezone.</p>
    </div>
    <div class="row g-4">
      <div class="col-lg-3 col-md-6 reveal">
        <div class="location-card">
          <h6 class="text-white fw-bold">LONDON, UK</h6>
          <p class="text-secondary small mb-0">Finance & Tech Hub</p>
          <small class="text-primary">uk-team@periziahub.com</small>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 reveal">
        <div class="location-card">
          <h6 class="text-white fw-bold">SINGAPORE</h6>
          <p class="text-secondary small mb-0">APAC Innovation Center</p>
          <small class="text-primary">asia-support@periziahub.com</small>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 reveal">
        <div class="location-card">
          <h6 class="text-white fw-bold">BERLIN, DE</h6>
          <p class="text-secondary small mb-0">Creative Engineering Hub</p>
          <small class="text-primary">eu-hr@periziahub.com</small>
        </div>
      </div>
      <div class="col-lg-3 col-md-6 reveal">
        <div class="location-card">
          <h6 class="text-white fw-bold">SF, USA</h6>
          <p class="text-secondary small mb-0">Silicon Valley Lab</p>
          <small class="text-primary">west-coast@periziahub.com</small>
        </div>
      </div>
    </div>
  </div>
</section>

<script src="https://code.jquery.com/jquery-3.6.4.min.js"></script>
<script>
  $(document).ready(function () {
    handleReveal();
    $(window).on('scroll', handleReveal);

    $('#premiumContactForm').on('submit', function (e) {
      e.preventDefault();
      alert('Your message has been broadcasted to our elite support team. Expect a response within 2 hours!');
    });
  });

  function handleReveal() {
    var reveals = document.querySelectorAll(".reveal");
    for (var i = 0; i < reveals.length; i++) {
      var windowHeight = window.innerHeight;
      var elementTop = reveals[i].getBoundingClientRect().top;
      if (elementTop < windowHeight - 100) {
        reveals[i].classList.add("active");
      }
    }
  }
</script>

<?php include("includes/footer.php"); ?>