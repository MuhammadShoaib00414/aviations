<x-default-layout>
    @section('title')
        Announcement Dashboard
    @endsection
    <style>
        .homeshistory {
            overflow: hidden;
            background-size: cover !important;
            background-position: top center !important;
        }

        .homeshistory .label-box {
            z-index: 5;
            padding: 8px;
            top: 68%;
            -webkit-transition: all 0.2s linear;
            -moz-transition: all 0.2s linear;
            -o-transition: all 0.2s linear;
            transition: all 0.2s linear;
            background: linear-gradient(180deg, rgb(255 255 225 / 0%) 0%, rgb(1 1 1) 35%);
        }

        .homeshistory .label-box .pra {
            -webkit-transition: 0.5s;
            transition: 0.5s;
            opacity: 0;
        }

        .homeshistory:hover .label-box {
            top: 0;
            background: linear-gradient(180deg, rgb(255 255 255 / 0%) 0%, rgb(1 1 1) 100%)
        }

        .homeshistory:hover .label-box .pra {
            opacity: 1;
        }

        .homeshistory:hover .label-box h3 {
            padding-top: 50%;
        }
    </style>
    <div class="d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep w-275px">Announcement Dashboard</a></li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-md-12">
            <ul class="history-slider ps-0 slick-initialized slick-slider">
                <div class="slick-list draggable">
                    <div class="slick-track row">
                        <div class="col-lg-3 col-sm-6 mt-10 px-10">
                            <div class="home-his-box">
                                <h4 class="heading-semibold text-muted fs-3 text-center fw-bold">2025-04-19</h4>
                                <div class="homeshistory position-relative h-225px"
                                    style="background:url({{ asset('storage/uploads/sample/announcement/1.jpg') }}) no-repeat">
                                    <div class="overlay-area"></div>
                                    <div class="label-box h-100 w-100 text-start text-light position-absolute">
                                        <h3 class="text-light fs-3 fw-bold"> New Ground Crew Safety Protocols Introduced
                                        </h3>
                                        <div class="pra mt-3">
                                            <a href="{{ url('Announcement-detail') }}" target="_blank"
                                                class="text-light fw-semibold"><span>
                                                    Learn More
                                                </span> <i class="learn_more_icon"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-10 px-10">
                            <div class="home-his-box">
                                <h4 class="heading-semibold text-muted fs-3 text-center fw-bold">2025-04-17</h4>
                                <div class="homeshistory position-relative h-225px"
                                    style="background:url({{ asset('storage/uploads/sample/announcement/2.jpeg') }}) no-repeat">
                                    <div class="overlay-area"></div>
                                    <div class="label-box h-100 w-100 text-start text-light position-absolute">
                                        <h3 class="text-light fs-3 fw-bold"> Military Aircraft Handling Briefing Update
                                        </h3>
                                        <div class="pra mt-3">
                                            <a href="{{ url('Announcement-detail') }}" target="_blank"
                                                class="text-light fw-semibold"><span>
                                                    Learn More
                                                </span> <i class="learn_more_icon"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-10 px-10">
                            <div class="home-his-box">
                                <h4 class="heading-semibold text-muted fs-3 text-center fw-bold">2025-04-02</h4>
                                <div class="homeshistory position-relative h-225px"
                                    style="background:url({{ asset('storage/uploads/sample/announcement/3.jpg') }}) no-repeat">
                                    <div class="overlay-area"></div>
                                    <div class="label-box h-100 w-100 text-start text-light position-absolute">
                                        <h3 class="text-light fs-3 fw-bold">Emergency Evacuation Drill Scheduled</h3>
                                        <div class="pra mt-3">
                                            <a href="{{ url('Announcement-detail') }}" target="_blank"
                                                class="text-light fw-semibold"><span>
                                                    Learn More
                                                </span> <i class="learn_more_icon"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-10 px-10">
                            <div class="home-his-box">
                                <h4 class="heading-semibold text-muted fs-3 text-center fw-bold">2025-03-15</h4>
                                <div class="homeshistory position-relative h-225px"
                                    style="background:url({{ asset('storage/uploads/sample/announcement/4.jpg') }}) no-repeat">
                                    <div class="overlay-area"></div>
                                    <div class="label-box h-100 w-100 text-start text-light position-absolute">
                                        <h3 class="text-light fs-3 fw-bold">Aerial Training Operations Underway</h3>
                                        <div class="pra mt-3">
                                            <a href="{{ url('Announcement-detail') }}" target="_blank"
                                                class="text-light fw-semibold"><span>
                                                    Learn More
                                                </span> <i class="learn_more_icon"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-10 px-10">
                            <div class="home-his-box">
                                <h4 class="heading-semibold text-muted fs-3 text-center fw-bold">2025-03-11</h4>
                                <div class="homeshistory position-relative h-225px"
                                    style="background:url({{ asset('storage/uploads/sample/announcement/5.png') }}) no-repeat">
                                    <div class="overlay-area"></div>
                                    <div class="label-box h-100 w-100 text-start text-light position-absolute">
                                        <h3 class="text-light fs-3 fw-bold">Urban Air Mobility Strategy Discussion</h3>
                                        <div class="pra mt-3">
                                            <a href="{{ url('Announcement-detail') }}" target="_blank" class="text-light fw-semibold"
                                                tabindex="0"><span> Learn More
                                                </span> <i class="learn_more_icon"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-10 px-10">
                            <div class="home-his-box">
                                <h4 class="heading-semibold text-muted fs-3 text-center fw-bold">2025-03-01</h4>
                                <div class="homeshistory position-relative h-225px"
                                    style="background:url({{ asset('storage/uploads/sample/announcement/6.png') }}) no-repeat">
                                    <div class="overlay-area"></div>
                                    <div class="label-box h-100 w-100 text-start text-light position-absolute">
                                        <h3 class="text-light fs-3 fw-bold">New Cargo Packaging Regulations</h3>
                                        <div class="pra mt-3">
                                            <a href="{{ url('Announcement-detail') }}" target="_blank" class="text-light fw-semibold"
                                                tabindex="0"><span> Learn More
                                                </span> <i class="learn_more_icon"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-10 px-10">
                            <div class="home-his-box">
                                <h4 class="heading-semibold text-muted fs-3 text-center fw-bold">2025-01-25</h4>
                                <div class="homeshistory position-relative h-225px"
                                    style="background:url({{ asset('storage/uploads/sample/announcement/7.webp') }}) no-repeat">
                                    <div class="overlay-area"></div>
                                    <div class="label-box h-100 w-100 text-start text-light position-absolute">
                                        <h3 class="text-light fs-3 fw-bold">Aircraft Maintenance Training Program</h3>
                                        <div class="pra mt-3">
                                            <a href="{{ url('Announcement-detail') }}" target="_blank" class="text-light fw-semibold"
                                                tabindex="0"><span> Learn More
                                                </span> <i class="learn_more_icon"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-10 px-10">
                            <div class="home-his-box">
                                <h4 class="heading-semibold text-muted fs-3 text-center fw-bold">2025-01-22</h4>
                                <div class="homeshistory position-relative h-225px"
                                    style="background:url({{ asset('storage/uploads/sample/announcement/8.jpg') }}) no-repeat">
                                    <div class="overlay-area"></div>
                                    <div class="label-box h-100 w-100 text-start text-light position-absolute">
                                        <h3 class="text-light fs-3 fw-bold">New Aircraft Component Sourcing Policy</h3>
                                        <div class="pra mt-3">
                                            <a href="{{ url('Announcement-detail') }}" target="_blank" class="text-light fw-semibold"
                                                tabindex="0"><span>
                                                    Learn More
                                                </span> <i class="learn_more_icon"></i></a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </ul>
        </div>
    </div>
</x-default-layout>
