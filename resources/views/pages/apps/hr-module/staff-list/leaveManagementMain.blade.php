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
