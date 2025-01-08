<x-default-layout>

    @section('title')
        FHR Setting
    @endsection

    <link href="{{ asset('multiselect/jquery.multiselect.css') }}" rel="stylesheet" />

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" aria-current="page">FHR</a></li>
                <li><a href="#">FHR Settings</a></li>
            </ul>
        </div>
    </div>

    {{--
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    --}}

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
                                <div class="col-8 p-0">
                                    <div class="input-group">
                                        <input type="text" name="fhr_fields[]" autocomplete="off"
                                            class="input rounded" value="{{ $record->field_name }}">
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
                    {{-- <div class="row mt-2">
                            <div class="col-3 p-0">
                                <div class="input-group">
                                    <input type="text" name="fhr_fields[]" autocomplete="off" class="input rounded ">
                                </div>
                            </div>
                            <div class="col-4 ps-0">
                                <div class="d-flex text-end">
                                    <button type="button" class="button ms-1 border-0 bg-transparent">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="icon addField">
                                            <path d="M12 22C17.5 22 22 17.5 22 12C22 6.5 17.5 2 12 2C6.5 2 2 6.5 2 12C2 17.5 6.5 22 12 22Z" stroke-width="1.5"></path>
                                            <path d="M8 12H16" stroke-width="1.5"></path>
                                            <path d="M12 16V8" stroke-width="1.5"></path>
                                        </svg>
                                    </button>
                                    <button type="button" class="button border-0 bg-transparent">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" class="iconMinus removeField">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12H9m12 0a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div> --}}
                </div>


                <div class="col-lg-4 col-sm-6">
                    <label class="text-16px">Select Pts Option</label>
                    <div class="row mt-2">
                        <div class="col-8 p-0">
                            <div class="input-group">
                                <select name="pts_option[]" class="input rounded" id="pts_option" multiple>
                                    @foreach ($pts_options as $value => $pts_option)
                                        <option value="{{ $value }}"
                                            {{ in_array($value, $pts_records) ? 'selected' : '' }}>{{ $pts_option }}
                                        </option>
                                    @endforeach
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
                $(document).on('click', '.addField', function() {
                    var self = $(this);
                    let row = self.closest('.row').clone();
                    row.find('input').val('');
                    self.closest('.row').after(row);
                });

                $(document).on('click', '.removeField', function() {
                    let rCount = $('.removeField').length;
                    if (rCount > 1) {
                        $(this).closest('.row').remove();
                    }
                });

                $('#pts_option').multiselect({
                    columns: 1,
                    texts: {
                        placeholder: 'Select',
                        search: 'Search'
                    },
                    width: '100%',
                    search: true, // Enable search
                    selectAll: true // Enable "Select All" option
                });
            });
        </script>
    @endpush
</x-default-layout>
