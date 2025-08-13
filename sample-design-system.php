<form action="">
    <div class="row">
        <div class="form-group col-md-6 mb-3">
            <label class="font-primary-color mb-3">عنوان</label>
            <input type="text" class="form-control form-control-dark font-primary-color"
                   placeholder="آموزش برنامه نویسی‌اندروید">
        </div>
        <div class="form-group col-md-6 mb-3">
            <label class="font-primary-color mb-3">قیمت</label>
            <input type="text" class="form-control form-control-dark font-primary-color"
                   placeholder="23600 تومان">
        </div>
        <div class="form-group col-md-6 mb-3">
            <label class="font-primary-color mb-3">تاریخ شروع ثبت نام</label>
            <input type="text" name="edu-start" class="form-control form-control-dark font-primary-color"
                   data-jdp placeholder="1402-1-11">
        </div>
        <div class="form-group col-md-6 mb-3">
            <label class="font-primary-color mb-3">تاریخ اتمام ثبت نام</label>
            <input type="text" name="edu-expire" class="form-control form-control-dark font-primary-color"
                   data-jdp placeholder="1402-11-15">
        </div>
        <div class="form-group col-md-6 mb-3">
            <label class="font-primary-color mb-3">برچسب</label>
            <input type="text" class="form-control form-control-dark font-primary-color"
                   value="طراحی سایت، برنامه نویسی، PHP">
        </div>
        <div class="form-group col-md-6 mb-3">
            <label class="font-primary-color mb-3">نام مدرس</label>
            <input type="text" class="form-control form-control-dark font-primary-color" placeholder="">
        </div>
        <div class="col-sm-12 my-3">
            <select class="form-select form-select-dark"
                    aria-label="Default select example">
                <option value="1" selected>طراحی قالب و لاگین نویسی وردپرس</option>
                <option value="2">طراحی وب</option>
                <option value="3">جاوااسکریپت و ری اکن</option>
            </select>
        </div>
        <div class="col-sm-12 my-3">
            <input type="checkbox" checked class="form-check-input form-check-input-dark font-primary-color">
        </div>
        <div class="form-check form-switch">
            <input class="form-check-input form-check-input-switch-dark" type="checkbox" id="sample" checked>
            <label class="form-check-label" for="sample">متن آزمایشی</label>
        </div>
        <div class="col-sm-12 my-3">
            <input type="radio" class="form-check-input form-check-input-dark font-primary-color">
        </div>
        
        <div class="col-sm-12 my-3">
                                                <textarea name="" id="" cols="30" rows="10"
                                                          class="form-control form-control-dark font-primary-color"
                                                          placeholder="متن"></textarea>
        
        </div>
        <div class="col-sm-12 my-3">
            <input class="v-btn v-btn-primary font-primary-color" type="submit" value="ذخیره">
            <input class="v-btn v-btn-success font-primary-color" type="submit" value="ذخیره">
            <input class="v-btn v-btn-warning font-primary-color" type="submit" value="ذخیره">
            <input class="v-btn v-btn-danger font-primary-color" type="submit" value="ذخیره">
        
        </div>
        <div class="col-sm-12 my-3">
            <table class="table table-responsive table-striped dashboard-table-dark">
                <thead>
                <tr>
                    <th scope="col">#</th>
                    <th scope="col">عنوان دوره</th>
                    <th scope="col">شهریه</th>
                    <th scope="col">وضعیت</th>
                    <th scope="col">عملیات</th>
                </tr>
                </thead>
                <tbody>
                <tr>
                    <th scope="row">1</th>
                    <td>طراحی قالب و پلاگین نویسی وردپرس</td>
                    <td>6700,000</td>
                    <td>فعال</td>
                    <td>
                        <a href="" class="mx-1" data-bs-toggle="tooltip"
                           data-bs-placement="top" title="ویرایش"><i
                                class="ti-pencil-alt"></i></a>
                        <a href="" class="mx-1" data-bs-toggle="tooltip"
                           data-bs-placement="top" title="حذف"><i
                                class="ti-trash"></i></a>
                        <i class="ti-reload loading-icon"></i>
                    </td>
                </tr>
                <tr>
                    <th scope="row">2</th>
                    <td>جاوااسکریپت</td>
                    <td>3700,000</td>
                    <td>غیر فعال</td>
                    <td>
                        <a href="" class="mx-1" data-bs-toggle="tooltip"
                           data-bs-placement="top" title="ویرایش"><i
                                class="ti-pencil-alt"></i></a>
                        <a href="" class="mx-1" data-bs-toggle="tooltip"
                           data-bs-placement="top" title="حذف"><i
                                class="ti-trash"></i></a>
                    
                    
                    </td>
                </tr>
                <tr>
                    <th scope="row">3</th>
                    <td>طراحی وب</td>
                    <td>7700,000</td>
                    <td> فعال</td>
                    <td>
                        <a href="" class="mx-1" data-bs-toggle="tooltip"
                           data-bs-placement="top" title="ویرایش"><i
                                class="ti-pencil-alt"></i></a>
                        <a href="" class="mx-1" data-bs-toggle="tooltip"
                           data-bs-placement="top" title="حذف"><i
                                class="ti-trash"></i></a>
                    
                    </td>
                </tr>
                </tbody>
            </table>
        </div>
        
        <div class="col-sm-12 my-3">
            <div class="v-alert v-alert-primary">این یک متن آزمایش می باشد.</div>
            <div class="v-alert v-alert-success">این یک متن آزمایش می باشد.</div>
            <div class="v-alert v-alert-warning">این یک متن آزمایش می باشد.</div>
            <div class="v-alert v-alert-danger">این یک متن آزمایش می باشد.</div>
        </div>
        
        <div class="col-sm-12 my-3">
            <div class="accordion accordion-body-dark" id="accordionExample">
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingOne">
                        <button class="accordion-button" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseOne"
                                aria-expanded="true" aria-controls="collapseOne">
                            Accordion Item #1
                        </button>
                    </h2>
                    <div id="collapseOne" class="accordion-collapse collapse show"
                         aria-labelledby="headingOne"
                         data-bs-parent="#accordionExample">
                        <div class="accordion-body accordion-body-dark">
                            <strong>This is the first item's accordion body.</strong> It
                            is shown by default, until the collapse plugin adds the
                            appropriate classes that we use to style each element. These
                            classes control the overall appearance, as well as the
                            showing and hiding via CSS transitions. You can modify any
                            of this with custom CSS or overriding our default variables.
                            It's also worth noting that just about any HTML can go
                            within the <code>.accordion-body</code>, though the
                            transition does limit overflow.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingTwo">
                        <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse" data-bs-target="#collapseTwo"
                                aria-expanded="false" aria-controls="collapseTwo">
                            Accordion Item #2
                        </button>
                    </h2>
                    <div id="collapseTwo" class="accordion-collapse collapse"
                         aria-labelledby="headingTwo"
                         data-bs-parent="#accordionExample">
                        <div class="accordion-body accordion-body-dark">
                            <strong>This is the second item's accordion body.</strong>
                            It is hidden by default, until the collapse plugin adds the
                            appropriate classes that we use to style each element. These
                            classes control the overall appearance, as well as the
                            showing and hiding via CSS transitions. You can modify any
                            of this with custom CSS or overriding our default variables.
                            It's also worth noting that just about any HTML can go
                            within the <code>.accordion-body</code>, though the
                            transition does limit overflow.
                        </div>
                    </div>
                </div>
                <div class="accordion-item">
                    <h2 class="accordion-header" id="headingThree">
                        <button class="accordion-button collapsed" type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#collapseThree" aria-expanded="false"
                                aria-controls="collapseThree">
                            Accordion Item #3
                        </button>
                    </h2>
                    <div id="collapseThree" class="accordion-collapse collapse"
                         aria-labelledby="headingThree"
                         data-bs-parent="#accordionExample">
                        <div class="accordion-body accordion-body-dark">
                            <strong>This is the third item's accordion body.</strong> It
                            is hidden by default, until the collapse plugin adds the
                            appropriate classes that we use to style each element. These
                            classes control the overall appearance, as well as the
                            showing and hiding via CSS transitions. You can modify any
                            of this with custom CSS or overriding our default variables.
                            It's also worth noting that just about any HTML can go
                            within the <code>.accordion-body</code>, though the
                            transition does limit overflow.
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-sm-12 my-3">
            <!-- Button trigger modal -->
            <button type="button" class="v-btn v-btn-primary" data-bs-toggle="modal"
                    data-bs-target="#exampleModal">
                افزودن
            </button>
            
            <!-- Modal -->
            <div class="modal fade" id="exampleModal" tabindex="-1"
                 aria-labelledby="exampleModalLabel" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content modal-content-dark">
                        <div class="modal-header modal-header-dark">
                            <h5 class="modal-title" id="exampleModalLabel">Modal
                                title</h5>
                            <button type="button" class="btn-close"
                                    data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <div class="modal-body">
                            ...
                        </div>
                        <div class="modal-footer modal-footer-dark">
                            <button type="button" class="v-btn v-btn-danger"
                                    data-bs-dismiss="modal">بستن
                            </button>
                            <button type="button" class="v-btn v-btn-success">ذخیره
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    
    </div>
</form>
