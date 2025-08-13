<?php
function wp_wcp_course_slider(){
    $Course = new Course();
    $Comment = new Comment();
    $courses = $Course->find();
    ?>
    <section class="min-sec">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-lg-12 col-md-12 mb-3">
                    <div class="sec-heading2 sec-heading-flex">
                        <div class="sec-left">
                            <h3>دوره های آموزشی</h3>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 p-0">
                    
                    <div class="arrow_slide three_slide arrow_middle" dir="rtl">
                        <!-- Single Slide -->
                        <?php
                        if($courses):
                            foreach ($courses as $course):
                        ?>
                        <div class="singles_items">
                            <div class="education_block_grid style_2">
                                <div class="education_block_thumb n-shadow">
                                    <a href="<?php echo site_url($course->c_slug) ?>"><img src="<?php echo $course->c_thumbnail ?>" class="img-fluid" alt=""></a>
                                    <div class="cources_price bg-warning text-white"><?php echo $course->c_type == 1 ? rtrim(number_format($course->c_price),'0,'). 'میلیون' : $Course->course_type($course->c_type) ?></div>
                                </div>
                                
                                <div class="education_block_body">
                                    <h4 class="bl-title"><a href="<?php echo site_url($course->c_slug) ?>"><?php echo $course->c_title ?></a></h4>
                                    <p style="color:#8d8d8d"><?php echo mb_substr($course->c_title_desc,'0','200','UTF-8').'...' ?></p>
                                </div>
                                <div class="cources_info_style3">
                                    <ul>
                                      
                                        <li><i class="ti-user ml-2"></i><span><?php echo $Course->count_course_student($course->c_slug) ?></span> دانشجو</li>
                                        <li><i class="ti-time ml-2"></i><span><?php echo $Course->get_course_meta($course->c_slug,'c_duration',true);?></span>ساعت </li>
                                        <li><i class="ti-star text-warning ml-2"></i><span><?php echo rtrim(ceil($Comment->comment_rate_avg($course->c_slug)))?></span> امتیاز</li>
                                    </ul>
                                </div>
                                
                                <div class="education_block_footer">
                                    <div class="education_block_author">
                                        <div class="path-img"><?php echo get_avatar($course->t_id,35, get_userdata($course->t_id)->display_name) ?></div>
                                        <h5><a href="instructor-detail.html"><?php echo get_userdata($course->t_id)->display_name?></a></h5>
                                    </div>
                                    <div class="foot_lecture"><i class="ti-control-skip-forward ml-2"></i><span><?php echo $Course->count_teacher_course($course->t_id) ?></span> دوره آموزشی</div>
                                </div>
                            </div>
                        </div>
                        <?php endforeach; ?>
                        <?php else: ?>
                        <div class="alert alert-info">تاکنون دوره ای منتشر نشده است!</div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </section>
<?php
}
add_shortcode('course-slider','wp_wcp_course_slider');