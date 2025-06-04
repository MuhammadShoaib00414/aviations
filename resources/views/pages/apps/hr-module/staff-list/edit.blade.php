@php
    $profile = \App\Models\Utility::get_file('uploads/avatar/');

@endphp
<style>
    .cursor-pointer {
        cursor: pointer;
    }

    .invalid {
        border-color: #bf0707 !important;
    }

    .csv-preview-container {
        border: 1px solid #dee2e6;
        border-radius: 4px;
        background: white;
    }

    #csvTable {
        font-family: 'Courier New', monospace;
        font-size: 0.9rem;
        margin-bottom: 0;
    }

    #csvTable th {
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
    }

    #csvTable tr:hover td {
        background-color: #f8f9fa !important;
    }

    #csvTable td {
        border: 1px solid #ececec;
        vertical-align: top;
    }

    .csv-info {
        padding: 6px 12px;
        background: #f8f9fa;
        border-top: 1px solid #dee2e6;
    }
</style>
<div id="flash-message-container">
    {!! Flasher::render() !!}
</div>

<div class="row">
    <div class="col-xl-12">
        <div class="card">
            {{--            <ul class="nav nav-tabs nav-line-tabs px-3" role="tablist" id="useradd-sidenav"> --}}
            <ul class="nav nav-tabs nav-line-tabs px-3" role="tablist" id="useradd-sidenav">
                @can('General Info Profile')
                    <li class="nav-item-inner" role="presentation">
                        <a id="ProfileTabLink" role="tab" aria-selected="true" data-bs-toggle="tab" href="#ProfileTab"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2 text-dark border-0 position-relative active">
                            {{ __('Profile') }}
                            <span class="underline"></span>
                        </a>
                    </li>
                @endcan

                @can('General Info Detail')
                    <li class="nav-item-inner ms-3" role="presentation">
                        <a id="DetailsTabLink" role="tab" aria-selected="false" data-bs-toggle="tab" href="#details"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2 text-dark border-0 position-relative">
                            {{ __('Details') }}
                            <span class="underline"></span>
                        </a>
                    </li>
                @endcan

                @can('General Info Attendance')
                    <li class="nav-item-inner ms-3" role="presentation">
                        <a id="AttendanceTabLink" role="tab" aria-selected="false" data-bs-toggle="tab"
                            href="#attendance2"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2 text-dark border-0 position-relative">
                            {{ __('Attendance') }}
                            <span class="underline"></span>
                        </a>
                    </li>
                @endcan

                @can('General Info Skills')
                    <li class="nav-item-inner ms-3" role="presentation">
                        <a id="SkillsTabLink" role="tab" aria-selected="false" data-bs-toggle="tab" href="#skills"
                            class="nav-link subNav rounded-0 p-1 fs-6 mt-2 text-dark border-0 position-relative">
                            {{ __('Skills') }}
                            <span class="underline"></span>
                        </a>
                    </li>
                @endcan
            </ul>

            <div class="tab-content">
                @can('General Info Profile')
                    <div class="tab-pane fade show active" id="ProfileTab" role="tabpanel" aria-labelledby="ProfileTabLink">
                        @include('pages.apps.hr-module.staff-list.profile.user-info')
                    </div>
                @endcan

                @can('General Info Detail')
                    <div class="tab-pane fade" id="details" role="tabpanel" aria-labelledby="DetailsTabLink">
                        @include('pages.apps.hr-module.staff-list.profile.details')
                    </div>
                @endcan

                @can('General Info Attendance')
                    <div class="tab-pane fade" id="attendance2" role="tabpanel" aria-labelledby="AttendanceTabLink">
                        <div class="card-body py-3">
                            @include('pages.apps.hr-module.staff-list.profile.attendence2')
                        </div>
                    </div>
                @endcan

                @can('General Info Skills')
                    <div class="tab-pane fade" id="skills" role="tabpanel" aria-labelledby="SkillsTabLink">
                        <div class="card-body">
                            <strong>Coming soon page</strong>
                        </div>
                    </div>
                @endcan
            </div>

        </div>
        <!-- Add more sections as needed -->
    </div>
</div>
<div class="modal fade" id="markHours" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel" aria-hidden="true">
    <div class="modal-dialog" role="document">
        <div class="modal-content bg-light">
            <form method="POST" action="{{ route('admin.airlines.store') }}">
                @csrf
                <div class="modal-header darkbluebg text-white px-2 py-0">
                    <h5 class="modal-title fs-6 text-white fw-bold">
                        <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                        Mark Hours
                    </h5>
                    <button type="button"
                        class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                        data-bs-dismiss="modal" aria-label="Close">
                        <span class="fs-3 pt-0" aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body py-2">
                    <div class="row">
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-225px">Location</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-225px">Operating Hours</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-225px">Mileage/Usage Count</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>
                        <div class="col-sm-12 d-flex mt-4">
                            <label class="w-225px"> Fuel Consumption</label>
                            <div class="input-group">
                                <input required="" type="text" autocomplete="off" class="input rounded"
                                    value="">
                            </div>
                        </div>

                    </div>
                </div>
                <div class="modal-footer pt-0">
                    <button type="submit"
                        class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save<i
                            class="fa-save fa-solid"></i></button>
                </div>
            </form>
        </div>
    </div>
</div>
@push('scripts')
<script>
    document.addEventListener("DOMContentLoaded", function () {
        // Activate the tab from the URL hash on load
        var hash = window.location.hash;

        if (hash) {
            var tabLink = document.querySelector('a.nav-link[href="' + hash + '"]');
            if (tabLink) {
                new bootstrap.Tab(tabLink).show();
            }
        } else {
            // Optional: show first tab if no hash present
            let firstTab = document.querySelector('#useradd-sidenav a.nav-link');
            if (firstTab) {
                new bootstrap.Tab(firstTab).show();
            }
        }

        // On tab change, update the URL hash
        document.querySelectorAll('#useradd-sidenav a[data-bs-toggle="tab"]').forEach(function (el) {
            el.addEventListener('shown.bs.tab', function (e) {
                history.replaceState(null, null, e.target.getAttribute('href'));
            });
        });
    });
</script>
@endpush