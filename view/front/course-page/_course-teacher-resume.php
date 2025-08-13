<div class="single_instructor border">
    <?php $teacher = $Course->find_course_teacher($course->t_id);
    if ($teacher):
        $teacher_resume = Helper::explodeString($teacher->t_desc);
        ?>
        <div class="single_instructor_thumb">
            <?php echo get_avatar($teacher->t_email, 230, '', $teacher->t_fullname, ['class' => 'img-fluid']) ?>
            <!--      <a href="#"><img src="assets/img/user-3.jpg" class="img-fluid" alt=""></a>-->
        </div>
        <div class="single_instructor_caption">
            <h4><a href="#"><?php echo $teacher->t_fullname ?></a></h4>
            <ul class="instructor_info">
                <li><i class="ti-video-camera"></i>72 ویدئو</li>
                <li><i class="ti-control-forward"></i>102 دوره</li>
                <li><i class="ti-user"></i>آپدیت بهمن ماه</li>
            </ul>
            <ul class="lists-3 teacher-resume">
                <?php foreach ($teacher_resume as $resume): ?>
                    <li><?php echo $resume; ?></li>
                <?php endforeach; ?>
            </ul>
            <ul class="social_info">
                <li><a href="<?php echo $teacher->t_facebook ?>"><i class="ti-facebook"></i></a>
                </li>
                <li><a href="<?php echo $teacher->t_twitter ?>"><i class="ti-twitter"></i></a></li>
                <li><a href="<?php echo $teacher->t_linkedin ?>"><i class="ti-linkedin"></i></a>
                </li>
                <li><a href="<?php echo $teacher->t_instagram ?>"><i class="ti-instagram"></i></a>
                </li>
            </ul>
        </div>
    <?php else: ?>
        <div class="alert alert-info">مدرسی برای این دوره یافت نشد!!!</div>
    <?php endif; ?>
</div>