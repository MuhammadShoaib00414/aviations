<x-default-layout>
    @section('title')
        Airlines
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!} <!-- Initial message rendering if available -->
    </div>

    @push('styles')
        <style>
            .oceanBg {
                background: #016064d6 !important
            }

            #loader {
                text-align: center;
                background: rgb(0 0 0 / 31%);
                position: fixed;
                z-index: 100000;
                height: 100vh;
                width: 100%;
                top: 0px;
                backdrop-filter: blur(3px);
                left: 0;
                display: none;
            }

            .stLoader {
                width: 85px;
                padding: 17px;
                aspect-ratio: 1;
                border-radius: 50%;
                background: #3378b9;
                --_m: conic-gradient(#0000 10%, #000), linear-gradient(#000 0 0) content-box;
                -webkit-mask: var(--_m);
                mask: var(--_m);
                -webkit-mask-composite: source-out;
                mask-composite: subtract;
                animation: l3 1s infinite linear;
                margin: auto;
                position: relative;
                top: 50%;
            }

            @keyframes l3 {
                to {
                    transform: rotate(1turn)
                }
            }

            .oceanText {
                color: #016064d6 !important
            }
        </style>
    @endpush
    <div id="loader">
        <div class="stLoader"></div>
    </div>

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep">Airlines</a></li>
            </ul>
        </div>
    </div>
    <div class="navigation my-1 ">
        <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
            @can('Airline')
                <li class="nav-item-inner px-0" role="presentation">
                    <button
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0 active "
                        data-bs-toggle="tab" href="#handlingairport" aria-selected="true" role="tab" tabindex="-1">
                        Airlines</button>
                </li>
            @endCan
            @can('Services')
                <li class="nav-item-inner px-0" role="presentation">
                    <button
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0 "
                        data-bs-toggle="tab" id="service_sla" href="#tabstaffloc" aria-selected="false" role="tab"
                        tabindex="-1">
                        Services</button>
                </li>
            @endCan
            @can('Airline Reports')
                <li class="nav-item-inner px-0" role="presentation">
                    <button
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0 "
                        data-bs-toggle="tab" id="report_tab" href="#tabreports" aria-selected="false" role="tab"
                        tabindex="-1">
                        Reports
                    </button>
                </li>
            @endCan

            @can('Airline Other Operator View')
                <li class="nav-item-inner px-0" role="presentation">
                    <button
                        class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0 "
                        data-bs-toggle="tab" id="other_operator" href="#other_operator_tab" aria-selected="false"
                        role="tab" tabindex="-1">
                        Other Operators
                    </button>
                </li>
            @endcan


        </ul>
    </div>

    <div class="tab-content">
        @can('Airline')
            <div class="tab-pane fade show active tableStandard" id="handlingairport" role="tabpanel"
                aria-labelledby="flightsTab-tab">
                @include('pages.apps.airlines.partials.handling_airlines')
            </div>
        @endcan

        @can('Services')
            <!-- ------------services tab----------- -->
            <div class="tab-pane fade tableStandard" id="tabstaffloc" role="tabpanel" aria-labelledby="flightsTab-tab">
                @include('pages.apps.airlines.partials.services')
            </div>
        @endcan

        @can('Airline Reports')
            <!-- ------------report tab----------- -->
            <div class="tab-pane fade tableStandard" id="tabreports" role="tabpanel" aria-labelledby="flightsTab-tab">
                @include('pages.apps.airlines.partials.reports')
            </div>
        @endcan


        @can('Airline Other Operator View')
            <div class="tab-pane fade tableStandard" id="other_operator_tab" role="tabpanel"
                aria-labelledby="other_operator">
                @include('pages.apps.airlines.partials.other_operator')
            </div>
        @endcan


    </div>
    @push('script')
        <script>
            document.getElementById("showService").addEventListener("click", function() {
                var serviceContent = document.getElementById("serviceContent");
                var serviceTable = document.getElementById("serviceTable");
                if (serviceContent.style.display === "none") {
                    serviceContent.style.display = "block";
                    serviceTable.style.display = "block";
                } else {
                    serviceContent.style.display = "none";
                    serviceTable.style.display = "none";
                }
            });
        </script>
        <script>
            // JavaScript to handle tab switching
            $(document).ready(function() {
                $("a[data-toggle='tab']").on('shown.bs.tab', function(e) {
                    var target = $(e.target).attr("href"); // Get the current tab's href
                    $(target).css('display', 'block').addClass('active'); // Show the target tab's content
                    $('.tab-content > .tab-pane').not(target).css('display', 'none').removeClass(
                        'active'); // Hide other tab contents
                });
            });
        </script>


        <script>
            $("#kt_datatable_both_scrolls").DataTable({
                "scrollY": 300,
                "scrollX": true




            });
            "use strict";


            // Class definition
            var KTDatatablesExample = function() {
                // Shared variables
                var table;
                var datatable;


                // Private functions
                var initDatatable = function() {
                    // Set date data order
                    const tableRows = table.querySelectorAll('tbody tr');


                    tableRows.forEach(row => {
                        const dateRow = row.querySelectorAll('td');
                        const realDate = moment(dateRow[3].innerHTML, "DD MMM YYYY, LT")
                            .format(); // select date from 4th column in table
                        dateRow[3].setAttribute('data-order', realDate);
                    });


                    // Init datatable --- more info on datatables: https://datatables.net/manual/
                    datatable = $(table).DataTable({
                        "info": false,
                        'order': [],
                        'pageLength': 10,
                    });
                }


                // Hook export buttons
                var exportButtons = () => {
                    const documentTitle = 'Customer Orders Report';
                    var buttons = new $.fn.dataTable.Buttons(table, {
                        buttons: [{
                                extend: 'copyHtml5',
                                title: documentTitle
                            },
                            {
                                extend: 'excelHtml5',
                                title: documentTitle
                            },
                            {
                                extend: 'csvHtml5',
                                title: documentTitle
                            },
                            {
                                extend: 'pdfHtml5',
                                title: documentTitle
                            }
                        ]
                    }).container().appendTo($('#kt_datatable_example_buttons'));


                    // Hook dropdown menu click event to datatable export buttons
                    const exportButtons = document.querySelectorAll(
                        '#kt_datatable_example_export_menu [data-kt-export]');
                    exportButtons.forEach(exportButton => {
                        exportButton.addEventListener('click', e => {
                            e.preventDefault();


                            // Get clicked export value
                            const exportValue = e.target.getAttribute('data-kt-export');
                            const target = document.querySelector('.dt-buttons .buttons-' +
                                exportValue);


                            // Trigger click event on hidden datatable export buttons
                            target.click();
                        });
                    });
                }


                // Search Datatable --- official docs reference: https://datatables.net/reference/api/search()
                var handleSearchDatatable = () => {
                    const filterSearch = document.querySelector('[data-kt-filter="search"]');
                    filterSearch.addEventListener('keyup', function(e) {
                        datatable.search(e.target.value).draw();
                    });
                }


                // Public methods
                return {
                    init: function() {
                        table = document.querySelector('#kt_datatable_example');


                        if (!table) {
                            return;
                        }


                        initDatatable();
                        exportButtons();
                        handleSearchDatatable();
                    }
                };
            }();


            // On document ready
            KTUtil.onDOMContentLoaded(function() {
                KTDatatablesExample.init();
            });
        </script>


        <script>
            // JavaScript to allow both radio buttons to be selected
            document.querySelectorAll('.form-check-input').forEach(function(input) {
                input.addEventListener('click', function() {
                    if (this.checked) {
                        this.setAttribute('data-checked', 'true');
                    } else {
                        this.removeAttribute('data-checked');
                    }
                });
            });
        </script>
    @endpush
</x-default-layout>
