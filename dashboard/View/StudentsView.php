<?php /*var_dump($students); */ ?>
<?php
$flag = false;
if (isset($_POST['wcp_search_submit'])) {
    if (!isset($_POST['_wcp_student_search']) || !wp_verify_nonce($_POST['_wcp_student_search'], '_wcp_student_search')) {
        die('access denied!!!');
    }
   
    if (empty($_POST['wcp_keyword'])) {
    FlashMessage::addMsg('ایمیل یا شماره موبایل دانشجوی مورد نظر را وارد نمایید!',0);
    }else{
        $flag = true;
    }
}
?>
<div class="row my-4">
  <div class="row">
      <div class="col-sm-12">
          <?php echo FlashMessage::showMsg(); ?>
      </div>
  </div>
    <form class="mb-5" action="" method="post">
        <div class="row">
            <div class="form-group col-md-9">
                <input type="text" name="wcp_keyword" class="form-control form-control-dark font-primary-color"
                       value="" placeholder="ایمیل یا شماره موبایل کاربر را وارد نمایید...">
            </div>
            <div class="form-group col-md-3">
                <input style="height: 54px" class="v-btn v-btn-success font-primary-color" name="wcp_search_submit"
                       type="submit" value="جستجو">
                <?php wp_nonce_field('_wcp_student_search', '_wcp_student_search', '') ?>
            </div>
        </div>
    </form>
    
<?php if($flag): ?>
    <?php if($student_search_results):?>
    <div class="col-sm-12">
        <p class="mb-3">نتایج جستجوی شما :</p>
        <table class="table table-responsive table-striped dashboard-table-dark border-b-gray-3">
            <thead>
            <tr>
                <th scope="col">#</th>
                <th scope="col">عنوان دوره</th>
                <th scope="col">نام و نام خانوادگی</th>
                <th scope="col">ایمیل</th>
                <th scope="col">موبایل</th>
                <th scope="col">شهریه</th>
                <th scope="col">وضعیت</th>
                <th scope="col">تاریخ ثبت نام</th>
                <th scope="col">عملیات</th>
            </tr>
            </thead>
            <tbody>
            <?php foreach ($student_search_results as $search_result): ?>
                <tr>
                    <th scope="row"><?php echo $search_result->id ?></th>
                    <td><?php echo $search_result->c_title ?></td>
                    <td><?php echo $search_result->full_name ?></td>
                    <td><?php echo $search_result->email ?></td>
                    <td><?php echo $search_result->phone ?></td>
                    <td><?php echo number_format($search_result->price) ?></td>
                    <td>
                        <select class="form-select form-select-dark wcp-student-status"
                                data-id="<?php echo $search_result->id; ?>">
                            <!--<option value="0"<?php /*echo $student->status==0 ? 'selected' : '' */ ?>>غیر فعال</option>-->
                            <option value="0"<?php selected($search_result->status, 0); ?>>غیر فعال</option>
                            <option value="1" <?php selected($search_result->status, 1); ?>>فعال</option>
                        </select>
                    </td>
                    <td><?php echo Helper::toJalali($search_result->create_at, '-') ?></td>
                    <td>
                        <a href="" class="mx-1" data-bs-toggle="tooltip"
                           data-bs-placement="top" title="ویرایش"><i
                                    class="ti-pencil-alt"></i></a>
                        <a href="" class="mx-1 wcp-delete-student" data-bs-toggle="tooltip"
                           data-bs-placement="top" title="حذف" data-id="<?php echo $search_result->id ?>"><i
                                    class="ti-trash"></i></a>
                    </td>
                </tr>
            <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <?php else : ?>
    <div class="col-sm-12">
        <p class="mb-3">نتایج جستجوی شما :</p>
        <div class="v-alert v-alert-danger">دانشجویی با ایمیل و یا شماره موبایل مورد نظر شما یافت نشد!!!</div>
    </div>
    <?php endif; ?>

<?php endif; ?>
</div>

<div class="row">
    <div class="col-sm-12">
        <?php if ($find_students): ?>
            <table class="table table-responsive table-striped dashboard-table-dark">
                <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">عنوان دوره</th>
                    <th scope="col">نام و نام خانوادگی</th>
                    <th scope="col">ایمیل</th>
                    <th scope="col">موبایل</th>
                    <th scope="col">شهریه</th>
                    <th scope="col">وضعیت</th>
                    <th scope="col">تاریخ ثبت نام</th>
                    <th scope="col">عملیات</th>
                </tr>
                </thead>
                <tbody>
                <?php foreach ($find_students as $student): ?>
                    <tr>
                        <th scope="row"><?php echo $student->id ?></th>
                        <td><?php echo $student->c_title ?></td>
                        <td><?php echo $student->full_name ?></td>
                        <td><?php echo $student->email ?></td>
                        <td><?php echo $student->phone ?></td>
                        <td><?php echo number_format($student->price) ?></td>
                        <td>
                            <select class="form-select form-select-dark wcp-student-status"
                                    data-id="<?php echo $student->id; ?>">
                                <!--<option value="0"<?php /*echo $student->status==0 ? 'selected' : '' */ ?>>غیر فعال</option>-->
                                <option value="0"<?php selected($student->status, 0); ?>>غیر فعال</option>
                                <option value="1" <?php selected($student->status, 1); ?>>فعال</option>
                            </select>


                        </td>
                        <td><?php echo Helper::toJalali($student->create_at, '-') ?></td>
                        <td>
                            <a href="" class="mx-1" data-bs-toggle="tooltip"
                               data-bs-placement="top" title="ویرایش"><i
                                        class="ti-pencil-alt"></i></a>
                            <a href="" class="mx-1 wcp-delete-student" data-bs-toggle="tooltip"
                               data-bs-placement="top" title="حذف" data-id="<?php echo $student->id ?>"><i
                                        class="ti-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="v-alert v-alert-danger">تاکنون کاربری در دوره های آموزشی ثبت نام نکرده است.</div>
        <?php endif; ?>
    </div>
</div>
