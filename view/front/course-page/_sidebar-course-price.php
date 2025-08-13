<div class="ed_view_box border my-5">
    
    
    <div class="ed_view_price pl-4">
        <span>قیمت آموزش</span>
        <h2 class="theme-cl d-flex"><span style="font-size: 17px">
                                    <?php
                                    if ($course->c_discount == '0') {
                                        echo number_format($course->c_price);
                                    } else {
                                        echo '<div><span style="font-size: 22px">' . number_format(Helper::calculateDiscount($course->c_price, $course->c_discount)) . '</span><del>' . number_format($course->c_price) . '</del></div>';
    
                                    }
                                    ?>
                                    
                                </span> تومان</h2>
    </div>
    <!--      <div class="ed_view_features pl-4">
              <span>ویدئوهای نمونه</span>
              <ul>
                  <li><i class="ti-angle-left"></i>افزونه نویسی وردپرس بخش مقدمه</li>
                  <li><i class="ti-angle-left"></i>افزونه نویسی وردپرس بخش دهم</li>
                  <li><i class="ti-angle-left"></i>افزونه نویسی وردپرس بخش دهم</li>
                  <li><i class="ti-angle-left"></i>افزونه نویسی وردپرس بخش سی</li>
                  <li><i class="ti-angle-left"></i>پیاده سازی افزونه وردپرس</li>
                  <li><i class="ti-angle-left"></i>افزونه نویسی وردپرس بخش نهایی</li>
              </ul>
          </div>-->
    <div class="ed_view_link">
        <?php
        if (is_user_logged_in()):?>
            <a href="#" class="btn btn-theme enroll-btn">ثبت نام<i class="ti-angle-left"></i></a>
        <?php else: ?>
            <a href="#" class="btn btn-theme enroll-btn">برای ثبت نام ابتدا در سایت لاگین نمایید<i
                    class="ti-angle-left"></i></a>
        <?php endif; ?>
    
    </div>

</div>
