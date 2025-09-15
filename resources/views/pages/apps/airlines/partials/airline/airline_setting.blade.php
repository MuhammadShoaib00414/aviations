<x-default-layout>
    @section('title')
        Airline Setting
    @endsection
    <div id="flash-message-container">
        {!! Flasher::render() !!}
    </div>
    <div class="row align-items-center">
        <div class="col-lg-10 col-sm-6">
            <div class="d-flex align-items-center justify-content-between">
                <div aria-label="Breadcrumb" class="steps rounded">
                    <ul class="d-flex mb-0 list-style-none ps-0">
                        @php
                            $id = request('id');
                            $GLOBALS['airline'] = $airline->where('id', $id)->first();
                        @endphp
                        <li><a href="#">Admin</a></li>
                        <li><a href="{{ url('/admin/airlines/list/' . $id . '?mode=edit') }}" aria-current="page">Airline
                                Details</a></li>
                        <li><a href="#">Settings</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="col-lg-2 col-sm-6">
            @php
                $id = request('id');
                $GLOBALS['airline'] = $airline->where('id', $id)->first();
                $imagePath = $GLOBALS['airline'] ? asset('storage/airline_img/' . $GLOBALS['airline']->picture) : null;
            @endphp

            <div class="d-flex justify-content-end align-items-center">
                <div class="w-150px symbol symbol-120px symbol-lg-130px flex-column">
                    @if ($imagePath)
                        <img id="secondImagePreview" class="logo-img w-100 h-100 uploadBtn bg-transparent"
                            onclick="document.getElementById('secondFileInput').click();" data-bs-toggle="tooltip"
                            data-bs-placement="bottom" data-bs-custom-class="custom-tooltip"
                            data-bs-title="Click here to upload image" src="{{ $imagePath }}" alt="Uploaded Image">
                    @else
                        <img id="secondImagePreview" class="logo-img w-100 h-100 uploadBtn bg-transparent"
                            onclick="document.getElementById('secondFileInput').click();" data-bs-toggle="tooltip"
                            data-bs-placement="bottom" data-bs-custom-class="custom-tooltip"
                            data-bs-title="Click here to upload image" src="/path/to/default-image.png"
                            alt="Default Image">
                    @endif

                    <input type="file" name="profile" id="secondFileInput" style="display: none;" />
                </div>
            </div>
        </div>
    </div>
    <ul class="nav nav-tabs nav-line-tabs fs-6" role="tablist">
        {{-- @can('By Airline') --}}
        <li class="nav-item-inner px-0" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0 active "
                data-bs-toggle="tab" href="#settingByAirline" aria-selected="true" role="tab">
                Airline</a>
        </li>
        {{-- @endCan --}}
        {{-- @can('By Airport') --}}
        <li class="nav-item-inner px-0" role="presentation">
            <a class="nav-link top-button pt-0 pb-1 px-2 fs-6 mt-2 flightwatchTab ms-2 text-dark rounded border-0 "
                data-bs-toggle="tab" href="#settingByAirport" aria-selected="false" role="tab" tabindex="-1">
                Airport</a>
        </li>
        {{-- @endCan --}}
    </ul>
    <div class="tab-content">
        <div class="tab-pane fade show active tableStandard" id="settingByAirline" role="tabpanel">
            <div class="row mt-5">
                <h3 class="mb-3">General Configration</h3>
                <div class="col-lg-3 col-sm-6 mt-4">
                    <div class="form-group mb-3">
                        <label for="flight-no-not-parse">Flight No not to parse (Flight numbers)</label>
                        <select class="input rounded h-25px" id="flight-no-not-parse" multiple="multiple"></select>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mt-4">
                    <div class="form-group mb-3">
                        <label for="delay-codes">Delay Codes</label>
                        <select class="input rounded h-25px" id="delay-codes">
                            <option value="Alpha">Alpha</option>
                            <option value="Numeric">Numeric</option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6 mt-4">
                    <div class="form-group mb-3">
                        <label for="delay-codes">Flight auto created by</label>
                        <select class="input rounded h-25px" id="flight_auto_created_by" name="flight_auto_created_by"
                            multiple="multiple">
                            <option value="MVT">MVT</option>
                            <option value="LDM">LDM</option>
                            <option value="CPM">CPM</option>
                            <option value="PSM">PSM</option>
                            <option value="PTM">PTM</option>
                            <option value="PAL">PAL</option>
                            <option value="PNL">PNL</option>
                            <option value="PRL">PRL</option>
                            <option value="CAL">CAL</option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-3 col-sm-6">
                    <button
                        class="submitButton h-30px submitButton-green w-115px d-flex mt-n7 justify-content-between mt-7 align-items-center text-nowrap px-1 float-end save-changes">Save
                        Changes <i class="fa-save fa-solid"></i></button>
                </div>
            </div>
            <hr class="my-9">

            <div class="row mt-4">
                <h3 class="mb-3">Cabin Configration</h3>
                <div class="col-lg-3 col-sm-6 mt-4">

                    <!-- First Class Section -->
                    <h4 class="mb-0">
                        <label>
                            <input type="checkbox" name="first_class_enabled" class="cabin-checkbox"
                                id="firstClassCheckbox" {{ isset($cabins['First Class']) ? 'checked' : '' }}>
                            First Class
                        </label>
                    </h4>
                    <table class="table align-middle w-100 tableStandard">
                        <thead class="text-center">
                            <tr>
                                <th class="align-middle px-11" nowrap="nowrap">Category</th>
                                <th class="align-middle px-2">Symbol</th>
                                <th class="align-middle px-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="firstClassRows">
                            @if (isset($cabins['First Class']))
                                @foreach ($cabins['First Class'] as $cabin)
                                    <tr class="dynamicRow">
                                        <td style="padding:2px !important">
                                            <select name="category_first_class[]" autocomplete="off"
                                                class="input rounded h-25px">
                                                <option value="">Not Applicable</option>
                                                <option value="L/H"
                                                    {{ $cabin->category == 'L/H' ? 'selected' : '' }}>Long Haul
                                                </option>
                                                <option value="S/H"
                                                    {{ $cabin->category == 'S/H' ? 'selected' : '' }}>Short
                                                    Haul
                                                </option>
                                                <option value="M/H"
                                                    {{ $cabin->category == 'M/H' ? 'selected' : '' }}>Mid Haul
                                                </option>
                                            </select>
                                        </td>
                                        <td style="padding:3px !important">
                                            <input type="text" name="symbol_first_class[]"
                                                class="input rounded h-25px" value="{{ $cabin->symbol }}">
                                        </td>
                                        <td style="padding:3px !important">
                                            <button class="button ms-1 border-0 bg-transparent addRow px-0"
                                                data-class="firstClassRows">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="icon">
                                                    <path
                                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                        stroke-width="1.5"></path>
                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                </svg>
                                            </button>
                                            <button class="button bg-transparent border-0 removeRow"
                                                type="button">-</button>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <!-- Default empty row -->
                                <tr class="dynamicRow">
                                    <td style="padding:2px !important">
                                        <select name="category_first_class[]" autocomplete="off"
                                            class="input rounded h-25px">
                                            <option value="">Not Applicable</option>
                                            <option value="L/H">Long Haul</option>
                                            <option value="S/H">Short Haul</option>
                                            <option value="M/H">Mid Haul</option>
                                        </select>
                                    </td>
                                    <td style="padding:3px !important">
                                        <input type="text" name="symbol_first_class[]"
                                            class="input rounded h-25px">
                                    </td>
                                    <td style="padding:3px !important">
                                        <button class="button ms-1 border-0 bg-transparent addRow px-0"
                                            data-class="firstClassRows">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                class="icon">
                                                <path
                                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                    stroke-width="1.5"></path>
                                                <path d="M8 12H16" stroke-width="1.5"></path>
                                                <path d="M12 16V8" stroke-width="1.5"></path>
                                            </svg>
                                        </button>
                                        <button class="button border-0 bg-transparent px-0 removeRow">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                class="iconMinus">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="col-lg-3 col-sm-6 mt-4">
                    <!-- Business Class Section -->
                    <h4 class="mb-0">
                        <label>
                            <input type="checkbox" name="business_class_enabled" class="cabin-checkbox"
                                id="businessClassCheckbox" {{ isset($cabins['Business Class']) ? 'checked' : '' }}>
                            Business Class
                        </label>
                    </h4>
                    <table class="table align-middle w-100 tableStandard">
                        <thead class="text-center">
                            <tr>
                                <th class="align-middle px-11" nowrap="nowrap">Category</th>
                                <th class="align-middle px-2">Symbol</th>
                                <th class="align-middle px-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="businessClassRows">
                            @if (isset($cabins['Business Class']))
                                @foreach ($cabins['Business Class'] as $cabin)
                                    <tr class="dynamicRow">
                                        <td style="padding:2px !important">
                                            <select name="category_business_class[]" autocomplete="off"
                                                class="input rounded h-25px">
                                                <option value="">Not Applicable</option>
                                                <option value="L/H"
                                                    {{ $cabin->category == 'L/H' ? 'selected' : '' }}>
                                                    Long Haul</option>
                                                <option value="S/H"
                                                    {{ $cabin->category == 'S/H' ? 'selected' : '' }}>
                                                    Short Haul</option>
                                                <option value="M/H"
                                                    {{ $cabin->category == 'M/H' ? 'selected' : '' }}>
                                                    Mid Haul</option>
                                            </select>
                                        </td>
                                        <td style="padding:3px !important">
                                            <input type="text" name="symbol_business_class[]"
                                                class="input rounded h-25px" value="{{ $cabin->symbol }}">
                                        </td>
                                        <td style="padding:3px !important">
                                            <button class="button ms-1 border-0 bg-transparent addRow px-0"
                                                data-class="businessClassRows">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="icon">
                                                    <path
                                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                        stroke-width="1.5"></path>
                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                </svg>
                                            </button>
                                            <button class="button bg-transparent border-0 removeRow"
                                                type="button">-</button>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <!-- Default empty row -->
                                <tr class="dynamicRow">
                                    <td style="padding:2px !important">
                                        <select name="category_business_class[]" autocomplete="off"
                                            class="input rounded h-25px">
                                            <option value="">Not Applicable</option>
                                            <option value="L/H">Long Haul</option>
                                            <option value="S/H">Short Haul</option>
                                            <option value="M/H">Mid Haul</option>
                                        </select>
                                    </td>
                                    <td style="padding:3px !important">
                                        <input type="text" name="symbol_business_class[]"
                                            class="input rounded h-25px">
                                    </td>
                                    <td style="padding:3px !important">
                                        <button class="button ms-1 border-0 bg-transparent addRow px-0"
                                            data-class="businessClassRows">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                class="icon">
                                                <path
                                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                    stroke-width="1.5"></path>
                                                <path d="M8 12H16" stroke-width="1.5"></path>
                                                <path d="M12 16V8" stroke-width="1.5"></path>
                                            </svg>
                                        </button>
                                        <button class="button border-0 bg-transparent px-0 removeRow">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                class="iconMinus">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>
                <div class="col-lg-3 col-sm-6 mt-4">
                    <!-- Premium Economy Class Section -->
                    <h4 class="mb-0">
                        <label>
                            <input type="checkbox" name="premium_economy_enabled" class="cabin-checkbox"
                                id="premiumEconomyCheckbox" {{ isset($cabins['Premium Economy']) ? 'checked' : '' }}>
                            Premium Economy
                        </label>
                    </h4>
                    <table class="table align-middle w-100 tableStandard">
                        <thead class="text-center">
                            <tr>
                                <th class="align-middle px-11" nowrap="nowrap">Category</th>
                                <th class="align-middle px-2">Symbol</th>
                                <th class="align-middle px-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="premiumEconomyRows">
                            @if (isset($cabins['Premium Economy']))
                                @foreach ($cabins['Premium Economy'] as $cabin)
                                    <tr class="dynamicRow">
                                        <td style="padding:2px !important">
                                            <select name="category_premium_economy[]" autocomplete="off"
                                                class="input rounded h-25px">
                                                <option value="">Not Applicable</option>
                                                <option value="L/H"
                                                    {{ $cabin->category == 'L/H' ? 'selected' : '' }}>
                                                    Long Haul</option>
                                                <option value="S/H"
                                                    {{ $cabin->category == 'S/H' ? 'selected' : '' }}>
                                                    Short Haul</option>
                                                <option value="M/H"
                                                    {{ $cabin->category == 'M/H' ? 'selected' : '' }}>
                                                    Mid Haul</option>
                                            </select>
                                        </td>
                                        <td style="padding:3px !important">
                                            <input type="text" name="symbol_premium_economy[]"
                                                class="input rounded h-25px" value="{{ $cabin->symbol }}">
                                        </td>
                                        <td style="padding:3px !important">
                                            <button class="button ms-1 border-0 bg-transparent addRow px-0"
                                                data-class="premiumEconomyRows">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="icon">
                                                    <path
                                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                        stroke-width="1.5"></path>
                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                </svg>
                                            </button>
                                            <button class="button bg-transparent border-0 removeRow"
                                                type="button">-</button>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <!-- Default empty row -->
                                <tr class="dynamicRow">
                                    <td style="padding:2px !important">
                                        <select name="category_premium_economy[]" autocomplete="off"
                                            class="input rounded h-25px">
                                            <option value="">Not Applicable</option>
                                            <option value="L/H">Long Haul</option>
                                            <option value="S/H">Short Haul</option>
                                            <option value="M/H">Mid Haul</option>
                                        </select>
                                    </td>
                                    <td style="padding:3px !important">
                                        <input type="text" name="symbol_premium_economy[]"
                                            class="input rounded h-25px">
                                    </td>
                                    <td style="padding:3px !important">
                                        <button class="button ms-1 border-0 bg-transparent addRow px-0"
                                            data-class="premiumEconomyRows">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                class="icon">
                                                <path
                                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                    stroke-width="1.5"></path>
                                                <path d="M8 12H16" stroke-width="1.5"></path>
                                                <path d="M12 16V8" stroke-width="1.5"></path>
                                            </svg>
                                        </button>
                                        <button class="button border-0 bg-transparent px-0 removeRow">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                class="iconMinus">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>

                </div>
                <div class="col-lg-3 col-sm-6 mt-4">
                    <!-- Economy Class Section -->
                    <h4 class="mb-0">
                        <label>
                            <input type="checkbox" name="economy_class_enabled" class="cabin-checkbox"
                                id="economyClassCheckbox" {{ isset($cabins['Economy Class']) ? 'checked' : '' }}>
                            Economy Class
                        </label>
                    </h4>
                    <table class="table align-middle w-100 tableStandard">
                        <thead class="text-center">
                            <tr>
                                <th class="align-middle px-11" nowrap="nowrap">Category</th>
                                <th class="align-middle px-2">Symbol</th>
                                <th class="align-middle px-2">Actions</th>
                            </tr>
                        </thead>
                        <tbody id="economyClassRows">
                            @if (isset($cabins['Economy Class']))
                                @foreach ($cabins['Economy Class'] as $cabin)
                                    <tr class="dynamicRow">
                                        <td style="padding:2px !important">
                                            <select name="category_economy_class[]" autocomplete="off"
                                                class="input rounded h-25px">
                                                <option value="">Not Applicable</option>
                                                <option value="L/H"
                                                    {{ $cabin->category == 'L/H' ? 'selected' : '' }}>
                                                    Long Haul</option>
                                                <option value="S/H"
                                                    {{ $cabin->category == 'S/H' ? 'selected' : '' }}>
                                                    Short Haul</option>
                                                <option value="M/H"
                                                    {{ $cabin->category == 'M/H' ? 'selected' : '' }}>
                                                    Mid Haul</option>
                                            </select>
                                        </td>
                                        <td style="padding:3px !important">
                                            <input type="text" name="symbol_economy_class[]"
                                                class="input rounded h-25px" value="{{ $cabin->symbol }}">
                                        </td>
                                        <td style="padding:3px !important">
                                            <button class="button ms-1 border-0 bg-transparent addRow px-0"
                                                data-class="economyClassRows">
                                                <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                    class="icon">
                                                    <path
                                                        d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                        stroke-width="1.5"></path>
                                                    <path d="M8 12H16" stroke-width="1.5"></path>
                                                    <path d="M12 16V8" stroke-width="1.5"></path>
                                                </svg>
                                            </button>
                                            <button class="button bg-transparent border-0 removeRow"
                                                type="button">-</button>
                                        </td>
                                    </tr>
                                @endforeach
                            @else
                                <!-- Default empty row -->
                                <tr class="dynamicRow">
                                    <td style="padding:2px !important">
                                        <select name="category_economy_class[]" autocomplete="off"
                                            class="input rounded h-25px">
                                            <option value="">Not Applicable</option>
                                            <option value="L/H">Long Haul</option>
                                            <option value="S/H">Short Haul</option>
                                            <option value="M/H">Mid Haul</option>
                                        </select>
                                    </td>
                                    <td style="padding:3px !important">
                                        <input type="text" name="symbol_economy_class[]"
                                            class="input rounded h-25px">
                                    </td>
                                    <td style="padding:3px !important">
                                        <button class="button ms-1 border-0 bg-transparent addRow px-0"
                                            data-class="economyClassRows">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                class="icon">
                                                <path
                                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                    stroke-width="1.5"></path>
                                                <path d="M8 12H16" stroke-width="1.5"></path>
                                                <path d="M12 16V8" stroke-width="1.5"></path>
                                            </svg>
                                        </button>
                                        <button class="button border-0 bg-transparent px-0 removeRow">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                class="iconMinus">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                            </svg>
                                        </button>
                                    </td>
                                </tr>
                            @endif
                        </tbody>
                    </table>
                </div>



            </div>
            <hr class="my-9">

            <div class="row my-4">
                <h3 class="">Unit Configration</h3>
                <div class="col-lg-3 col-sm-6 mt-6">
                    <label class="fs-7 mb-0 ms-2 w-125px" for="weight">Weight</label>
                    <select name="weight" id="weight" class="input rounded h-25px">
                        <option value="" selected disabled>Select</option>
                        <option value="mg"
                            {{ $airlineSetting?->weight != null && $airlineSetting?->weight == 'mg' ? 'selected' : '' }}>
                            mg</option>
                        <option value="g"
                            {{ $airlineSetting?->weight != null && $airlineSetting?->weight == 'g' ? 'selected' : '' }}>
                            g</option>
                        <option value="kg"
                            {{ $airlineSetting?->weight != null && $airlineSetting?->weight == 'kg' ? 'selected' : '' }}>
                            kg</option>
                        <option value="t"
                            {{ $airlineSetting?->weight != null && $airlineSetting?->weight == 't' ? 'selected' : '' }}>
                            t</option>
                    </select>
                </div>
                <div class="col-lg-3 col-sm-6 mt-6">
                    <label class="fs-7 mb-0 ms-2 w-125px" for="distance">Distance</label>
                    <select name="distance" id="distance" class="input rounded h-25px">
                        <option value="" selected disabled>Select</option>
                        <option value="mm"
                            {{ $airlineSetting?->distance != null && $airlineSetting?->distance == 'mm' ? 'selected' : '' }}>
                            mm</option>
                        <option value="cm"
                            {{ $airlineSetting?->distance != null && $airlineSetting?->distance == 'cm' ? 'selected' : '' }}>
                            cm</option>
                        <option value="dm"
                            {{ $airlineSetting?->distance != null && $airlineSetting?->distance == 'dm' ? 'selected' : '' }}>
                            dm</option>
                        <option value="m"
                            {{ $airlineSetting?->distance != null && $airlineSetting?->distance == 'm' ? 'selected' : '' }}>
                            m</option>
                        <option value="km"
                            {{ $airlineSetting?->distance != null && $airlineSetting?->distance == 'km' ? 'selected' : '' }}>
                            km</option>
                    </select>
                </div>
                <div class="col-lg-3 col-sm-6 mt-6">
                    <label class="fs-7 mb-0 ms-2 w-125px" for="pressure">Pressure</label>
                    <select name="pressure" id="pressure" class="input rounded h-25px">
                        <option value="" selected disabled>Select</option>
                        <option value="Pa"
                            {{ $airlineSetting?->pressure != null && $airlineSetting?->pressure == 'Pa' ? 'selected' : '' }}>
                            Pa</option>
                        <option value="kPa"
                            {{ $airlineSetting?->pressure != null && $airlineSetting?->pressure == 'kPa' ? 'selected' : '' }}>
                            kPa</option>
                        <option value="MPa"
                            {{ $airlineSetting?->pressure != null && $airlineSetting?->pressure == 'MPa' ? 'selected' : '' }}>
                            MPa</option>
                        <option value="bar"
                            {{ $airlineSetting?->pressure != null && $airlineSetting?->pressure == 'bar' ? 'selected' : '' }}>
                            bar</option>
                        <option value="mbar"
                            {{ $airlineSetting?->pressure != null && $airlineSetting?->pressure == 'mbar' ? 'selected' : '' }}>
                            mbar</option>

                    </select>
                </div>
                <div class="col-lg-3 col-sm-6 mt-6">
                    <label class="fs-7 mb-0 ms-2 w-125px" for="capacity">Capacity</label>
                    <select name="capacity" id="capacity" class="input rounded h-25px">
                        <option value="" selected disabled>Select</option>
                        <option value="ml"
                            {{ $airlineSetting?->capacity != null && $airlineSetting?->capacity == 'ml' ? 'selected' : '' }}>
                            ml</option>
                        <option value="cl"
                            {{ $airlineSetting?->capacity != null && $airlineSetting?->capacity == 'cl' ? 'selected' : '' }}>
                            cl</option>
                        <option value="dl"
                            {{ $airlineSetting?->capacity != null && $airlineSetting?->capacity == 'dl' ? 'selected' : '' }}>
                            dl</option>
                        <option value="l"
                            {{ $airlineSetting?->capacity != null && $airlineSetting?->capacity == 'l' ? 'selected' : '' }}>
                            l</option>
                        <option value="kl"
                            {{ $airlineSetting?->capacity != null && $airlineSetting?->capacity == 'kl' ? 'selected' : '' }}>
                            kl</option>
                    </select>
                </div>
                <div class="col-lg-3 col-sm-6 mt-6">
                    <label class="fs-7 mb-0 ms-2 w-125px" for="mass">Mass</label>
                    <select name="mass" id="mass" class="input rounded h-25px">
                        <option value="" selected disabled>Select</option>
                        <option value="mg"
                            {{ $airlineSetting?->mass != null && $airlineSetting?->mass == 'mg' ? 'selected' : '' }}>mg
                        </option>
                        <option value="g"
                            {{ $airlineSetting?->mass != null && $airlineSetting?->mass == 'g' ? 'selected' : '' }}>g
                        </option>
                        <option value="kg"
                            {{ $airlineSetting?->mass != null && $airlineSetting?->mass == 'kg' ? 'selected' : '' }}>kg
                        </option>
                        <option value="t"
                            {{ $airlineSetting?->mass != null && $airlineSetting?->mass == 't' ? 'selected' : '' }}>t
                        </option>
                    </select>
                </div>
                <div class="col-lg-3 col-sm-6 mt-6">
                    <label class="fs-7 mb-0 ms-2 w-125px" for="length">Length</label>
                    <select name="length" id="length" class="input rounded h-25px">
                        <option value="" selected disabled>Select</option>
                        <option value="mm"
                            {{ $airlineSetting?->length != null && $airlineSetting?->length == 'mm' ? 'selected' : '' }}>
                            mm</option>
                        <option value="cm"
                            {{ $airlineSetting?->length != null && $airlineSetting?->length == 'cm' ? 'selected' : '' }}>
                            cm</option>
                        <option value="m"
                            {{ $airlineSetting?->length != null && $airlineSetting?->length == 'm' ? 'selected' : '' }}>
                            m</option>
                        <option value="km"
                            {{ $airlineSetting?->length != null && $airlineSetting?->length == 'km' ? 'selected' : '' }}>
                            km</option>
                    </select>
                </div>
                <div class="col-lg-3 col-sm-6 mt-6">
                    <label class="fs-7 mb-0 ms-2 w-125px" for="time">Time</label>
                    <select name="time" id="time" class="input rounded h-25px">
                        <option value="" selected disabled>Select</option>
                        <option value="s"
                            {{ $airlineSetting?->time != null && $airlineSetting?->time == 's' ? 'selected' : '' }}>s
                        </option>
                        <option value="min"
                            {{ $airlineSetting?->time != null && $airlineSetting?->time == 'min' ? 'selected' : '' }}>
                            min</option>
                        <option value="hr"
                            {{ $airlineSetting?->time != null && $airlineSetting?->time == 'hr' ? 'selected' : '' }}>hr
                        </option>
                        <option value="d"
                            {{ $airlineSetting?->time != null && $airlineSetting?->time == 'd' ? 'selected' : '' }}>d
                        </option>

                    </select>
                </div>


            </div>
            <div class="row">
                <div class="col-lg-12 col-sm-6 mb-3">
                    <button
                        class="submitButton h-30px submitButton-green w-115px d-flex justify-content-between mt-7 align-items-center text-nowrap px-1 float-end save-changes me-0">Save
                        Changes <i class="fa-save fa-solid"></i></button>
                </div>
            </div>
        </div>
        <!-- ------------services tab----------- -->
        <div class="tab-pane fade" id="settingByAirport" role="tabpanel">
            <div class="row justify-content-between">
                <div class="col">
                    <ul class="nav nav-tabs nav-line-tabs border-0" id="airport-filter" role="tablist">
                        <div class="d-flex w-50">
                            @foreach ($handling_airports as $index => $handling_airport)
                                <span role="presentation" class="mr-3 nav-item-inner ms-1">
                                    <a role="tab" aria-selected="{{ $index == 0 ? 'true' : 'false' }}"
                                        href="javascript:void(0)"
                                        class="nav-link subNav rounded-0 py-2 px-2 fs-6 mt-2  text-dark border-0 position-relative text-center filter-anchor airport-tab {{ $index == 0 ? 'active' : '' }}"
                                        data-airport-id="{{ $handling_airport->id }}"
                                        data-airline-id="{{ $airline->id }}"
                                        id="airport-tab-{{ $handling_airport->id }}">
                                        <span class="underline"></span>
                                        {{ $handling_airport->iata_code }}
                                    </a>
                                </span>
                            @endforeach
                        </div>
                    </ul>
                </div>
                <div class="col-lg-3 col-sm-6 mt-1">
                    <div class="form-group mb-3 d-flex">
                        <input type="checkbox" class="me-3 align-self-start mt-1" id="toggle_airports">
                        <div class="w-100">
                            <label for="selected_handling_airports">Apply changes to all airports</label>
                            <select name="selected_handling_airports" id="selected_handling_airports"
                                class="form-control" multiple="multiple">
                                @foreach ($handling_airports as $airport)
                                    <option value="{{ $airport->id }}">{{ $airport->iata_code }}</option>
                                @endforeach
                            </select>

                        </div>
                    </div>
                </div>
            </div>
            <div class="tab-content" id="airport-fields">
                <div class="airport-form ps-3">
                    <div class="row justify-content-end">
                        <div class="col-3">
                            <!-- Save Changes Button -->
                            <button
                                class="submitButton h-30px submitButton-green w-115px d-flex justify-content-between align-items-center text-nowrap px-1 save-changes me-0 float-end mt-6">Save
                                Changes <i class="fa-save fa-solid"></i></button>
                        </div>
                    </div>
                    <hr class="my-9">
                    <div class="row mt-5">
                        <h3 class="mb-3">General Configration</h3>
                        <div class="col-lg-3 col-sm-6 mt-4">
                            <div class="form-group mb-3">
                                <label for="delay-tolerance">Delay Tolerance (In Minutes)</label>
                                <input type="number" class="input rounded h-25px" id="delay-tolerance"
                                    placeholder="Enter delay tolerance">
                            </div>
                        </div>
                        <div class="col-lg-3 col-sm-6 mt-4">
                            <div class="form-group mb-3">
                                <label for="delay-codes">Airline Operations Type</label>
                                <select class="input rounded h-25px" id="airline_operations_type"
                                    name="airline_operations_type">
                                    <option value="turnaround">Turnaround</option>
                                    <option value="hub_operations">Hub Operations</option>
                                </select>
                            </div>
                        </div>
                    </div>
                    <hr class="my-9">
                    <div class="row mt-5">
                        <h3 class="mb-3">OTP Configuration</h3>
                        <div class="col-lg-3 col-sm-6 mt-4">
                            <h4 class="mb-0">
                                <label>
                                    <input type="hidden" name="otp_data" value="0">
                                    <input type="checkbox" id="otp_data" name="otp_data" value="1"
                                        {{-- {{ old('otp_data', $otpSetting->otp_data ?? false) ? 'checked' : '' }} --}}>
                                    OTP Data
                                </label>
                            </h4>
                        </div>
                        <div class="col-lg-4 col-sm-6 mt-4">
                            <h4 class="mb-0">
                                <label>
                                    <input type="hidden" name="other_Operators" value="0">
                                    <input type="checkbox" name="other_Operators" id="other_Operators"
                                        value="1" {{-- {{ old('other_Operators', $otpSetting->call_sign_operator ?? false) ? 'checked' : '' }} --}}>
                                    OTP Data of other Operators (Callsign)
                                </label>
                            </h4>
                        </div>
                        <div class="col-lg-4 col-sm-6 mt-4">
                            <h4 class="mb-0">
                                <label>
                                    <input type="hidden" name="" value="">
                                    <input type="checkbox" name="" id="" value="1"
                                        {{-- {{ old('other_Operators', $otpSetting->call_sign_operator ?? false) ? 'checked' : '' }} --}}>
                                    OTP Data of other Operators (Aircraft Reg)
                                </label>
                            </h4>
                        </div>
                    </div>
                    <hr class="my-9">
                    <div class="row my-5">
                        <h3 class="mb-3">SSR Configration</h3>
                        <div class="col-lg-3 col-sm-6 mt-4">
                            <div class="form-group mb-3">
                                <label>SSR for billing</label>
                                <select name="ssr_name[]" autocomplete="off" class="input rounded w-lg-25"
                                    id="ssr_name" multiple>
                                    @foreach ($ssrOptions as $ssr)
                                        <option value="{{ $ssr }}"
                                            {{ isset($ssrData) && in_array($ssr, $ssrData) ? 'selected' : '' }}>
                                            {{ $ssr }}
                                        </option>
                                    @endforeach

                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>
        <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />
        <!-- <script src="{{ asset('vendor/flasher/flasher.min.js') }}"></script> -->
        <script src="https://cdn.jsdelivr.net/npm/@flasher/flasher@1.1.1/dist/flasher.min.js"></script>

        <script>
            $(document).ready(function() {
                // Initialize Select2 for flight numbers (with tags)
                $('#flight-no-not-parse').select2({
                    tags: true, // Enable tagging
                    tokenSeparators: [','], // Allow comma and space as separators
                    placeholder: 'Enter flight numbers',
                    width: '100%'
                });

                $('#ssr_name').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },

                    search: true, // Enable search
                    selectAll: true // Enable "Select All" option
                });

                $('#flight_auto_created_by').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true,
                    selectAll: true
                });
                $('#selected_handling_airports').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    search: true,
                    selectAll: true
                });

                // disable on load
                $('#selected_handling_airports').prop('disabled', true).multiselect('reload');

                // toggle with checkbox
                $('#toggle_airports').on('change', function() {
                    if ($(this).is(':checked')) {
                        $('#selected_handling_airports').prop('disabled', false).multiselect('reload');
                    } else {
                        $('#selected_handling_airports').prop('disabled', true).multiselect('reload');
                    }
                });

                // Automatically trigger click event on the first tab to make it active by default
                var firstAirportTab = $('.airport-tab').first();
                firstAirportTab.addClass('active'); // Mark the first tab as active
                var firstAirportId = firstAirportTab.data('airport-id');
                var firstAirlineId = firstAirportTab.data('airline-id');
                $('#selected_handling_airports').val([firstAirportId]).multiselect('reload');
                // Fetch data for the first airport by default on page load
                fetchAirportFields(firstAirportId, firstAirlineId);

                // Handle the click event on airport tabs
                $('.airport-tab').on('click', function() {
                    // Remove active class from all tabs
                    $('.airport-tab').removeClass('active');

                    // Add active class to the clicked tab
                    $(this).addClass('active');

                    var airportId = $(this).data('airport-id');
                    var airlineId = $(this).data('airline-id');
                    $('#selected_handling_airports').val([airportId]).multiselect('reload');

                    // Fetch data from the backend for the selected tab (airport)
                    fetchAirportFields(airportId, airlineId);
                });

                // Fetch the fields from the database for the selected airport and airline
                function fetchAirportFields(airportId, airlineId) {
                    var airlinegetrecordSettingsUrl = "{{ route('admin.get-airport-settings') }}";
                    $.ajax({
                        url: airlinegetrecordSettingsUrl, // Update this URL as needed for your route
                        type: 'GET',
                        data: {
                            airport_id: airportId,
                            airline_id: airlineId
                        },
                        success: function(response) {
                            // Populate the fields with the data from the server
                            $('#delay-tolerance').val(response.delay_tolerance);
                            $('#delay-codes').val(response.delay_codes);
                            $('#otp_data').prop('checked', response.otp_data == 1);
                            $('#other_Operators').prop('checked', response.call_sign_operator == 1);
                            // Split flight_numbers into an array
                            var flightNumbersArray = response.flight_numbers ? response.flight_numbers
                                .split(',') : [];
                            $('#flight-no-not-parse').empty();
                            flightNumbersArray.forEach(function(flightNumber) {
                                var newOption = new Option(flightNumber, flightNumber, true, true);
                                $('#flight-no-not-parse').append(newOption).trigger('change');
                            });
                            $('#airline_operations_type').val(response.airline_operations_type);

                            // Set 'Flight auto created by' field
                            var autoCreatedByArray = response.flight_auto_created_by ? response
                                .flight_auto_created_by.split(',') : [];
                            $('#flight_auto_created_by').val(autoCreatedByArray).multiselect('reload');
                            $('#selected_handling_airports').val([airportId]).multiselect('reload');
                            // Populate cabins data
                            populateCabins(response.cabins);
                        },
                        error: function(xhr) {
                            console.error("Error fetching airport fields:", xhr.responseText);
                        }
                    });
                }

                function populateCabins(cabins) {
                    // Set checkboxes for each cabin type based on available data
                    $('#firstClassCheckbox').prop('checked', !!cabins['First Class'] && cabins['First Class'].length >
                        0);
                    $('#businessClassCheckbox').prop('checked', !!cabins['Business Class'] && cabins['Business Class']
                        .length > 0);
                    $('#economyClassCheckbox').prop('checked', !!cabins['Economy Class'] && cabins['Economy Class']
                        .length > 0);
                    $('#premiumEconomyCheckbox').prop('checked', !!cabins['Premium Economy'] && cabins[
                        'Premium Economy'].length > 0);

                    const cabinTypes = {
                        "First Class": "firstClassRows",
                        "Business Class": "businessClassRows",
                        "Economy Class": "economyClassRows",
                        "Premium Economy": "premiumEconomyRows"
                    };

                    // Loop through each cabin type and populate data if available
                    Object.keys(cabinTypes).forEach(cabinType => {
                        const rowsContainer = `#${cabinTypes[cabinType]}`;
                        const cabinData = cabins[cabinType] || [];

                        // Clear any existing rows in the respective cabin type
                        $(rowsContainer).empty();

                        if (cabinData.length > 0) {
                            cabinData.forEach(cabin => {
                                // Create a new row with selected category and symbol
                                let rowHtml = `
                            <tr class="dynamicRow">
                                <td style="padding:2px !important">
                                    <select name="category_${cabinType.replace(" ", "_").toLowerCase()}[]" class="input rounded h-25px">
                                        <option value="">Not Applicable</option>
                                        <option value="L/H" ${cabin.category === 'L/H' ? 'selected' : ''}>Long Haul</option>
                                        <option value="S/H" ${cabin.category === 'S/H' ? 'selected' : ''}>Short Haul</option>
                                        <option value="M/H" ${cabin.category === 'M/H' ? 'selected' : ''}>Mid Haul</option>
                                    </select>
                                </td>
                                <td style="padding:3px !important">
                                    <input type="text" name="symbol_${cabinType.replace(" ", "_").toLowerCase()}[]" class="input rounded h-25px" value="${cabin.symbol}">
                                </td>
                                <td style="padding:3px !important">
                                    <button class="button ms-1 border-0 bg-transparent addRow px-0" data-class="${cabinTypes[cabinType]}">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                            <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke-width="1.5"></path>
                                            <path d="M8 12H16" stroke-width="1.5"></path>
                                            <path d="M12 16V8" stroke-width="1.5"></path>
                                        </svg>
                                    </button>
                                    <button class="button border-0 bg-transparent px-0 removeRow">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                        </svg>
                                    </button>
                                </td>
                            </tr>`;
                                $(rowsContainer).append(rowHtml);
                            });
                        } else {
                            $(rowsContainer).append(`
                        <tr class="dynamicRow">
                            <td style="padding:3px !important">
                                <select name="category_${cabinType.replace(" ", "_").toLowerCase()}[]" class="input rounded h-25px">
                                    <option value="">Not Applicable</option>
                                    <option value="L/H">Long Haul</option>
                                    <option value="S/H">Short Haul</option>
                                    <option value="M/H">Mid Haul</option>
                                </select>
                            </td>
                            <td style="padding:3px !important">
                                <input type="text" name="symbol_${cabinType.replace(" ", "_").toLowerCase()}[]" class="input rounded h-25px">
                            </td>
                            <td style="padding:3px !important">
                                <button class="button ms-1 border-0 bg-transparent addRow px-0" data-class="${cabinTypes[cabinType]}">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon">
                                        <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke-width="1.5"></path>
                                        <path d="M8 12H16" stroke-width="1.5"></path>
                                        <path d="M12 16V8" stroke-width="1.5"></path>
                                    </svg>
                                </button>
                                <button class="button border-0 bg-transparent removeRow px-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                    </svg>
                                </button>
                            </td>
                        </tr>`);
                        }
                    });
                }

                // Handle the form submission (Save Changes)
                $('.save-changes').on('click', function() {
                    var selectedAirports = $('#selected_handling_airports').val();
                    var airportId = $('.airport-tab.active').data('airport-id');
                    var airlineId = $('.airport-tab.active').data('airline-id');

                    var ssr = $('#ssr_name').val();

                    // Main fields
                    var delayTolerance = $('#delay-tolerance').val();
                    var flightNumbers = $('#flight-no-not-parse').val();
                    var delayCodes = $('#delay-codes').val();
                    var airlineOperationsType = $('#airline_operations_type').val();
                    var flightAutoCreatedBy = $('#flight_auto_created_by').val();
                    var otp_data = $('#otp_data').is(':checked') ? 1 : 0;
                    var other_Operators = $('#other_Operators').is(':checked') ? 1 : 0;
                    // Collecting cabin data
                    var categoryFirstClass = $('select[name="category_first_class[]"]').map(function() {
                        return $(this).val();
                    }).get();
                    var symbolFirstClass = $('input[name="symbol_first_class[]"]').map(function() {
                        return $(this).val();
                    }).get();

                    var categoryBusinessClass = $('select[name="category_business_class[]"]').map(function() {
                        return $(this).val();
                    }).get();
                    var symbolBusinessClass = $('input[name="symbol_business_class[]"]').map(function() {
                        return $(this).val();
                    }).get();
                    var categoryEconomyClass = $('select[name="category_economy_class[]"]').map(function() {
                        return $(this).val();
                    }).get();
                    var symbolEconomyClass = $('input[name="symbol_economy_class[]"]').map(function() {
                        return $(this).val();
                    }).get();

                    var categoryPremiumEconomy = $('select[name="category_premium_economy[]"]').map(function() {
                        return $(this).val();
                    }).get();
                    var symbolPremiumEconomy = $('input[name="symbol_premium_economy[]"]').map(function() {
                        return $(this).val();
                    }).get();
                    var weight = $('select[name="weight"]').val();
                    var distance = $('select[name="distance"]').val();
                    var pressure = $('select[name="pressure"]').val();
                    var capacity = $('select[name="capacity"]').val();
                    var mass = $('select[name="mass"]').val();
                    var length = $('select[name="length"]').val();
                    var time = $('select[name="time"]').val();

                    var settingsData = {
                        _token: '{{ csrf_token() }}',
                        airline_id: airlineId,
                        otp_data: otp_data,
                        other_Operators: other_Operators,
                        delay_tolerance: delayTolerance,
                        flight_numbers: flightNumbers.join(','),
                        delay_codes: delayCodes,
                        airline_operations_type: airlineOperationsType,
                        flight_auto_created_by: flightAutoCreatedBy.join(','),
                        selected_airports: selectedAirports,
                        ssr: ssr,

                        category_first_class: categoryFirstClass,
                        symbol_first_class: symbolFirstClass,
                        category_business_class: categoryBusinessClass,

                        symbol_business_class: symbolBusinessClass,
                        category_economy_class: categoryEconomyClass,
                        category_premium_economy: categoryPremiumEconomy,
                        symbol_premium_economy: symbolPremiumEconomy,
                        symbol_economy_class: symbolEconomyClass,
                        weight: weight,
                        distance: distance,
                        pressure: pressure,
                        capacity: capacity,
                        mass: mass,
                        length: length,
                        time: time,


                        // ... (other cabin data)
                    };

                    var airlineSettingsUrl = "{{ route('admin.save-airport-fields') }}";
                    // AJAX request
                    $.ajax({
                        url: airlineSettingsUrl,
                        type: 'POST',
                        data: settingsData,
                        success: function(response) {
                            if (response.success) {
                                $.get('/get-flash-message', function(flasherHtml) {
                                    $('#flash-message-container').html(flasherHtml);
                                });
                                $('#toggle_airports').prop('checked', false);
                                $('#selected_handling_airports').prop('disabled', true).multiselect(
                                    'reload');
                            }
                            $('.save-changes').prop('disabled', false);
                        },
                        error: function(xhr) {
                            console.error("Error saving changes:", xhr.responseText);
                            alert('Error saving changes.');
                            $('.save-changes').prop('disabled', false);
                        }
                    });
                });
            });
        </script>


        <script>
            $(document).ready(function() {
                function initializePickers(row) {
                    row.find('.calenderdate').datetimepicker({
                        format: 'Y-m-d',
                        timepicker: false,
                        datepicker: true,
                        todayButton: true
                    });


                    row.find(".fromField").flatpickr({
                        enableTime: true,
                        noCalendar: true,
                        dateFormat: "H:i",
                        time_24hr: true
                    });
                    row.find(".toField").flatpickr({
                        enableTime: true,
                        noCalendar: true,
                        dateFormat: "H:i",
                        time_24hr: true
                    });
                }


                initializePickers($('.dynamicRow:first'));


                $(document).ready(function() {
                    // Handle the add row functionality
                    $(document).on('click', '.addRow', function() {
                        var cabinClass = $(this).data(
                            'class'); // Get the cabin class (e.g., firstClassRows)
                        var clonedRow = $('#' + cabinClass + ' .dynamicRow:first')
                            .clone(); // Clone the first row
                        clonedRow.find('input').val(''); // Clear the input values
                        clonedRow.find('select').prop('selectedIndex', 0); // Reset the dropdown
                        $('#' + cabinClass).append(
                            clonedRow); // Append the cloned row to the respective cabin
                    });

                    // Handle the remove row functionality
                    $(document).on('click', '.removeRow', function() {
                        if ($(this).closest('tbody').find('.dynamicRow').length > 1) {
                            $(this).closest('.dynamicRow')
                                .remove(); // Remove the row if there's more than one
                        }
                    });
                });


                $(document).on('change', '#dynamicRows .shiftDropdown', function() {
                    var selectedOption = $(this).find('option:selected');
                    var startTime = selectedOption.data('start');
                    var endTime = selectedOption.data('end');
                    var row = $(this).closest('.dynamicRow');
                    row.find('.fromField').val(startTime);
                    row.find('.toField').val(endTime);
                });
            });

            document.addEventListener('DOMContentLoaded', function() {
                // Function to handle checkbox change event
                function handleCheckboxChange(checkbox, rowsId) {
                    checkbox.addEventListener('change', function() {
                        const rows = document.getElementById(rowsId).querySelectorAll('.dynamicRow');
                        if (!checkbox.checked) {
                            rows.forEach(row => {
                                // Set category to "Not Applicable"
                                const categorySelect = row.querySelector('select');
                                categorySelect.value = '';

                                // Clear symbol input
                                const symbolInput = row.querySelector('input[type="text"]');
                                symbolInput.value = '';
                            });
                        }
                    });
                }

                // Attach event listeners to all checkboxes
                const checkboxes = [{
                        checkboxId: 'firstClassCheckbox',
                        rowsId: 'firstClassRows'
                    },
                    {
                        checkboxId: 'businessClassCheckbox',
                        rowsId: 'businessClassRows'
                    },
                    {
                        checkboxId: 'premiumEconomyCheckbox',
                        rowsId: 'premiumEconomyRows'
                    },
                    {
                        checkboxId: 'economyClassCheckbox',
                        rowsId: 'economyClassRows'
                    }
                ];

                checkboxes.forEach(item => {
                    const checkbox = document.getElementById(item.checkboxId);
                    if (checkbox) {
                        handleCheckboxChange(checkbox, item.rowsId);
                    }
                });
            });
        </script>
    @endpush

</x-default-layout>
