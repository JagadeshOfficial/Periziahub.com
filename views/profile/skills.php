<style>
    .tag-container {
        display: flex;
        flex-wrap: wrap;
        gap: 8px;
        padding: 12px;
        background: rgba(15, 23, 42, 0.6);
        border: 1px solid rgba(255, 255, 255, 0.1);
        border-radius: 12px;
        min-height: 60px;
        align-items: center;
        transition: all 0.3s;
    }

    .tag-container:focus-within {
        border-color: #6366f1;
        background: rgba(15, 23, 42, 0.8);
        box-shadow: 0 0 0 3px rgba(99, 102, 241, 0.15);
    }

    .tag {
        background: rgba(99, 102, 241, 0.2);
        color: #818cf8;
        padding: 6px 14px;
        border-radius: 50px;
        font-size: 0.9rem;
        font-weight: 500;
        display: flex;
        align-items: center;
        border: 1px solid rgba(99, 102, 241, 0.3);
        animation: fadeIn 0.3s ease;
    }

    .tag i {
        margin-left: 8px;
        cursor: pointer;
        font-size: 0.8rem;
        transition: 0.2s;
        opacity: 0.6;
    }

    .tag i:hover {
        opacity: 1;
        color: #fff;
        transform: scale(1.2);
    }

    .tag-input {
        background: transparent;
        border: none;
        color: #f8fafc;
        outline: none;
        flex-grow: 1;
        padding: 5px;
        font-size: 0.95rem;
        min-width: 150px;
    }

    .tag-input::placeholder {
        color: #64748b;
    }
</style>

<div id="skills-section">
    <div class="section-title mb-4">
        Skills & Expertise
    </div>

    <div class="rounded-card p-4 border border-white border-opacity-10 bg-dark">
        <form id="skillsForm" onsubmit="event.preventDefault(); saveSkills();">
            <div class="mb-4">
                <label class="form-label text-white-50 mb-2">Technical & Soft Skills</label>

                <div class="tag-container" onclick="document.getElementById('tagInput').focus()">
                    <div id="tags-list" class="d-flex flex-wrap gap-2">
                        <!-- Tags rendered here -->
                    </div>
                    <input type="text" id="tagInput" class="tag-input" placeholder="Type a skill and press Enter...">
                </div>

                <div class="form-text text-white-50 mt-2">
                    <i class="fas fa-info-circle me-1 text-primary"></i> Press <strong>Enter</strong> or
                    <strong>Comma</strong> to add a skill. Click <strong>&times;</strong> to remove.
                </div>
            </div>

            <!-- Hidden input stores the final comma-separated string -->
            <input type="hidden" name="skills" id="s_skills_hidden">

            <!-- Hidden fields for other meta -->
            <input type="hidden" name="linkedin" id="h_linkedin">
            <input type="hidden" name="github" id="h_github">
            <input type="hidden" name="portfolio" id="h_portfolio">

            <div class="text-end">
                <button type="submit" class="btn btn-primary rounded-pill px-5 shadow-lg">Save Changes</button>
            </div>
        </form>
    </div>
</div>

<script>
    let skills = [];

    function renderTags() {
        const list = document.getElementById('tags-list');
        list.innerHTML = '';
        skills.forEach((skill, index) => {
            if (skill.trim() === '') return;
            const tag = document.createElement('div');
            tag.className = 'tag';
            tag.innerHTML = `${skill} <i class="fas fa-times" onclick="removeTag(${index})"></i>`;
            list.appendChild(tag);
        });
        // Update hidden input
        $('#s_skills_hidden').val(skills.join(', '));
    }

    function removeTag(index) {
        skills.splice(index, 1);
        renderTags();
    }

    function loadSkills() {
        $.get('actions/profile/handler.php?action=fetch_meta', function (res) {
            const data = JSON.parse(res).data;
            if (data.skills) {
                // Split by comma and filter empty ones
                skills = data.skills.split(',').map(s => s.trim()).filter(s => s.length > 0);
            }
            renderTags();

            // Populate hidden fields to preserve data
            $('#h_linkedin').val(data.linkedin);
            $('#h_github').val(data.github);
            $('#h_portfolio').val(data.portfolio);
        });
    }

    function saveSkills() {
        // Ensure hidden input is up to date (it is via renderTags, but double check)
        $('#s_skills_hidden').val(skills.join(', '));

        $.post('actions/profile/handler.php?action=update_meta', $('#skillsForm').serialize(), function (res) {
            const data = JSON.parse(res);
            showAlert(data.status, data.message);
        });
    }

    // Input Handling
    const input = document.getElementById('tagInput');
    input.addEventListener('keydown', function (e) {
        if (e.key === 'Enter' || e.key === ',') {
            e.preventDefault();
            const val = this.value.trim();
            if (val && !skills.includes(val)) {
                skills.push(val);
                renderTags();
                this.value = '';
            } else if (skills.includes(val)) {
                // Flash feedback or shake?
                this.value = ''; // clear duplicates
            }
        }
        if (e.key === 'Backspace' && this.value === '' && skills.length > 0) {
            // Remove last tag if backspace pressed on empty input
            skills.pop();
            renderTags();
        }
    });

    loadSkills();
</script>