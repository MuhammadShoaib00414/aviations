 @php
     $colors = ['rgb(78, 182, 78)', 'rgb(96, 143, 223)', 'rgb(255, 165, 0)'];
     $leaveTypeColors = [];
     foreach ($data['leaveTypes'] as $index => $type) {
         $leaveTypeColors[$type->id] = $colors[$index] ?? 'rgb(0, 136, 255)';
     }
 @endphp
 @if ($data['periodType'] == 'monthly')
     <table class="table dataTable no-footer mt-4 tableStandard" id="LeaveTable">
         <thead class="h-25px">
             <tr>
                 <th rowspan="2" class="text-center align-middle text-nowrap px-5">No</th>
                 <th rowspan="2" class="text-center align-middle text-nowrap px-5">Employee</th>
                 <th rowspan="2" class="text-center align-middle text-nowrap px-5">Department</th>
                 <th rowspan="2" class="text-center align-middle text-nowrap px-5">Position</th>
                 <th rowspan="2" class="text-center align-middle text-nowrap px-5">Station</th>

                 @php
                     $days = $data['periodData'];
                     $types = $data['leaveTypes'];
                 @endphp

                 @foreach ($days as $day)
                     <th colspan="1" class="text-center align-middle text-nowrap px-2">
                         {{ $day['day_name'] }}
                     </th>
                 @endforeach

                 @if (!empty($types))
                     @foreach ($types as $type)
                         <th rowspan="2" class="text-center align-middle text-nowrap px-5 bg-success"
                             style="background-color: {{ $leaveTypeColors[$type->id] }} !important">Total
                             {{ ucwords($type->title) }}
                             Days
                         </th>
                     @endforeach
                 @endif
                 <th rowspan="2" class="text-center align-middle text-nowrap px-5 bg-orange text-light"
                     style="background-color: rgb(0, 136, 255) !important">Leave Balance
                 </th>
             </tr>
             <tr>
                 @foreach ($days as $day)
                     <th class="text-center align-middle text-nowrap px-2 w-40px">{{ $day['day'] }}</th>
                 @endforeach
             </tr>


         </thead>
         <tbody>
             @php
                 $leavesData = $data['leavesData']['report_data'];
                 $leaveTypes = $data['leavesData']['leave_types'];
                 $count = 1;
             @endphp

             @foreach ($leavesData as $leaveData)
                 <tr>
                     <td class="text-center">{{ $count }}</td>
                     <td>{{ $leaveData['employee_name'] }}</td>
                     <td>{{ $leaveData['department'] }}</td>
                     <td>{{ $leaveData['position'] }}</td>
                     <td>{{ $leaveData['station'] }}</td>

                     <!-- Date-wise leave display (for monthly period) -->
                     @foreach ($leaveData['date_wise_leaves'] as $date => $leaveTypeId)
                         <td class="text-center">
                             @if (!is_null($leaveTypeId))
                                 @php
                                     $leaveColor = $leaveTypeColors[$leaveTypeId] ?? 'rgb(0, 136, 255)';
                                 @endphp
                                 <div class="w-35px h-25px" style="background-color: {{ $leaveColor }}"></div>
                             @endif
                         </td>
                     @endforeach
                     <!-- Leave type totals display -->
                     @foreach ($leaveData['leave_type_stats'] as $typeId => $stats)
                         <td class="text-center">{{ $stats['used_days'] }}</td>
                     @endforeach

                     <td class="text-center">{{ $leaveData['total_remaining_days'] }}</td>
                 </tr>
                 @php $count++; @endphp
             @endforeach
         </tbody>
         {{-- <tbody>
             @php
                 $leavesData = $data['report_data'];
                 $count = 1;
             @endphp

             @foreach ($leavesData as $leaveData)
                 <tr>
                     <td class="text-center">{{ $count }}</td>
                     <td>{{ $leaveData['employee_name'] }}</td>
                     <td>{{ $leaveData['department'] }}</td>
                     <td>{{ $leaveData['position'] }}</td>
                     <td>{{ $leaveData['station'] }}</td>
                      @foreach ($leaveData['leaves'] as $leave)
                         <td class="text-center">
                             @if ($leave == 'A')
                                 <div class="AnnualLeave w-35px h-25px"></div>
                             @elseif ($leave == 'C')
                                 <div class="CasualLeave w-35px h-25px"></div>
                             @elseif ($leave == 'S')
                                 <div class="SickLeave w-35px h-25px"></div>
                             @endif
                         </td>
                     @endforeach

                     <td class="text-center">{{ $leaveData['annual_leave'] }}</td>
                     <td class="text-center">{{ $leaveData['casual_leave'] }}</td>
                     <td class="text-center">{{ $leaveData['sick_leave'] }}</td>
                     <td class="text-center">{{ $leaveData['leave_balance'] }}</td> 
                 </tr>
                 @php
                     $count++;
                 @endphp
             @endforeach



         </tbody> --}}
     </table>
 @elseif ($data['periodType'] == 'weekly')
     <table class="table dataTable no-footer mt-4 tableStandard" id="LeaveTable">
         <thead class="h-25px">
             <tr>
                 <th rowspan="2" class="text-center align-middle text-nowrap px-5">No</th>
                 <th rowspan="2" class="text-center align-middle text-nowrap px-5">Employee</th>
                 <th rowspan="2" class="text-center align-middle text-nowrap px-5">Department</th>
                 <th rowspan="2" class="text-center align-middle text-nowrap px-5">Position</th>
                 <th rowspan="2" class="text-center align-middle text-nowrap px-5">Station</th>

                 @php
                     $month = $data['periodData'];
                 @endphp

                 @foreach ($month as $mon => $weeks)
                     <th colspan="{{ count($weeks) }}" class="text-center align-middle text-nowrap px-2">
                         {{ $mon }}
                     </th>
                 @endforeach

                 <th rowspan="2" class="text-center align-middle text-nowrap px-5 bg-success"
                     style="background-color: rgb(78, 182, 78) !important">Total Annual Leave Days
                 </th>
                 <th rowspan="2" class="text-center align-middle text-nowrap px-5 bg-info"
                     style="background-color: rgb(96, 143, 223) !important">Total Casual Leave Days
                 </th>
                 <th rowspan="2" class="text-center align-middle text-nowrap px-5 bg-orange"
                     style="background-color: orange !important">Total Sick Leave Days
                 </th>
                 <th rowspan="2" class="text-center align-middle text-nowrap px-5 bg-orange text-light"
                     style="background-color: rgb(0, 136, 255) !important">Leave Balance
                 </th>
             </tr>
             <tr>
                 @foreach ($month as $mon => $weeks)
                     @foreach ($weeks as $wee)
                         <th class="text-center align-middle text-nowrap px-2">
                             {{ $wee['week'] }}
                         </th>
                     @endforeach
                 @endforeach
             </tr>

         </thead>
         <tbody>
             @php
                 $leavesData = $data['leavesData']['report_data'];
                 $leaveTypes = $data['leavesData']['leave_types'];
                 $count = 1;
             @endphp

             @foreach ($leavesData as $leaveData)
                 <tr>
                     <td class="text-center">{{ $count }}</td>
                     <td>{{ $leaveData['employee_name'] }}</td>
                     <td>{{ $leaveData['department'] }}</td>
                     <td>{{ $leaveData['position'] }}</td>
                     <td>{{ $leaveData['station'] }}</td>

                     @foreach ($leaveData['date_wise_leaves'] as $weekKey => $leaveTypes)
                         <td class="text-center">
                             @if (empty($leaveTypes))
                             @elseif (is_array($leaveTypes) && count($leaveTypes) === 1)
                                 @php
                                     $type = $leaveTypes[0];
                                     $dates = $leaveData['weekly_details'][$weekKey][$type]['dates'] ?? [];
                                     $tooltipText = !empty($dates)
                                         ? implode(
                                             ', ',
                                             array_map(
                                                 fn($date) => \Carbon\Carbon::parse($date)->format('d M'),
                                                 $dates,
                                             ),
                                         )
                                         : 'No Dates';

                                 @endphp
                                 @if (!is_null($type))
                                     @php
                                         $leaveColor = $leaveTypeColors[$type] ?? 'rgb(0, 136, 255)';
                                     @endphp
                                     <div data-bs-toggle="tooltip" data-bs-placement="top"
                                         data-bs-title="{{ $tooltipText }}" class="w-35px h-25px"
                                         style="background-color: {{ $leaveColor }}"></div>
                                 @endif
                             @elseif (is_array($leaveTypes) && count($leaveTypes) > 1)
                                 <div style="display: flex; justify-content: center; gap: 2px; width: 35px;">
                                     @foreach ($leaveTypes as $type)
                                         @php
                                             $dates = $leaveData['weekly_details'][$weekKey][$type]['dates'] ?? [];
                                             $tooltipText = !empty($dates)
                                                 ? implode(
                                                     ', ',
                                                     array_map(
                                                         fn($date) => \Carbon\Carbon::parse($date)->format('d-M-y'),
                                                         $dates,
                                                     ),
                                                 )
                                                 : 'No Dates';

                                         @endphp
                                         @if (!is_null($type))
                                             @php
                                                 $leaveColor = $leaveTypeColors[$type] ?? 'rgb(0, 136, 255)';
                                             @endphp
                                             <div data-bs-toggle="tooltip" data-bs-placement="top"
                                                 data-bs-title="{{ $tooltipText }}" class="w-35px h-25px"
                                                 style="background-color: {{ $leaveColor }}">
                                             </div>
                                         @endif
                                     @endforeach
                                 </div>
                             @endif
                         </td>
                     @endforeach



                     @foreach ($leaveData['leave_type_stats'] as $typeId => $stats)
                         <td class="text-center">{{ $stats['used_days'] }}</td>
                     @endforeach

                     <td class="text-center">{{ $leaveData['total_remaining_days'] }}</td>
                 </tr>
                 @php
                     $count++;
                 @endphp
             @endforeach



         </tbody>
     </table>
 @endif
