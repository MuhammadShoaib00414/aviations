<x-default-layout>
    @section('title')
        Security Dashboard
    @endsection
    <style>
        .card-primary.card-outline {
            border-top: 3px solid #007bff;
        }

        .card-danger.card-outline {
            border-top: 3px solid #dc3545;
        }

        .card-success.card-outline {
            border-top: 3px solid #28a745;
        }

        .card-warning.card-outline {
            border-top: 3px solid #ffc107;
        }

        .bg-info {
            background-color: #17a2b8 !important;
        }

        .bg-danger {
            background-color: #dc3545 !important;
        }

        .bg-success {
            background-color: #28a745 !important;
        }

        .bg-warning {
            background-color: #ffc107 !important;
        }

        .info-box {
            box-shadow: 0 0 1px rgba(0, 0, 0, .125), 0 1px 3px rgba(0, 0, 0, .2);
            border-radius: .25rem;
            background-color: #fff;
            display: -ms-flexbox;
            display: flex;
            margin-bottom: 1rem;
            min-height: 80px;
            padding: .5rem;
            position: relative;
            width: 100%;
        }

        .callout.callout-info {
            border-left-color: #117a8b;
        }

        .callout {
            border-left: 5px solid #e9ecef;
        }

        .btn-xs {
            padding: .125rem .25rem;
            font-size: .75rem;
            line-height: 1.5;
        }

        .btn-primary {
            color: #fff;
            background-color: #007bff !important;
            border-color: #007bff !important;
            box-shadow: none;
        }

        .small-box {
            border-radius: .25rem;
            box-shadow: 0 0 1px rgba(0, 0, 0, .125), 0 1px 3px rgba(0, 0, 0, .2);
            display: block;
            margin-bottom: 20px;
            color: white;
            position: relative;
        }

        .small-box>.inner {
            padding: 10px;
        }

        .small-box .icon>i.fa,
        .small-box .icon>i.fab,
        .small-box .icon>i.fad,
        .small-box .icon>i.fal,
        .small-box .icon>i.far,
        .small-box .icon>i.fas,
        .small-box .icon>i.ion {
            font-size: 70px;
            top: 20px;
        }

        .small-box .icon>i {
            font-size: 90px;
            position: absolute;
            right: 15px;
            top: 15px;
            color: #fff
        }

        .fa-solid,
        .fas {
            font-weight: 900;
        }

        .small-box>.small-box-footer {
            background-color: rgba(0, 0, 0, .1);
            color: rgba(255, 255, 255, .8);
            display: block;
            padding: 3px 0;
            position: relative;
            text-align: center;
            text-decoration: none;
            z-index: 10;
        }
    </style>
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Security</a></li>
                <li><a href="#" class="secondStep w-225px">Security Dashboard</a></li>
            </ul>
        </div>
    </div>
    <div class="container-fluid"><br>
        <h4 class="card-title">Today's Stats</h4><br>
        <div class="row">

            <div class="col-sm-6 col-lg-3">
                <div class="small-box bg-info">
                    <div class="inner">
                        <h3 class="text-white">2</h3>
                        <p>Successful login</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-regular fa-circle-check"></i>
                    </div>
                    <a href="sqli-logs.php" class="small-box-footer">View Logs <i
                            class="fas fa-arrow-circle-right text-light"></i></a>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3 class="text-white">0</h3>
                        <p>Failed login</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-regular fa-circle-xmark"></i>
                    </div>
                    <a href="badbot-logs.php" class="small-box-footer">View Logs <i
                            class="fas fa-arrow-circle-right text-light"></i></a>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="small-box bg-success">
                    <div class="inner">
                        <h3 class="text-white">0</h3>
                        <p>Proxies</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-globe"></i>
                    </div>
                    <a href="proxy-logs.php" class="small-box-footer">View Logs <i
                            class="fas fa-arrow-circle-right text-light"></i></a>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="small-box bg-warning">
                    <div class="inner">
                        <h3 class="text-white">0</h3>
                        <p>Blocked ips</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-solid fa-ban"></i>
                    </div>
                    <a href="spammer-logs.php" class="small-box-footer">View Logs <i
                            class="fas fa-arrow-circle-right text-light"></i></a>
                </div>
            </div>
        </div>

        <br>
        <h4 class="card-title">Overall Statistics</h4><br>

        <div class="row">
            <div class="col-12">
                <iframe
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d28946.5773776513!2d67.07080590829028!3d24.921092384916648!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3eb338b808bfd6b1%3A0x997b1a02c2570822!2sGulshan-e-Iqbal%2C%20Karachi%2C%20Karachi%20City%2C%20Sindh%2C%20Pakistan!5e0!3m2!1sen!2s!4v1736762754686!5m2!1sen!2s"
                    width="100%" height="450" style="border:0;" allowfullscreen="" loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </div>

        <div class="card card-primary card-outline mt-5">
            <div class="card-header">
                <h3 class="card-title">Recent Login</h3>
            </div>
            <div class="card-body">
                <div class="row mt-2">
                    <div class="col searchCol ">
                        <div class="d-flex align-items-center position-relative">
                            <i>
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            <input type="text" data-kt-docs-table-filter="search" id="airlineOperatorSearch"
                                name="datatables-search" class="input rounded py-2 w-250px ps-4" placeholder="Search"
                                fdprocessedid="7kyne5">
                        </div>
                    </div>
                </div>
                <div class="data-table table-responsive">
                    <table class="table dataTable no-footer mt-4 tableStandard">
                        <thead>
                            <tr>
                                <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                                <th class="text-center align-middle text-nowrap px-5">Username</th>
                                <th class="text-center align-middle text-nowrap px-5">IP Address</th>
                                <th class="text-center align-middle text-nowrap px-5">Date & Time</th>
                                <th class="text-center align-middle text-nowrap px-5">Login Status</th>
                                <th class="text-center align-middle text-nowrap px-5">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="">1</td>
                                <td class="">Ander Romaniaka</td>
                                <td class="">46.36.112.131</td>
                                <td class="">2024-11-24 10:15</td>
                                <td class=""><span
                                        class="label-warning-PlnStaff rounded text-center p-1 text-light fw-normal w-95px">Successful</span>
                                </td>
                                <td class="d-flex justify-content-center">
                                    <a href="{{url('live-traffic')}}" target="_blank">
                                        <button type="submit"
                                            class="submitButton fs-8 h-20px my-0 d-flex justify-content-between align-items-center me-0">
                                          View more
                                        </button>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td class="">2</td>
                                <td class="">Orge Mathew</td>
                                <td class="">185.119.3.140</td>
                                <td class="">2024-12-06 18:21</td>
                                <td class=""><span
                                        class="label-warning-PlnStaff rounded text-center p-1 text-light fw-normal w-95px">Successful</span>
                                </td>
                                <td class="d-flex justify-content-center">
                                    <a href="{{url('live-traffic')}}" target="_blank">
                                        <button type="submit"
                                            class="submitButton fs-8 h-20px my-0 d-flex justify-content-between align-items-center me-0">
                                          View more
                                        </button>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td class="">3</td>
                                <td class="">Linea Keblucia</td>
                                <td class="">41.140.209.153</td>
                                <td class="">2024-12-11 22:04</td>
                                <td class=""><span
                                        class="label-red rounded text-center p-1 text-light fw-nd-flex justify-content-centerormal">Failed</span>
                                </td>
                                <td class="d-flex justify-content-center">
                                    <a href="{{url('live-traffic')}}" target="_blank">
                                        <button type="submit"
                                            class="submitButton fs-8 h-20px my-0 d-flex justify-content-between align-items-center me-0">
                                          View more
                                        </button>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td class="">4</td>
                                <td class="">Carmelio Foller</td>
                                <td class="">185.191.171.19</td>
                                <td class="">2024-12-19 07:32</td>
                                <td class=""><span
                                        class="label-warning-PlnStaff rounded text-center p-1 text-light fw-normal w-95px">Successful</span>
                                </td>
                                <td class="d-flex justify-content-center">
                                    <a href="{{url('live-traffic')}}" target="_blank">
                                        <button type="submit"
                                            class="submitButton fs-8 h-20px my-0 d-flex justify-content-between align-items-center me-0">
                                          View more
                                        </button>
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="card card-primary card-outline mt-5">
            <div class="card-header">
                <h3 class="card-title">Recent Logout</h3>
            </div>
            <div class="card-body">
                <div class="row mt-2">
                    <div class="col searchCol ">
                        <div class="d-flex align-items-center position-relative">
                            <i>
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            <input type="text" data-kt-docs-table-filter="search" id="airlineOperatorSearch"
                                name="datatables-search" class="input rounded py-2 w-250px ps-4" placeholder="Search"
                                fdprocessedid="7kyne5">
                        </div>
                    </div>
                </div>
                <div class="data-table table-responsive">
                    <table class="table dataTable no-footer mt-4 tableStandard">
                        <thead>
                            <tr>
                                <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                                <th class="text-center align-middle text-nowrap px-5">Username</th>
                                <th class="text-center align-middle text-nowrap px-5">IP Address</th>
                                <th class="text-center align-middle text-nowrap px-5">Date & Time</th>
                                <th class="text-center align-middle text-nowrap px-5">Login Status</th>
                                <th class="text-center align-middle text-nowrap px-5">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td class="">1</td>
                                <td class="">Ander Romaniaka</td>
                                <td class="">46.36.112.131</td>
                                <td class="">2024-11-24 10:15</td>
                                <td class=""><span
                                        class="label-warning-PlnStaff rounded text-center p-1 text-light fw-normal w-95px">Successful</span>
                                </td>
                                <td class="d-flex justify-content-center">
                                    <a href="{{url('live-traffic')}}" target="_blank">
                                        <button type="submit"
                                            class="submitButton fs-8 h-20px my-0 d-flex justify-content-between align-items-center me-0">
                                          View more
                                        </button>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td class="">2</td>
                                <td class="">Orge Mathew</td>
                                <td class="">185.119.3.140</td>
                                <td class="">2024-12-06 18:21</td>
                                <td class=""><span
                                        class="label-warning-PlnStaff rounded text-center p-1 text-light fw-normal w-95px">Successful</span>
                                </td>
                                <td class="d-flex justify-content-center">
                                    <a href="{{url('live-traffic')}}" target="_blank">
                                        <button type="submit"
                                            class="submitButton fs-8 h-20px my-0 d-flex justify-content-between align-items-center me-0">
                                          View more
                                        </button>
                                    </a>
                                </td>
                            </tr>
                            <tr>
                                <td class="">3</td>
                                <td class="">Carmelio Foller</td>
                                <td class="">185.191.171.19</td>
                                <td class="">2024-12-19 07:32</td>
                                <td class=""><span
                                        class="label-warning-PlnStaff rounded text-center p-1 text-light fw-normal w-95px">Successful</span>
                                </td>
                                <td class="d-flex justify-content-center">
                                    <a href="{{url('live-traffic')}}" target="_blank">
                                        <button type="submit"
                                            class="submitButton fs-8 h-20px my-0 d-flex justify-content-between align-items-center me-0">
                                          View more
                                        </button>
                                    </a>
                                </td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>
    @push('scripts')
        <script></script>
    @endpush
</x-default-layout>
