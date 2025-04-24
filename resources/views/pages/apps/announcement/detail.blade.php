<x-default-layout>
    @section('title')
        Announcement Datail
    @endsection
    <style>
        .innerbanner {
            position: relative;
            width: 100%;
            height: 400px;
            background-size: cover !important;
            background-attachment: fixed !important;
        }

        .innerbanner:after {
            width: 100%;
            height: 100%;
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            z-index: 0;
            background: #171513;
            background: linear-gradient(90deg,
                    rgba(23, 21, 19, 1) 0%,
                    rgba(0, 0, 0, 0.20960259103641454) 100%);
        }

        .innerbanner h3 {
            padding-top: 17%;
            font-size: 40px;
            font-weight: 700;
            font-style: normal;
            font-stretch: normal;
            line-height: 1.41;
            letter-spacing: 0.6px;
            color: #fff;
            position: relative;
            z-index: 1;
        }
    </style>
    <div class="d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep w-275px">Announcement Details</a></li>
            </ul>
        </div>
    </div>
    <div class="row mt-5">
        <div class="col-md-12">
            <div class="innerbanner banner-overlay"
                style="background:url({{ asset('storage/uploads/sample/announcement/8.jpg') }}) no-repeat 0 0;">
                <div class="container">
                    <h3 class="heading-bold text-center aos-init aos-animate">New Aircraft Component Sourcing Policy
                    </h3>
                </div>
            </div>
            <div class="container pt-60">
                <div class="row my-5">
                    <div class="col-md-12">
                        <h1 class="fs-1 fw-bold">New Aircraft Component Sourcing Policy</h1>
                    </div>
                    <div class="col-md-12">
                        <p style="font-weight: 400;text-align:justify"><span>To enhance the reliability, safety, and
                                regulatory compliance of all aircraft maintenance operations, Colombia Used Cars &
                                Spare Parts is introducing a new Aircraft Component Sourcing Policy, effective
                                January 22, 2025. This policy mandates that all aircraft parts must be procured
                                exclusively from certified and approved vendors in accordance with CAA, EASA, and
                                FAA standards. Components received must be fully documented, including traceability
                                records such as Form 1, certificates of conformity, and installation history. The
                                policy introduces stricter pre-delivery inspection protocols to ensure only
                                high-quality parts are integrated into the fleet. Additionally, all sourced
                                components must be digitally logged into the Aviation Management System with
                                complete lifecycle data, including barcodes and metadata for traceability and audit
                                readiness. This initiative is part of a broader commitment to operational
                                excellence, fleet safety, and global compliance, and all related
                                departments—procurement, engineering, maintenance, inventory, and QA—are required to
                                align their processes accordingly.</span></p>
                    </div>
                    <div class="col-md-12">
                        <h1 class="fs-1 fw-bold">Attachments</h1>
                    </div>
                    <div class="col-md-12">
                        <div class="row">
                            <div class="col-lg-2 col-sm-6">
                                <div class="card">
                                    <div
                                        class="card-body p-3 d-flex justify-content-center align-items-center flex-column">
                                        <img src="{{ asset('assets/media/logo/icon/pdf.png') }}" height="100px"
                                            width="110px">
                                        <p class="mt-2 mb-0">dummy.pdf</p>
                                    </div>
                                    <div class="card-footer p-3 d-flex justify-content-between">
                                        <button data-bs-toggle="modal" data-bs-target="#viewDocument"
                                            class="greenBtn rounded">View</button>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="h-25px cursor-pointer">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                        </svg>

                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-6">
                                <div class="card">
                                    <div
                                        class="card-body p-3 d-flex justify-content-center align-items-center flex-column">
                                        <img src="{{ asset('assets/media/logo/icon/doc.png') }}" height="100px"
                                            width="110px">
                                        <p class="mt-2 mb-0">document.doc</p>
                                    </div>
                                    <div class="card-footer p-3 d-flex justify-content-between">
                                        <button data-bs-toggle="modal" data-bs-target="#viewDocument"
                                            class="greenBtn rounded">View</button>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="h-25px cursor-pointer">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                        </svg>

                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-6">
                                <div class="card">
                                    <div
                                        class="card-body p-3 d-flex justify-content-center align-items-center flex-column">
                                        <img src="{{ asset('assets/media/logo/icon/text.png') }}" height="100px"
                                            width="110px">
                                        <p class="mt-2 mb-0">Aircraft-details.text</p>
                                    </div>
                                    <div class="card-footer p-3 d-flex justify-content-between">
                                        <button data-bs-toggle="modal" data-bs-target="#viewDocument"
                                            class="greenBtn rounded">View</button>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="h-25px cursor-pointer">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                        </svg>

                                    </div>
                                </div>
                            </div>
                            <div class="col-lg-2 col-sm-6">
                                <div class="card">
                                    <div
                                        class="card-body p-3 d-flex justify-content-center align-items-center flex-column">
                                        <img src="{{ asset('storage/uploads/sample/announcement/6.png') }}"
                                            height="100px" width="110px">
                                        <p class="mt-2 mb-0">Aricraft-File.png</p>
                                    </div>
                                    <div class="card-footer p-3 d-flex justify-content-between">
                                        <button data-bs-toggle="modal" data-bs-target="#viewDocument"
                                            class="greenBtn rounded">View</button>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" class="h-25px cursor-pointer">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                        </svg>

                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="viewDocument" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <form method="POST" action="{{ route('admin.airlines.store') }}">
                    @csrf
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            Viewer
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn" data-bs-dismiss="modal"
                            aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex my-5">

                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

</x-default-layout>
