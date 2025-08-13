
<div class="row">
        <div class="col-lg-12 col-md-12 col-sm-12">
            <div class="dashboard-container dark-light">
                <div class="dashboard-container_header">
                    <div class="dashboard_fl_1 d-flex justify-content-between">
                        <h6 class="c-bold font-primary-color"> مدیریت مدرسین </h6>
                        <a href="<?php echo site_url('dashboard/teachers/add-teacher') ?>" class="v-btn v-btn-success">افزودن مدرس جدید</a>
                    </div>
                </div>
                <div class="dashboard-container_body p-4">
                    <!-- Basic info -->
                    <div class="submit-section">
                        <div class="row">
                            <?php
                            if($teachers):
                                foreach ($teachers as $teacher):
                                    ?>
                                    <div class="col-sm-12 col-md-4 mb-3">
                                        <div class="wcp-course-wrapper position-relative">
                                           <?php echo get_avatar($teacher->t_email,'500','','',[
                                                   'class'=>'img-fluid'
                                           ]) ?>
                                            <div class="d-flex justify-content-between align-items-center mt-4">
                                                <a class="mt-3 mb-2" href="<?php echo site_url($course->c_slug); ?>"> <?php echo $teacher->t_fullname; ?></a>
                                                
                                                <a href="<?php echo site_url('dashboard/courses/edit/').$course->id ?>" class="v-btn v-btn-primary text-center">ویرایش</a>
                                            </div>
                                            <p><?php echo $teacher->t_desc ?></p>
                                        </div>
                                    </div>
                                <?php endforeach;?>
                            <?php else: ?>
                                <div class="v-alert v-alert-danger">تاکنون مدرسی ثبت نشده است.</div>
                            <?php endif; ?>
                        
                        
                        </div>
                    </div>
                    <!-- Basic info -->
                
                </div>
            
            </div>
        </div>
    </div>
<?php //endif; ?>