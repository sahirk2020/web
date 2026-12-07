<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Careers</title>
    <?php include 'css.php'; ?>
    <style>
        .jobs-grid{display:grid;gap:14px}.job{display:grid;grid-template-columns:1fr auto;align-items:center;gap:20px;padding:24px;background:light-dark(#fff,#25342a);border:1px solid var(--line)}.job h3{margin:0;font-family:var(--site-font-heading);font-size:24px;font-weight:500}.job p{margin:6px 0 0;font-size:12px;color:var(--muted)}.job-tags{display:flex;gap:8px;flex-wrap:wrap;margin-top:12px}.job-tags span{font-size:10px;border:1px solid var(--line);padding:4px 8px;color:var(--muted)}
    </style>
</head>

<body>
    <!-- header three area start -->
    <?php include 'header.php'; ?>
    <!-- header three area end -->
     <!-- bread croumba rea start -->
    <div class="breadcrumb-area-bg bg_image_awards">
        <div class="container">
            <div class="row">
                <div class="col-lg-12">
                    <div class="bread-crumb-area-inner">
                        <div class="breadcrumb-top">
                            <a href="#">Home</a> /
                            <a class="active" href="#">Careers</a>
                        </div>
                        <div class="bottom-title">
                            <h1 class="title">Careers</h1>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <!-- rts footer area start -->

    <!-- ================= CAREERS SECTION START ================= -->
<section class="careers-section" id="careers">
    <div class="container">

        <div class="row align-items-end careers-heading">
            <div class="col-lg-7">
                <span class="careers-label">CAREERS & OPPORTUNITIES</span>
                <h2 class="careers-title">
                    Build your future.<br>
                    <span>Grow with us.</span>
                </h2>
            </div>

            <div class="col-lg-5">
                <p class="careers-description">
                    Be part of a team that believes in meaningful work,
                    innovation and building a better future. Explore our
                    opportunities and take the next step in your career.
                </p>
            </div>
        </div>

        <div class="careers-list">

            <!-- Opening 1 -->
            <div class="career-card row align-items-center">
                <div class="col-lg-6">
                    <span class="job-tag">FULL-TIME</span>
                    <h3>Sales Executive</h3>
                    <p>Build client relationships, understand customer
                    requirements and help buyers find the right property.</p>
                </div>

                <div class="col-lg-3 career-meta">
                    <p><i class="fa fa-map-marker-alt"></i> Pune, Maharashtra</p>
                    <p><i class="fa fa-briefcase"></i> 1–3 Years Experience</p>
                </div>

                <div class="col-lg-3 career-action">
                    <button type="button" class="apply-btn"
                        data-bs-toggle="modal"
                        data-bs-target="#applyModal"
                        data-position="Sales Executive">
                        Apply Now <span>↗</span>
                    </button>
                </div>
            </div>

            <!-- Opening 2 -->
            <div class="career-card row align-items-center">
                <div class="col-lg-6">
                    <span class="job-tag">FULL-TIME</span>
                    <h3>Digital Marketing Executive</h3>
                    <p>Support digital campaigns, social media activities,
                    lead generation and online brand growth.</p>
                </div>

                <div class="col-lg-3 career-meta">
                    <p><i class="fa fa-map-marker-alt"></i> Pune, Maharashtra</p>
                    <p><i class="fa fa-briefcase"></i> 1–3 Years Experience</p>
                </div>

                <div class="col-lg-3 career-action">
                    <button type="button" class="apply-btn"
                        data-bs-toggle="modal"
                        data-bs-target="#applyModal"
                        data-position="Digital Marketing Executive">
                        Apply Now <span>↗</span>
                    </button>
                </div>
            </div>

            <!-- Opening 3 -->
            <div class="career-card row align-items-center">
                <div class="col-lg-6">
                    <span class="job-tag">FULL-TIME</span>
                    <h3>CRM Executive</h3>
                    <p>Manage customer enquiries, maintain lead records,
                    coordinate follow-ups and support the sales team.</p>
                </div>

                <div class="col-lg-3 career-meta">
                    <p><i class="fa fa-map-marker-alt"></i> Pune, Maharashtra</p>
                    <p><i class="fa fa-briefcase"></i> 1–2 Years Experience</p>
                </div>

                <div class="col-lg-3 career-action">
                    <button type="button" class="apply-btn"
                        data-bs-toggle="modal"
                        data-bs-target="#applyModal"
                        data-position="CRM Executive">
                        Apply Now <span>↗</span>
                    </button>
                </div>
            </div>

        </div>

        <!-- General Application -->
        <div class="careers-bottom">
            <div>
                <h3>Didn't find the right role?</h3>
                <p>We are always happy to connect with talented people.</p>
            </div>

            <button type="button" class="general-apply-btn"
                data-bs-toggle="modal"
                data-bs-target="#applyModal"
                data-position="General Application">
                Submit Your Profile <span>↗</span>
            </button>
        </div>

    </div>
</section>
<!-- ================= CAREERS SECTION END ================= -->


<!-- ================= APPLY NOW MODAL START ================= -->
<div class="modal fade" id="applyModal" tabindex="-1"
    aria-labelledby="applyModalTitle" aria-hidden="true">

    <div class="modal-dialog modal-dialog-centered modal-lg">
        <div class="modal-content careers-modal">

            <div class="modal-header">
                <div>
                    <span class="modal-label">CAREERS AT OUR COMPANY</span>
                    <h4 class="modal-title" id="applyModalTitle">
                        Apply for a Position
                    </h4>
                </div>

                <button type="button" class="btn-close"
                    data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body">
                <p class="modal-description">
                    Fill in your details and share your profile with our team.
                </p>

                <form action="career-submit.php" method="POST"
                    enctype="multipart/form-data" id="careerApplicationForm">

                    <div class="row">

                        <div class="col-md-6 mb-3">
                            <label for="applicantName" class="form-label">
                                Full Name *
                            </label>
                            <input type="text" class="form-control"
                                id="applicantName" name="name"
                                placeholder="Enter your full name" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="applicantEmail" class="form-label">
                                Email Address *
                            </label>
                            <input type="email" class="form-control"
                                id="applicantEmail" name="email"
                                placeholder="Enter your email address" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="applicantPhone" class="form-label">
                                Phone Number *
                            </label>
                            <input type="tel" class="form-control"
                                id="applicantPhone" name="phone"
                                placeholder="Enter your phone number"
                                pattern="[0-9+() -]{8,20}" required>
                        </div>

                        <div class="col-md-6 mb-3">
                            <label for="applicantPosition" class="form-label">
                                Applying For *
                            </label>
                            <select class="form-select" id="applicantPosition"
                                name="position" required>
                                <option value="">Select Position</option>
                                <option value="Sales Executive">Sales Executive</option>
                                <option value="Digital Marketing Executive">
                                    Digital Marketing Executive
                                </option>
                                <option value="CRM Executive">CRM Executive</option>
                                <option value="General Application">
                                    General Application
                                </option>
                            </select>
                        </div>

                        <div class="col-12 mb-3">
                            <label for="applicantResume" class="form-label">
                                Upload Resume * (PDF, DOC, DOCX)
                            </label>
                            <input type="file" class="form-control"
                                id="applicantResume" name="resume"
                                accept=".pdf,.doc,.docx" required>
                            <small class="resume-note">
                                Maximum file size: 5 MB.
                            </small>
                        </div>

                        <div class="col-12 mb-3">
                            <label for="applicantMessage" class="form-label">
                                Message (Optional)
                            </label>
                            <textarea class="form-control"
                                id="applicantMessage" name="message"
                                rows="3"
                                placeholder="Tell us about yourself"></textarea>
                        </div>

                        <div class="col-12">
                            <button type="submit" class="submit-application">
                                Submit Application <span>↗</span>
                            </button>
                        </div>

                    </div>
                </form>
            </div>

        </div>
    </div>
</div>
<!-- ================= APPLY NOW MODAL END ================= -->


    <?php include 'footer.php'; ?>
    <!-- rts footer area end -->


    <div class="grid-line">
        <div class="grid-lines">
            <div class="line"></div>
            <div class="line"></div>
            <div class="line"></div>
            <div class="line"></div>
        </div>
    </div>


    <div id="anywhere-home">
    </div>

    <?php include 'js.php'; ?>
    <script>
document.addEventListener('DOMContentLoaded', function () {
    const applyModal = document.getElementById('applyModal');

    if (!applyModal) return;

    applyModal.addEventListener('show.bs.modal', function (event) {
        const button = event.relatedTarget;
        const position = button ? button.getAttribute('data-position') : '';
        const positionSelect = applyModal.querySelector('#applicantPosition');

        if (positionSelect) {
            positionSelect.value = position || '';
        }
    });

    const resumeInput = document.getElementById('applicantResume');

    resumeInput.addEventListener('change', function () {
        const file = this.files[0];

        if (!file) return;

        const allowedExtension = /\.(pdf|doc|docx)$/i;

        if (!allowedExtension.test(file.name)) {
            alert('Please upload a PDF, DOC or DOCX resume.');
            this.value = '';
            return;
        }

        if (file.size > 5 * 1024 * 1024) {
            alert('Resume size must not exceed 5 MB.');
            this.value = '';
        }
    });

    const applicationForm = document.getElementById('careerApplicationForm');

    applicationForm.addEventListener('submit', function (event) {
        const file = resumeInput.files[0];

        if (file && file.size > 5 * 1024 * 1024) {
            event.preventDefault();
            alert('Resume size must not exceed 5 MB.');
        }
    });
});
</script>

</body>

</html>