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
    <div class="mb-3">
        <button class="submitButton submitButton-red" onclick="goBack()">
            <i class="fas fa-arrow-left text-white"></i> Back
        </button>
    </div>


    <div class="table-responsive mt-4">
        <table class="table tableStandard">
            <thead>
            <th class="text-nowrap align-middle">
                Data Type
            </th>
            <th class="text-nowrap align-middle">
                Previous Values
            </th>
            <th class="text-nowrap align-middle">
                New Values
            </th>
            <th class="text-nowrap align-middle">
                Created / Updated By
            </th>
            <th class="text-nowrap align-middle">
                Date </th>
            </thead>
            <tbody>
            @foreach($attachLicenseHistory as $history)
                <tr>
                    <td>License</td>
                    <td>{{$history->previous}} </td>
                    <td>{{$history->new}} </td>
                    <td>{{$history->employee->name}} </td>
                    <td>{{date('d-M-Y', strtotime($history->date))}}  {{date('H:i', strtotime($history->created_at))}} </td>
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

