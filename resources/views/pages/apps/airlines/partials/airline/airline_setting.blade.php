<x-default-layout>

    @section('title')
        Airline Setting
    @endsection

    <div class="d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" aria-current="page">Airline Details</a></li>
                <li><a href="#">Settings</a></li>
            </ul>
        </div>
    </div>


    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">

    <link href="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/css/select2.min.css" rel="stylesheet" />

    <div class="card p-5">
        <div class="tabLowerTrc1 rounded p-1">
            <form id="settingsForm" method="POST" action="{{ route('admin.airline-settings.store') }}">
                @csrf
                <label for="keywords">Keywords:</label>
                <select class="form-control" id="keywords" name="keywords[]" multiple="multiple">
                </select>
                <button class="submitButton w-100px" type="submit" id="btnsla">Save Changes</button>
            </form>
        </div>
    </div>


    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0/dist/js/select2.min.js"></script>

    <script>
        $(document).ready(function() {
            $('#keywords').select2({
                tags: true, 
                tokenSeparators: [',', ' '],
                placeholder: 'Select or add keywords', 
                allowClear: true 
            });
        });
    </script>

</x-default-layout>
