<div id="personal-section">
    <div class="section-title">
        Personal Information
        <button class="save-btn" onclick="savePersonal()">Update Profile</button>
    </div>

    <form id="personalForm" enctype="multipart/form-data">
        <!-- Profile Image Section -->
        <div class="row mb-4 align-items-center">
            <div class="col-md-2 text-center">
                <div class="profile-preview-container"
                    style="width: 100px; height: 100px; border-radius: 50%; overflow: hidden; margin: 0 auto; background: #333; border: 2px solid #555;">
                    <img id="profile_preview" src="" alt="Profile"
                        style="width: 100%; height: 100%; object-fit: cover; display: none;">
                    <span id="profile_initials"
                        style="width: 100%; height: 100%; display: flex; align-items: center; justify-content: center; font-size: 2rem; color: #fff; font-weight: bold;"></span>
                </div>
            </div>
            <div class="col-md-10">
                <label class="form-label">Profile Photo</label>
                <input type="file" name="profile_img" id="profile_img_input" class="form-control" accept="image/*"
                    onchange="previewImage(this)">
                <small class="text-secondary opacity-75">Supported: JPG, PNG, GIF. Max size: 2MB.</small>
            </div>
        </div>

        <div class="form-grid">
            <div class="form-group">
                <label class="form-label">First Name</label>
                <input type="text" name="first_name" id="p_first_name" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Last Name</label>
                <input type="text" name="last_name" id="p_last_name" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Email Address</label>
                <input type="email" id="p_email" class="form-control" readonly style="opacity: 0.7;">
            </div>
            <div class="form-group">
                <label class="form-label">Mobile Number</label>
                <input type="text" name="mobile_number" id="p_mobile" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Date of Birth</label>
                <input type="date" name="dob" id="p_dob" class="form-control">
            </div>
            <div class="form-group">
                <label class="form-label">Inter Grade</label>
                <select name="inter_grade" id="p_inter_grade" class="form-control">
                    <option value="fresher">Fresher</option>
                    <option value="experience">Experienced</option>
                </select>
            </div>
        </div>
        <div class="form-group">
            <label class="form-label">Address</label>
            <textarea name="address" id="p_address" class="form-control" rows="3"></textarea>
        </div>
    </form>
</div>

<script>
    function loadPersonal() {
        $.get('actions/profile/handler.php?action=fetch_profile', function (res) {
            try {
                const response = JSON.parse(res);
                if (response.status === 'success') {
                    const user = response.data;
                    $('#p_first_name').val(user.first_name);
                    $('#p_last_name').val(user.last_name);
                    $('#p_email').val(user.email);
                    $('#p_mobile').val(user.mobile_number);
                    $('#p_dob').val(user.dob);
                    $('#p_address').val(user.address);
                    $('#p_inter_grade').val(user.inter_grade);
                    $('.user-summary h2').text(user.first_name + ' ' + user.last_name);

                    // Image Handling
                    if (user.img && user.img.trim() !== "") {
                        $('#profile_preview').attr('src', 'uploads/' + user.img).show();
                        $('#profile_initials').hide();
                    } else {
                        $('#profile_preview').hide();
                        let initial = (user.first_name ? user.first_name[0] : 'U').toUpperCase();
                        $('#profile_initials').text(initial).show();
                    }
                }
            } catch (e) { console.error("Error parsing profile data", e); }
        });
    }

    function savePersonal() {
        // Use FormData for file upload
        let formData = new FormData(document.getElementById('personalForm'));

        $.ajax({
            url: 'actions/profile/handler.php?action=update_personal',
            type: 'POST',
            data: formData,
            contentType: false, // Required for FormData
            processData: false, // Required for FormData
            success: function (res) {
                try {
                    const data = JSON.parse(res);
                    showAlert(data.status, data.message);
                    if (data.status === 'success') {
                        loadPersonal();
                        // Reload page to update header image if needed, or just warn user
                        // For better UX, we can reload specifically the image, but a reload is safest for the header.
                        setTimeout(() => location.reload(), 1500);
                    }
                } catch (e) {
                    console.error("Parse Error:", e);
                    showAlert('error', 'An unexpected error occurred.');
                }
            },
            error: function () {
                showAlert('error', 'Request failed.');
            }
        });
    }

    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function (e) {
                $('#profile_preview').attr('src', e.target.result).show();
                $('#profile_initials').hide();
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>