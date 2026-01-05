<div id="projects-section">
    <div class="section-title mb-4">
        Projects
    </div>

    <div id="projects-list" class="mb-5">
        <!-- Loaded via JS -->
    </div>

    <div class="rounded-card p-4 border border-white border-opacity-10 bg-dark" id="proj-form-card">
        <h5 class="text-white mb-3" id="proj-form-title"><i class="fas fa-plus-circle text-primary me-2"></i>Add New
            Project</h5>
        <form id="addProjectForm" onsubmit="event.preventDefault(); saveProject();">
            <input type="hidden" name="id" id="proj_id">
            <div class="row g-3">
                <div class="col-md-12">
                    <label class="form-label text-white-50">Project Title</label>
                    <input type="text" name="project_name" id="proj_name"
                        class="form-control bg-dark text-white border-secondary" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label text-white-50">Start Date</label>
                    <input type="date" name="start_date" id="proj_start"
                        class="form-control bg-dark text-white border-secondary">
                </div>
                <div class="col-md-6">
                    <label class="form-label text-white-50">End Date</label>
                    <input type="date" name="end_date" id="proj_end"
                        class="form-control bg-dark text-white border-secondary">
                </div>
                <div class="col-12">
                    <label class="form-label text-white-50">Description</label>
                    <textarea name="project_description" id="proj_desc"
                        class="form-control bg-dark text-white border-secondary" rows="3"></textarea>
                </div>
                <div class="col-12 text-end">
                    <button type="button" class="btn btn-outline-light rounded-pill px-4 me-2" id="proj_cancel"
                        style="display:none;" onclick="resetProjectForm()">Cancel</button>
                    <button type="submit" class="btn btn-primary rounded-pill px-4" id="proj_submit_btn">Add
                        Project</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
    let projectsData = [];

    function loadProjects() {
        $.get('actions/profile/handler.php?action=fetch_projects', function (res) {
            const response = JSON.parse(res);
            projectsData = response.data;
            let html = '';
            if (projectsData.length > 0) {
                projectsData.forEach(p => {
                    html += `
                        <div class="rounded-card p-3 mb-3 border border-white border-opacity-10 bg-dark position-relative">
                            <div class="position-absolute top-0 end-0 m-2">
                                <button onclick="editProject(${p.id})" class="btn btn-sm btn-outline-primary border-0 me-1"><i class="fas fa-edit"></i></button>
                                <button onclick="deleteProject(${p.id})" class="btn btn-sm btn-outline-danger border-0"><i class="fas fa-trash"></i></button>
                            </div>
                            <h5 class="text-white fw-bold mb-1">${p.project_name}</h5>
                            <p class="text-white-50 small mb-2"><i class="far fa-calendar-alt me-2"></i> ${p.start_date} - ${p.end_date}</p>
                            <p class="text-secondary small mb-0">${p.project_description}</p>
                        </div>
                    `;
                });
            } else {
                html = '<div class="alert alert-secondary bg-transparent text-center border-secondary text-white-50">No projects added yet.</div>';
            }
            $('#projects-list').html(html);
        });
    }

    function saveProject() {
        const id = $('#proj_id').val();
        const action = id ? 'update_project' : 'add_project';

        $.post('actions/profile/handler.php?action=' + action, $('#addProjectForm').serialize(), function (res) {
            const data = JSON.parse(res);
            if (data.status === 'success') {
                resetProjectForm();
                loadProjects();
                showAlert('success', data.message);
            } else {
                showAlert('error', data.message);
            }
        });
    }

    function editProject(id) {
        const proj = projectsData.find(p => p.id == id);
        if (proj) {
            $('#proj_id').val(proj.id);
            $('#proj_name').val(proj.project_name);
            $('#proj_start').val(proj.start_date);
            $('#proj_end').val(proj.end_date);
            $('#proj_desc').val(proj.project_description);

            $('#proj-form-title').html('<i class="fas fa-edit text-primary me-2"></i>Edit Project');
            $('#proj_submit_btn').text('Update Project');
            $('#proj_cancel').show();

            document.getElementById('proj-form-card').scrollIntoView({ behavior: 'smooth' });
        }
    }

    function resetProjectForm() {
        $('#addProjectForm')[0].reset();
        $('#proj_id').val('');
        $('#proj-form-title').html('<i class="fas fa-plus-circle text-primary me-2"></i>Add New Project');
        $('#proj_submit_btn').text('Add Project');
        $('#proj_cancel').hide();
    }

    function deleteProject(id) {
        showConfirm('Delete Project?', 'This action cannot be undone.', function () {
            $.post('actions/profile/handler.php?action=delete_project', { id: id }, function (res) {
                const data = JSON.parse(res);
                if (data.status === 'success') {
                    loadProjects();
                    showAlert('success', data.message);
                } else {
                    showAlert('error', data.message);
                }
            });
        });
    }

    loadProjects();
</script>