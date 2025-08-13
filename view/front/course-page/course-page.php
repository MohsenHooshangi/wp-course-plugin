<?php
function course_page()
{
    $Course = new Course();
    $Comment = new Comment();
    $User = new WCP_User();
    $slug = Helper::getSlug($_SERVER['REQUEST_URI']);
    $course = $Course->find_by_slug($slug);
    $course_meta = $Course->find_course_meta_by_slug($slug);
    $course_references = $Course->find_references($slug);
    
    ?>
    <!-- ============================ Course Header Info End ================================== -->
    <!-- ============================ Page Title Start================================== -->
    <?php include WCP_PLUGIN_VIEW . 'front/course-page/_header.php'; ?>
    <!-- ============================ Page Title End ================================== -->
    <!-- ============================ Course Detail ================================== -->
    <section class="bg-light">
        <div class="container video-section">
            <div class="row">
                <div class="col-lg-8 col-md-8">
                    <?php include WCP_PLUGIN_VIEW . 'front/course-page/_video-player.php'; ?>
                    <!-- Overview -->
                    <?php include WCP_PLUGIN_VIEW . 'front/course-page/_course-desc.php'; ?>
                    
                    <?php include WCP_PLUGIN_VIEW . 'front/course-page/_course-references.php'; ?>
                    <?php include WCP_PLUGIN_VIEW . 'front/course-page/_course-total-rate.php'; ?>
                    <!-- Reviews -->

                    <!-- instructor -->
                    
                    <?php include WCP_PLUGIN_VIEW . 'front/course-page/_course-teacher-resume.php'; ?>

                    <!-- Reviews -->
                    
                    <?php include WCP_PLUGIN_VIEW . 'front/course-page/_course-comments.php'; ?>


                </div>

                <!-- Sidebar -->
                <div class="col-lg-4 col-md-4">
                    <?php include WCP_PLUGIN_VIEW . 'front/course-page/_sidebar-course-price.php'; ?>
                    <?php include WCP_PLUGIN_VIEW . 'front/course-page/_sidebar-course-info.php'; ?>


                </div>

            </div>
        </div>
    </section>
    <!-- ============================================================== -->
    <?php
}

add_shortcode('course-page', 'course_page');
