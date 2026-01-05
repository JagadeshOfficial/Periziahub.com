<div id="social-section">
    <div class="section-title mb-4">
        Social Profiles
    </div>

    <div class="rounded-card p-4 border border-white border-opacity-10 bg-dark">
        <form id="socialForm" onsubmit="event.preventDefault(); saveSocial();">

            <input type="hidden" name="skills" id="h_skills_social">

            <div class="mb-3">
                <label class="form-label text-white-50"><i class="fab fa-linkedin text-primary me-2"></i>LinkedIn
                    Profile</label>
                <input type="url" name="linkedin" id="s_linkedin"
                    class="form-control bg-dark text-white border-secondary"
                    placeholder="https://linkedin.com/in/username">
            </div>

            <div class="mb-3">
                <label class="form-label text-white-50"><i class="fab fa-github text-white me-2"></i>GitHub
                    Profile</label>
                <input type="url" name="github" id="s_github" class="form-control bg-dark text-white border-secondary"
                    placeholder="https://github.com/username">
            </div>

            <div class="mb-3">
                <label class="form-label text-white-50"><i class="fas fa-globe text-info me-2"></i>Portfolio /
                    Website</label>
                <input type="url" name="portfolio" id="s_portfolio"
                    class="form-control bg-dark text-white border-secondary" placeholder="https://yourportfolio.com">
            </div>

            <div class="text-end">
                <button type="submit" class="btn btn-primary rounded-pill px-4">Save Links</button>
            </div>
        </form>
    </div>
</div>

<script>
    function loadSocial() {
        $.get('actions/profile/handler.php?action=fetch_meta', function (res) {
            const data = JSON.parse(res).data;
            $('#s_linkedin').val(data.linkedin);
            $('#s_github').val(data.github);
            $('#s_portfolio').val(data.portfolio);
            // Hidden skills
            $('#h_skills_social').val(data.skills);
        });
    }

    function saveSocial() {
        $.post('actions/profile/handler.php?action=update_meta', $('#socialForm').serialize(), function (res) {
            const data = JSON.parse(res);
            showAlert(data.status, data.message);
        });
    }

    loadSocial();
</script>