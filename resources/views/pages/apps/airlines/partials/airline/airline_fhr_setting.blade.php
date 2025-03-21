<x-default-layout>

    @section('title')
        FHR Setting
    @endsection

    <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />

    <div class=" d-flex align-items-center justify-content-between">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="{{ url('/admin/airlines/list/' . ($airline_id ?? '') . '?mode=edit') }}"
                        aria-current="page">FHR</a></li>
                <li><a href="#">FHR Settings</a></li>
            </ul>
        </div>
        @php
            $id = request('id');
            $airline = \App\Models\Admin\Airline::where('id', $id)->first();
            $imagePath = $airline ? asset('storage/airline_img/' . $airline->picture) : null;
        @endphp

        <div class="my-3 d-flex justify-content-end align-items-center">
            <div class="w-150px symbol symbol-120px symbol-lg-130px flex-column">
                @if ($imagePath)
                    <img class="logo-img w-100 h-100 uploadBtn" src="{{ $imagePath }}">
                @else
                    <img class="logo-img w-100 h-100 uploadBtn" src="/path/to/default-image.png" alt="Default Image">
                @endif

                <input type="file" name="profile" id="secondFileInput" style="display: none;" />
            </div>
        </div>

    </div>


    <div class="card p-5 mt-4">


        <form method="POST" action="{{ route('admin.fhr-settings.saveFhrSettings', $airline_id) }}">
            <div class="row w-100 ms-2">
                <div class="col-lg-4 col-sm-6">

                    <label class="text-16px">FHR Fields</label>
                    @csrf
                    <input type="hidden" name="airline_id" value="{{ $airline_id }}">
                    @if (isset($records) && count($records) > 0)
                        @foreach ($records as $record)
                            <div class="row mt-2">
                                <div class="col-9 p-0">
                                    <div class="input-group">
                                        <input type="text" name="fhr_fields[]" autocomplete="off"
                                            class="input rounded" value="{{ $record->field_name }}">
                                    </div>
                                </div>
                                <div class="col-3 ps-0">
                                    <div class="d-flex text-end">
                                        <button type="button" class="button ms-1 border-0 pe-0 bg-transparent">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                class="icon addField">
                                                <path
                                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                    stroke-width="1.5"></path>
                                                <path d="M8 12H16" stroke-width="1.5"></path>
                                                <path d="M12 16V8" stroke-width="1.5"></path>
                                            </svg>
                                        </button>
                                        <button type="button" class="button border-0 bg-transparent">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                class="iconMinus removeField">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @else
                        @foreach ($fhr_fields as $record)
                            <div class="row mt-2">
                                <div class="col-3 p-0">
                                    <div class="input-group">
                                        <input type="text" name="fhr_fields[]" autocomplete="off"
                                            class="input rounded" value="{{ $record }}">
                                    </div>
                                </div>
                                <div class="col-4 ps-0">
                                    <div class="d-flex text-end">
                                        <button type="button" class="button ms-1 border-0 bg-transparent">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                class="icon addField">
                                                <path
                                                    d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z"
                                                    stroke-width="1.5"></path>
                                                <path d="M8 12H16" stroke-width="1.5"></path>
                                                <path d="M12 16V8" stroke-width="1.5"></path>
                                            </svg>
                                        </button>
                                        <button type="button" class="button border-0 bg-transparent">
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
                                                class="iconMinus removeField">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    @endif
                </div>


                <div class="col-lg-4 col-sm-6">
                    <label class="text-16px">Select PTS Option</label>
                    <div class="row mt-2">
                        <div class="col-8 p-0">
                            <div class="input-group">
                                <select name="pts_option[]" class="input rounded" id="pts_option"
                                    data-close-on-select="false" data-placeholder="Select" data-allow-clear="true"
                                    multiple="multiple">
                                    <option value="select-all">Select All</option>
                                    @foreach ($pts_options as $value => $pts_option)
                                        <option value="{{ $value }}" data-pts="{{ $pts_option }}"
                                            {{ in_array($value, $pts_records) ? 'selected' : '' }}>{{ $pts_option }}
                                        </option>
                                    @endforeach
                                </select>

                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-lg-4 col-sm-6">
                    <label class="text-16px">Show Staff Option</label>
                    <div class="row mt-2">
                        <div class="col-8 p-0">
                            <div class="input-group">

                                <select name="staff_option" class="input rounded" id="staff_option">

                                    <option selected disabled value="">Select Staff</option>
                                    <option value="name"
                                        {{ isset($staff_option) && $staff_option == 'name' ? 'selected' : '' }}>Name
                                    </option>
                                    <option value="count"
                                        {{ isset($staff_option) && $staff_option == 'count' ? 'selected' : '' }}>Count
                                    </option>
                                </select>

                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <button type="submit" id="btnsla"
                class="submitButton h-30px float-end submitButton-green w-115px d-flex justify-content-between align-items-center text-nowrap px-1">Save
                Changes <i class="fa-save fa-solid"></i></button>
        </form>
    </div>

    @push('scripts')
        <script src="{{ asset('multiselect/jquery.multiselect.js') }}"></script>
        <script>
            $(document).ready(function() {
                setTimeout(function() {
                    $('#pts_option').trigger('change');
                }, 500);
            });

            $(document).ready(function() {
                $(document).on('click', '.addField', function() {
                    var self = $(this);
                    let rowCount = $('.row').length;
                    if (rowCount < 17) {
                        let row = self.closest('.row').clone();
                        row.find('input').val('');
                        self.closest('.row').after(row);
                    } else {
                        alert('You can only add a maximum of 10 rows.');
                    }
                });

                $(document).on('click', '.removeField', function() {
                    let rCount = $('.removeField').length;
                    if (rCount > 1) {
                        $(this).closest('.row').remove();
                    }
                });

                // $('#').multiselect({
                //     columns: 1,
                //     texts: {
                //         placeholder: 'Select',
                //         search: 'Search'
                //     },
                //     width: '100%',
                //     search: true, // Enable search
                //     selectAll: true // Enable "Select All" option
                // });
                $('#pts_option').select2({
                    dropdownAutoWidth: true,
                    templateResult: formatPTSOption,
                    templateSelection: formatPTSSelection,
                    closeOnSelect: false
                });

                function formatPTSOption(option) {
                    if (!option.id) {
                        return option.text;
                    }
                    if (option.text === "Select All") {
                        return $('<div class="">Select All</div>');
                    } else {
                        return $(
                            '<div class="">' +
                            '<span class="pts">' + option.element.dataset.pts + '</span>' +
                            '</div>'
                        );
                    }
                }


                function formatPTSSelection(option) {
                    if (!option.id) {
                        return option.text;
                    }
                    if (option.text === "Select All") {
                        return "Select All";
                    } else {
                        return option.element.dataset.pts;
                    }
                }
                $('#pts_option').on('select2:select', function(e) {
                    const selectedValue = e.params.data.id;
                    const $select = $(this);
                    if (selectedValue === "select-all") {

                        $select.find('option').not(':selected').not('[value="select-all"]').prop('selected',
                            true);
                        $select.trigger('change');
                        $select.select2("close");
                    }
                });

                $('#pts_option').on('change', function() {
                    const $select = $(this);
                    const allOptions = $select.find('option:not([value="select-all"])');
                    const selectedOptions = $select.val()?.length || 0;
                    const allSelected = selectedOptions === allOptions.length;

                    if (allSelected) {
                        $select.find('option[value="select-all"]').prop('selected', true).text("Unselect All");
                    } else {
                        $select.find('option[value="select-all"]').prop('selected', false).text("Select All");
                    }

                    if (selectedOptions > 0) {
                        $select.next('span.select2').find('ul').html(
                            `<li class="select2-selection__choice">${selectedOptions} selected</li>`);
                    }
                });

            });
        </script>
    @endpush
</x-default-layout>
