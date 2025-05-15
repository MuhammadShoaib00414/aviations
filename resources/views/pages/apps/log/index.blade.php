    <x-default-layout>
        @section('title')
            Logs
        @endsection
        <div class=" d-flex align-items-start">
            <div aria-label="Breadcrumb" class="steps rounded">
                <ul class="d-flex mb-0 list-style-none ps-0">
                    <li><a href="#">Admin</a></li>
                    <li><a href="#" class="secondStep w-200px">Logs</a></li>
                </ul>
            </div>
        </div>
        <div class="card my-2">
            <div class="card-body py-3 px-5">
                <div class="row ">
                    <div class="col-lg-2 mt-4">
                        <label class="mb-0 ms-2">Module</label>
                        <select autocomplete="off" class="input rounded h-25px">
                            <option value="" class="">Select all</option>
                            <option value="" class="">Airline</option>
                            <option value="" class="">Airport</option>
                            <option value="" class="">Flight Number</option>
                        </select>
                    </div>
                    <div class="col-lg-2 mt-4">
                        <label class="mb-0 ms-2">User</label>
                        <select class="input rounded h-25px " id="" name="">
                            <option value="">Select all</option>
                            <option value="">Ammar Ahmad</option>
                            <option value="">Waqar</option>
                            <option value="">Jane</option>
                            <option value="">Robert</option>
                        </select>
                    </div>
                    <div class="col-lg-2 mt-4">
                        <label class="mb-0 ms-2">Actions</label>
                        <select class="input rounded h-25px " id="" name="">
                            <option value="">Select all</option>
                            <option value="">Create</option>
                            <option value="">Update</option>
                            <option value="">Delete</option>
                        </select>
                    </div>
                    <div class="col-lg-2 mt-4">
                        <label class="mb-0 ms-2">From</label>
                        <input class="input rounded h-25px datepicker">
                    </div>
                    <div class="col-lg-2 mt-4">
                        <label class="mb-0 ms-2">To</label>
                        <input class="input rounded h-25px datepicker">
                    </div>
                </div>
            </div>
            <div class="card-footer p-3">

                <div class=" mt-2 d-flex justify-content-end">
                    <button type="button" id=""
                        class="submitButton h-30px submitButton-orange d-flex justify-content-between align-items-center w-95px me-5">
                        Reset
                        <i class="fa-refresh  fa-solid"></i> </button>
                    <button type="submit"
                        class="submitButton generateBtn h-30px d-flex justify-content-between align-items-center w-95px ms-0">
                        Search
                        <i class="fa-search  fa-solid"></i>
                    </button>
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table mt-4 tableStandard" id="LogTable">
                <thead class="text-center h-20px">
                    <tr>
                        <th class="px-3 align-middle text-center" rowspan="2">S.No</th>
                        <th class="px-5 align-middle" rowspan="2" nowrap="nowrap">Module</th>
                        <th class="px-5 align-middle" rowspan="2" nowrap="nowrap">Detail</th>
                        <th class="px-5 align-middle" colspan="2" nowrap="nowrap">Created</th>
                        <th class="px-5 align-middle" colspan="2" nowrap="nowrap">Updated</th>
                        <th class="px-5 align-middle" colspan="2" nowrap="nowrap">Deleted</th>
                    </tr>
                    <tr>
                            <th nowrap="nowrap" class="px-5 align-middle">By</th>
                            <th nowrap="nowrap" class="px-5 align-middle">At</th>
                            <th nowrap="nowrap" class="px-5 align-middle">By</th>
                            <th nowrap="nowrap" class="px-5 align-middle">At</th>
                            <th nowrap="nowrap" class="px-5 align-middle">By</th>
                            <th nowrap="nowrap" class="px-5 align-middle">At</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>1</td>
                        <td>Flight Number</td>
                        <td>A3 508</td>
                        <td></td>
                        <td></td>
                        <td>Adelina Gutui</td>
                        <td>2025-05-12 20:33</td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>2</td>
                        <td>Airline</td>
                        <td>Air India</td>
                        <td>Brayan Castillo</td>
                        <td>2025-05-10 15:10</td>
                        <td>Brayan Castillo</td>
                        <td>2025-05-19 13:52</td>
                        <td></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td>3</td>
                        <td>Assets</td>
                        <td>Car-001 </td>
                        <td>Carsten Folker</td>
                        <td>2025-04-10 16:23</td>
                        <td>Carsten Folker</td>
                        <td>2025-05-05 20:41</td>
                        <td>Ammar Ahmad</td>
                        <td>2025-05-16 09:57</td>
                    </tr>
                    <tr>
                        <td>4</td>
                        <td>Library</td>
                        <td>QUICK REFERENCE GUIDE </td>
                        <td>Carsten Folker</td>
                        <td>2025-04-10 16:23</td>
                        <td>Carsten Folker</td>
                        <td>2025-05-05 20:41</td>
                        <td>Ammar Ahmad</td>
                        <td>2025-05-16 09:57</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </x-default-layout>
