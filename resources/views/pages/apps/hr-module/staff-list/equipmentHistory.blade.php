<x-default-layout>
    @section('title')
        Asset History
    @endsection
    <div class=" d-flex align-items-start mb-2">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Profile</a></li>
                <li><a href="#" class="secondStep">Asset History</a></li>
            </ul>
        </div>
    </div>
    <h2>Asset ID :C78901</h2>
    <div class="data-table table-responsive">
        <table class="table dataTable no-footer mt-2 tableStandard">
            <thead>
                <tr>
                    <th class="text-center align-middle text-nowrap px-5 w-1">No</th>
                    <th class="text-center align-middle text-nowrap px-5">Last Location </th>
                    <th class="text-center align-middle text-nowrap px-5">Operating Hours</th>
                    <th class="text-center align-middle text-nowrap px-5">Fuel Consumption</th>
                    <th class="text-center align-middle text-nowrap px-5">Mileage/Usage</th>
                    <th class="text-center align-middle text-nowrap px-5">Last Updated</th>
                    <th class="text-center align-middle text-nowrap px-5">Action</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td class="">1</td>
                    <td class="">Location </td>
                    <td class="">1,200 hrs</td>
                    <td class="">10,000 miles</td>
                    <td class="">20 MPG</td>
                    <td class="">2024-01-10</td>
                    <td class="">
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="editBtn rounded-start w-45px">Edit</button>
                            <button class="deleteBtn rounded-end w-45px">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="">2</td>
                    <td class="">Location </td>
                    <td class="">3,000 hrs</td>
                    <td class="">50,000 miles</td>
                    <td class="">30 MPG</td>
                    <td class="">2024-01-15</td>
                    <td class="">
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="editBtn rounded-start w-45px">Edit</button>
                            <button class="deleteBtn rounded-end w-45px">Delete</button>
                        </div>
                    </td>
                </tr>
                <tr>
                    <td class="">2</td>
                    <td class="">Location </td>
                    <td class="">2,200 hrs</td>
                    <td class="">72,000 miles</td>
                    <td class="">45 MPG</td>
                    <td class="">2024-10-01</td>
                    <td class="">
                        <div class="btn-group btn-group-sm" role="group">
                            <button class="editBtn rounded-start w-45px">Edit</button>
                            <button class="deleteBtn rounded-end w-45px">Delete</button>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</x-default-layout>
