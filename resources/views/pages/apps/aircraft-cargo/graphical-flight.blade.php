<x-default-layout>
    <style>
        .startDiv {
            border-bottom: 30px solid transparent;
            border-Top: 30px solid transparent;
            border-right: 50px solid #343434;
            height: 200px;
        }

        td {
            font-size: 0.85rem !important
        }

        .blue {
            background-color: #A5CEFF !important
        }

        .purple {
            background-color: #FAD0FF !important
        }

        .green {
            background-color: #AEFFB8 !important
        }

        .lightgreen {
            background-color: #E6FFD5 !important
        }

        .skyblue {
            background-color: #B8FEFC !important
        }

        .caramel {
            background-color: #F8FEDC !important
        }

        .pink {
            background-color: #FAD5C2 !important
        }

        .white {
            background-color: #ffffff !important
        }

        .gray {
            background-color: #ABABAB !important
        }
    </style>

    <!-- Flight Selection Dropdown -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Select Flight for Current Month</h3>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <label for="flightSelect" class="form-label">Available Flights</label>
                            <select id="flightSelect" class="form-select" data-control="select2"
                                data-placeholder="Select a flight...">
                                <option value="">Select a flight...</option>
                                @foreach($flights ?? [] as $flight)
                                    <option value="{{ $flight['id'] }}">{{ $flight['display_name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <div id="flightInfo" class="d-none">
                                <div class="alert alert-info">
                                    <strong>Selected Flight:</strong> <span id="selectedFlightInfo"></span><br>
                                    <strong>Aircraft:</strong> <span id="selectedAircraft"></span><br>
                                    <strong>Date/Time:</strong> <span id="selectedDateTime"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="table-responsive">
                <table class="table">
                    <tr>
                        <td class="text-center border-end border-bottom border-dark border-opacity-25">CPT-5</td>
                        <td class="text-center border-end border-bottom border-dark border-opacity-25" colspan="2">
                            CPT-4
                        </td>
                        <td class="text-center border-end border-bottom border-dark border-opacity-25" colspan="2">
                            CPT-3
                        </td>
                        <td class="text-center border-end border-bottom border-dark border-opacity-25" colspan="3">
                            CPT-2
                        </td>
                        <td class="text-center border-end border-bottom border-dark border-opacity-25" colspan="3">
                            CPT-1
                        </td>
                    </tr>
                    <tr>
                        <td class="text-center border-end border-bottom border-dark border-opacity-25">
                            <p>Weight (KGs)</p>
                            <p>CPM: <span id="cpm-weight-5">-</span></p>
                            <p>LDM: <span id="ldm-weight-5">-</span></p>
                        </td>
                        <td class="text-center border-end border-bottom border-dark border-opacity-25" colspan="2">
                            <p>Weight (KGs)</p>
                            <p>CPM: <span id="cpm-weight-4">-</span></p>
                            <p>LDM: <span id="ldm-weight-4">-</span></p>
                        </td>
                        <td class="text-center border-end border-bottom border-dark border-opacity-25" colspan="2">
                            <p>Weight (KGs)</p>
                            <p>CPM: <span id="cpm-weight-3">-</span></p>
                            <p>LDM: <span id="ldm-weight-3">-</span></p>
                        </td>
                        <td class="text-center border-end border-bottom border-dark border-opacity-25" colspan="3">
                            <p>Weight (KGs)</p>
                            <p>CPM: <span id="cpm-weight-2">-</span></p>
                            <p>LDM: <span id="ldm-weight-2">-</span></p>
                        </td>
                        <td class="text-center border-end border-bottom border-dark border-opacity-25" colspan="3">
                            <p>Weight (KGs)</p>
                            <p>CPM: <span id="cpm-weight-1">-</span></p>
                            <p>LDM: <span id="ldm-weight-1">-</span></p>
                        </td>
                    </tr>
                    <tr>
                        <td class="p-0">
                            <div class="d-flex">
                                <div class="startDiv"></div>
                                <div data-position="cpt5-main"
                                    class="gray position-relative h-200px p-3 w-lg-100px w-md-85px w-xxl-125px d-flex justify-content-center align-items-center border border-dark">
                                    <p class="pb-3 mb-0 position-absolute top-0 start-0 fw-semibold ps-1 pt-3 w-100">
                                    </p>
                                    <p class="pb-3 mb-0 text-center position-absolute w-100">-</p>
                                    <p
                                        class="pb-3 mb-0 position-absolute bottom-0 end-0 fw-semibold pe-1 w-100 text-end pt-3">
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="p-0">
                            <div class="d-flex">
                                <div data-position="cpt4-row1-left"
                                    class="gray position-relative h-100px p-3 w-lg-75px w-md-65px w-xxl-90px d-flex justify-content-center align-items-center border border-dark">
                                    <p class="pb-3 mb-0 position-absolute top-0 start-0 fw-semibold ps-1 pt-3 w-100">
                                    </p>
                                    <p class="pb-3 mb-0 text-center position-absolute w-100">-</p>
                                    <p
                                        class="pb-3 mb-0 position-absolute bottom-0 end-0 fw-semibold pe-1 w-100 text-end pt-3">
                                    </p>
                                </div>
                                <div data-position="cpt4-row1-right"
                                    class="gray position-relative h-100px p-3 w-lg-75px w-md-65px w-xxl-90px d-flex justify-content-center align-items-center border border-dark">
                                    <p class="pb-3 mb-0 position-absolute top-0 start-0 fw-semibold ps-1 pt-3 w-100">
                                    </p>
                                    <p class="pb-3 mb-0 text-center position-absolute w-100">-</p>
                                    <p
                                        class="pb-3 mb-0 position-absolute bottom-0 end-0 fw-semibold pe-1 w-100 text-end pt-3">
                                    </p>
                                </div>
                            </div>
                            <div class="d-flex">
                                <div data-position="cpt4-row2-left"
                                    class="gray position-relative h-100px p-3 w-lg-75px w-md-65px w-xxl-90px d-flex justify-content-center align-items-center border border-dark">
                                    <p class="pb-3 mb-0 position-absolute top-0 start-0 fw-semibold ps-1 pt-3 w-100">
                                    </p>
                                    <p class="pb-3 mb-0 text-center position-absolute w-100">-</p>
                                    <p
                                        class="pb-3 mb-0 position-absolute bottom-0 end-0 fw-semibold pe-1 w-100 text-end pt-3">
                                    </p>
                                </div>
                                <div data-position="cpt4-row2-right"
                                    class="gray position-relative h-100px p-3 w-lg-75px w-md-65px w-xxl-90px d-flex justify-content-center align-items-center border border-dark">
                                    <p class="pb-3 mb-0 position-absolute top-0 start-0 fw-semibold ps-1 pt-3 w-100">
                                    </p>
                                    <p class="pb-3 mb-0 text-center position-absolute w-100">-</p>
                                    <p
                                        class="pb-3 mb-0 position-absolute bottom-0 end-0 fw-semibold pe-1 w-100 text-end pt-3">
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="p-0">
                            <div class="d-flex">
                                <div data-position="cpt3-row1-left"
                                    class="gray position-relative h-100px p-3 w-lg-75px w-md-65px w-xxl-90px d-flex justify-content-center align-items-center border border-dark">
                                    <p class="pb-3 mb-0 position-absolute top-0 start-0 fw-semibold ps-1 pt-3 w-100">
                                    </p>
                                    <p class="pb-3 mb-0 text-center position-absolute w-100">-</p>
                                    <p
                                        class="pb-3 mb-0 position-absolute bottom-0 end-0 fw-semibold pe-1 w-100 text-end pt-3">
                                    </p>
                                </div>
                                <div data-position="cpt3-row1-right"
                                    class="gray position-relative h-100px p-3 w-lg-75px w-md-65px w-xxl-90px d-flex justify-content-center align-items-center border border-dark">
                                    <p class="pb-3 mb-0 position-absolute top-0 start-0 fw-semibold ps-1 pt-3 w-100">
                                    </p>
                                    <p class="pb-3 mb-0 text-center position-absolute w-100">-</p>
                                    <p
                                        class="pb-3 mb-0 position-absolute bottom-0 end-0 fw-semibold pe-1 w-100 text-end pt-3">
                                    </p>
                                </div>
                            </div>
                            <div class="d-flex">
                                <div data-position="cpt3-row2-left"
                                    class="gray position-relative h-100px p-3 w-lg-75px w-md-65px w-xxl-90px d-flex justify-content-center align-items-center border border-dark">
                                    <p class="pb-3 mb-0 position-absolute top-0 start-0 fw-semibold ps-1 pt-3 w-100">
                                    </p>
                                    <p class="pb-3 mb-0 text-center position-absolute w-100">-</p>
                                    <p
                                        class="pb-3 mb-0 position-absolute bottom-0 end-0 fw-semibold pe-1 w-100 text-end pt-3">
                                    </p>
                                </div>
                                <div data-position="cpt3-row2-right"
                                    class="gray position-relative h-100px p-3 w-lg-75px w-md-65px w-xxl-90px d-flex justify-content-center align-items-center border border-dark">
                                    <p class="pb-3 mb-0 position-absolute top-0 start-0 fw-semibold ps-1 pt-3 w-100">
                                    </p>
                                    <p class="pb-3 mb-0 text-center position-absolute w-100">-</p>
                                    <p
                                        class="pb-3 mb-0 position-absolute bottom-0 end-0 fw-semibold pe-1 w-100 text-end pt-3">
                                    </p>
                                </div>
                            </div>
                        </td>
                        <td class="p-0">
                            <div class="d-flex">
                                <div
                                    class="green position-relative h-100px p-3 w-lg-75px w-md-65px w-xxl-90px d-flex justify-content-center align-items-center border border-dark">
                                    <p class="pb-3 mb-0 position-absolute top-0 start-0 fw-semibold ps-1 pt-3 w-100">5
                                    </p>
                                    <p class="pb-3 mb-0 text-center position-absolute w-100">AKE30505AI</p>
                                    <p
                                        class="pb-3 mb-0 position-absolute bottom-0 end-0 fw-semibold pe-1 w-100 text-end pt-3">
                                        BY0</p>
                                </div>
                                <div
                                    class="blue position-relative h-100px p-3 w-lg-75px w-md-65px w-xxl-90px d-flex justify-content-center align-items-center border border-dark">
                                    <p class="pb-3 mb-0 position-absolute top-0 start-0 fw-semibold ps-1 pt-3 w-100">5
                                    </p>
                                    <p class="pb-3 mb-0 text-center position-absolute w-100">AKE30505AI</p>
                                    <p
                                        class="pb-3 mb-0 position-absolute bottom-0 end-0 fw-semibold pe-1 w-100 text-end pt-3">
                                        BY0</p>
                                </div>
                            </div>
                            <div class="d-flex">
                                <div
                                    class="green position-relative h-100px p-3 w-lg-75px w-md-65px w-xxl-90px d-flex justify-content-center align-items-center border border-dark">
                                    <p class="pb-3 mb-0 position-absolute top-0 start-0 fw-semibold ps-1 pt-3 w-100">5
                                    </p>
                                    <p class="pb-3 mb-0 text-center position-absolute w-100">AKE30505AI</p>
                                    <p
                                        class="pb-3 mb-0 position-absolute bottom-0 end-0 fw-semibold pe-1 w-100 text-end pt-3">
                                        BY0</p>
                                </div>
                                <div
                                    class="blue position-relative h-100px p-3 w-lg-75px w-md-65px w-xxl-90px d-flex justify-content-center align-items-center border border-dark">
                                    <p class="pb-3 mb-0 position-absolute top-0 start-0 fw-semibold ps-1 pt-3 w-100">5
                                    </p>
                                    <p class="pb-3 mb-0 text-center position-absolute w-100">AKE30505AI</p>
                                    <p
                                        class="pb-3 mb-0 position-absolute bottom-0 end-0 fw-semibold pe-1 w-100 text-end pt-3">
                                        BY0</p>
                                </div>
                            </div>
                        </td>
                        <td class="p-0">
                            <div data-position="cpt2-pos1"
                                class="gray position-relative h-200px p-3 w-lg-125px w-md-125px w-xxl-150px d-flex justify-content-center align-items-center border border-dark">
                                <p class="pb-3 mb-0 position-absolute top-0 start-0 fw-semibold ps-1 pt-3 w-100"></p>
                                <p class="pb-3 mb-0 text-center position-absolute w-100">-</p>
                                <p
                                    class="pb-3 mb-0 position-absolute bottom-0 end-0 fw-semibold pe-1 w-100 text-end pt-3">
                                </p>
                            </div>
                        </td>
                        <td class="p-0">
                            <div data-position="cpt2-pos2"
                                class="gray position-relative h-200px p-3 w-lg-125px w-md-125px w-xxl-150px d-flex justify-content-center align-items-center border border-dark">
                                <p class="pb-3 mb-0 position-absolute top-0 start-0 fw-semibold ps-1 pt-3 w-100"></p>
                                <p class="pb-3 mb-0 text-center position-absolute w-100">-</p>
                                <p
                                    class="pb-3 mb-0 position-absolute bottom-0 end-0 fw-semibold pe-1 w-100 text-end pt-3">
                                </p>
                            </div>
                        </td>
                        <td class="p-0">
                            <div data-position="cpt2-pos3"
                                class="gray position-relative h-200px p-3 w-lg-125px w-md-125px w-xxl-150px d-flex justify-content-center align-items-center border border-dark">
                                <p class="pb-3 mb-0 position-absolute top-0 start-0 fw-semibold ps-1 pt-3 w-100"></p>
                                <p class="pb-3 mb-0 text-center position-absolute w-100">-</p>
                                <p
                                    class="pb-3 mb-0 position-absolute bottom-0 end-0 fw-semibold pe-1 w-100 text-end pt-3">
                                </p>
                            </div>
                        </td>
                        <td class="p-0">

                            <div
                                class="blue position-relative h-200px p-3 w-lg-125px w-md-125px w-xxl-150px d-flex justify-content-center align-items-center border border-dark">
                                <p class="pb-3 mb-0 position-absolute top-0 start-0 fw-semibold ps-1 pt-3 w-100">5</p>
                                <p class="pb-3 mb-0 text-center position-absolute w-100">AKE30505AI</p>
                                <p
                                    class="pb-3 mb-0 position-absolute bottom-0 end-0 fw-semibold pe-1 w-100 text-end pt-3">
                                    BY0</p>
                            </div>
                        </td>
                        <td class="p-0">
                            <div data-position="cpt1-pos1"
                                class="gray position-relative h-200px p-3 w-lg-125px w-md-125px w-xxl-150px d-flex justify-content-center align-items-center border border-dark">
                                <p class="pb-3 mb-0 position-absolute top-0 start-0 fw-semibold ps-1 pt-3 w-100"></p>
                                <p class="pb-3 mb-0 text-center position-absolute w-100">-</p>
                                <p
                                    class="pb-3 mb-0 position-absolute bottom-0 end-0 fw-semibold pe-1 w-100 text-end pt-3">
                                </p>
                            </div>
                        </td>
                        <td class="p-0">
                            <div data-position="cpt1-pos2"
                                class="gray position-relative h-200px p-3 w-lg-125px w-md-125px w-xxl-150px d-flex justify-content-center align-items-center border border-dark">
                                <p class="pb-3 mb-0 position-absolute top-0 start-0 fw-semibold ps-1 pt-3 w-100"></p>
                                <p class="pb-3 mb-0 text-center position-absolute w-100">-</p>
                                <p
                                    class="pb-3 mb-0 position-absolute bottom-0 end-0 fw-semibold pe-1 w-100 text-end pt-3">
                                </p>
                            </div>
                        </td>
                        <td class="p-0">
                            <div data-position="cpt1-pos3"
                                class="gray position-relative h-200px p-3 w-lg-125px w-md-125px w-xxl-150px d-flex justify-content-center align-items-center border border-dark">
                                <p class="pb-3 mb-0 position-absolute top-0 start-0 fw-semibold ps-1 pt-3 w-100"></p>
                                <p class="pb-3 mb-0 text-center position-absolute w-100">-</p>
                                <p
                                    class="pb-3 mb-0 position-absolute bottom-0 end-0 fw-semibold pe-1 w-100 text-end pt-3">
                                </p>
                            </div>
                        </td>
                    </tr>
                </table>
            </div>
        </div>
    </div>

    <!-- Legend -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title">Cargo Type Legend</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-2 mb-2">
                            <div class="d-flex align-items-center">
                                <div class="w-20px h-20px blue me-2 border border-dark"></div>
                                <span>Baggage</span>
                            </div>
                        </div>
                        <div class="col-md-2 mb-2">
                            <div class="d-flex align-items-center">
                                <div class="w-20px h-20px green me-2 border border-dark"></div>
                                <span>Cargo</span>
                            </div>
                        </div>
                        <div class="col-md-2 mb-2">
                            <div class="d-flex align-items-center">
                                <div class="w-20px h-20px purple me-2 border border-dark"></div>
                                <span>Mail</span>
                            </div>
                        </div>
                        <div class="col-md-2 mb-2">
                            <div class="d-flex align-items-center">
                                <div class="w-20px h-20px lightgreen me-2 border border-dark"></div>
                                <span>Bulk</span>
                            </div>
                        </div>
                        <div class="col-md-2 mb-2">
                            <div class="d-flex align-items-center">
                                <div class="w-20px h-20px skyblue me-2 border border-dark"></div>
                                <span>Courier</span>
                            </div>
                        </div>
                        <div class="col-md-2 mb-2">
                            <div class="d-flex align-items-center">
                                <div class="w-20px h-20px gray me-2 border border-dark"></div>
                                <span>Empty/No Data</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Loading Overlay -->
    <div id="loadingOverlay" class="d-none">
        <div class="position-fixed top-0 start-0 w-100 h-100 d-flex justify-content-center align-items-center"
            style="background: rgba(0,0,0,0.5); z-index: 9999;">
            <div class="spinner-border text-primary" role="status">
                <span class="visually-hidden">Loading...</span>
            </div>
        </div>
    </div>

    @push('scripts')
        <script>
            $(document).ready(function () {
                // Initialize Select2 for flight dropdown
                $('#flightSelect').select2({
                    placeholder: 'Select a flight...',
                    allowClear: true
                });

                // Handle flight selection change
                $('#flightSelect').on('change', function () {
                    const flightId = $(this).val();

                    if (!flightId) {
                        resetDisplay();
                        return;
                    }

                    loadFlightData(flightId);
                });

                /**
                 * Load flight data via AJAX
                 */
                function loadFlightData(flightId) {
                    // Show loading
                    $('#loadingOverlay').removeClass('d-none');

                    $.ajax({
                        url: '{{ url("api/flight-data") }}',
                        method: 'GET',
                        data: { flight_id: flightId },
                        success: function (response) {
                            if (response.success) {
                                updateFlightInfo(response.flight);
                                updateCompartmentWeights(response.cpm, response.ldm);
                                updateCargoDisplay(response.cpm, response.ldm);
                            } else {
                                showError('Failed to load flight data: ' + (response.error || 'Unknown error'));
                            }
                        },
                        error: function (xhr, status, error) {
                            console.error('AJAX Error:', error);
                            let errorMessage = 'Failed to load flight data';

                            if (xhr.responseJSON && xhr.responseJSON.error) {
                                errorMessage = xhr.responseJSON.error;
                            }

                            showError(errorMessage);
                        },
                        complete: function () {
                            // Hide loading
                            $('#loadingOverlay').addClass('d-none');
                        }
                    });
                }

                /**
                 * Update flight information display
                 */
                function updateFlightInfo(flight) {
                    $('#selectedFlightInfo').text(flight.flight_info);
                    $('#selectedAircraft').text(flight.aircraft_reg);
                    $('#selectedDateTime').text(flight.flight_datetime);
                    $('#flightInfo').removeClass('d-none');
                }

                /**
                 * Update compartment weight displays
                 */
                function updateCompartmentWeights(cpmData, ldmData) {
                    Object.keys(cpmData).forEach(function (cpt) {
                        const cptNum = cpt.split('-')[1]; // e.g., "CPT-1" => 1
                        $(`#cpm-weight-${cptNum}`).text(cpmData[cpt].CPM || 0);
                        $(`#ldm-weight-${cptNum}`).text(cpmData[cpt].LDM || 0);
                    });
                }


                /**
                 * Update cargo display in the visual representation
                 */
                function updateCargoDisplay(cpmData) {
                    Object.keys(cpmData).forEach(function (cpt) {
                        const ulds = cpmData[cpt].ulds;

                        ulds.forEach(function (uld) {
                            const mappedPosition = mapPositionToDiv(uld.position);
                            const $element = $(`[data-position="${mappedPosition}"]`);

                            if ($element.length) {
                                $element.removeClass('gray').addClass(getColorClass(uld));
                                $element.find('p:first').text(uld.weight_kgs || '-');
                                $element.find('p:nth-child(2)').text(uld.container || '-');
                                $element.find('p:last').text(uld.type || '-');
                                $element.attr('title', `ULD: ${uld.container || '-'}\nWeight: ${uld.weight_kgs || 0} KGs\nType: ${uld.type || '-'}`);
                            }
                        });
                    });
                }
                function mapPositionToDiv(position) {
                    const map = {
                        "11P": "cpt1-pos1",
                        "12P": "cpt1-pos2",
                        "13P": "cpt1-pos3",
                        "21P": "cpt2-pos1",
                        "22P": "cpt2-pos2",
                        "23P": "cpt2-pos3",
                        "31": "cpt3-row1-left",
                        "32": "cpt3-row2-left",
                        "33": "cpt3-row1-right",
                        "34": "cpt3-row2-right",
                        "41": "cpt4-row1-left",
                        "42": "cpt4-row2-left",
                        "43": "cpt4-row1-right",
                        "44": "cpt4-row2-right",
                        "5": "cpt5-main"
                    };
                    return map[position] || "";
                }

                function getColorClass(uld) {
                    if (uld.type === "cargo") return "blue";
                    if (uld.type === "baggage") return "green";
                    if (uld.type === "mail") return "purple";
                    return "gray";
                }


                /**
                 * Reset all cargo positions to default state
                 */
                function resetCargoPositions() {
                    $('.table td div').removeClass('has-cpm-data has-ldm-data blue purple green lightgreen skyblue caramel pink white gray');
                    $('.table td div').addClass('gray');
                    $('.table td div p').each(function () {
                        if ($(this).hasClass('position-absolute')) {
                            $(this).text('');
                        }
                    });
                }

                /**
                 * Update visual position with actual data
                 */
                function updateVisualPosition(position, positionData) {
                    // More flexible position mapping to handle various aircraft types
                    let mappedPosition = null;

                    // First try exact position mapping
                    const exactPositionMap = {
                        // Compartment 5 (AFT) positions
                        '5': 'cpt5-main',
                        '51': 'cpt5-main',
                        '50': 'cpt5-main',

                        // Compartment 4 positions (2x2 grid layout)
                        '41L': 'cpt4-row1-left',
                        '41R': 'cpt4-row1-right',
                        '42L': 'cpt4-row2-left',
                        '42R': 'cpt4-row2-right',
                        '41': 'cpt4-row1-left',
                        '42': 'cpt4-row2-left',
                        '43': 'cpt4-row1-right',
                        '44': 'cpt4-row2-right',

                        // Compartment 3 positions (2x2 grid layout)
                        '31L': 'cpt3-row1-left',
                        '31R': 'cpt3-row1-right',
                        '32L': 'cpt3-row2-left',
                        '32R': 'cpt3-row2-right',
                        '31': 'cpt3-row1-left',
                        '32': 'cpt3-row2-left',
                        '33': 'cpt3-row1-right',
                        '34': 'cpt3-row2-right',

                        // Compartment 2 positions (3 large positions)
                        '21P': 'cpt2-pos1',
                        '22P': 'cpt2-pos2',
                        '23P': 'cpt2-pos3',
                        '21': 'cpt2-pos1',
                        '22': 'cpt2-pos2',
                        '23': 'cpt2-pos3',

                        // Compartment 1 positions (3 large positions)
                        '11P': 'cpt1-pos1',
                        '12P': 'cpt1-pos2',
                        '13P': 'cpt1-pos3',
                        '11': 'cpt1-pos1',
                        '12': 'cpt1-pos2',
                        '13': 'cpt1-pos3'
                    };

                    mappedPosition = exactPositionMap[position];

                    // If no exact match, try pattern matching
                    if (!mappedPosition) {
                        // Handle positions like "43L", "22R", etc.
                        const posMatch = position.match(/^(\d)(\d)([LR]?)$/);
                        if (posMatch) {
                            const compartment = parseInt(posMatch[1]);
                            const posNum = parseInt(posMatch[2]);
                            const side = posMatch[3];

                            if (compartment === 4 || compartment === 3) {
                                // For compartments 3 and 4, map to grid positions
                                if (posNum <= 2) {
                                    mappedPosition = `cpt${compartment}-row${posNum}-${side === 'R' ? 'right' : 'left'}`;
                                }
                            } else if (compartment <= 2 && posNum <= 3) {
                                // For compartments 1 and 2, map to sequential positions
                                mappedPosition = `cpt${compartment}-pos${posNum}`;
                            }
                        }
                    }

                    // Try to find and update the element
                    if (mappedPosition) {
                        const $element = $(`[data-position="${mappedPosition}"]`);
                        if ($element.length > 0) {
                            updatePositionElement($element, positionData);
                            return;
                        }
                    }

                    // Fallback: update by compartment
                    updateCompartmentPosition(positionData.compartment, position, positionData);
                }

                /**
                 * Update a specific position element with cargo data
                 */
                function updatePositionElement($element, positionData) {
                    // Remove existing color classes
                    $element.removeClass('blue purple green lightgreen skyblue caramel pink white gray');

                    // Add appropriate color class
                    $element.addClass(positionData.color_class);
                    $element.addClass('has-cpm-data');

                    // Update text content
                    const $positionText = $element.find('p:first');
                    const $centerText = $element.find('p:nth-child(2)');
                    const $bottomText = $element.find('p:last');

                    $positionText.text(positionData.position || '');
                    $centerText.text(positionData.display_text || '');
                    $bottomText.text(positionData.destination || '');

                    // Add tooltip for additional information
                    $element.attr('title', `ULD: ${positionData.uld || 'N/A'}\nWeight: ${positionData.weight || 0} KGs\nType: ${positionData.cargo_type || 'Unknown'}`);
                }

                /**
                 * Update compartment position when exact mapping not available
                 */
                function updateCompartmentPosition(compartmentNum, position, positionData) {
                    // Find available positions in the compartment
                    const compartmentSelector = getCompartmentSelector(compartmentNum);
                    const $compartmentDivs = $(compartmentSelector);

                    // Find first available (gray) position or update existing
                    let $targetDiv = $compartmentDivs.filter('.gray').first();
                    if ($targetDiv.length === 0) {
                        $targetDiv = $compartmentDivs.first();
                    }

                    if ($targetDiv.length > 0) {
                        updatePositionElement($targetDiv, positionData);
                    }
                }

                /**
                 * Get CSS selector for compartment divs
                 */
                function getCompartmentSelector(compartmentNum) {
                    switch (compartmentNum) {
                        case 5: return '.table tr:last td:first div';
                        case 4: return '.table tr:last td:nth-child(2) div, .table tr:last td:nth-child(3) div';
                        case 3: return '.table tr:last td:nth-child(4) div, .table tr:last td:nth-child(5) div';
                        case 2: return '.table tr:last td:nth-child(6) div, .table tr:last td:nth-child(7) div, .table tr:last td:nth-child(8) div';
                        case 1: return '.table tr:last td:nth-child(9) div, .table tr:last td:nth-child(10) div, .table tr:last td:nth-child(11) div';
                        default: return '';
                    }
                }

                /**
                 * Get compartment number from compartment string
                 */
                function getCompartmentNumber(compartmentStr) {
                    // Handle different compartment naming conventions
                    if (typeof compartmentStr === 'string') {
                        const match = compartmentStr.match(/(\d+)/);
                        if (match) {
                            return parseInt(match[1]);
                        }
                        // Handle text-based compartment names
                        switch (compartmentStr.toUpperCase()) {
                            case 'A': case 'AFT': return 5;
                            case 'B': case 'BULK': return 4;
                            case 'C': case 'CENTER': return 3;
                            case 'F': case 'FORWARD': return 2;
                            case 'N': case 'NOSE': return 1;
                            default: return 0;
                        }
                    }
                    return parseInt(compartmentStr) || 0;
                }

                /**
                 * Reset the display to default state
                 */
                function resetDisplay() {
                    $('#flightInfo').addClass('d-none');

                    // Reset all weights
                    for (let i = 1; i <= 5; i++) {
                        $(`#cpm-weight-${i}`).text('-');
                        $(`#ldm-weight-${i}`).text('-');
                    }

                    // Remove data indicators
                    $('.table td div').removeClass('has-cpm-data has-ldm-data');
                }

                /**
                 * Show error message
                 */
                function showError(message) {
                    // You can customize this to use your preferred notification system
                    alert('Error: ' + message);
                }
            });

            // Add some CSS for data indicators
            $('<style>')
                .prop('type', 'text/css')
                .html(`
                .has-cpm-data {
                    border-left: 4px solid #007bff !important;
                }
                .has-ldm-data {
                    border-right: 4px solid #28a745 !important;
                }
                .has-cpm-data.has-ldm-data {
                    border-left: 4px solid #007bff !important;
                    border-right: 4px solid #28a745 !important;
                }
            `)
                .appendTo('head');
        </script>
    @endpush

</x-default-layout>