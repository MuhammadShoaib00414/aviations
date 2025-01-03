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
                        <p>SQLi Attacks</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-code"></i>
                    </div>
                    <a href="sqli-logs.php" class="small-box-footer">View Logs <i
                            class="fas fa-arrow-circle-right text-light"></i></a>
                </div>
            </div>
            <div class="col-sm-6 col-lg-3">
                <div class="small-box bg-danger">
                    <div class="inner">
                        <h3 class="text-white">0</h3>
                        <p>Bad Bots</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-robot"></i>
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
                        <p>Spammers</p>
                    </div>
                    <div class="icon">
                        <i class="fas fa-keyboard"></i>
                    </div>
                    <a href="spammer-logs.php" class="small-box-footer">View Logs <i
                            class="fas fa-arrow-circle-right text-light"></i></a>
                </div>
            </div>
        </div>

        <br>
        <h4 class="card-title">Overall Statistics</h4><br>

        <div class="row">
            <div class="col-lg-7">
                <div id="panel-network" class="card card-secondary card-outline">
                    <div class="card-header">
                        <h3 class="card-title"><i class="fas fa-chart-bar me-3"></i> Threat Statistics</h3>
                    </div>
                    <div class="card-body">
                        <canvas id="log-stats" width="619" height="309"
                            style="display: block; box-sizing: border-box; height: 225px; width: 619px;"></canvas>
                    </div>
                </div>

            </div>
            <div class="col-lg-5">
                <div class="row">
                    <div class="col-sm-6 col-lg-6">
                        <div class="card card-primary card-outline">
                            <div class="card-body text-center">
                                <p class="text-uppercase mar-btm text-lg">SQL Injections</p>
                                <i class="fas fa-code fs-1 text-dark"></i>
                                <hr>
                                <p class="h3 text-thin">61</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-6">
                        <div class="card card-danger card-outline">
                            <div class="card-body text-center">
                                <p class="text-uppercase mar-btm text-lg">Bad Bots</p>
                                <i class="fas fa-robot fs-1 text-dark"></i>
                                <hr>
                                <p class="h3 text-thin">2</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-6 col-lg-6 mt-4">
                        <div class="card card-success card-outline">
                            <div class="card-body text-center">
                                <p class="text-uppercase mar-btm text-lg">Proxies</p>
                                <i class="fas fa-globe fs-1 text-dark"></i>
                                <hr>
                                <p class="h3 text-thin">0</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-lg-6 mt-4">
                        <div class="card card-warning card-outline">
                            <div class="card-body text-center">
                                <p class="text-uppercase mar-btm text-lg">Spammers</p>
                                <i class="fas fa-keyboard fs-1 text-dark"></i>
                                <hr>
                                <p class="h3 text-thin">0</p>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>

        <div class="card card-primary card-outline mt-5">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-stream me-3"></i> Modules Status</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    <div class="col-md-4">
                        <div class="card card-body bg-light">
                            <center>
                                <h5><i class="fas fa-shield-alt"></i> &nbsp;Protection Modules</h5>
                            </center>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card card-body bg-light">
                            <center>
                                <strong><i class="fas fa-code"></i> SQLi</strong><br>Protection
                                <hr>

                                <h4><span class="badge badge-success"><i class="fas fa-check"></i> ON</span></h4>
                            </center>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card card-body bg-light">
                            <center>
                                <strong><i class="fas fa-robot"></i> Bad Bots</strong><br>Protection
                                <hr>

                                <h4><span class="badge badge-success"><i class="fas fa-check"></i> ON</span></h4>
                            </center>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card card-body bg-light">
                            <center>
                                <strong><i class="fas fa-globe"></i> Proxy</strong><br>Protection<br>
                                <hr>

                                <h4><span class="badge badge-danger"><i class="fas fa-times"></i> OFF</span></h4>
                            </center>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="card card-body bg-light">
                            <center>
                                <strong><i class="fas fa-keyboard"></i> Spam</strong><br>Protection<br>
                                <hr>

                                <h4><span class="badge badge-danger"><i class="fas fa-times"></i> OFF</span></h4>
                            </center>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-4 mt-4">
                        <div class="card card-body bg-light">
                            <center>
                                <h5><i class="fas fa-list-ul"></i> &nbsp;Logging Settings</h5>
                            </center>
                        </div>
                    </div>
                    <div class="col-md-2 mt-4">
                        <div class="card card-body bg-light">
                            <center>
                                <strong><i class="fas fa-code"></i> SQLi</strong><br>Logging
                                <hr>

                                <h4><span class="badge badge-success"><i class="fas fa-check"></i> ON</span></h4>
                            </center>
                        </div>
                    </div>
                    <div class="col-md-2 mt-4">
                        <div class="card card-body bg-light">
                            <center>
                                <strong><i class="fas fa-robot"></i> Bad Bots</strong><br>Logging
                                <hr>

                                <h4><span class="badge badge-success"><i class="fas fa-check"></i> ON</span></h4>
                            </center>
                        </div>
                    </div>
                    <div class="col-md-2 mt-4">
                        <div class="card card-body bg-light">
                            <center>
                                <strong><i class="fas fa-globe"></i> Proxy</strong><br>Logging <br>
                                <hr>

                                <h4><span class="badge badge-success"><i class="fas fa-check"></i> ON</span></h4>
                            </center>
                        </div>
                    </div>
                    <div class="col-md-2 mt-4">
                        <div class="card card-body bg-light">
                            <center>
                                <strong><i class="fas fa-keyboard"></i> Spam</strong><br>Logging<br>
                                <hr>

                                <h4><span class="badge badge-success"><i class="fas fa-check"></i> ON</span></h4>
                            </center>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6 mt-4">
                <div class="info-box">
                    <span class="info-box-icon bg-dark w-70px h-70px d-flex justify-content-center align-items-center"><i class="fas fs-1 text-light fa-globe"></i></span>
                    <div class="info-box-content ms-3 mt-3">
                        <span class="info-box-text fs-4">GeoIP API Status</span><br>
                        <span class="info-box-number fs-4">
                            <font color="green">Online</font>
                        </span>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mt-4">
                <div class="info-box">
                    <span class="info-box-icon bg-dark w-70px h-70px d-flex justify-content-center align-items-center"><i class="fas fs-1 text-light fa-cloud"></i></span>
                    <div class="info-box-content ms-3 mt-3">
                        <span class="info-box-text fs-4">Proxy Detection API Status</span><br>
                        <span class="info-box-number fs-4">
                            <font color="red">Disabled</font>
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card card-primary card-outline">
                    <div class="card-header with-border align-items-center">
                        <h3 class="card-title">Recent Logs</h3>
                        <a href="all-logs.php" class="btn btn-flat btn-primary btn-sm float-sm-right"><i
                                class="fas fa-list"></i> View All</a>
                    </div>
                    <div class="card-body">

                        <p class="bg-dark text-white text-center"><i class="fas fa-user pull-left"></i>
                            46.36.112.131</p>

                        <div class="media d-flex align-items-start">
                            <div class="media-body w-100 me-2">

                                <p><i class="fas fa-file-alt"></i> Threat Type:
                                    <button class="btn btn-xs btn-primary btn-flat p-2" fdprocessedid="lgtrb9"><i
                                            class="fas fa-code"></i> <b>SQLi</b></button>
                                </p>
                                <p><i class="fas fa-calendar"></i> 19 December 2024 at 04:25</p>

                            </div>
                            <p class="w-80px">

                                <a href="log-details.php?id=177" class="btn btn-sm btn-flat btn-block w-80px btn-primary"><i
                                        class="fas fa-tasks"></i> Details</a>

                                <a href="all-logs.php?delete-id=177"
                                    class="btn btn-sm btn-flat btn-block w-80px btn-danger mt-4"><i class="fas fa-trash"></i>
                                    Delete</a>

                            </p>
                        </div>
                        <hr>

                        <p class="bg-dark text-white text-center"><i class="fas fa-user pull-left"></i>
                            2804:29b8:504a:5a37:3907:184c</p>

                        <div class="media d-flex align-items-start">
                            <div class="media-body w-100 me-2">

                                <p><i class="fas fa-file-alt"></i> Threat Type:
                                    <button class="btn btn-xs btn-primary btn-flat p-2" fdprocessedid="gph0l"><i
                                            class="fas fa-code"></i> <b>SQLi</b></button>
                                </p>
                                <p><i class="fas fa-calendar"></i> 19 December 2024 at 01:15</p>

                            </div>
                            <p class="w-80px">

                                <a href="log-details.php?id=176" class="btn btn-sm btn-flat btn-block w-80px btn-primary"><i
                                        class="fas fa-tasks"></i> Details</a>

                                <a href="all-logs.php?delete-id=176"
                                    class="btn btn-sm btn-flat btn-block w-80px btn-danger mt-4"><i class="fas fa-trash"></i>
                                    Delete</a>

                            </p>
                        </div>
                        <hr>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-primary card-outline">
                    <div class="card-header with-border align-items-center">
                        <h3 class="card-title">Recent IP Bans</h3>
                        <a href="bans-ip.php" class="btn btn-flat btn-primary btn-sm float-sm-right"><i
                                class="fas fa-list"></i> View All</a>
                    </div>
                    <div class="card-body">
                        <div class="callout callout-info p-4 my-3 bg-white rounded shadow-sm">
                            <p>There are no recent <b>IP Bans</b></p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card card-primary card-outline">
                    <div class="card-header with-border">
                        <h3 class="card-title">Statistics</h3>
                    </div>
                    <div class="card-body">
                        <table class="table table-bordered table-hover">
                            <thead class="thead-light">
                                <tr class="active">
                                    <th><i class="fas fa-list"></i> Threat Logs</th>
                                    <th>Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Total</td>
                                    <td>63</td>
                                </tr>
                                <tr>
                                    <td>Today</td>
                                    <td>2</td>
                                </tr>
                                <tr>
                                    <td>This month</td>
                                    <td>63</td>
                                </tr>
                                <tr>
                                    <td>This year</td>
                                    <td>63</td>
                                </tr>
                            </tbody>
                            <thead class="thead-light">
                                <tr class="active">
                                    <th><i class="fas fa-ban"></i> IP Bans</th>
                                    <th>Value</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td>Total</td>
                                    <td>0</td>
                                </tr>
                                <tr>
                                    <td>Today</td>
                                    <td>0</td>
                                </tr>
                                <tr>
                                    <td>This month</td>
                                    <td>0</td>
                                </tr>
                                <tr>
                                    <td>This year</td>
                                    <td>0</td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>

        <div class="card card-primary card-outline mt-5">
            <div class="card-header">
                <h3 class="card-title">Threats by Country</h3>
            </div>
            <div class="card-body">
                <div class="row mt-2">
                    <div class="col searchCol ">
                        <div class="d-flex align-items-center position-relative">
                            <i>
                                <span class="path1"></span>
                                <span class="path2"></span>
                            </i>
                            <input type="text" data-kt-docs-table-filter="search" id="airlineOperatorSearch" name="datatables-search" class="input rounded py-2 w-250px ps-4" placeholder="Search" fdprocessedid="7kyne5">
                        </div>
                    </div>
                </div>
                <div class="table-responsive mt-2">
                    <table class="table tableStandard">
                        <thead>
                            <tr>
                                <th>
                                    Country
                                </th>
                                <th>Threads</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>Albania</td>
                                <td>1</td>
                            </tr>
                            <tr>
                                <td>Argentina</td>
                                <td>1</td>
                            </tr>
                            <tr>
                                <td>Armenia</td>
                                <td>1</td>
                            </tr>
                            <tr>
                                <td>Austria</td>
                                <td>1</td>
                            </tr>
                            <tr>
                                <td>Azerbaijan</td>
                                <td>1</td>
                            </tr>
                            <tr>
                                <td> Indonesia	</td>
                                <td>10</td>
                            </tr>
                            <tr>
                                <td> India	</td>
                                <td>6</td>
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
