<?php
include("includes/header.php");
?>

<!-- Advanced Blog Hero -->
<section class="hero-canvas" style="padding: 120px 0 80px;">
  <div class="blob" style="top: -100px; right: -100px; background: var(--secondary);"></div>
  <div class="container text-center">
    <span class="badge rounded-pill bg-primary bg-opacity-10 text-primary px-4 py-2 mb-4 fs-6">
      ✨ Knowledge Hub
    </span>
    <h1 class="display-3 fw-bold text-white mb-4">
      Insights to Elevate your <span class="text-primary italic">Career</span>
    </h1>
    <p class="lead text-secondary opacity-75 mx-auto mb-5" style="max-width: 700px;">
      Expert advice, industry trends, and success stories to help you navigate the modern professional landscape.
    </p>

    <!-- Blog Search & Quick Filters -->
    <div class="advanced-search-container mx-auto" style="max-width: 800px; margin-top: 0;">
      <div class="row g-0 align-items-center">
        <div class="col-md-8">
          <form class="d-flex p-1">
            <i class="fas fa-search py-3 px-3 opacity-50"></i>
            <input type="text" class="search-input-group flex-grow-1 border-0"
              placeholder="Search articles, tips, or news...">
          </form>
        </div>
        <div class="col-md-4 border-start border-white border-opacity-10 d-flex justify-content-center">
          <div class="d-flex gap-2">
            <button class="btn btn-link text-white text-decoration-none small opacity-75 hover-primary"><i
                class="fas fa-microphone me-1 text-primary"></i> Podcast</button>
            <button class="btn btn-link text-white text-decoration-none small opacity-75 hover-primary"><i
                class="fas fa-video me-1 text-danger"></i> Video</button>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Trending & Featured Layout -->
<section class="py-5">
  <div class="container">
    <div class="row g-5">
      <!-- Main Featured Post -->
      <div class="col-lg-8">
        <div class="featured-blog reveal h-100">
          <div class="featured-content">
            <div class="d-flex justify-content-between mb-3">
              <span class="badge bg-primary">EDITOR'S CHOICE</span>
              <span class="text-secondary small"><i class="fas fa-clock me-1"></i> 12 Min Read</span>
            </div>
            <h2 class="display-5 fw-bold text-white mb-4">The Future of Remote Work in 2024: Trends to Watch</h2>
            <p class="text-secondary mb-5 opacity-75">Explore how the professional landscape is shifting and what skills
              you need to stay ahead in an increasingly digital and borderless world.</p>
            <div class="d-flex align-items-center">
              <img src="https://i.pravatar.cc/100?u=admin" class="rounded-circle me-3"
                style="width: 50px; height: 50px;" alt="Author">
              <div>
                <h6 class="text-white fw-bold mb-0">Perizia Admin</h6>
                <small class="text-secondary">Chief Editor • Jan 15, 2024</small>
              </div>
            </div>
          </div>
          <div class="featured-img-wrap d-none d-md-block" style="width: 40%;">
            <img
              src="https://images.pexels.com/photos/3182812/pexels-photo-3182812.jpeg?auto=compress&cs=tinysrgb&w=1260"
              class="featured-img" alt="Featured">
          </div>
        </div>
      </div>

      <!-- Trending Sidebar -->
      <div class="col-lg-4">
        <div class="stat-card p-4 h-100 reveal d-flex flex-column">
          <h4 class="text-white fw-bold mb-4 d-flex align-items-center">
            <i class="fas fa-fire text-warning me-2"></i> Trending Now
          </h4>
          <div class="trending-post-small">
            <img
              src="https://images.pexels.com/photos/3760067/pexels-photo-3760067.jpeg?auto=compress&cs=tinysrgb&w=150"
              class="trending-img-small" alt="Trend">
            <div>
              <span class="video-badge mb-1"><i class="fas fa-play"></i> VIDEO</span>
              <h6 class="text-white fw-bold mb-1">Mastering React in 2024</h6>
              <small class="text-secondary">1.2M Views</small>
            </div>
          </div>
          <div class="trending-post-small">
            <img
              src="https://images.pexels.com/photos/3184306/pexels-photo-3184306.jpeg?auto=compress&cs=tinysrgb&w=150"
              class="trending-img-small" alt="Trend">
            <div>
              <span class="badge bg-success bg-opacity-10 text-success mb-1">CAREER</span>
              <h6 class="text-white fw-bold mb-1">Negotiating H-1B Sponsorship</h6>
              <small class="text-secondary">45k Reads</small>
            </div>
          </div>

          <h5 class="text-white fw-bold mt-4 mb-3">Popular Topics</h5>
          <div class="tag-cloud">
            <a href="#" class="tag-btn">#RemoteWork</a>
            <a href="#" class="tag-btn">#WebDev</a>
            <a href="#" class="tag-btn">#AI</a>
            <a href="#" class="tag-btn">#InterviewTips</a>
            <a href="#" class="tag-btn">#Salary</a>
            <a href="#" class="tag-btn">#Productivity</a>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Top Contributors Strip -->
<section class="py-4 border-top border-bottom border-white border-opacity-5">
  <div class="container overflow-auto">
    <div class="d-flex align-items-center gap-5" style="min-width: max-content;">
      <h6 class="text-secondary fw-bold text-uppercase mb-0 small letter-spacing-2">Top Contributors:</h6>
      <div class="contributor-item d-flex align-items-center gap-3">
        <img src="https://i.pravatar.cc/100?u=1" class="contributor-avatar" alt="User">
        <span class="text-white small fw-bold">Sarah J.</span>
      </div>
      <div class="contributor-item d-flex align-items-center gap-3">
        <img src="https://i.pravatar.cc/100?u=2" class="contributor-avatar" alt="User">
        <span class="text-white small fw-bold">Marcus Thorne</span>
      </div>
      <div class="contributor-item d-flex align-items-center gap-3">
        <img src="https://i.pravatar.cc/100?u=3" class="contributor-avatar" alt="User">
        <span class="text-white small fw-bold">Elena R.</span>
      </div>
      <div class="contributor-item d-flex align-items-center gap-3">
        <img src="https://i.pravatar.cc/100?u=4" class="contributor-avatar" alt="User">
        <span class="text-white small fw-bold">David Chen</span>
      </div>
    </div>
  </div>
</section>

<!-- Blog Grid & Writer CTA -->
<section class="py-5 bg-dark" style="background: rgba(255,255,255,0.01) !important;">
  <div class="container py-lg-5">
    <div class="row g-4" id="blogList">
      <!-- Blog Card 1 -->
      <div class="col-lg-4 col-md-6 reveal">
        <div class="blog-card">
          <div class="blog-img-wrap">
            <div class="save-article-btn" title="Save for later"><i class="far fa-bookmark"></i></div>
            <span class="blog-category-badge">Advice</span>
            <img
              src="https://images.pexels.com/photos/3184291/pexels-photo-3184291.jpeg?auto=compress&cs=tinysrgb&w=800"
              class="blog-img" alt="Blog">
          </div>
          <div class="blog-content">
            <div class="d-flex justify-content-between blog-meta">
              <span>Jan 12, 2024</span>
              <span><i class="far fa-eye me-1"></i> 5k</span>
            </div>
            <h4 class="blog-title">10 Tips for Nailing Your Next Virtual Interview</h4>
            <p class="blog-excerpt">Mastering the screen is just as important as mastering the handshake. Learn the
              technical and mental tricks to stand out.</p>
            <div class="blog-footer d-flex justify-content-between align-items-center">
              <a href="#" class="text-primary text-decoration-none fw-bold small">READ MORE <i
                  class="fas fa-arrow-right ms-2 small"></i></a>
              <small class="text-secondary">5 min read</small>
            </div>
          </div>
        </div>
      </div>

      <!-- Writer CTA Card -->
      <div class="col-lg-4 col-md-6 reveal">
        <div class="writer-card">
          <div class="mb-4">
            <i class="fas fa-feather-alt fa-3x mb-3 text-white"></i>
            <h4>Have a story to share?</h4>
            <p class="opacity-75 mb-4">Join our community of expert writers and help others shape their careers.</p>
          </div>
          <a href="contact.php" class="btn btn-white px-4 py-2 rounded-pill fw-bold text-primary bg-white">Become a
            Writer</a>
        </div>
      </div>

      <!-- Blog Card 2 (Video focus) -->
      <div class="col-lg-4 col-md-6 reveal">
        <div class="blog-card">
          <div class="blog-img-wrap">
            <div class="save-article-btn" title="Save for later"><i class="far fa-bookmark"></i></div>
            <div class="position-absolute top-50 start-50 translate-middle" style="z-index: 3;">
              <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center"
                style="width: 60px; height: 60px; border: 4px solid rgba(255,255,255,0.2);">
                <i class="fas fa-play"></i>
              </div>
            </div>
            <span class="blog-category-badge bg-danger">Video</span>
            <img
              src="https://images.pexels.com/photos/3184325/pexels-photo-3184325.jpeg?auto=compress&cs=tinysrgb&w=800"
              class="blog-img opacity-50" alt="Blog">
          </div>
          <div class="blog-content">
            <div class="d-flex justify-content-between blog-meta">
              <span>Jan 08, 2024</span>
              <span class="video-badge"><i class="fas fa-volume-up"></i> AUDIO AVAILABLE</span>
            </div>
            <h4 class="blog-title">AI in the Workplace: Friend or Foe to Your Career?</h4>
            <p class="blog-excerpt">Exploring how artificial intelligence is augmenting professional roles rather than
              replacing them in the near future.</p>
            <div class="blog-footer d-flex justify-content-between align-items-center">
              <a href="#" class="text-primary text-decoration-none fw-bold small">WATCH NOW <i
                  class="fas fa-play ms-2 small"></i></a>
              <div class="d-flex gap-2">
                <i class="fab fa-facebook-f text-secondary small"></i>
                <i class="fab fa-twitter text-secondary small"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Blog Card 3 -->
      <div class="col-lg-4 col-md-6 reveal">
        <div class="blog-card">
          <div class="blog-img-wrap">
            <div class="save-article-btn" title="Save for later"><i class="far fa-bookmark"></i></div>
            <span class="blog-category-badge">Culture</span>
            <img
              src="https://images.pexels.com/photos/3182811/pexels-photo-3182811.jpeg?auto=compress&cs=tinysrgb&w=800"
              class="blog-img" alt="Blog">
          </div>
          <div class="blog-content">
            <div class="d-flex justify-content-between blog-meta">
              <span>Dec 28, 2023</span>
              <span><i class="far fa-comment me-1"></i> 12</span>
            </div>
            <h4 class="blog-title">Building a Resilient Personal Brand in a Digital Era</h4>
            <p class="blog-excerpt">Your online presence is your new resume. Here is how to craft a story that
              recruiters can not ignore.</p>
            <div class="blog-footer d-flex justify-content-between align-items-center">
              <a href="#" class="text-primary text-decoration-none fw-bold small">READ MORE <i
                  class="fas fa-arrow-right ms-2 small"></i></a>
              <div class="d-flex gap-1" style="color: #fbbf24;">
                <i class="fas fa-star small"></i><i class="fas fa-star small"></i><i class="fas fa-star small"></i><i
                  class="fas fa-star small"></i><i class="fas fa-star-half-alt small"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
      <!-- Extra Card -->
      <div class="col-lg-4 col-md-6 reveal">
        <div class="blog-card">
          <div class="blog-img-wrap">
            <div class="save-article-btn" title="Save for later"><i class="far fa-bookmark"></i></div>
            <span class="blog-category-badge">Success</span>
            <img
              src="https://images.pexels.com/photos/3184306/pexels-photo-3184306.jpeg?auto=compress&cs=tinysrgb&w=800"
              class="blog-img" alt="Blog">
          </div>
          <div class="blog-content">
            <div class="d-flex justify-content-between blog-meta">
              <span>Dec 20, 2023</span>
              <span class="text-success small fw-bold"><i class="fas fa-check-circle me-1"></i> VERIFIED</span>
            </div>
            <h4 class="blog-title">How I Landed a Six-Figure Job in 30 Days</h4>
            <p class="blog-excerpt">The step-by-step strategy used by one of our candidates to secure a lead role at a
              top-tier tech firm.</p>
            <div class="blog-footer d-flex justify-content-between align-items-center">
              <a href="#" class="text-primary text-decoration-none fw-bold small">REVEAL STEPS <i
                  class="fas fa-key ms-2 small"></i></a>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Newsletter Section Premium -->
<section class="py-5">
  <div class="container">
    <div class="newsletter-box reveal">
      <div class="row align-items-center">
        <div class="col-lg-6 text-lg-start mb-4 mb-lg-0">
          <h2 class="display-3 fw-bold text-white mb-2">Subscribe to <span class="text-primary">Insights</span></h2>
          <p class="text-secondary lead">Get the world's best career strategies, delivered free.</p>
        </div>
        <div class="col-lg-6">
          <div class="d-flex p-2 bg-white bg-opacity-10 rounded-pill border border-white border-opacity-10">
            <input type="email" class="form-control bg-transparent border-0 text-white px-4"
              placeholder="Enter your business email">
            <button class="btn btn-primary px-5 rounded-pill fw-bold shadow">Stay Sharp</button>
          </div>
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

    // Save for later toggle
    $('.save-article-btn').on('click', function (e) {
      e.preventDefault();
      $(this).find('i').toggleClass('far fas');
      $(this).toggleClass('text-primary');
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