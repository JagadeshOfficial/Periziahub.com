<div id="resume-section">
    <div class="section-title mb-4">
        Resume / CV
    </div>

    <div class="rounded-card p-4 border border-white border-opacity-10 bg-dark text-center">

        <div id="current-resume" class="mb-4" style="display:none;">
            <i class="fas fa-file-pdf fa-4x text-danger mb-3"></i>
            <h5 class="text-white">Current Resume</h5>
            <a href="#" id="resume-link" target="_blank" class="btn btn-outline-light btn-sm rounded-pill mt-2">View
                Resume</a>
            <p class="text-white-50 small mt-2">Uploaded on: <span id="upload-date">Recent</span></p>
        </div>

        <div id="no-resume" class="mb-4">
            <i class="fas fa-cloud-upload-alt fa-3x text-white-50 mb-3"></i>
            <p class="text-white-50">No resume uploaded yet.</p>
        </div>

        <form id="resumeForm" onsubmit="event.preventDefault(); uploadResume();">
            <div class="mb-3">
                <input type="file" name="resume_file" id="resume_file"
                    class="form-control bg-dark text-white border-secondary" accept=".pdf,.doc,.docx" required>
                <div class="form-text text-white-50">Accepted formats: PDF, DOC, DOCX. Max size: 5MB.</div>
            </div>
            <div class="progress mb-3 d-none" style="height: 5px;">
                <div class="progress-bar bg-primary" role="progressbar" style="width: 0%"></div>
            </div>
            <button type="submit" class="btn btn-primary rounded-pill px-4">Upload New Resume</button>
        </form>
    </div>
</div>

<script>
    function loadResume() {
        $.get('actions/profile/handler.php?action=fetch_meta', function (res) {
            const data = JSON.parse(res).data;
            if (data.resume && data.resume.trim() !== '') {
                $('#current-resume').show();
                $('#no-resume').hide();
                $('#resume-link').attr('href', data.resume);
            } else {
                $('#current-resume').hide();
                $('#no-resume').show();
            }
        });
    }

    function uploadResume() {
        var formData = new FormData($('#resumeForm')[0]);
        $('.progress').removeClass('d-none');

        $.ajax({
            xhr: function () {
                var xhr = new window.XMLHttpRequest();
                xhr.upload.addEventListener("progress", function (evt) {
                    if (evt.lengthComputable) {
                        var percentComplete = (evt.loaded / evt.total) * 100;
                        $('.progress-bar').width(percentComplete + '%');
                    }
                }, false);
                return xhr;
            },
            type: 'POST',
            url: 'actions/profile/handler.php?action=upload_resume',
            data: formData,
            contentType: false,
            processData: false,
            success: function (res) {
                const data = JSON.parse(res);
                if (data.status === 'success') {
                    showAlert('success', 'Resume uploaded successfully!');
                    loadResume();
                    $('#resumeForm')[0].reset();
                    $('.progress').addClass('d-none');
                    $('.progress-bar').width('0%');
                } else {
                    showAlert('error', data.message);
                }
            },
            error: function () {
                showAlert('error', 'Upload failed.');
            }
        });
    }

    loadResume();
</script>