   <ul class="nav nav-tabs nav-line-tabs px-3" role="tablist">
       @can('Asset Management Asset View')
           <li class="nav-item-inner ms-1" role="presentation">
               <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                   class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative active" href="#assets"
                   id="assetTab">
                   {{ __('My Assets') }}
                   <span class="underline"></span>
               </a>
           </li>
       @endcan

       @can('Asset Management Asset Accountable View')
           <li class="nav-item-inner ms-3" role="presentation">
               <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                   class="nav-link subNav rounded-0 p-1 fs-6 mt-2 text-dark border-0 position-relative"
                   href="#accountableAssets" id="accountableAssetTab">
                   {{ __('Accountable Assets') }}
                   <span class="underline"></span>
               </a>
           </li>
       @endcan


       @can('Asset Management Authorized Equipment View')
           <li class="nav-item-inner ms-3" role="presentation">
               <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1" id="staffEquipmentTab"
                   class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                   href="#StaffEquipment">
                   {{ __('Authorized Equipments') }}
                   <span class="underline"></span>
               </a>
           </li>
       @endcan

       @can('Asset Management Accountable Equipment View')
           <li class="nav-item-inner ms-3" role="presentation">
               <a role="tab" aria-selected="false" data-bs-toggle="tab" tabindex="-1"
                   class="nav-link subNav rounded-0 p-1 fs-6 mt-2  text-dark border-0 position-relative"
                   href="#AccountableEquipment" id="accountableEquipmentTab">
                   {{ __('Accountable Equipments') }}
                   <span class="underline"></span>
               </a>
           </li>
       @endcan
   </ul>

   <div class="tab-content">
       @can('Asset Management Asset View')
           <div class="tab-pane fade active show" id="assets" aria-labelledby="assetTab">
               <div class="card-body p-5">
                   @include('pages.apps.hr-module.staff-list.profile.assets')
               </div>
           </div>
       @endcan
       @can('Asset Management Asset Accountable View')
           <div class="tab-pane fade" id="accountableAssets" aria-labelledby="accountableAssetTab">
               <div class="card-body p-5">
                   @include('pages.apps.hr-module.staff-list.profile.accountable-assets')
               </div>
           </div>
       @endcan

       @can('Asset Management Authorized Equipment View')
           <div class="tab-pane fade" id="StaffEquipment" aria-labelledby="staffEquipmentTab">
               <div class="card-body p-5">
                   @include('pages.apps.hr-module.staff-list.profile.staff-equipment')
               </div>
           </div>
       @endcan

       @can('Asset Management Accountable Equipment View')
           <div class="tab-pane fade" id="AccountableEquipment" aria-labelledby="accountableEquipmentTab">
               <div class="card-body p-5">
                   @include('pages.apps.hr-module.staff-list.profile.accountable-equipment')
               </div>
           </div>
       @endcan

   </div>
