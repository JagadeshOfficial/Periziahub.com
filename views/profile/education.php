<div id="education-section">
    <div class="section-title mb-4">
        Education Details
    </div>

    <div id="education-list" class="mb-5">
        <!-- Loaded via JS -->
    </div>

    <div class="rounded-card p-4 border border-white border-opacity-10 bg-dark" id="edu-form-card">
        <h5 class="text-white mb-3" id="edu-form-title"><i class="fas fa-plus-circle text-primary me-2"></i>Add New
            Education</h5>
        <form id="addEducationForm" onsubmit="event.preventDefault(); saveEducation();">
            <input type="hidden" name="id" id="edu_id">
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label text-white-50">Institution / University</label>
                    <input type="text" name="institution" id="edu_institution"
                        class="form-control bg-dark text-white border-secondary" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-white-50">Level</label>
                    <select name="education_level" id="edu_level"
                        class="form-control bg-dark text-white border-secondary">
                        <option value="High School">High School</option>
                        <option value="Associate Degree">Associate Degree</option>
                        <option value="Bachelor's Degree">Bachelor's Degree</option>
                        <option value="Master's Degree">Master's Degree</option>
                        <option value="PhD">PhD</option>
                        <option value="Diploma">Diploma</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-white-50">Specialization / Major</label>
                    <input type="text" name="specialization" id="edu_spec"
                        class="form-control bg-dark text-white border-secondary" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-white-50">Start Date</label>
                    <input type="date" name="start_date" id="edu_start"
                        class="form-control bg-dark text-white border-secondary" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-white-50">End Date</label>
                    <input type="date" name="end_date" id="edu_end"
                        class="form-control bg-dark text-white border-secondary">
                </div>
                <div class="col-md-4">
                    <label class="form-label text-white-50">Grade / CGPA</label>
                    <input type="text" name="grade" id="edu_grade"
                        class="form-control bg-dark text-white border-secondary">
                </div>
                <div class="col-12 text-end">
                    <button type="button" class="btn btn-outline-light rounded-pill px-4 me-2" id="edu_cancel"
                        style="display:none;" onclick="resetEduForm()">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4" id="edu_submit_btn">Add
                        Education</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    let educationData = [];

    function loadEducation() {
        $.get('actions/profile/handler.php?action=fetch_education', function (res) {
            const result = JSON.parse(res);
            if (result.status === 'success') {
                educationData = result.data;
                let html = '';
                if (educationData.length > 0) {
                    educationData.forEach(edu => {
                        html += `
                        <div class="rounded-card p-3 mb-3 border border-white border-opacity-10 bg-dark position-relative">
                            <div class="position-absolute top-0 end-0 m-2">
                                <button onclick="editEdu(${edu.id})" class="btn btn-sm btn-outline-primary border-0 me-1"><i class="fas fa-edit"></i></button>
                                <button onclick="deleteEdu(${edu.id})" class="btn btn-sm btn-outline-danger border-0"><i class="fas fa-trash"></i></button>
                            </div>
                            <h5 class="text-white fw-bold mb-1">${edu.institution}</h5>
                            <h6 class="text-primary mb-2">${edu.education_level} in ${edu.specialization}</h6>
                            <p class="text-white-50 small mb-0">
                                <i class="far fa-calendar-alt me-2"></i> ${edu.start_date} - ${edu.end_date || 'Present'} 
                                <span class="mx-2">|</span> 
                                <i class="fas fa-graduation-cap me-1"></i> Grade: ${edu.grade}
                            </p>
                        </div>`;
                    });
                } else {
                    html = '<div class="alert alert-secondary bg-transparent text-center border-secondary text-white-50">No education records found.</div>';
                }
                $('#education-list').html(html);
            }
        });
    }

    function saveEducation() {
        const id = $('#edu_id').val();
        const action = id ? 'update_education' : 'add_education';

        $.post('actions/profile/handler.php?action=' + action, $('#addEducationForm').serialize(), function (res) {
            const data = JSON.parse(res);
            if (data.status === 'success') {
                resetEduForm();
                loadEducation();
                showAlert('success', data.message);
            } else {
                showAlert('error', data.message);
            }
        });
    }

    function editEdu(id) {
        const edu = educationData.find(e => e.id == id);
        if (edu) {
            $('#edu_id').val(edu.id);
            $('#edu_institution').val(edu.institution);
            $('#edu_level').val(edu.education_level);
            $('#edu_spec').val(edu.specialization);
            $('#edu_start').val(edu.start_date);
            $('#edu_end').val(edu.end_date);
            $('#edu_grade').val(edu.grade);

            $('#edu-form-title').html('<i class="fas fa-edit text-primary me-2"></i>Edit Education');
            $('#edu_submit_btn').text('Update Education');
            $('#edu_cancel').show();

            // Scroll to form
            document.getElementById('edu-form-card').scrollIntoView({ behavior: 'smooth' });
        }
    }

    function resetEduForm() {
        $('#addEducationForm')[0].reset();
        $('#edu_id').val('');
        $('#edu-form-title').html('<i class="fas fa-plus-circle text-primary me-2"></i>Add New Education');
        $('#edu_submit_btn').text('Add Education');
        $('#edu_cancel').hide();
    }

    function deleteEdu(id) {
        showConfirm('Delete Education?', 'This action cannot be undone.', function () {
            $.post('actions/profile/handler.php?action=delete_education', { id: id }, function (res) {
                const data = JSON.parse(res);
                if (data.status === 'success') {
                    loadEducation();
                    showAlert('success', data.message);
                } else {
                    showAlert('error', data.message);
                }
            });
        });
    }

    // Init
    loadEducation();
</script>