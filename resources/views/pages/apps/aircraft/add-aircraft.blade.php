<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>

    </style>
    @section('title')
        Add Aircraft
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">Admin</a></li>
                <li><a href="#">Add Aircraft</a></li>
            </ul>
        </div>
    </div>

    <div class="row tabLowerTrc1 rounded mt-5 mb-3 p-3">
        <div class="col no-left-padding">
            <div class="serviceHead d-flex mb-2">
                <div class="w-150px">
                    <label class="serviceHeading">General</label>
                </div>
            </div>
            <div class="row align-items-center mt-4">

                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-150px">Name</label>
                    <div class="input-group w-150px">

                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">
                    </div>
                </div>
                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-150px">ICAO Code</label>
                    <div class="input-group w-150px">

                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">
                    </div>
                </div>
                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-150px">IATA Code</label>
                    <div class="input-group w-150px">

                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">
                    </div>
                </div>

                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-150px">Propulsion</label>
                    <div class="input-group w-150px">
                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">

                    </div>
                </div>
            </div>
            <div class="row align-items-center mt-4">
                <div class="d-flex col-lg-3 col-sm-6 align-items-center ">
                    <label class="w-150px">mvt_name</label>
                    <div class="input-group w-150px">
                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">

                    </div>
                </div>
                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-150px">Crew</label>
                    <div class="input-group w-150px">

                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">
                    </div>
                </div>
                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-150px">Passengers</label>
                    <div class="input-group w-150px">
                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">

                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row tabLowerTrc1 rounded mt-5 mb-3 p-3">
        <div class="col no-left-padding">
            <div class="serviceHead d-flex mb-2">
                <div class="w-150px">
                    <label class="serviceHeading">Engine Details</label>
                </div>
            </div>
            <div class="row align-items-center mt-4">

                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-150px">Engine Model</label>
                    <div class="input-group w-150px">

                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">
                    </div>
                </div>
                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-150px">Engine Power</label>
                    <div class="input-group w-150px">

                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">
                    </div>
                </div>
                <div class="d-flex col-lg-3 col-sm-6 align-items-center ">
                    <label class="w-150px">Speed</label>
                    <div class="input-group w-150px">
                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">

                    </div>
                </div>
                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-150px">Range</label>
                    <div class="input-group w-150px">
                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">

                    </div>
                </div>
            </div>
            <div class="row align-items-center mt-4">
                <div class="d-flex col-lg-3 col-sm-6 align-items-center ">
                    <label class="w-150px me-1">Mmo(Max.Mach)</label>
                    <div class="input-group w-150px">
                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">
                    </div>
                </div>
                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-150px">Service Ceiling</label>
                    <div class="input-group w-150px">
                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">
                    </div>
                </div>
            </div>


            <div class="serviceHead d-flex mb-2">
                <div class="w-200px">
                    <label class="serviceHeading">Alternative Engine Variant</label>
                </div>
            </div>

            <div class="row mt-4 mb-4 align-items-center mt-4">

                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-150px">Engine Model</label>
                    <div class="input-group w-150px">
                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">

                    </div>
                </div>

                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-150px">Engine Power</label>
                    <div class="input-group w-150px">
                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">

                    </div>
                </div>


            </div>
            <div class="row mt-4 mb-4 align-items-center mt-4">

                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-150px">Engine Model</label>
                    <div class="input-group w-150px">
                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">

                    </div>
                </div>

                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-150px">Engine Power</label>
                    <div class="input-group w-150px">
                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">

                    </div>
                </div>


            </div>



        </div>
    </div>

    <div class="row tabLowerTrc1 rounded mt-5 mb-3 p-3">
        <div class="col no-left-padding">
            <div class="serviceHead d-flex mb-2">
                <div class="w-150px">
                    <label class="serviceHeading">Dimension</label>
                </div>
            </div>
            <div class="row mt-4 mb-4 align-items-center mt-4">

                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-150px">Empty Weight</label>
                    <div class="input-group w-150px">

                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">
                    </div>
                </div>
                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-150px text-nowrap">Max.Takeoff Weight</label>
                    <div class="input-group w-150px">

                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">
                    </div>
                </div>
                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-150px text-nowrap">Max.Landing Weight</label>
                    <div class="input-group w-150px">
                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">

                    </div>
                </div>
                <div class="d-flex col-lg-3 col-sm-6 align-items-center ">
                    <label class="w-150px">Wing Span</label>
                    <div class="input-group w-150px">
                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">

                    </div>
                </div>
                </div>
                <div class="row mt-4 mb-4 align-items-center mt-4">
                <div class="d-flex col-lg-3 col-sm-6 align-items-center ">
                    <label class="w-150px">Wing Area</label>
                    <div class="input-group w-150px">
                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">

                    </div>
                </div>
                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-150px">Length</label>
                    <div class="input-group w-150px">

                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">
                    </div>
                </div>
                <div class="d-flex col-lg-3 col-sm-6 align-items-center ">
                    <label class="w-150px text-nowrap">Height</label>
                    <div class="input-group w-150px">

                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">
                    </div>
                </div>
                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-150px text-nowrap">First Flight</label>
                    <div class="input-group w-150px">
                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">

                    </div>
                </div>

                </div>
                <div class="row mt-4 mb-4 align-items-center mt-4">
                    <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                        <label class="w-150px text-nowrap">Production Status</label>
                        <div class="input-group w-150px">
                            <input required="" type="text" name="text" autocomplete="off"
                                class="input rounded h-25px w-125px" value="">

                        </div>
                    </div>
                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-150px text-nowrap">Developed from</label>
                    <div class="input-group w-150px">
                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">

                    </div>
                </div>
                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-150px">FAA TCDS</label>
                    <div class="input-group w-150px">

                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">
                    </div>
                </div>
                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-150px">EASA TCDS</label>
                    <div class="input-group w-150px">

                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">
                    </div>
                </div>

                </div>
                <div class="row mt-4 mb-4 align-items-center mt-4">
                    <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                        <label class="w-150px text-nowrap">Data For (Version)</label>
                        <div class="input-group w-150px">
                            <input required="" type="text" name="text" autocomplete="off"
                                class="input rounded h-25px w-125px" value="">

                        </div>
                    </div>
                <div class="d-flex col-lg-3 col-sm-6 align-items-center">
                    <label class="w-150px">Variants</label>
                    <div class="input-group w-150px">
                        <input required="" type="text" name="text" autocomplete="off"
                            class="input rounded h-25px w-125px" value="">

                    </div>
                </div>
            </div>




        </div>
    </div>
    <button type="button" class="submitButton submitButton-green">Save</button>

    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
</x-default-layout>
