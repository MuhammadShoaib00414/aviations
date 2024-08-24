<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>

    </style>
    @section('title')
    Staff-Watch
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">HR</a></li>
                <li><a href="#">Staff Watch</a></li>
            </ul>
        </div>
    </div>


    <div>


        <div class="col-12 rounded mt-2" style="border: 1px solid #ececec;padding: 10px;">
            <div class="d-flex flex-row weeklyDates">
                <div class="d-flex gap-4 justify-content-center flex-grow-1">
                    <div class="p-2 text-center " style="background-color: #C1DCFF;border-radius:5px; border:1px solid #ececec;">
                        <a href="#" class="custom_date_selector">
                            <p class="m-0 p-0 fw-bold">FRA</p>
                        </a>
                    </div>
                    <div class="p-2 text-center " style="background-color: #C1DCFF;border-radius:5px; border:1px solid #ececec;">
                        <a href="#" class="custom_date_selector">
                            <p class="m-0 p-0 fw-bold">HAM</p>
                        </a>
                    </div>
                    <div class="p-2 text-center" style="background-color: #C1DCFF;border-radius:5px; border:1px solid #ececec;">
                        <a href="#" class="custom_date_selector">
                            <p class="m-0 p-0 fw-bold">DUS</p>
                        </a>
                    </div>
                    <!-- <div class="p-2 text-center current-date" style="background-color: #C1DCFF;border-radius:5px; border:1px solid #ececec;">
                        <a href="#" class="custom_date_selector">
                            <p class="m-0 p-0 fw-bold"></p>
                        </a>
                    </div> -->
                    <div class="p-2 text-center " style="background-color: #C1DCFF;border-radius:5px; border:1px solid #ececec;">
                        <a href="#" class="custom_date_selector">
                            <p class="m-0 p-0 fw-bold">MUC</p>
                        </a>
                    </div>
                    <div class="p-2 text-center " style="background-color: #C1DCFF;border-radius:5px; border:1px solid #ececec;">
                        <a href="#" class="custom_date_selector">
                            <p class="m-0 p-0 fw-bold">DTM</p>
                        </a>
                    </div>
                    <div class="p-2 text-center " style="background-color: #C1DCFF;border-radius:5px; border:1px solid #ececec;">
                        <a href="#" class="custom_date_selector">
                            <p class="m-0 p-0 fw-bold">HDQ</p>
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="text-center">
            <span class="timeNow">Today: Fri, 23 Feb 24</span>
            <h4 class="timeNow redTime">
                Time Now: <span class="timeNow" style="color: #ff0400">11:56:41 GMT</span>
            </h4>
        </div>
        <div class="row">
            <div class="col-lg-2 col-sm-6">
                <div class="input-group input-group-sm mb-3 flightCommsDateContainer">
                    <span class="input-group-text darkBlueBtn h-35px mt-1">
                        <button id="btn_prev_date" class="btn fw-bold p-0">
                            <span class="svg-icon svg-icon-primary"><svg class="text-white" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M17.6 4L9.6 12L17.6 20H13.6L6.3 12.7C5.9 12.3 5.9 11.7 6.3 11.3L13.6 4H17.6Z" fill="currentColor"></path>
                                </svg></span>
                        </button>
                    </span>
                    <input class="form-control py-0 px-1 h-35px mt-1" placeholder="Date" id="input_date" name="go_to_date" type="date" value="2024-02-27">
                    <span class="input-group-text rounded-end darkBlueBtn h-35px mt-1">
                        <button id="btn_next_date" class="btn fw-bold p-0 rounded-end">
                            <span class="svg-icon svg-icon-primary rounded-end"><svg class="text-white" width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                                    <path d="M6 4L14 12L6 20H10L17.3 12.7C17.7 12.3 17.7 11.7 17.3 11.3L10 4H6Z" fill="currentColor"></path>
                                </svg></span>
                        </button>
                    </span>
                </div>
            </div>
            <div class="col-lg-2 col-sm-6 d-flex">
                <label class="fs-3 mt-2">Airline</label>
                <div class="input-group ms-6">
                    <select type="text" class="input rounded pt-1 pb-1 h-30px w-130px px-2 mt-2">
                        <option selected="" disabled="">Airline</option>
                        <option value="1">SunExpress</option>
                        <option value="2">Corendon Airlines</option>
                        <option value="3">Volotea</option>
                        <option value="4">HiSky</option>
                    </select>
                </div>

            </div>
            <div class="col-md-2">
                <button class="submitButton">Submit</button>
            </div>
        </div>

    </div>
    <ul class="nav nav-tabs nav-line-tabs mt-2 mb-2" role="tablist">
        <li class="nav-item-inner" role="presentation">
            <a class="active nav-link top-button py-0 px-2 fs-6 mt-2  border-top border-4 bg-body-secondary ms-1 text-dark rounded border-0" role="tab" aria-selected="true" href="#Staff-Info" data-bs-toggle="tab" tabindex="-1">
                Staff Information
            </a>
        </li>


    </ul>
    <div class="tab-content">
        <div class="tab-pane fade show active " id="Staff-Info" role="tabpanel" aria-labelledby="flightsTab-tab">
            <h2 class="mt-4">H4-404 | 20 Jan 24</h2>
            <h4 class="timeNow redTime">(Load all SLAs')</h4>
            <div class="row">
                <div class="col-md-12 flight-container border-bottom no-padding" data-num="1">
                    <div class="form-group m-0 col-sm-12 assigned-container no-padding gray-border-bottom no-margin" data-num="1">
                        <div class="col-sm-12 no-padding sla-info">
                            <div class="row justify-content-evenly">
                                <div class="col-lg-3 col-sm-6 p-0">
                                    <div class="row">
                                        <div class="col-3 px-0 py-2">
                                            <span class="label font-md assigned-service label-warning-ActStaff default-label-staff">B-COOR</span>
                                            <span class="assigned-service-num"></span>
                                        </div>

                                        <p class="col-9 my-2 fw-bold">
                                            <span class="label font-sm assigned-service-type margin-right-5 label-warning-ActStaff default-label-staff">DEPARTURE</span>
                                            <span class="sla-staff-required">Required: 3</span>
                                            <input class="assigned-sla-type" name="t_8" type="hidden" value="a" />
                                        </p>
                                    </div>
                                    <div class="row">
                                        <div class="col-8 p-0">
                                            <div class="input-group">
                                                <select type="text" name="text" autocomplete="off" class="h-25px assigned-staff input rounded" name="s_8[]">
                                                    <option>Select Staff</option>
                                                    <option value="1571">
                                                        HAM - Banu Kurul
                                                    </option>
                                                    <option value="1764">
                                                        HAM - Christopher Dulanto
                                                        Gamarra
                                                    </option>
                                                    <option value="1560">
                                                        HAM - Dajana Milosevic
                                                    </option>
                                                    <option value="1747">
                                                        HAM - Daniela Sierak
                                                    </option>
                                                    <option value="1390">
                                                        HAM - Diana Yanbei Mi
                                                    </option>
                                                    <option value="1787">
                                                        HAM - Goldy Shikarpuri
                                                    </option>
                                                    <option value="1153">
                                                        HAM - Homayon Behn
                                                    </option>
                                                    <option value="1521">
                                                        HAM - Lucia B Koch
                                                    </option>
                                                    <option value="1519">
                                                        HAM - Marc Schomaker Cabrera
                                                    </option>
                                                    <option value="578">
                                                        HAM - Massiel Katinska Dulanto
                                                        Gamarra
                                                    </option>
                                                    <option value="1653">
                                                        HAM - Matty Barrow
                                                    </option>
                                                    <option value="1678">
                                                        HAM - Milani Pawar
                                                    </option>
                                                    <option value="1497">
                                                        HAM - Monica Di Francesco
                                                    </option>
                                                    <option value="1608">
                                                        HAM - Monika Birnbacher
                                                    </option>
                                                    <option value="1558">
                                                        HAM - Müslüm Calar
                                                    </option>
                                                    <option value="1645">
                                                        HAM - Paulina Alejandra Urra
                                                        Leyton
                                                    </option>
                                                    <option value="891">
                                                        HAM - Ronni Alexis Montero
                                                        Escalante
                                                    </option>
                                                    <option value="1529">
                                                        HAM - Suzan Adrian
                                                    </option>
                                                    <option value="1707">
                                                        HAM - Thu Huong Do
                                                    </option>
                                                    <option value="1761">
                                                        HAM - Vania Assuncao Barreira
                                                    </option>
                                                </select>

                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="staffBtns d-flex text-end">
                                                <button class="button bg-transparent border-0 ms-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                                        <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke-width="1.5"></path>
                                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                                    </svg>
                                                </button>
                                                <button class="button bg-transparent border-0">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-7"></div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-6 p-0">
                                    <div class="row">
                                        <div class="col pe-0 ps-5">
                                            <p class="no-padding staffTime mt-2 h-6px">
                                                Start Time
                                                <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex mb-2">
                                            <div class="input rounded h-25px">2024-03-31</div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col pe-0 ps-5">
                                            <p class="no-padding staffTime mt-1 h-6px">
                                                Start Time
                                                <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off" class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                    </path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col pe-0 ps-5">
                                            <p class="no-padding staffTime mt-3">
                                                Start Time
                                                <span class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                            </p>
                                        </div>
                                        <div class="col-6 mt-2 d-flex">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off" class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                    </path>
                                                </svg>
                                            </a>
                                        </div>

                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-6 p-0">
                                    <div class="row">
                                        <div class="col px-0">
                                            <p class="no-padding staffTime mt-1 mb-2 h-6px">
                                                Release Time
                                                <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex mb-2">
                                            <div class="input rounded h-25px">2024-03-31</div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col px-0">
                                            <p class="no-padding staffTime mt-1 h-6px">
                                                Release Time
                                                <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off" class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                    </path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col px-0">
                                            <p class="no-padding staffTime mt-3">
                                                Release Time
                                                <span class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex mt-2">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off" class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                    </path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 flight-container border-bottom no-padding" data-num="1">
                    <div class="form-group m-0 col-sm-12 assigned-container no-padding gray-border-bottom no-margin" data-num="1">
                        <div class="col-sm-12 no-padding sla-info">
                            <div class="row justify-content-evenly">
                                <div class="col-lg-3 col-sm-6 p-0">
                                    <div class="row">
                                        <div class="col-3 px-0 py-2">
                                            <span class="label font-md assigned-service label-warning-ActStaff default-label-staff">C-COOR</span>
                                            <span class="assigned-service-num"></span>
                                        </div>

                                        <p class="col-9 my-2 fw-bold">
                                            <span class="label font-sm assigned-service-type margin-right-5 label-warning-ActStaff default-label-staff">DEPARTURE</span>
                                            <span class="sla-staff-required">Required: 3</span>
                                            <input class="assigned-sla-type" name="t_8" type="hidden" value="a" />
                                        </p>
                                    </div>
                                    <div class="row">
                                        <div class="col-8 p-0">
                                            <div class="input-group">
                                                <select type="text" name="text" autocomplete="off" class="h-25px assigned-staff input rounded" name="s_8[]">
                                                    <option>Select Staff</option>
                                                    <option value="1571">
                                                        HAM - Banu Kurul
                                                    </option>
                                                    <option value="1764">
                                                        HAM - Christopher Dulanto
                                                        Gamarra
                                                    </option>
                                                    <option value="1560">
                                                        HAM - Dajana Milosevic
                                                    </option>
                                                    <option value="1747">
                                                        HAM - Daniela Sierak
                                                    </option>
                                                    <option value="1390">
                                                        HAM - Diana Yanbei Mi
                                                    </option>
                                                    <option value="1787">
                                                        HAM - Goldy Shikarpuri
                                                    </option>
                                                    <option value="1153">
                                                        HAM - Homayon Behn
                                                    </option>
                                                    <option value="1521">
                                                        HAM - Lucia B Koch
                                                    </option>
                                                    <option value="1519">
                                                        HAM - Marc Schomaker Cabrera
                                                    </option>
                                                    <option value="578">
                                                        HAM - Massiel Katinska Dulanto
                                                        Gamarra
                                                    </option>
                                                    <option value="1653">
                                                        HAM - Matty Barrow
                                                    </option>
                                                    <option value="1678">
                                                        HAM - Milani Pawar
                                                    </option>
                                                    <option value="1497">
                                                        HAM - Monica Di Francesco
                                                    </option>
                                                    <option value="1608">
                                                        HAM - Monika Birnbacher
                                                    </option>
                                                    <option value="1558">
                                                        HAM - Müslüm Calar
                                                    </option>
                                                    <option value="1645">
                                                        HAM - Paulina Alejandra Urra
                                                        Leyton
                                                    </option>
                                                    <option value="891">
                                                        HAM - Ronni Alexis Montero
                                                        Escalante
                                                    </option>
                                                    <option value="1529">
                                                        HAM - Suzan Adrian
                                                    </option>
                                                    <option value="1707">
                                                        HAM - Thu Huong Do
                                                    </option>
                                                    <option value="1761">
                                                        HAM - Vania Assuncao Barreira
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="staffBtns d-flex text-end">
                                                <button class="button bg-transparent border-0 ms-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                                        <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke-width="1.5"></path>
                                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                                    </svg>
                                                </button>
                                                <button class="button bg-transparent border-0">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-7"></div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-6 p-0">
                                    <div class="row">
                                        <div class="col pe-0 ps-5">
                                            <p class="no-padding staffTime mt-2 h-6px">
                                                Start Time
                                                <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex mb-2">
                                            <div class="input rounded h-25px">2024-03-31</div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col pe-0 ps-5">
                                            <p class="no-padding staffTime mt-1 h-6px">
                                                Start Time
                                                <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off" class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                    </path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col pe-0 ps-5">
                                            <p class="no-padding staffTime mt-3">
                                                Start Time
                                                <span class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                            </p>
                                        </div>
                                        <div class="col-6 mt-2 d-flex">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off" class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                    </path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-6 p-0">
                                    <div class="row">
                                        <div class="col px-0">
                                            <p class="no-padding staffTime mt-1 mb-2 h-6px">
                                                Release Time
                                                <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex mb-2">
                                            <div class="input rounded h-25px">2024-03-31</div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col px-0">
                                            <p class="no-padding staffTime mt-1 h-6px">
                                                Release Time
                                                <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off" class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                    </path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col px-0">
                                            <p class="no-padding staffTime mt-3">
                                                Release Time
                                                <span class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex mt-2">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off" class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                    </path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 flight-container border-bottom no-padding" data-num="1">
                    <div class="form-group m-0 col-sm-12 assigned-container no-padding gray-border-bottom no-margin" data-num="1">
                        <div class="col-sm-12 no-padding sla-info">
                            <div class="row justify-content-evenly">
                                <div class="col-lg-3 col-sm-6 p-0">
                                    <div class="row">
                                        <div class="col-3 px-0 py-2">
                                            <span class="label font-md assigned-service label-warning-ActStaff default-label-staff">CKIN</span>
                                            <span class="assigned-service-num"></span>
                                        </div>

                                        <p class="col-9 my-2 fw-bold">
                                            <span class="label font-sm assigned-service-type margin-right-5 label-warning-ActStaff default-label-staff">DEPARTURE</span>
                                            <span class="sla-staff-required">Required: 3</span>
                                            <input class="assigned-sla-type" name="t_8" type="hidden" value="a" />
                                        </p>
                                    </div>
                                    <div class="row">
                                        <div class="col-8 p-0">
                                            <div class="input-group">
                                                <select type="text" name="text" autocomplete="off" class="h-25px assigned-staff input rounded" name="s_8[]">
                                                    <option>Select Staff</option>
                                                    <option value="1571">
                                                        HAM - Banu Kurul
                                                    </option>
                                                    <option value="1764">
                                                        HAM - Christopher Dulanto
                                                        Gamarra
                                                    </option>
                                                    <option value="1560">
                                                        HAM - Dajana Milosevic
                                                    </option>
                                                    <option value="1747">
                                                        HAM - Daniela Sierak
                                                    </option>
                                                    <option value="1390">
                                                        HAM - Diana Yanbei Mi
                                                    </option>
                                                    <option value="1787">
                                                        HAM - Goldy Shikarpuri
                                                    </option>
                                                    <option value="1153">
                                                        HAM - Homayon Behn
                                                    </option>
                                                    <option value="1521">
                                                        HAM - Lucia B Koch
                                                    </option>
                                                    <option value="1519">
                                                        HAM - Marc Schomaker Cabrera
                                                    </option>
                                                    <option value="578">
                                                        HAM - Massiel Katinska Dulanto
                                                        Gamarra
                                                    </option>
                                                    <option value="1653">
                                                        HAM - Matty Barrow
                                                    </option>
                                                    <option value="1678">
                                                        HAM - Milani Pawar
                                                    </option>
                                                    <option value="1497">
                                                        HAM - Monica Di Francesco
                                                    </option>
                                                    <option value="1608">
                                                        HAM - Monika Birnbacher
                                                    </option>
                                                    <option value="1558">
                                                        HAM - Müslüm Calar
                                                    </option>
                                                    <option value="1645">
                                                        HAM - Paulina Alejandra Urra
                                                        Leyton
                                                    </option>
                                                    <option value="891">
                                                        HAM - Ronni Alexis Montero
                                                        Escalante
                                                    </option>
                                                    <option value="1529">
                                                        HAM - Suzan Adrian
                                                    </option>
                                                    <option value="1707">
                                                        HAM - Thu Huong Do
                                                    </option>
                                                    <option value="1761">
                                                        HAM - Vania Assuncao Barreira
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="staffBtns d-flex text-end">
                                                <button class="button bg-transparent border-0 ms-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                                        <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke-width="1.5"></path>
                                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                                    </svg>
                                                </button>
                                                <button class="button bg-transparent border-0">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-7"></div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-6 p-0">
                                    <div class="row">
                                        <div class="col pe-0 ps-5">
                                            <p class="no-padding staffTime mt-2 h-6px">
                                                Start Time
                                                <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex mb-2">
                                            <div class="input rounded h-25px">2024-03-31</div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col pe-0 ps-5">
                                            <p class="no-padding staffTime mt-1 h-6px">
                                                Start Time
                                                <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off" class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                    </path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col pe-0 ps-5">
                                            <p class="no-padding staffTime mt-3">
                                                Start Time
                                                <span class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                            </p>
                                        </div>
                                        <div class="col-6 mt-2 d-flex">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off" class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                    </path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-6 p-0">
                                    <div class="row">
                                        <div class="col px-0">
                                            <p class="no-padding staffTime mt-1 mb-2 h-6px">
                                                Release Time
                                                <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex mb-2">
                                            <div class="input rounded h-25px">2024-03-31</div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col px-0">
                                            <p class="no-padding staffTime mt-1 h-6px">
                                                Release Time
                                                <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off" class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                    </path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col px-0">
                                            <p class="no-padding staffTime mt-3">
                                                Release Time
                                                <span class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex mt-2">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off" class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                    </path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 flight-container border-bottom no-padding" data-num="1">
                    <div class="form-group m-0 col-sm-12 assigned-container no-padding gray-border-bottom no-margin" data-num="1">
                        <div class="col-sm-12 no-padding sla-info">
                            <div class="row justify-content-evenly">
                                <div class="col-lg-3 col-sm-6 p-0">
                                    <div class="row">
                                        <div class="col-3 px-0 py-2">
                                            <span class="label font-md assigned-service label-warning-ActStaff default-label-staff">GATE</span>
                                            <span class="assigned-service-num"></span>
                                        </div>

                                        <p class="col-9 my-2 fw-bold">
                                            <span class="label font-sm assigned-service-type margin-right-5 label-warning-ActStaff default-label-staff">DEPARTURE</span>
                                            <span class="sla-staff-required">Required: 3</span>
                                            <input class="assigned-sla-type" name="t_8" type="hidden" value="a" />
                                        </p>
                                    </div>
                                    <div class="row">
                                        <div class="col-8 p-0">
                                            <div class="input-group">
                                                <select type="text" name="text" autocomplete="off" class="h-25px assigned-staff input rounded" name="s_8[]">
                                                    <option>Select Staff</option>
                                                    <option value="1571">
                                                        HAM - Banu Kurul
                                                    </option>
                                                    <option value="1764">
                                                        HAM - Christopher Dulanto
                                                        Gamarra
                                                    </option>
                                                    <option value="1560">
                                                        HAM - Dajana Milosevic
                                                    </option>
                                                    <option value="1747">
                                                        HAM - Daniela Sierak
                                                    </option>
                                                    <option value="1390">
                                                        HAM - Diana Yanbei Mi
                                                    </option>
                                                    <option value="1787">
                                                        HAM - Goldy Shikarpuri
                                                    </option>
                                                    <option value="1153">
                                                        HAM - Homayon Behn
                                                    </option>
                                                    <option value="1521">
                                                        HAM - Lucia B Koch
                                                    </option>
                                                    <option value="1519">
                                                        HAM - Marc Schomaker Cabrera
                                                    </option>
                                                    <option value="578">
                                                        HAM - Massiel Katinska Dulanto
                                                        Gamarra
                                                    </option>
                                                    <option value="1653">
                                                        HAM - Matty Barrow
                                                    </option>
                                                    <option value="1678">
                                                        HAM - Milani Pawar
                                                    </option>
                                                    <option value="1497">
                                                        HAM - Monica Di Francesco
                                                    </option>
                                                    <option value="1608">
                                                        HAM - Monika Birnbacher
                                                    </option>
                                                    <option value="1558">
                                                        HAM - Müslüm Calar
                                                    </option>
                                                    <option value="1645">
                                                        HAM - Paulina Alejandra Urra
                                                        Leyton
                                                    </option>
                                                    <option value="891">
                                                        HAM - Ronni Alexis Montero
                                                        Escalante
                                                    </option>
                                                    <option value="1529">
                                                        HAM - Suzan Adrian
                                                    </option>
                                                    <option value="1707">
                                                        HAM - Thu Huong Do
                                                    </option>
                                                    <option value="1761">
                                                        HAM - Vania Assuncao Barreira
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="staffBtns d-flex text-end">
                                                <button class="button bg-transparent border-0 ms-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                                        <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke-width="1.5"></path>
                                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                                    </svg>
                                                </button>
                                                <button class="button bg-transparent border-0">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-7"></div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-6 p-0">
                                    <div class="row">
                                        <div class="col pe-0 ps-5">
                                            <p class="no-padding staffTime mt-2 h-6px">
                                                Start Time
                                                <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex mb-2">
                                            <div class="input rounded h-25px">2024-03-31</div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col pe-0 ps-5">
                                            <p class="no-padding staffTime mt-1 h-6px">
                                                Start Time
                                                <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off" class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                    </path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col pe-0 ps-5">
                                            <p class="no-padding staffTime mt-3">
                                                Start Time
                                                <span class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                            </p>
                                        </div>
                                        <div class="col-6 mt-2 d-flex">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off" class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                    </path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-6 p-0">
                                    <div class="row">
                                        <div class="col px-0">
                                            <p class="no-padding staffTime mt-1 mb-2 h-6px">
                                                Release Time
                                                <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex mb-2">
                                            <div class="input rounded h-25px">2024-03-31</div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col px-0">
                                            <p class="no-padding staffTime mt-1 h-6px">
                                                Release Time
                                                <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off" class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                    </path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col px-0">
                                            <p class="no-padding staffTime mt-3">
                                                Release Time
                                                <span class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex mt-2">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off" class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                    </path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-12 flight-container border-bottom no-padding" data-num="1">
                    <div class="form-group m-0 col-sm-12 assigned-container no-padding gray-border-bottom no-margin" data-num="1">
                        <div class="col-sm-12 no-padding sla-info">
                            <div class="row justify-content-evenly">
                                <div class="col-lg-3 col-sm-6 p-0">
                                    <div class="row">
                                        <div class="col-3 px-0 py-2">
                                            <span class="label font-md assigned-service label-warning-ActStaff default-label-staff">TRC</span>
                                            <span class="assigned-service-num"></span>
                                        </div>

                                        <p class="col-9 my-2 fw-bold">
                                            <span class="label font-sm assigned-service-type margin-right-5 label-warning-ActStaff default-label-staff">DEPARTURE</span>
                                            <span class="sla-staff-required">Required: 3</span>
                                            <input class="assigned-sla-type" name="t_8" type="hidden" value="a" />
                                        </p>
                                    </div>
                                    <div class="row">
                                        <div class="col-8 p-0">
                                            <div class="input-group">
                                                <select type="text" name="text" autocomplete="off" class="h-25px assigned-staff input rounded" name="s_8[]">
                                                    <option>Select Staff</option>
                                                    <option value="1571">
                                                        HAM - Banu Kurul
                                                    </option>
                                                    <option value="1764">
                                                        HAM - Christopher Dulanto
                                                        Gamarra
                                                    </option>
                                                    <option value="1560">
                                                        HAM - Dajana Milosevic
                                                    </option>
                                                    <option value="1747">
                                                        HAM - Daniela Sierak
                                                    </option>
                                                    <option value="1390">
                                                        HAM - Diana Yanbei Mi
                                                    </option>
                                                    <option value="1787">
                                                        HAM - Goldy Shikarpuri
                                                    </option>
                                                    <option value="1153">
                                                        HAM - Homayon Behn
                                                    </option>
                                                    <option value="1521">
                                                        HAM - Lucia B Koch
                                                    </option>
                                                    <option value="1519">
                                                        HAM - Marc Schomaker Cabrera
                                                    </option>
                                                    <option value="578">
                                                        HAM - Massiel Katinska Dulanto
                                                        Gamarra
                                                    </option>
                                                    <option value="1653">
                                                        HAM - Matty Barrow
                                                    </option>
                                                    <option value="1678">
                                                        HAM - Milani Pawar
                                                    </option>
                                                    <option value="1497">
                                                        HAM - Monica Di Francesco
                                                    </option>
                                                    <option value="1608">
                                                        HAM - Monika Birnbacher
                                                    </option>
                                                    <option value="1558">
                                                        HAM - Müslüm Calar
                                                    </option>
                                                    <option value="1645">
                                                        HAM - Paulina Alejandra Urra
                                                        Leyton
                                                    </option>
                                                    <option value="891">
                                                        HAM - Ronni Alexis Montero
                                                        Escalante
                                                    </option>
                                                    <option value="1529">
                                                        HAM - Suzan Adrian
                                                    </option>
                                                    <option value="1707">
                                                        HAM - Thu Huong Do
                                                    </option>
                                                    <option value="1761">
                                                        HAM - Vania Assuncao Barreira
                                                    </option>
                                                </select>
                                            </div>
                                        </div>
                                        <div class="col">
                                            <div class="staffBtns d-flex text-end">
                                                <button class="button bg-transparent border-0 ms-1">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                                        <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke-width="1.5"></path>
                                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                                    </svg>
                                                </button>
                                                <button class="button bg-transparent border-0">
                                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" />
                                                    </svg>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col-7"></div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-6 p-0">
                                    <div class="row">
                                        <div class="col pe-0 ps-5">
                                            <p class="no-padding staffTime mt-2 h-6px">
                                                Start Time
                                                <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex mb-2">
                                            <div class="input rounded h-25px">2024-03-31</div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col pe-0 ps-5">
                                            <p class="no-padding staffTime mt-1 h-6px">
                                                Start Time
                                                <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off" class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                    </path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col pe-0 ps-5">
                                            <p class="no-padding staffTime mt-3">
                                                Start Time
                                                <span class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                            </p>
                                        </div>
                                        <div class="col-6 mt-2 d-flex">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off" class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                    </path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-lg-4 col-sm-6 p-0">
                                    <div class="row">
                                        <div class="col px-0">
                                            <p class="no-padding staffTime mt-1 mb-2 h-6px">
                                                Release Time
                                                <span class="label label-warning-slaStaff default-label-staff">SLA</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex mb-2">
                                            <div class="input rounded h-25px">2024-03-31</div>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col px-0">
                                            <p class="no-padding staffTime mt-1 h-6px">
                                                Release Time
                                                <span class="label label-warning-PlnStaff default-label-staff">PLN</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off" class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                    </path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                    <div class="row">
                                        <div class="col px-0">
                                            <p class="no-padding staffTime mt-3">
                                                Release Time
                                                <span class="label bg-primary label-warning-ActStaff default-label-staff">ACT</span>
                                            </p>
                                        </div>
                                        <div class="col-6 d-flex mt-2">
                                            <div class="no-padding">
                                                <input type="text" name="text" autocomplete="off" class="utcTimeInput flatpickr-input input kt_datepicker_8 rounded-start rounded-0 h-25px" />
                                            </div>
                                            <a class="pt-1 greenBtn h-25px w-60px rounded-end fs-7 px-5 getTimeButton">
                                                <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 h-20px">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z">
                                                    </path>
                                                </svg>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script>
        $(document).ready(function() {
            $(".kt_datepicker_8").flatpickr({
                enableTime: true,
                noCalendar: true,
                dateFormat: "H:i",
                time_24hr: true,
            });

            function getCurrentUTCTime() {
                const now = new Date();
                const hours = now.getUTCHours();
                const minutes = now.getUTCMinutes();
                const formattedHours = hours.toString().padStart(2, '0');
                const formattedMinutes = minutes.toString().padStart(2, '0');

            }
            $('.getTimeButton').click(function() {
                const utcTime = getCurrentUTCTime();
                let parentDiv = $(this).parent();
                parentDiv.find('.utcTimeInput').val(utcTime);
            });
        })
    </script>
</x-default-layout>
