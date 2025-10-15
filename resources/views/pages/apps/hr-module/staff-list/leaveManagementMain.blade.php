   <ul class="nav nav-tabs nav-line-tabs px-3" role="tablist">
       @can('Leave Information My Leave View')
           <li class="nav-item-inner ms-1" role="presentation">
               <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                   class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative active"
                   id="myLeaveInformationTab" href="#my_leave_information">
                   {{ __('My Leave') }}
                   <span class="underline"></span>
               </a>
           </li>
       @endcan

       @can('Leave Information Request Leave View')
           <li class="nav-item-inner ms-3" role="presentation">
               <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1" id="requestLeaveTab"
                   class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                   id="requestLeaveTab" href="#request_leave">
                   {{ __('Request Leave') }}
                   <span class="underline"></span>
               </a>
           </li>
       @endcan

       @can('Leave Information Leave Entitlement View')
           <li class="nav-item-inner ms-3" role="presentation">
               <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                   class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                   href="#leave_entitlement" id="entitlementTab">
                   {{ __('Leave Entitlement') }}
                   <span class="underline"></span>
               </a>
           </li>
       @endcan

       @can('Leave Information Employee Leave Request View')
           <li class="nav-item-inner ms-3" role="presentation">
               <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                   class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                   id="employeeLeaveRequestTab" href="#employee_leave_request">
                   {{ __('Employee Leave Request') }}
                   <span class="underline"></span>
               </a>
           </li>
       @endcan
   </ul>

   <div class="modal fade" id="LeaveViewDocument" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
    aria-hidden="true">
    <div class="modal-dialog modal-lg" role="document">
        <div class="modal-content bg-light">
            <div class="modal-header darkbluebg text-white px-2 py-0">
                <h5 class="modal-title fs-6 text-white fw-bold">
                    <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                    <span id="LeaveViewerTitle"></span>
                </h5>
                <button type="button"
                    class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center"
                    data-bs-dismiss="modal" aria-label="Close">
                    <span class="fs-3 pt-0" aria-hidden="true">×</span>
                </button>
            </div>
            <div class="modal-body py-2">
                <div class="row">
                    <div class="col-sm-12 d-flex my-5" id="LeaveViewerModalBody">

                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

   <div class="tab-content">
       @can('Leave Information My Leave View')
           <div class="tab-pane fade show active" id="my_leave_information" aria-labelledby="myLeaveInformationTab">
               @include('pages.apps.hr-module.staff-list.profile.my_leave_information')
           </div>
       @endcan

       @can('Leave Information Request Leave View')
           <div class="tab-pane fade" id="request_leave" aria-labelledby="requestLeaveTab">
               @include('pages.apps.hr-module.staff-list.profile.request_leave')
           </div>
       @endcan

       @can('Leave Information Leave Entitlement View')
           <div class="tab-pane fade" id="leave_entitlement" aria-labelledby="entitlementTab">
               @include('pages.apps.hr-module.staff-list.profile.leave_entitlement')
           </div>
       @endcan


       @can('Leave Information Employee Leave Request View')
           <div class="tab-pane fade" id="employee_leave_request" aria-labelledby="employeeLeaveRequestTab">

               @include('pages.apps.hr-module.staff-list.profile.employee-leave-request')
           </div>
       @endcan
   </div>
