<?php //var_dump($find_course_by_ID); ?>
    <?php if (!$find_course_by_ID): ?>
    <div class="v-alert v-alert-danger">دوره ای برای ویرایش یافت نشد!</div>
    <?php
    return;
    endif; ?>
<?php edit_courseController::updateAction(); ?>
<div class="row">
    <div class="col-lg-12 col-md-12 col-sm-12">
        <div class="dashboard-container dark-light">
            <div class="dashboard-container_header">
                <div class="dashboard_fl_1">
                    <h6 class="c-bold font-primary-color"> ویرایش دوره : <?php echo $find_course_by_ID->c_title ?> </h6>
                </div>
            </div>
            <div class="dashboard-container_body p-4">
                <!-- Basic info -->
                <div class="submit-section">
                    <div class="row">
                        <?php echo FlashMessage::showMsg() ?>
                        <form action="" method="post">
                            <div class="row">
                                <div class="form-group col-md-6 mb-3">
                                    <label class="font-primary-color mb-3">عنوان دوره</label>
                                    <input type="text" name="c_title"
                                           class="form-control form-control-dark font-primary-color"
                                           value="<?php echo $find_course_by_ID->c_title ?>"
                                           placeholder="آموزش پلاگین نویسی ورپرس ...">
                                </div>
                                <div class="form-group col-md-6 mb-3">
                                    <label class="font-primary-color mb-3">شناسه دوره (slug)</label>
                                    <input type="text" name="c_slug"
                                           class="form-control form-control-dark font-primary-color ltr"
                                           value="<?php echo $find_course_by_ID->c_slug ?>"
                                           placeholder="شناسه دوره ...">
                                </div>
                                <div class="form-group col-md-6 mb-3">
                                    <label class="font-primary-color mb-3">آی دی دوره (ID)</label>
                                    <input type="text" name="c_slug"
                                           class="form-control form-control-dark font-primary-color ltr"
                                           value="<?php echo $find_course_by_ID->c_id ?>"
                                           placeholder="آی دی دوره ...">
                                </div>
                                <div class="form-group col-md-6 mb-3">
                                    <label class="font-primary-color mb-3">برچسب</label>
                                    <input type="text" name="c_tags"
                                           class="form-control form-control-dark font-primary-color"
                                           value="<?php echo $find_course_by_ID->c_tags ?>"
                                           placeholder="طراحی سایت، برنامه نویسی، PHP">
                                </div>
                                <div class="form-group col-md-6 mb-3">
                                    <label class="font-primary-color mb-3">قیمت</label>
                                    <input type="text" name="c_price"
                                           class="form-control form-control-dark font-primary-color"
                                           value="<?php echo $find_course_by_ID->c_price ?>" placeholder="23600 تومان">
                                </div>
                                <div class="form-group col-md-6 mb-3">
                                    <label class="font-primary-color mb-3">تصویر دوره</label>
                                    <input type="url" name="c_thumbnail"
                                           class="form-control form-control-dark font-primary-color"
                                           value="<?php echo $find_course_by_ID->c_thumbnail ?>"
                                           placeholder="Image URL ...">
                                </div>
                                <div class="form-group col-md-6 mb-3">
                                    <label class="font-primary-color mb-3">دموی دوره</label>
                                    <input type="url" name="c_demo"
                                           class="form-control form-control-dark font-primary-color"
                                           value="<?php echo $find_course_by_ID->c_demo ?>" placeholder="Demo URL ...">
                                </div>

                                <div class="form-group col-md-6 mb-3">
                                    <label class="font-primary-color mb-3">تخفیف</label>
                                    <input type="text" name="c_discount"
                                           class="form-control form-control-dark font-primary-color"
                                           value="<?php echo $find_course_by_ID->c_discount ?>"
                                           placeholder="میزات تخفیف ...">
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="font-primary-color mb-3">نوع</label>
                                    <select name="c_type" class="form-select form-select-dark"
                                            aria-label="Default select example">

                                        <option value="0" <?php selected($find_course_by_ID->c_type, 0) ?>>رایگان
                                        </option>
                                        <option value="1" <?php selected($find_course_by_ID->c_type, 1) ?>>غیررایگان
                                        </option>

                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="font-primary-color mb-3">وضعیت</label>
                                    <select name="c_status" class="form-select form-select-dark"
                                            aria-label="Default select example">
                                        <option value="0" <?php selected($find_course_by_ID->c_status, 0) ?>>غیرفعال
                                        </option>
                                        <option value="1" <?php selected($find_course_by_ID->c_status, 1) ?>>فعال
                                        </option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="font-primary-color mb-3">سطح دوره</label>
                                    <select name="c_level" class="form-select form-select-dark"
                                            aria-label="Default select example">
                                        <option value="0" <?php selected($find_course_by_ID->c_level, 0) ?>>مقدماتی
                                        </option>
                                        <option value="1" <?php selected($find_course_by_ID->c_level, 1) ?>>متوسط
                                        </option>
                                        <option value="2" <?php selected($find_course_by_ID->c_level, 2) ?>>پیشرفته
                                        </option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6">
                                    <label class="font-primary-color mb-3">زبان دوره</label>
                                    <select name="c_lang" class="form-select form-select-dark"
                                            aria-label="Default select example">
                                        <option value="0" <?php selected($find_course_by_ID->c_lang, 0) ?>>فارسی
                                        </option>
                                        <option value="1" <?php selected($find_course_by_ID->c_lang, 1) ?>>انگلیسی
                                        </option>
                                    </select>
                                </div>
                                <div class="form-group col-md-6 mb-3">
                                    <label class="font-primary-color mb-3">نام مدرس</label>
<!--                                    <input name="t_name" type="text"-->
<!--                                           class="form-control form-control-dark font-primary-color"-->
<!--                                           value="--><?php //echo $find_course_by_ID->t_name ?><!--" placeholder="نام مدرس ...">-->

                                    <select name="t_name" class="form-select form-select-dark"
                                            aria-label="Default select example">
                                        <?php if($find_teachers):
                                            foreach ($find_teachers as $teacher):
                                                ?>
<option value="<?php echo $teacher->t_id ?>|<?php echo $teacher->t_fullname ?>" <?php echo $find_course_by_ID->t_name == $teacher->t_fullname ? 'selected' : '' ?>><?php echo $teacher->t_fullname ?>
                                                </option>
                                            <?php endforeach; ?>
                                        <?php else: ?>
                                            <option>تاکنون مدرسی ثبت نشده است!</option>
                                        <?php endif; ?>
                                    </select>
                                    
                                </div>
                                <div class="form-group col-md-6 mb-3">
                                    <label class="font-primary-color mb-3">تعداد دانشجویان</label>
                                    <input type="text" name="c_student"
                                           class="form-control form-control-dark font-primary-color"
                                           value="<?php echo $find_course_by_ID->c_student ?>" placeholder="0 ...">
                                </div>
                                <div class="form-group col-md-6 mb-3">
                                    <label class="font-primary-color mb-3">تعداد جلسات</label>
                                    <input type="text" name="c_session"
                                           class="form-control form-control-dark font-primary-color"
                                           value="<?php echo $find_course_by_ID->c_session ?>" placeholder="0 ...">
                                </div>
                                <div class="form-group col-md-6 mb-3">
                                    <label class="font-primary-color mb-3">طول دوره </label>
                                    <input type="text" name="c_duration"
                                           class="form-control form-control-dark font-primary-color"
                                           value="<?php echo $find_course_by_ID->c_duration ?>" placeholder="یکماه ...">
                                </div>
                                <div class="form-group col-md-12 mb-3">
                                    <label class="font-primary-color mb-3">توضیحات دوره </label>
                                    <?php
                                    $content = $find_course_by_ID->c_title_desc;
                                    $editor_id = 'c_title_desc';
                                    //                                    $textarea_name='test';
                                    $args = [
//                                        'textarea_name' => $textarea_name,
                                        'textarea_rows' => get_option('default_post_edit_rows', 20),
                                    
                                    ];
                                    wp_editor($content, $editor_id, $args);
                                    ?>

                                </div>
                                <div class="form-group col-md-12 mb-3">
                                    <label class="font-primary-color mb-3">مقاله دوره </label>
                                    <?php
                                    $content = $find_course_by_ID->c_desc;
                                    $editor_id = 'c_desc';
                                    //                                 $textarea_name='test';
                                    $args = [
//                                        'textarea_name' => $textarea_name,
                                        'textarea_rows' => get_option('default_post_edit_rows', 20),
                                    ];
                                    wp_editor($content, $editor_id, $args);
                                    ?>

                                </div>
                            </div>
                            <div class="col-md-12 mb-3 text-end p-0">
                                <input class="v-btn v-btn-success font-primary-color" name="course_update" type="submit"
                                       value="بروزرسانی">
                            </div>
                            <?php wp_nonce_field('_update_course','_update_course',false) ?>
                            <input type="hidden" name="cid" value="<?php echo $find_course_by_ID->id ?>">
                        </form>
                    </div>
                </div>
                <!-- Basic info -->

            </div>

        </div>
    </div>
</div>
