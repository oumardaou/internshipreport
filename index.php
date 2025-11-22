<!doctype html>
<html lang="en">

<head>
    <!-- Title Tag -->
    <title>Skills Bridge - Empowering Your Career</title>

    <!-- Basic Meta Tags -->
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description"
          content="Skills Bridge empowers individuals through skill development and job opportunities. Connect with us to enhance your career!">
    <meta name="keywords" content="Skills Bridge, career development, job opportunities, training programs, Rwanda">
    <meta name="author" content="Skills Bridge">
    <link rel="canonical" href="https://www.skillsbridge.rw/">
    <link rel="shortcut icon" href="assets/images/favicon.png">

    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="Skills Bridge - Empowering Your Career"/>
    <meta property="og:description"
          content="Join Skills Bridge for access to training programs and job opportunities that will help you thrive in your career."/>
    <meta property="og:image" content="https://www.skillsbridge.rw/assets/images/social-share-image.png"/>
    <meta property="og:url" content="https://www.skillsbridge.rw/"/>
    <meta property="og:type" content="website"/>
    <meta property="og:site_name" content="Skills Bridge"/>

    <!-- Twitter Card Meta Tags -->
    <meta name="twitter:card" content="summary_large_image"/>
    <meta name="twitter:title" content="Skills Bridge - Empowering Your Career"/>
    <meta name="twitter:description"
          content="Join Skills Bridge for access to training programs and job opportunities that will help you thrive in your career."/>
    <meta name="twitter:image" content="https://www.skillsbridge.rw/assets/images/social-share-image.png"/>
    <meta name="twitter:url" content="https://www.skillsbridge.rw/"/>
    <meta name="twitter:site" content="@YourTwitterHandle"/> <!-- Replace with your Twitter handle -->Ò


    <!-- App favicon -->
    <link rel="icon" href="assets/images/favicon.png" type="image/png">

    <!-- Choise Css -->
    <link rel="stylesheet" href="assets/libs/choices.js/public/assets/styles/choices.min.css">

    <!-- Swiper Css -->
    <link rel="stylesheet" href="assets/libs/swiper/swiper-bundle.min.css">

    <!-- Bootstrap Css -->
    <link href="assets/css/bootstrap.min.css" id="bootstrap-style" rel="stylesheet"/>
    <!-- Icons Css -->
    <link href="assets/css/icons.min.css" rel="stylesheet"/>
    <!-- App Css-->
    <link href="assets/css/app.min.css" id="app-style" rel="stylesheet"/>
    <!--Custom Css-->

</head>

<?php
session_start();
require_once __DIR__ . '/config/db.php';
$application_success = null;
$application_error = null;
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['opportunity_id'])) {
    $redirect_after_apply = false;
    if (!isset($_SESSION['user_id'])) {
        $_SESSION['apply_error'] = 'Please log in to apply for opportunities.';
        header('Location: login.php');
        exit;
    }
    $opp_id = intval($_POST['opportunity_id']);
    $cover_letter = trim($_POST['cover_letter'] ?? '');
    $user_id = intval($_SESSION['user_id']);
    $resume_path = null;
    // Handle file upload
    if (isset($_FILES['resume']) && $_FILES['resume']['error'] === UPLOAD_ERR_OK) {
        $upload_dir = __DIR__ . '/uploads/resumes/';
        if (!is_dir($upload_dir)) mkdir($upload_dir, 0777, true);
        $ext = pathinfo($_FILES['resume']['name'], PATHINFO_EXTENSION);
        $filename = 'resume_' . uniqid() . '.' . $ext;
        $target = $upload_dir . $filename;
        if (move_uploaded_file($_FILES['resume']['tmp_name'], $target)) {
            $resume_path = 'uploads/resumes/' . $filename;
        }
    }
    // Insert application
    $stmt = $conn->prepare("INSERT INTO applications (opportunity_id, user_id, cover_letter, resume_path, created_at) VALUES (?, ?, ?, ?, NOW())");
    $stmt->bind_param('iiss', $opp_id, $user_id, $cover_letter, $resume_path);
    if ($stmt->execute()) {
        header('Location: index.php?applied=1');
        exit;
    } else {
        $application_error = 'Failed to submit application. Please try again.';
    }
    $stmt->close();
}
?>
<body>
<?php if (isset($_GET['applied']) && $_GET['applied'] == 1): ?>
    <div class="alert alert-success alert-dismissible fade show text-center" role="alert" style="margin-bottom:0;">
        <i class="uil uil-check-circle"></i> Your application has been submitted successfully!
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>
<!--start page Loader -->
<div id="preloader">
    <div id="status">
        <ul>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
            <li></li>
        </ul>
    </div>
</div>
<!--end page Loader -->

<!-- Begin page -->
<div>

    <?php require("templates/header.php"); ?>
<?php
require_once __DIR__ . '/config/db.php';
$opportunities = [];
$user_applications = [];
if (isset($_SESSION['user_id'])) {
    $user_id = intval($_SESSION['user_id']);
    $app_res = $conn->query("SELECT opportunity_id FROM applications WHERE user_id = $user_id");
    if ($app_res) {
        while ($app_row = $app_res->fetch_assoc()) {
            $user_applications[] = $app_row['opportunity_id'];
        }
    }
}
$sql = "SELECT o.*, c.company_name, c.logo FROM opportunities o JOIN companies c ON o.company_id = c.id ORDER BY o.created_at DESC LIMIT 12";
$res = $conn->query($sql);
if ($res) {
    while ($row = $res->fetch_assoc()) {
        $opportunities[] = $row;
    }
}
?>

    <div class="main-content">

        <div class="page-content">

            <!-- START HOME -->
            <!-- START HOME -->
            <section class="bg-home" id="home">
                <div class="bg-overlay"></div>
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-8">
                            <div class="text-center text-white mb-5">
                                <h1 class="display-5 fw-semibold mb-3">Empowering Communities with <span
                                            class="text-warning fw-bold">Targeted Training</span> and Job Connections.
                                </h1>
                                <p class="fs-17">Bridge the gap between skills and opportunities with practical
                                    training, career support, and direct connections to employers.</p>
                            </div>
                        </div>
                        <!--end col-->
                    </div>
                    <!--end row-->
                    <form action="#">
                        <div class="registration-form">
                            <div class="row g-0">
                                <div class="col-lg-3">
                                    <div class="filter-search-form filter-border mt-3 mt-lg-0">
                                        <i class="uil uil-briefcase-alt"></i>
                                        <input type="search" id="job-title" class="form-control filter-input-box"
                                               placeholder="Skill, Employer, or Training...">
                                    </div>
                                </div><!--end col-->
                                <div class="col-lg-3">
                                    <div class="filter-search-form filter-border mt-3 mt-lg-0">
                                        <i class="uil uil-map-marker"></i>
                                        <select class="form-select" data-trigger name="choices-single-location"
                                                id="choices-single-location" aria-label="Default select example">
                                            <option value="RW">Rwanda</option>
                                        </select>
                                    </div>
                                </div><!--end col-->
                                <div class="col-lg-3">
                                    <div class="filter-search-form mt-3 mt-lg-0">
                                        <i class="uil uil-clipboard-notes"></i>
                                        <select class="form-select" data-trigger name="choices-single-categories"
                                                id="choices-single-categories" aria-label="Default select example">
                                            <option value="4">Digital Literacy</option>
                                            <option value="1">Coding</option>
                                            <option value="3">Soft Skills</option>
                                            <option value="5">Entrepreneurship</option>
                                        </select>
                                    </div>
                                </div><!--end col-->
                                <div class="col-lg-3">
                                    <div class="mt-3 mt-lg-0 h-100">
                                        <button class="btn btn-primary submit-btn w-100 h-100" type="submit"><i
                                                    class="uil uil-search me-1"></i> Find Opportunity
                                        </button>
                                    </div>
                                </div><!--end col-->
                            </div><!--end row-->
                        </div><!--end container-->
                    </form>

                    <div class="row">
                        <div class="col-lg-12">
                            <ul class="treding-keywords list-inline mb-0 text-white-50 mt-4 mt-lg-3 text-center">
                                <li class="list-inline-item text-white"><i
                                            class="mdi mdi-tag-multiple-outline text-warning fs-18"></i> Trending
                                    Keywords:
                                </li>
                                <li class="list-inline-item"><a href="javascript:void(0)">Digital Literacy,</a></li>
                                <li class="list-inline-item"><a href="javascript:void(0)">Coding,</a></li>
                                <li class="list-inline-item"><a href="javascript:void(0)">Soft Skills,</a></li>
                                <li class="list-inline-item"><a href="javascript:void(0)">Entrepreneurship</a></li>
                            </ul>
                        </div>
                        <!--end col-->
                    </div>
                    <!--end row-->
                </div>
                <!--end container-->
            </section>
            <!-- End Home -->

            <!-- End Home -->

            <!-- START SHAPE -->
            <div class="position-relative">
                <div class="shape">
                    <svg xmlns="http://www.w3.org/2000/svg" version="1.1" width="1440" height="150"
                         preserveAspectRatio="none" viewBox="0 0 1440 220">
                        <g mask="url(&quot;#SvgjsMask1004&quot;)" fill="none">
                            <path d="M 0,213 C 288,186.4 1152,106.6 1440,80L1440 250L0 250z"
                                  fill="rgba(255, 255, 255, 1)"></path>
                        </g>
                        <defs>
                            <mask id="SvgjsMask1004">
                                <rect width="1440" height="250" fill="#ffffff"></rect>
                            </mask>
                        </defs>
                    </svg>
                </div>
            </div>
            <!-- END SHAPE -->

            <!-- START CATEGORY -->
            <!-- START CATEGORY -->
            <section class="section">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-6">
                            <div class="section-title text-center">
                                <h3 class="title">Browse Training and Career Categories</h3>
                                <p class="text-muted">Explore opportunities to develop practical skills, gain
                                    certifications, and connect with employers in your desired field.</p>
                            </div>
                        </div>
                        <!--end col-->
                    </div>
                    <!--end row-->
                    <div class="row">
                        <div class="col-lg-3 col-md-6 mt-4 pt-2">
                            <div class="popu-category-box rounded text-center">
                                <div class="popu-category-icon icons-md">
                                    <i class="uim uim-layers-alt"></i>
                                </div>
                                <div class="popu-category-content mt-4">
                                    <a href="javascript:void(0)" class="text-dark stretched-link">
                                        <h5 class="fs-18">Digital Literacy</h5>
                                    </a>
                                    <p class="text-muted mb-0">2024 Participants</p>
                                </div>
                            </div><!--end popu-category-box-->
                        </div>
                        <!--end col-->
                        <div class="col-lg-3 col-md-6 mt-4 pt-2">
                            <div class="popu-category-box rounded text-center">
                                <div class="popu-category-icon icons-md">
                                    <i class="uim uim-airplay"></i>
                                </div>
                                <div class="popu-category-content mt-4">
                                    <a href="#" class="text-dark stretched-link">
                                        <h5 class="fs-18">Coding</h5>
                                    </a>
                                    <p class="text-muted mb-0">1250 Participants</p>
                                </div>
                            </div><!--end popu-category-box-->
                        </div>
                        <!--end col-->
                        <div class="col-lg-3 col-md-6 mt-4 pt-2">
                            <div class="popu-category-box rounded text-center">
                                <div class="popu-category-icon icons-md">
                                    <i class="uim uim-bag"></i>
                                </div>
                                <div class="popu-category-content mt-4">
                                    <a href="#" class="text-dark stretched-link">
                                        <h5 class="fs-18">Soft Skills</h5>
                                    </a>
                                    <p class="text-muted mb-0">802 Participants</p>
                                </div>
                            </div><!--end popu-category-box-->
                        </div>
                        <!--end col-->
                        <div class="col-lg-3 col-md-6 mt-4 pt-2">
                            <div class="popu-category-box rounded text-center">
                                <div class="popu-category-icon icons-md">
                                    <i class="uim uim-user-md"></i>
                                </div>
                                <div class="popu-category-content mt-4">
                                    <a href="#" class="text-dark stretched-link">
                                        <h5 class="fs-18">Entrepreneurship</h5>
                                    </a>
                                    <p class="text-muted mb-0">577 Participants</p>
                                </div>
                            </div><!--end popu-category-box-->
                        </div>
                        <!--end col-->
                        <div class="col-lg-3 col-md-6 mt-4 pt-2">
                            <div class="popu-category-box rounded text-center">
                                <div class="popu-category-icon icons-md">
                                    <i class="uim uim-hospital"></i>
                                </div>
                                <div class="popu-category-content mt-4">
                                    <a href="#" class="text-dark stretched-link">
                                        <h5 class="fs-18">Career Growth</h5>
                                    </a>
                                    <p class="text-muted mb-0">285 Participants</p>
                                </div>
                            </div><!--end popu-category-box-->
                        </div>
                        <!--end col-->
                        <div class="col-lg-3 col-md-6 mt-4 pt-2">
                            <div class="popu-category-box rounded text-center">
                                <div class="popu-category-icon icons-md">
                                    <i class="uim uim-telegram-alt"></i>
                                </div>
                                <div class="popu-category-content mt-4">
                                    <a href="#" class="text-dark stretched-link">
                                        <h5 class="fs-18">Business Skills</h5>
                                    </a>
                                    <p class="text-muted mb-0">495 Participants</p>
                                </div>
                            </div><!--end popu-category-box-->
                        </div>
                        <!--end col-->
                        <div class="col-lg-3 col-md-6 mt-4 pt-2">
                            <div class="popu-category-box rounded text-center">
                                <div class="popu-category-icon icons-md">
                                    <i class="uim uim-scenery"></i>
                                </div>
                                <div class="popu-category-content mt-4">
                                    <a href="#" class="text-dark stretched-link">
                                        <h5 class="fs-18">Design & Multimedia</h5>
                                    </a>
                                    <p class="text-muted mb-0">1045 Participants</p>
                                </div>
                            </div><!--end popu-category-box-->
                        </div>
                        <!--end col-->
                        <div class="col-lg-3 col-md-6 mt-4 pt-2">
                            <div class="popu-category-box rounded text-center">
                                <div class="popu-category-icon icons-md">
                                    <i class="uim uim-android-alt"></i>
                                </div>
                                <div class="popu-category-content mt-4">
                                    <a href="#" class="text-dark stretched-link">
                                        <h5 class="fs-18">Rural Empowerment</h5>
                                    </a>
                                    <p class="text-muted mb-0">1516 Participants</p>
                                </div>
                            </div><!--end popu-category-box-->
                        </div>
                        <!--end col-->
                    </div>
                    <!--end row-->
                    <div class="row">
                        <div class="col-lg-12">
                            <div class="mt-5 text-center">
                                <a href="#" class="btn btn-primary btn-hover">Browse All Categories <i
                                            class="uil uil-arrow-right"></i></a>
                            </div>
                        </div><!--end col-->
                    </div><!--end row-->
                </div>
                <!--end container-->
            </section>

            <!-- END CATEGORY -->

            <!-- START JOB-LIST -->
<section class="section bg-light">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-6">
                <div class="section-title text-center mb-4 pb-2">
                    <h4 class="title">New & Random Opportunities</h4>
                    <p class="text-muted mb-1">Explore the latest and most exciting opportunities available now.</p>
                </div>
            </div><!--end col-->
        </div><!--end row-->
        <div class="row g-4">
            <?php if (count($opportunities) === 0): ?>
                <div class="col-12">
                    <div class="alert alert-info text-center">No opportunities available at the moment. Please check back later!</div>
                </div>
            <?php endif; ?>
            <?php foreach ($opportunities as $opp): ?>
                <div class="col-md-6 col-lg-4">
                    <div class="card h-100 shadow-sm border-0">
                        <div class="card-body d-flex flex-column">
                            <div class="d-flex align-items-center mb-3">
                                <?php if (!empty($opp['logo'])): ?>
                                    <img src="<?php echo htmlspecialchars($opp['logo']); ?>" alt="<?php echo htmlspecialchars($opp['company_name']); ?> Logo" class="me-2" style="width:40px;height:40px;object-fit:cover;border-radius:50%;background:#f4f4f4;">
                                <?php else: ?>
                                    <div style="width:40px;height:40px;background:#eee;border-radius:50%;" class="me-2"></div>
                                <?php endif; ?>
                                <div>
                                    <span class="fw-semibold text-primary"><?php echo htmlspecialchars($opp['company_name']); ?></span><br>
                                    <span class="badge bg-secondary text-uppercase" style="font-size:0.8em;"><?php echo htmlspecialchars($opp['type']); ?></span>
                                </div>
                            </div>
                            <h5 class="card-title mb-2"><?php echo htmlspecialchars($opp['title']); ?></h5>
                            <div class="mb-2 text-muted" style="font-size:0.96em;">
                                <i class="mdi mdi-map-marker"></i> <?php echo htmlspecialchars($opp['location']); ?>
                                &nbsp;|&nbsp;
                                <i class="mdi mdi-clock-outline"></i> <?php echo htmlspecialchars($opp['employment_type']); ?>
                                &nbsp;|&nbsp;
                                <i class="mdi mdi-laptop"></i> <?php echo htmlspecialchars($opp['work_mode']); ?>
                            </div>
                            <div class="mb-3" style="min-height:60px;">
                                <?php echo htmlspecialchars(mb_strimwidth(strip_tags($opp['description']), 0, 110, '...')); ?>
                            </div>
                            <div class="mt-auto d-flex justify-content-between align-items-end">
                                <?php if (!empty($opp['salary'])): ?>
                                    <span class="text-success fw-semibold"><i class="mdi mdi-cash"></i> <?php echo htmlspecialchars($opp['salary']); ?></span>
                                <?php endif; ?>
                                <?php if (isset($_SESSION['user_id']) && in_array($opp['id'], $user_applications)): ?>
    <button class="btn btn-secondary btn-sm" disabled>Already Applied</button>
<?php else: ?>
    <button class="btn btn-primary btn-sm apply-btn" data-opp-id="<?php echo $opp['id']; ?>" data-opp-title="<?php echo htmlspecialchars($opp['title']); ?>">Apply</button>
<?php endif; ?>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
<!-- END JOB-LIST -->
                

            <!-- START PROCESS -->
            <section class="section">
                <div class="container">
                    <div class="row align-items-center">
                        <div class="col-lg-6">
                            <div class="section-title me-5">
                                <h3 class="title">How It Works</h3>
                                <p class="text-muted">Discover opportunities with a simple, seamless process designed to
                                    connect you with the right resources and support.</p>
                                <div class="process-menu nav flex-column nav-pills" id="v-pills-tab" role="tablist"
                                     aria-orientation="vertical">
                                    <a class="nav-link active" id="v-pills-home-tab" data-bs-toggle="pill"
                                       href="#v-pills-home" role="tab" aria-controls="v-pills-home"
                                       aria-selected="true">
                                        <div class="d-flex">
                                            <div class="number flex-shrink-0">
                                                1
                                            </div>
                                            <div class="flex-grow-1 text-start ms-3">
                                                <h5 class="fs-18">Register an Account</h5>
                                                <p class="text-muted mb-0">Sign up to access tailored opportunities,
                                                    training programs, and resources designed to enhance your career
                                                    journey.</p>
                                            </div>
                                        </div>
                                    </a>
                                    <a class="nav-link" id="v-pills-profile-tab" data-bs-toggle="pill"
                                       href="#v-pills-profile" role="tab" aria-controls="v-pills-profile"
                                       aria-selected="false">
                                        <div class="d-flex">
                                            <div class="number flex-shrink-0">
                                                2
                                            </div>
                                            <div class="flex-grow-1 text-start ms-3">
                                                <h5 class="fs-18">Explore Opportunities</h5>
                                                <p class="text-muted mb-0">Browse a variety of job openings, training
                                                    programs, and entrepreneurial opportunities tailored to your
                                                    needs.</p>
                                            </div>
                                        </div>
                                    </a>
                                    <a class="nav-link" id="v-pills-messages-tab" data-bs-toggle="pill"
                                       href="#v-pills-messages" role="tab" aria-controls="v-pills-messages"
                                       aria-selected="false">
                                        <div class=" d-flex">
                                            <div class="number flex-shrink-0">
                                                3
                                            </div>
                                            <div class="flex-grow-1 text-start ms-3">
                                                <h5 class="fs-18">Apply or Enroll</h5>
                                                <p class="text-muted mb-0">Submit your applications or enroll in
                                                    training programs to advance your career and achieve your goals.</p>
                                            </div>
                                        </div>
                                    </a>
                                </div>
                            </div>
                        </div><!--end col-->
                        <div class="col-lg-6">
                            <div class="tab-content" id="v-pills-tabContent">
                                <div class="tab-pane fade show active" id="v-pills-home" role="tabpanel"
                                     aria-labelledby="v-pills-home-tab">
                                    <img src="assets/images/process-01.png" alt="" class="img-fluid">
                                </div>
                                <div class="tab-pane fade" id="v-pills-profile" role="tabpanel"
                                     aria-labelledby="v-pills-profile-tab">
                                    <img src="assets/images/process-02.png" alt="" class="img-fluid">
                                </div>
                                <div class="tab-pane fade" id="v-pills-messages" role="tabpanel"
                                     aria-labelledby="v-pills-messages-tab">
                                    <img src="assets/images/process-03.png" alt="" class="img-fluid">
                                </div>
                            </div>
                        </div>
                    </div> <!--end row-->
                </div><!--end container-->
            </section>
            <!-- END PROCESS -->


            <!--START CTA-->
            <section class="section bg-light">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-7">
                            <div class="text-center">
                                <h2 class="text-primary mb-4">Browse Our <span
                                            class="text-warning fw-bold">5,000+</span> Latest Opportunities</h2>
                                <p class="text-muted">Explore a variety of opportunities, including job openings,
                                    training programs, and entrepreneurial support, tailored to help you succeed.</p>
                                <div class="mt-4 pt-2">
                                    <a href="javascript:void(0)" class="btn btn-primary btn-hover">Get Started Now <i
                                                class="uil uil-rocket align-middle ms-1"></i></a>
                                </div>
                            </div>
                        </div><!--end col-->
                    </div><!--end row-->
                </div><!--end container-->
            </section>
            <!--END CTA-->

            <!-- START TESTIMONIAL -->
            <section class="section">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-6">
                            <div class="section-title text-center mb-4 pb-2">
                                <h3 class="title mb-3">Success Stories</h3>
                                <p class="text-muted">Hear from individuals who have transformed their careers and lives
                                    through Skills Bridge opportunities.</p>
                            </div>
                        </div>
                        <!--end col-->
                    </div>
                    <!--end row-->
                    <div class="row justify-content-center">
                        <div class="col-lg-10">
                            <div class="swiper testimonialSlider pb-5">
                                <div class="swiper-wrapper">
                                    <div class="swiper-slide">
                                        <div class="card testi-box">
                                            <div class="card-body">
                                                <div class="mb-4">
                                                    <img src="https://ui-avatars.com/api/?name=Alice+Mutesi&background=5F59C3&color=fff&rounded=true"
                                                         height="50" alt="">
                                                </div>
                                                <p class="testi-content lead text-muted mb-4">"Skills Bridge helped me
                                                    gain digital literacy skills, which were essential for securing my
                                                    first job. The training was practical and life-changing."</p>
                                                <h5 class="mb-0">Alice Mutesi</h5>
                                                <p class="text-muted mb-0">Digital Marketing Specialist</p>
                                            </div>
                                        </div>
                                    </div><!--end swiper-slide-->
                                    <div class="swiper-slide">
                                        <div class="card testi-box">
                                            <div class="card-body">
                                                <div class="mb-4">
                                                    <img src="https://ui-avatars.com/api/?name=Jean+Niyonzima&background=5F59C3&color=fff&rounded=true"
                                                         height="50" alt="">
                                                </div>
                                                <p class="testi-content lead text-muted mb-4">"Thanks to Skills Bridge,
                                                    I gained the confidence and skills to start my own small business.
                                                    Their entrepreneurial training was invaluable."</p>
                                                <h5 class="mb-0">Jean Claude Niyonzima</h5>
                                                <p class="text-muted mb-0">Small Business Owner</p>
                                            </div>
                                        </div>
                                    </div><!--end swiper-slide-->
                                    <div class="swiper-slide">
                                        <div class="card testi-box">
                                            <div class="card-body">
                                                <div class="mb-4">
                                                    <img src="https://ui-avatars.com/api/?name=Emmanuel+Habimana&background=5F59C3&color=fff&rounded=true"
                                                         height="50" alt="">
                                                </div>
                                                <p class="testi-content lead text-muted mb-4">"The coding training from
                                                    Skills Bridge equipped me with high-demand skills, leading to an
                                                    amazing job opportunity in tech."</p>
                                                <h5 class="mb-0">Emmanuel Habimana</h5>
                                                <p class="text-muted mb-0">Software Developer</p>
                                            </div>
                                        </div>
                                    </div><!--end swiper-slide-->
                                </div>
                                <!--end swiper-wrapper-->
                                <div class="swiper-pagination"></div>
                            </div>
                            <!--end swiper-container  -->
                        </div>
                        <!--end col-->
                    </div>
                    <!--end row-->
                </div>
            </section>
            <!-- END TESTIMONIAL -->

            <!-- START BLOG -->
            <section class="section bg-light">
                <div class="container">
                    <div class="row justify-content-center">
                        <div class="col-lg-6">
                            <div class="section-title text-center mb-5">
                                <h3 class="title mb-3">Quick Career Tips</h3>
                                <p class="text-muted">Get insights and advice to navigate your career journey, from job
                                    hunting to skill development and beyond.</p>
                            </div>
                        </div>
                        <!--end col-->
                    </div>
                    <!--end row-->
                    <div class="row">
                        <div class="col-lg-4 col-md-6">
                            <div class="blog-box card p-2 mt-3">
                                <div class="blog-img position-relative overflow-hidden">
                                    <img src="assets/images/blog/img-01.jpg" alt="" class="img-fluid">
                                    <div class="bg-overlay"></div>
                                    <div class="author">
                                        <p class="mb-0"><i class="mdi mdi-account text-light"></i> <a
                                                    href="javascript:void(0)"
                                                    class="text-light user">Alice Mutesi</a></p>
                                        <p class="text-light mb-0 date"><i class="mdi mdi-calendar-check"></i> 01
                                            October, 2024</p>
                                    </div>
                                    <div class="likes">
                                        <ul class="list-unstyled mb-0">
                                            <li class="list-inline-item"><a href="javascript:void(0)"
                                                                            class="text-white"><i
                                                            class="mdi mdi-heart-outline me-1"></i> 56</a></li>
                                            <li class="list-inline-item"><a href="javascript:void(0)"
                                                                            class="text-white"><i
                                                            class="mdi mdi-comment-outline me-1"></i> 12</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <a href="blog-details.html" class="primary-link">
                                        <h5 class="fs-17">Top 5 Skills Employers Are Looking For</h5>
                                    </a>
                                    <p class="text-muted">Learn the most in-demand skills that will make your profile
                                        stand out in a competitive job market.</p>
                                    <a href="blog-details.html" class="form-text text-primary">Read more <i
                                                class="mdi mdi-chevron-right align-middle"></i></a>
                                </div>
                            </div><!--end blog-box-->
                        </div><!--end col-->

                        <div class="col-lg-4 col-md-6">
                            <div class="blog-box card p-2 mt-3">
                                <div class="blog-img position-relative overflow-hidden">
                                    <img src="assets/images/blog/img-02.jpg" alt="" class="img-fluid">
                                    <div class="bg-overlay"></div>
                                    <div class="author">
                                        <p class="mb-0"><i class="mdi mdi-account text-light"></i> <a
                                                    href="javascript:void(0)"
                                                    class="text-light user">Jean Claude Niyonzima</a></p>
                                        <p class="text-light mb-0 date"><i class="mdi mdi-calendar-check"></i> 20
                                            September, 2024</p>
                                    </div>
                                    <div class="likes">
                                        <ul class="list-unstyled mb-0">
                                            <li class="list-inline-item"><a href="javascript:void(0)"
                                                                            class="text-white"><i
                                                            class="mdi mdi-heart-outline me-1"></i> 74</a></li>
                                            <li class="list-inline-item"><a href="javascript:void(0)"
                                                                            class="text-white"><i
                                                            class="mdi mdi-comment-outline me-1"></i> 18</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <a href="blog-details.html" class="primary-link">
                                        <h5 class="fs-17">How to Start and Grow Your Own Business</h5>
                                    </a>
                                    <p class="text-muted">Practical tips on launching and managing a successful small
                                        business in underserved areas.</p>
                                    <a href="blog-details.html" class="form-text text-primary">Read more <i
                                                class="mdi mdi-chevron-right align-middle"></i></a>
                                </div>
                            </div><!--end blog-box-->
                        </div><!--end col-->

                        <div class="col-lg-4 col-md-6">
                            <div class="blog-box card p-2 mt-3">
                                <div class="blog-img position-relative overflow-hidden">
                                    <img src="assets/images/blog/img-03.jpg" alt="" class="img-fluid">
                                    <div class="bg-overlay"></div>
                                    <div class="author">
                                        <p class="mb-0"><i class="mdi mdi-account text-light"></i> <a
                                                    href="javascript:void(0)"
                                                    class="text-light user">Emmanuel Habimana</a></p>
                                        <p class="text-light mb-0 date"><i class="mdi mdi-calendar-check"></i> 12
                                            August, 2024</p>
                                    </div>
                                    <div class="likes">
                                        <ul class="list-unstyled mb-0">
                                            <li class="list-inline-item"><a href="javascript:void(0)"
                                                                            class="text-white"><i
                                                            class="mdi mdi-heart-outline me-1"></i> 92</a></li>
                                            <li class="list-inline-item"><a href="javascript:void(0)"
                                                                            class="text-white"><i
                                                            class="mdi mdi-comment-outline me-1"></i> 27</a></li>
                                        </ul>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <a href="blog-details.html" class="primary-link">
                                        <h5 class="fs-17">Steps to Becoming a Software Developer</h5>
                                    </a>
                                    <p class="text-muted">A guide to building a career in tech, starting from coding
                                        basics to landing your first job.</p>
                                    <a href="blog-details.html" class="form-text text-primary">Read more <i
                                                class="mdi mdi-chevron-right align-middle"></i></a>
                                </div>
                            </div><!--end blog-box-->
                        </div><!--end col-->
                    </div>
                    <!--end row-->
                </div>
                <!--end container-->
            </section>
            <!-- END BLOG -->


            <!-- START CLIENT -->
            <div class="py-4">
                <div class="container">
                    <div class="row">
                        <div class="col-lg-2">
                            <div class="text-center p-3">
                                <a href="javascript:void(0)" data-bs-toggle="tooltip" data-bs-placement="top" title=""
                                   data-bs-original-title="HANGA HUBS">
                                    <img src="assets/images/logo/logo-01.png" alt="" class="img-fluid">
                                </a>
                            </div>
                        </div>
                        <!--end col-->
                        <div class="col-lg-2">
                            <div class="text-center p-3">
                                <a href="javascript:void(0)" data-bs-toggle="tooltip" data-bs-placement="top" title=""
                                   data-bs-original-title="RISA">
                                    <img src="assets/images/logo/logo-02.jpg" alt="" class="img-fluid">
                                </a>
                            </div>
                        </div>
                        <!--end col-->
                        <div class="col-lg-2">
                            <div class="text-center p-3">
                                <a href="javascript:void(0)" data-bs-toggle="tooltip" data-bs-placement="top" title=""
                                   data-bs-original-title="ICT Chamber">
                                    <img src="assets/images/logo/logo-03.png" alt="" class="img-fluid">
                                </a>
                            </div>
                        </div>
                        <!--end col-->
                        <div class="col-lg-2">
                            <div class="text-center p-3">
                                <a href="javascript:void(0)" data-bs-toggle="tooltip" data-bs-placement="top" title=""
                                   data-bs-original-title="KLAB Rwanda">
                                    <img src="assets/images/logo/logo-04.png" alt="" class="img-fluid">
                                </a>
                            </div>
                        </div>

                        <!--end col-->
                        <div class="col-lg-2">
                            <div class="text-center p-3">
                                <a href="javascript:void(0)" data-bs-toggle="tooltip" data-bs-placement="top" title=""
                                   data-bs-original-title="250 Startups">
                                    <img src="assets/images/logo/logo-05.png" alt="" class="img-fluid">
                                </a>
                            </div>
                        </div>

                    </div>
                    <!--end row-->
                </div>
                <!--end container-->
            </div>
            <!-- END CLIENT -->

            <!-- START APPLY MODAL -->
            <div class="modal fade" id="applyNow" tabindex="-1" aria-labelledby="applyNow" aria-hidden="true">
    <input type="hidden" id="modalOppId" value="">

                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content">
                        <form method="post" enctype="multipart/form-data">
<div class="modal-body p-5">
<?php if ($application_success): ?>
    <div class="alert alert-success alert-dismissible fade show text-center" role="alert">
        <i class="uil uil-check-circle"></i> <?php echo $application_success; ?>
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
    <script>
        setTimeout(function() {
            var modal = bootstrap.Modal.getInstance(document.getElementById('applyNow'));
            if (modal) modal.hide();
        }, 1500);
    </script>
<?php endif; ?>
<?php if ($application_success): ?>
    <div class="alert alert-success text-center mb-3"> <?php echo $application_success; ?> </div>
<?php elseif ($application_error): ?>
    <div class="alert alert-danger text-center mb-3"> <?php echo $application_error; ?> </div>
<?php endif; ?>
                            <div class="text-center mb-4">
                                <h5 class="modal-title" id="staticBackdropLabel">Apply For: <span id="modalOppTitle">This Job</span></h5>
                            </div>
                            <div class="position-absolute end-0 top-0 p-3">
                                <button type="button" class="btn-close" data-bs-dismiss="modal"
                                        aria-label="Close"></button>
                            </div>
                            
                            <div class="mb-3">
                                <label for="messageControlTextarea" class="form-label">Message</label>
                                <textarea class="form-control" id="messageControlTextarea" name="cover_letter" rows="4" placeholder="Enter your message"></textarea>
                            </div>
                            <div class="mb-4">
    <label class="form-label" for="inputGroupFile01">Resume Upload</label>
    <input type="file" class="form-control" id="inputGroupFile01" name="resume" required>
</div>
<input type="hidden" name="opportunity_id" id="applyOpportunityId" value="">
<button type="submit" class="btn btn-primary w-100">Send Application</button>
                </div>
            </div><!-- END APPLY MODAL -->

        </div>
        <!-- End Page-content -->

        <?php require("templates/footer.php"); ?>
    </div>
    <!-- end main content-->

</div>
<!-- END layout-wrapper -->
<?php require("templates/footer.php"); ?>   
<!-- JAVASCRIPT -->
<script src="assets/libs/bootstrap/js/bootstrap.bundle.min.js"></script>
<script src="https://unicons.iconscout.com/release/v4.0.0/script/monochrome/bundle.js"></script>


<!-- Choice Js -->
<script src="assets/libs/choices.js/public/assets/scripts/choices.min.js"></script>

<!-- Swiper Js -->
<script src="assets/libs/swiper/swiper-bundle.min.js"></script>

<!-- Job-list Init Js -->
<script src="assets/js/pages/job-list.init.js"></script>

<!-- Switcher Js -->
<script src="assets/js/pages/switcher.init.js"></script>

<script src="assets/js/pages/index.init.js"></script>

<script src="assets/js/app.js"></script>
<!-- Removed broken show.bs.modal handler for Apply modal -->

<script>
// Expose login status from PHP to JS
var isLoggedIn = <?php echo isset($_SESSION['user_id']) ? 'true' : 'false'; ?>;

// Handle Apply button click
function getUrlWithMessage(base, msg) {
    const url = new URL(base, window.location.origin);
    url.searchParams.set('msg', msg);
    return url.toString();
}
document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('.apply-btn').forEach(function(btn) {
        btn.addEventListener('click', function(e) {
            if (!isLoggedIn) {
                e.preventDefault();
                window.location.href = getUrlWithMessage('/login.php', 'Please log in to apply for opportunities.');
                return false;
            } else {
                // Set opportunity data in modal
                var modal = document.getElementById('applyNow');
                if (modal) {
                    var oppIdField = modal.querySelector('input[name=opportunity_id]');
if (oppIdField) oppIdField.value = btn.getAttribute('data-opp-id');
                    var titleSpan = modal.querySelector('.modal-title');
                    if (titleSpan) titleSpan.textContent = 'Apply for ' + btn.getAttribute('data-opp-title');
                }
                // Only show modal, do not prevent default form submit
                var bsModal = new bootstrap.Modal(modal);
                bsModal.show();
            }
        });
    });
});
</script>

</body>
</html>
