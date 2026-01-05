<div id="experience-section">
    <div class="section-title mb-4">
        Work Experience
    </div>

    <!-- Experience List -->
    <div id="experience-list" class="mb-5">
        <!-- Loaded via JS -->
    </div>

    <div class="text-center py-4 loading-exp" style="display:none;">
        <i class="fas fa-spinner fa-spin fa-2x text-primary"></i>
    </div>

    <!-- Add New Experience Form -->
    <div class="rounded-card p-4 border border-white border-opacity-10 bg-dark" id="exp-form-card">
        <h5 class="text-white mb-3" id="exp-form-title"><i class="fas fa-plus-circle text-primary me-2"></i>Add New
            Experience</h5>
        <form id="addExperienceForm" onsubmit="event.preventDefault(); saveExperience();">
            <input type="hidden" name="id" id="exp_id">
            <div class="row g-3">
                <div class="col-md-6">
                    <label class="form-label text-white-50">Company Name</label>
                    <input type="text" name="company_name" id="exp_company"
                        class="form-control bg-dark text-white border-secondary" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-white-50">Job Title</label>
                    <input type="text" name="job_title" id="exp_title"
                        class="form-control bg-dark text-white border-secondary" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-white-50">Start Date</label>
                    <input type="date" name="start_date" id="exp_start"
                        class="form-control bg-dark text-white border-secondary" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-white-50">End Date</label>
                    <input type="date" name="end_date" id="exp_end"
                        class="form-control bg-dark text-white border-secondary">
                    <small class="text-muted d-block mt-1">Leave empty if currently working</small>
                </div>
                <div class="col-12">
                    <label class="form-label text-white-50">Description</label>
                    <textarea name="job_description" id="exp_desc"
                        class="form-control bg-dark text-white border-secondary" rows="3"></textarea>
                </div>
                <div class="col-12 text-end">
                    <button type="button" class="btn btn-outline-light rounded-pill px-4 me-2" id="exp_cancel"
                        style="display:none;" onclick="resetExpForm()">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4" id="exp_submit_btn">Add
                        Experience</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    let experienceData = [];

    function loadExperience() {
        $('.loading-exp').show();
        $.get('actions/profile/handler.php?action=fetch_experience', function (res) {
            $('.loading-exp').hide();
            const response = JSON.parse(res);
            experienceData = response.data;
            let html = '';
            if (experienceData.length > 0) {
                experienceData.forEach(exp => {
                    html += `
                        <div class="rounded-card p-3 mb-3 border border-white border-opacity-10 bg-dark position-relative">
                            <div class="position-absolute top-0 end-0 m-2">
                                <button onclick="editExperience(${exp.id})" class="btn btn-sm btn-outline-primary border-0 me-1"><i class="fas fa-edit"></i></button>
                                <button onclick="deleteExperience(${exp.id})" class="btn btn-sm btn-outline-danger border-0"><i class="fas fa-trash"></i></button>
                            </div>
                            <h5 class="text-white fw-bold mb-1">${exp.job_title}</h5>
                            <h6 class="text-primary mb-2">${exp.company_name}</h6>
                            <p class="text-white-50 small mb-2"><i class="far fa-calendar-alt me-2"></i> ${exp.start_date} - ${exp.end_date ? exp.end_date : 'Present'}</p>
                            <p class="text-secondary small mb-0">${exp.job_description}</p>
                        </div>
                    `;
                });
            } else {
                html = '<div class="alert alert-secondary bg-transparent text-center border-secondary text-white-50">No work experience added yet.</div>';
            }
            $('#experience-list').html(html);
        });
    }

    function saveExperience() {
        const id = $('#exp_id').val();
        const action = id ? 'update_experience' : 'add_experience';

        $.post('actions/profile/handler.php?action=' + action, $('#addExperienceForm').serialize(), function (res) {
            const data = JSON.parse(res);
            if (data.status === 'success') {
                resetExpForm();
                loadExperience();
                showAlert('success', data.message);
            } else {
                showAlert('error', data.message);
            }
        });
    }

    function editExperience(id) {
        const exp = experienceData.find(e => e.id == id);
        if (exp) {
            $('#exp_id').val(exp.id);
            $('#exp_company').val(exp.company_name);
            $('#exp_title').val(exp.job_title);
            $('#exp_start').val(exp.start_date);
            $('#exp_end').val(exp.end_date);
            $('#exp_desc').val(exp.job_description);

            $('#exp-form-title').html('<i class="fas fa-edit text-primary me-2"></i>Edit Experience');
            $('#exp_submit_btn').text('Update Experience');
            $('#exp_cancel').show();

            document.getElementById('exp-form-card').scrollIntoView({ behavior: 'smooth' });
        }
    }

    function resetExpForm() {
        $('#addExperienceForm')[0].reset();
        $('#exp_id').val('');
        $('#exp-form-title').html('<i class="fas fa-plus-circle text-primary me-2"></i>Add New Experience');
        $('#exp_submit_btn').text('Add Experience');
        $('#exp_cancel').hide();
    }

    function deleteExperience(id) {
        showConfirm('Delete Experience?', 'This action cannot be undone.', function () {
            $.post('actions/profile/handler.php?action=delete_experience', { id: id }, function (res) {
                const data = JSON.parse(res);
                if (data.status === 'success') {
                    loadExperience();
                    showAlert('success', data.message);
                } else {
                    showAlert('error', data.message);
                }
            });
        });
    }

    // Init
    loadExperience();
</script>