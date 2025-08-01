<x-default-layout>
    <style>
        .toggle-password {
            position: absolute;
            top: 42px;
            right: 20px;
            cursor: pointer;
            color: #666;
            font-size: 16px;
        }
    </style>

    @section('title')
        Change Password
    @endsection
    <div class=" d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">HR</a></li>
                <li><a href="#" class="w-200px"> Change Password</a></li>
            </ul>
        </div>
    </div>
    <div class="card my-2">
        <div class="card-body py-3 px-5">
            <div class="row justify-content-center">

                <form method="POST" action="{{ route('hr.hit-password-change') }}">
                    @csrf


                    <div class="col-4 mt-4">
                        <label class="my-0 ms-2">Old Password</label>
                        <input type="password" name="old_password" class="form-control rounded" required>
                    </div>

                    <div class="col-4 mt-4 position-relative">
                        <label class="my-0 ms-2">New Password</label>
                        <input type="password" name="new_password" class="form-control rounded" id="new_password"
                            required>
                        <i class="fa fa-eye toggle-password mt-n4" toggle="#new_password"></i>
                    </div>

                    <div class="col-4 my-4 position-relative">
                        <label class="my-0 ms-2">Confirm Password</label>
                        <input type="password" name="new_password_confirmation" class="form-control rounded"
                            id="confirm_password" required>
                        <i class="fa fa-eye toggle-password mt-n4" toggle="#confirm_password"></i>
                    </div>

                    <div class="card-footer p-3 pe-0">
                        <div class="col-sm-12 mt-1">
                            <div class="d-flex justify-content-end">
                                <button type="submit"
                                    class="submitButton h-30px submitButton-green d-flex justify-content-between align-items-center">Save
                                    <i class="fa-save fa-solid"></i></button>
                            </div>
                        </div>
                    </div>
                </form>


            </div>
        </div>
    </div>

</x-default-layout>

<script>
    document.querySelectorAll('.toggle-password').forEach(function(icon) {
        icon.addEventListener('click', function() {
            const input = document.querySelector(icon.getAttribute('toggle'));
            const isHidden = input.type === "password";
            input.type = isHidden ? "text" : "password";
            icon.classList.toggle('fa-eye');
            icon.classList.toggle('fa-eye-slash');
        });
    });
</script>
