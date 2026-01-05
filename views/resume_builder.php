<div class="container-fluid pt-4 px-4">
    <div class="row g-4 d-flex align-items-stretch">
        <!-- Configuration Side -->
        <div class="col-lg-4">
            <div class="rounded-card p-4 h-100 d-flex flex-column"
                style="background: rgba(30, 41, 59, 0.95); backdrop-filter: blur(10px); border: 1px solid rgba(255,255,255,0.05);">
                <div class="mb-4 text-center">
                    <div class="icon-circle mb-3 mx-auto bg-success bg-opacity-10 text-success">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                    <h5 class="text-white fw-bold">ATS-Optimized Builder</h5>
                    <p class="text-white-50 small">All templates below are 100% Parsing Friendly.</p>
                </div>

                <div class="overflow-auto mb-auto pe-2" style="max-height: 400px;">
                    <div class="d-grid gap-2">
                        <button onclick="generateResume('ats-classic')"
                            class="btn btn-outline-light rounded-3 py-3 text-start px-4 position-relative overflow-hidden group-hover border-opacity-10 active-template"
                            id="btn-ats-classic">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-font me-3 text-white-50 fa-lg"></i>
                                <div>
                                    <h6 class="mb-0 fw-bold">Standard Times</h6>
                                    <small class="text-white-50 small-text">The gold standard for ATS. Serif
                                        fonts.</small>
                                </div>
                            </div>
                        </button>

                        <button onclick="generateResume('ats-modern')"
                            class="btn btn-outline-light rounded-3 py-3 text-start px-4 position-relative overflow-hidden group-hover border-opacity-10"
                            id="btn-ats-modern">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-align-left me-3 text-white-50 fa-lg"></i>
                                <div>
                                    <h6 class="mb-0 fw-bold">Clean Sans</h6>
                                    <small class="text-white-50 small-text">Arial/Helvetica, left-aligned,
                                        crisp.</small>
                                </div>
                            </div>
                        </button>

                        <button onclick="generateResume('ats-pro')"
                            class="btn btn-outline-light rounded-3 py-3 text-start px-4 position-relative overflow-hidden group-hover border-opacity-10"
                            id="btn-ats-pro">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-briefcase me-3 text-white-50 fa-lg"></i>
                                <div>
                                    <h6 class="mb-0 fw-bold">Professional</h6>
                                    <small class="text-white-50 small-text">Elegant serif with shaded headers.</small>
                                </div>
                            </div>
                        </button>

                        <button onclick="generateResume('ats-minimal')"
                            class="btn btn-outline-light rounded-3 py-3 text-start px-4 position-relative overflow-hidden group-hover border-opacity-10"
                            id="btn-ats-minimal">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-minus me-3 text-white-50 fa-lg"></i>
                                <div>
                                    <h6 class="mb-0 fw-bold">Minimalist</h6>
                                    <small class="text-white-50 small-text">Modern sans-serif, no clutter.</small>
                                </div>
                            </div>
                        </button>

                        <button onclick="generateResume('ats-compact')"
                            class="btn btn-outline-light rounded-3 py-3 text-start px-4 position-relative overflow-hidden group-hover border-opacity-10"
                            id="btn-ats-compact">
                            <div class="d-flex align-items-center">
                                <i class="fas fa-compress-alt me-3 text-white-50 fa-lg"></i>
                                <div>
                                    <h6 class="mb-0 fw-bold">Dense Compact</h6>
                                    <small class="text-white-50 small-text">Fits maximum info. Narrow margins.</small>
                                </div>
                            </div>
                        </button>
                    </div>
                </div>

                <div class="mt-4 pt-4 border-top border-white border-opacity-10">
                    <h6 class="text-white small fw-bold mb-3">ATS Score Check</h6>
                    <div id="ai-tips" class="text-white-50 small">
                        <i class="fas fa-spinner fa-spin text-primary me-2"></i> Analyzing keywords...
                    </div>
                </div>

                <div class="mt-4">
                    <button onclick="downloadPDF()" class="btn btn-success w-100 rounded-pill py-3 shadow-lg fw-bold">
                        <i class="fas fa-download me-2"></i> Download ATS-Ready PDF
                    </button>
                </div>
            </div>
        </div>

        <!-- Preview Side -->
        <div class="col-lg-8">
            <div class="rounded-card p-0 overflow-hidden h-100 d-flex flex-column"
                style="background: #202020; min-height: 800px;">
                <!-- Toolbar -->
                <div class="bg-dark p-2 d-flex justify-content-between align-items-center px-4"
                    style="background: #1e293b !important; border-bottom: 1px solid rgba(255,255,255,0.05);">
                    <span class="text-white small"><i class="fas fa-eye me-2"></i>Live Preview (A4)</span>
                    <div class="btn-group">
                        <button class="btn btn-sm btn-link text-white-50 hover-text-white" onclick="changeZoom(0.1)"><i
                                class="fas fa-search-plus"></i></button>
                        <button class="btn btn-sm btn-link text-white-50 hover-text-white" onclick="changeZoom(-0.1)"><i
                                class="fas fa-search-minus"></i></button>
                    </div>
                </div>

                <!-- Resume Paper -->
                <div class="flex-grow-1 bg-secondary bg-opacity-10 p-4 overflow-auto d-flex justify-content-center"
                    id="preview-container">
                    <div id="resume-paper" class="bg-white shadow-lg text-dark p-0"
                        style="width: 210mm; min-height: 297mm; transform: scale(0.85); transform-origin: top center; transition: transform 0.2s ease;">
                        <!-- Resume Content Goes Here -->
                        <div class="d-flex align-items-center justify-content-center h-100 pt-5">
                            <div class="text-center text-muted">
                                <i class="fas fa-spinner fa-spin fa-3x mb-3 text-primary opacity-50"></i>
                                <p>Generating Resume...</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- html2pdf.js for PDF generation -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>

<script>
    let profileData = {};
    let currentZoom = 0.85;
    let currentTemplate = 'ats-classic';

    async function fetchAllData() {
        try {
            const [personal, edu, exp, proj, skills] = await Promise.all([
                $.get('actions/profile/handler.php?action=fetch_profile'),
                $.get('actions/profile/handler.php?action=fetch_education'),
                $.get('actions/profile/handler.php?action=fetch_experience'),
                $.get('actions/profile/handler.php?action=fetch_projects'),
                $.get('actions/profile/handler.php?action=fetch_meta')
            ]);

            profileData = {
                personal: JSON.parse(personal).data,
                education: JSON.parse(edu).data,
                experience: JSON.parse(exp).data,
                projects: JSON.parse(proj).data,
                skills: JSON.parse(skills).data
            };

            // Auto generate after fetch
            generateResume('ats-classic');
            analyzeProfile();

        } catch (e) {
            console.error("Error fetching data", e);
            $('#ai-tips').html('<span class="text-danger">Failed to load profile data. Please ensure your profile is updated.</span>');
        }
    }

    function generateResume(template) {
        if (!profileData.personal) {
            fetchAllData();
            return;
        }

        // Update UI Active State
        $('.btn-outline-light').removeClass('border-success border-2 bg-dark bg-opacity-50 text-white').addClass('border-opacity-10');
        $(`#btn-${template}`).addClass('border-success border-2 bg-dark bg-opacity-50 text-white').removeClass('border-opacity-10');

        currentTemplate = template;
        const p = profileData.personal;
        const s = profileData.skills;
        const edus = profileData.education || [];
        const exps = profileData.experience || [];
        const projs = profileData.projects || [];

        let html = '';
        let styles = '';
        let headerAlign = 'center';
        let mainFont = "'Times New Roman', serif";

        // --- TEMPLATE LOGIC ---

        if (template === 'ats-classic') {
            mainFont = "'Times New Roman', serif";
            headerAlign = 'center';
            styles = `
                font-family: ${mainFont}; padding: 40px; color: #000; line-height: 1.4;
                h1 { font-size: 22pt; margin: 0; text-transform: uppercase; font-weight: bold; }
                h2 { font-size: 11pt; text-transform: uppercase; border-bottom: 1px solid #000; margin: 15px 0 10px 0; padding-bottom: 2px; font-weight: bold; }
                .contact { margin: 5px 0 0; font-size: 10pt; }
                .item-row { display: flex; justify-content: space-between; font-weight: bold; font-size: 11pt; margin-top: 10px; }
                .item-sub { display: flex; justify-content: space-between; font-style: italic; font-size: 11pt; }
                ul { margin: 2px 0; padding-left: 18px; font-size: 11pt; }
                li { margin-bottom: 2px; }
            `;
        } else if (template === 'ats-modern') {
            mainFont = "Arial, Helvetica, sans-serif";
            headerAlign = 'left';
            styles = `
                font-family: ${mainFont}; padding: 40px; color: #000; line-height: 1.5;
                h1 { font-size: 26pt; margin: 0 0 5px 0; font-weight: 700; color: #222; }
                .contact { font-size: 10pt; color: #444; margin-bottom: 20px; }
                h2 { font-size: 12pt; text-transform: uppercase; border-bottom: 2px solid #333; margin: 20px 0 10px 0; padding-bottom: 4px; font-weight: 700; color: #222; }
                .item-row { display: flex; justify-content: space-between; font-weight: 700; font-size: 10.5pt; margin-top: 12px; }
                .item-sub { display: flex; justify-content: space-between; font-size: 10.5pt; color: #333; }
                ul { margin: 4px 0; padding-left: 18px; font-size: 10.5pt; }
            `;
        } else if (template === 'ats-pro') {
            mainFont = "Georgia, serif";
            headerAlign = 'center';
            styles = `
                font-family: ${mainFont}; padding: 40px; color: #111; line-height: 1.5;
                h1 { font-size: 24pt; margin: 0 0 5px 0; font-weight: normal; border-bottom: 1px solid #ccc; padding-bottom: 10px; }
                .contact { font-size: 10pt; color: #333; margin-top: 10px; }
                h2 { font-size: 11pt; text-transform: uppercase; background: #f0f0f0; margin: 20px 0 10px 0; padding: 4px 8px; font-weight: bold; letter-spacing: 1px; }
                .item-row { font-weight: bold; font-size: 11pt; margin-top: 12px; border-bottom: 1px dotted #ccc; padding-bottom: 2px; margin-bottom: 4px; }
                .item-sub { font-style: italic; font-size: 10pt; color: #444; margin-bottom: 4px; }
                ul { margin: 0; padding-left: 20px; font-size: 11pt; }
            `;
        } else if (template === 'ats-minimal') {
            mainFont = "'Calibri', 'Segoe UI', sans-serif";
            headerAlign = 'left';
            styles = `
                font-family: ${mainFont}; padding: 50px; color: #000; line-height: 1.4;
                h1 { font-size: 30pt; margin: 0; font-weight: 100; letter-spacing: 1px; }
                .contact { font-size: 10pt; margin: 5px 0 30px 0; color: #555; }
                h2 { font-size: 12pt; text-transform: uppercase; margin: 20px 0 15px 0; font-weight: 600; letter-spacing: 2px; color: #333; }
                .item-row { font-weight: 600; font-size: 11pt; margin-top: 15px; }
                .item-sub { font-size: 11pt; color: #444; }
                ul { margin: 5px 0; padding-left: 15px; font-size: 11pt; }
            `;
        } else if (template === 'ats-compact') {
            mainFont = "Verdana, Geneva, sans-serif";
            headerAlign = 'center';
            styles = `
                font-family: ${mainFont}; padding: 30px; color: #000; line-height: 1.3;
                h1 { font-size: 18pt; margin: 0; font-weight: bold; }
                .contact { font-size: 9pt; margin: 2px 0 10px 0; border-bottom: 2px solid #000; padding-bottom: 5px; }
                h2 { font-size: 10pt; text-transform: uppercase; margin: 10px 0 5px 0; font-weight: bold; text-decoration: underline; }
                .item-row { display: flex; justify-content: space-between; font-weight: bold; font-size: 9pt; margin-top: 8px; }
                .item-sub { display: flex; justify-content: space-between; font-size: 9pt; }
                ul { margin: 2px 0; padding-left: 15px; font-size: 9pt; }
            `;
        }

        // --- HTML CONSTRUCTION ---
        html = `
            <div style="text-align: ${headerAlign};">
                <h1>${p.first_name} ${p.last_name}</h1>
                <div class="contact">
                    ${p.mobile_number} | ${p.email} | ${p.address}<br>
                    ${s.linkedin ? `<a href="${s.linkedin}" style="color:inherit; text-decoration:none;">LinkedIn</a> | ` : ''}
                    ${s.github ? `<a href="${s.github}" style="color:inherit; text-decoration:none;">GitHub</a>` : ''}
                </div>
            </div>
            
            ${renderSection('Education', edus, 'edu')}
            ${renderSection('Work Experience', exps, 'exp')}
            ${renderSection('Projects', projs, 'proj')}
            
            ${s.skills ? `<h2>Technical Skills</h2><p style="font-size: ${template === 'ats-compact' ? '9pt' : '11pt'}; margin: 0;">${s.skills.split(',').join(' • ')}</p>` : ''}
        `;

        const paper = document.getElementById('resume-paper');
        paper.innerHTML = `<style>${styles} a { color: inherit; text-decoration: none; }</style>${html}`;
        paper.scrollTop = 0;
    }

    function renderSection(title, items, type) {
        if (!items || items.length === 0) return '';
        let html = `<h2>${title}</h2>`;

        items.forEach(i => {
            if (type === 'edu') {
                html += `
                <div>
                   <div class="item-row">
                        <span>${i.institution}</span>
                        <span>${i.start_date} – ${i.end_date || 'Present'}</span>
                   </div>
                   <div class="item-sub">
                        <span>${i.education_level} in ${i.specialization}</span>
                        <span>GPA: ${i.grade}</span>
                   </div>
                </div>`;
            } else if (type === 'exp') {
                html += `
                <div>
                   <div class="item-row">
                        <span>${i.company_name}</span>
                        <span>${i.start_date} – ${i.end_date || 'Present'}</span>
                   </div>
                   <div class="item-sub">${i.job_title}</div>
                   <ul>${i.job_description.split('.').filter(l => l.trim().length > 0).map(l => `<li>${l.trim()}</li>`).join('')}</ul>
                </div>`;
            } else if (type === 'proj') {
                html += `
                <div>
                   <div class="item-row">
                        <span>${i.project_name}</span>
                        <span>${i.start_date} – ${i.end_date}</span>
                   </div>
                   <div style="font-size: inherit; margin-top: 2px;">${i.project_description}</div>
                </div>`;
            }
        });
        return html;
    }

    function changeZoom(delta) {
        currentZoom += delta;
        document.getElementById('resume-paper').style.transform = `scale(${currentZoom})`;
    }

    function analyzeProfile() {
        let tips = [];
        const e = profileData.education || [];
        const ex = profileData.experience || [];
        const s = profileData.skills || {};

        if (e.length === 0) tips.push("⚠️ Education section is empty. Critical for parsing.");
        if (ex.length === 0) tips.push("⚠️ No Experience found. Add internships or academic projects.");
        if (!s.skills || s.skills.length < 10) tips.push("💡 Add more keywords to 'Skills' to beat the ATS.");
        if (!s.linkedin) tips.push("🔗 Add LinkedIn URL in Profile settings.");

        if (tips.length === 0) {
            $('#ai-tips').html('<span class="text-success"><i class="fas fa-check-circle me-2"></i> Excellent! Your profile is highly parseable.</span>');
        } else {
            $('#ai-tips').html(tips.map(t => `<div class='mb-2'>${t}</div>`).join(''));
        }
    }

    function downloadPDF() {
        const element = document.getElementById('resume-paper');
        const opt = {
            margin: 0,
            filename: `${profileData.personal.first_name}_ATS_Resume.pdf`,
            image: { type: 'jpeg', quality: 0.98 },
            html2canvas: { scale: 2 },
            jsPDF: { unit: 'mm', format: 'a4', orientation: 'portrait' }
        };

        const originalTransform = element.style.transform;
        element.style.transform = "scale(1)";

        html2pdf().set(opt).from(element).save().then(() => {
            element.style.transform = originalTransform;
            showAlert('success', 'ATS Resume downloaded!');
        });
    }

    $(document).ready(function () {
        fetchAllData();
    });
</script>

<style>
    .icon-circle {
        width: 60px;
        height: 60px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .group-hover:hover {
        background: rgba(255, 255, 255, 0.05);
    }

    .small-text {
        font-size: 0.75rem;
    }

    .active-template {
        background: rgba(16, 185, 129, 0.2) !important;
        border-color: #10b981 !important;
        box-shadow: 0 0 15px rgba(16, 185, 129, 0.2) !important;
    }

    .hover-text-white:hover {
        color: white !important;
    }

    /* Scrollbar for template list */
    .overflow-auto::-webkit-scrollbar {
        width: 4px;
    }

    .overflow-auto::-webkit-scrollbar-track {
        background: rgba(255, 255, 255, 0.05);
    }

    .overflow-auto::-webkit-scrollbar-thumb {
        background: rgba(255, 255, 255, 0.2);
        border-radius: 4px;
    }
</style>