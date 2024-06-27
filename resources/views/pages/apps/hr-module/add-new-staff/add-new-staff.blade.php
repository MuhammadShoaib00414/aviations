<x-default-layout>
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/4.7.0/css/font-awesome.min.css">
    <style>

    </style>
    @section('title')
    Add New Staff
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Home</a></li>
                <li><a href="#" aria-current="page">HR</a></li>
                <li><a href="#">Add New Staff</a></li>
            </ul>
        </div>
    </div>
    <div class="row">
        <div class="col-sm-8 d-flex mt-4">
            <label class=" w-175px">First Name</label>
            <div class="input-group ">
                <input required="" type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
            </div>


        </div>
        <div class="col-sm-8 d-flex mt-4">
            <label class=" w-175px">Last Name</label>
            <div class="input-group ">
                <input required="" type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
            </div>


        </div>
        <div class="col-sm-8 d-flex mt-4">
            <label class=" w-175px">Email</label>
            <div class="input-group ">
                <input required="" type="Email" name="text" autocomplete="off" class="input rounded w-200px" value="">
            </div>


        </div>
        <div class="col-sm-8 d-flex mt-4">
            <label class=" w-175px">Locations</label>
            <div class="input-group">
                <select type="text" class="input rounded w-200px">
                    <option selected="" disabled="">Select Location</option>
                    <option value="1">Location 1</option>
                    <option value="2">Location 2</option>
                    <option value="3">Location 3</option>
                    <option value="4">Location 4</option>
                </select>
            </div>
        </div>
        <div class="col-sm-8 d-flex mt-4">
            <label class=" w-175px">Department</label>
            <div class="input-group">
                <select type="text" class="input rounded w-200px">
                    <option selected="" disabled="">Select Department</option>
                    <option value="1">Department 1</option>
                    <option value="2">Department 2</option>
                    <option value="3">Department 3</option>
                    <option value="4">Department 4</option>
                </select>
            </div>
        </div>
        <div class="col-sm-8 d-flex mt-4">
            <label class=" w-175px">Password</label>
            <div class="input-group ">
                <input required="" type="Password" name="text" autocomplete="off" class="input rounded w-200px" value="">
            </div>


        </div>
        <div class="col-sm-8 d-flex mt-4">
            <label class=" w-175px">Date Of Birth</label>
            <div class="input-group ">
                <input required="" type="date" name="text" autocomplete="off" class="input rounded w-200px" value="">
            </div>


        </div>
        <div class="col-sm-8 d-flex mt-4">
            <label class="w-175px">Contractor</label>
            <div class="input-group">
                <span class="d-flex">
                    <label class="w-25px">Yes</label>
                    <input type="checkbox" name="text" class="input rounded w-20px h-20px">
                    <label class="w-25px ms-2 mt-3 fs-5">No</label>
                    <input type="checkbox" name="text" class="input rounded w-20px h-20px">
                </span>
            </div>

        </div>
        <div class="col-sm-8 d-flex mt-0">
            <label class=" w-175px">Company</label>
            <div class="input-group ">
                <input required="" type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
            </div>


        </div>
        <div class="col-sm-8 d-flex mt-4">
            <label class=" w-175px">ID Card No
            </label>
            <div class="input-group ">
                <input required="" type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
            </div>


        </div>
        <div class="col-sm-8 d-flex mt-4">
            <label class=" w-175px">ID Card Expiry
            </label>
            <div class="input-group ">
                <input required="" type="text" name="text" autocomplete="off" class="input rounded w-200px" value="">
            </div>


        </div>






        <div class="col-sm-8 d-flex mt-4">
            <button type="button" class="submitButton">Add</button>
            <!-- <button type="button" class="submitButton submitButton-red">Back</button> -->
        </div>
    </div>


    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.4.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.4.1/js/bootstrap.min.js"></script>
</x-default-layout>
