<x-default-layout>
    @section('title')
        License History
    @endsection

    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">License</a></li>
                <li><a href="#">History</a></li>
            </ul>
        </div>
    </div>
    <br>
    {{-- <div class="mb-3">
        <button class="btn btn-primary" onclick="goBack()">
            <i class="fas fa-arrow-left"></i> Back
        </button>
    </div> --}}


    <div class="table-responsive mt-4">
        <table class="table tableStandard">
            <thead>
            <th>
                Data Type
            </th>
            <th>
                Previous Values
            </th>
            <th>
                New Values
            </th>
            <th>
                Created / Updated By
            </th>
            <th>
                Date </th>
            </thead>
            <tbody>
            @foreach($attachLicenseHistory as $history)
                <tr>
                    <td>License</td>
                    <td>{{$history->previous}}
                    <td>{{$history->new}}
                    <td>{{$history->employee->name}}
                    <td>{{date('d-M-Y', strtotime($history->date))}}
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</x-default-layout>

<script>
    function goBack() {
        window.history.back();
    }
</script>

