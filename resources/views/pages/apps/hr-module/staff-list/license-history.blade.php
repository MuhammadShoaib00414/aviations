<x-default-layout>
    @section('title')
        License History
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">License</a></li>
                <li><a href="#">Histoty</a></li>
            </ul>
        </div>
    </div>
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
                <tr>
                    <td>
                        License
                    </td>
                    <td class="text-green">
                        Added
                    </td>
                    <td>
                        License All<br>
                        Issue Date 17-May-2024<br>
                        Expiry Date 16-May-2028
                    </td>
                    <td>Jane Morus
                    </td>
                    <td>2024-02-01 19:30
                    </td>
                </tr>
                <tr>
                    <td>
                        License
                    </td>
                    <td>
                        Attachment File
                    </td>
                    <td>
                        Attachment File 24.pdf
                    </td>
                    <td>Jane Morus
                    </td>
                    <td>2024-02-01 19:30
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</x-default-layout>
