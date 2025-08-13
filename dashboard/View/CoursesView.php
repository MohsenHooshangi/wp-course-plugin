<?php //if(isset($_GET['id']) && !empty($_GET['id']) && intval($_GET['id'])): ?>
<!--<p>Form Edit Course</p>-->
<?php //else: ?>


    <div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="dashboard-container dark-light">
            <div class="dashboard-container_header">
                <div class="dashboard_fl_1 d-flex justify-content-between">
                    <h6 class="c-bold font-primary-color"> لیست دورها </h6>
                    <a href="<?php echo site_url('dashboard/courses/add-course') ?>" class="v-btn v-btn-success">افزودن دوره جدید</a>
                </div>
            </div>
            <div class="dashboard-container_body p-4">
                <!-- Basic info -->
                <div class="submit-section">
                    <div class="row">
                        <?php
                        if($courses):
                            foreach ($courses as $course):
                                ?>
                                <div class="col-sm-12 col-md-4 mb-3">
                                    <div class="wcp-course-wrapper position-relative">
                                        <?php
                                        switch ($course->c_type){
                                            case 0:
                                                echo '<span class="v-badge v-badge-success position-absolute">رایگان</span>';
                                                break;
                                            case 1:
                                                echo '<span class="v-badge v-badge-primary position-absolute"> غیر رایگان</span>';
                                                break;
                                        }
                                        ?>

                                        <img src="<?php echo $course->c_thumbnail ?>" alt="" class="img-fluid">
                                       <div class="d-flex justify-content-between align-items-center mt-4">
                                           <a class="mt-3 mb-2" href="<?php echo site_url($course->c_slug); ?>">دوره متخصص <?php echo $course->c_title; ?></a>
                                           <a href="<?php echo site_url('dashboard/courses/edit/').$course->id ?>" class="v-btn v-btn-primary text-center">ویرایش</a>
                                       </div>
                                    </div>
                                </div>
                            <?php endforeach;?>
                        <?php else: ?>
                            <div class="v-alert v-alert-danger">تاکنون دوره ای ایجاد نشده است.</div>
                        <?php endif; ?>


                    </div>
                </div>
                <!-- Basic info -->

            </div>

        </div>
    </div>
</div>
<?php //endif; ?>