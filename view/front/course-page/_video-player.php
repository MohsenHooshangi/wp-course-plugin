<div class="property_video xl my-5">
    <video class="course-video-player" width="100%" height="auto" controls
           style="border-radius: 20px">
        <source class="video-source" src="<?php echo $course->c_demo ?>" type="video/mp4">
    </video>
    <div class="instructor_over_info">
        <ul>
            <li>
                <div class="ins_info">
                    <div class="ins_info_thumb">
                        <img src="assets/img/user-8.jpg" class="img-fluid" alt=""/>
                    </div>
                    <div class="ins_info_caption">
                        <span>مدرس : </span>
                        <span><?php echo $course_meta->t_name ?></span>
                    </div>
                </div>
            </li>
            <!-- <li>
                 <span>دسته بندی</span>
                 طراحی سایت
             </li>-->
            <!-- <li>
                 <span>امتیاز</span>
                 <div class="eds_rate">
                     4.2
                     <div class="eds_rating">
                         <i class="fas fa-star filled"></i>
                         <i class="fas fa-star filled"></i>
                         <i class="fas fa-star filled"></i>
                         <i class="fas fa-star filled"></i>
                         <i class="fas fa-star"></i>
                     </div>
                 </div>
             </li>-->
        </ul>
    </div>

</div>
