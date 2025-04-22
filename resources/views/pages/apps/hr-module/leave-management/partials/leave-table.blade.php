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
                     $days = $data['periodData']; // From Laravel
                 @endphp

                 @foreach ($days as $day)
                     <th colspan="1" class="text-center align-middle text-nowrap px-2">
                         {{ $day['day_name'] }}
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
                 @foreach ($days as $day)
                     <th class="text-center align-middle text-nowrap px-2 w-40px">{{ $day['day'] }}</th>
                 @endforeach
             </tr>


         </thead>
         <tbody>
             @php
                 $leavesData = $data['leavesData'];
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



         </tbody>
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
                 $leavesData = $data['leavesData'];
                 $count = 1;
             @endphp

             @foreach ($leavesData as $leaveData)
                 <tr>
                     <td class="text-center">{{ $count }}</td>
                     <td>{{ $leaveData['employee_name'] }}</td>
                     <td>{{ $leaveData['department'] }}</td>
                     <td>{{ $leaveData['position'] }}</td>
                     <td>{{ $leaveData['station'] }}</td>
                     @foreach ($leaveData['leaves'] as $weekKey => $leaveTypes)
                         <td class="text-center">
                             @if (empty($leaveTypes))
                                 {{-- No leaves --}}
                             @elseif (is_array($leaveTypes) && count($leaveTypes) === 1)
                                 @php $type = $leaveTypes[0]; @endphp
                                 @if (in_array($type, ['A', 'C', 'S']))
                                     @if ($type === 'A')
                                         <div class="AnnualLeave w-35px h-25px"></div>
                                     @elseif ($type === 'C')
                                         <div class="CasualLeave w-35px h-25px"></div>
                                     @elseif ($type === 'S')
                                         <div class="SickLeave w-35px h-25px"></div>
                                     @endif
                                 @endif
                             @elseif (is_array($leaveTypes) && count($leaveTypes) > 1)
                                 <div style="display: flex; justify-content: center; gap: 2px; width: 35px;">
                                    @foreach ($leaveTypes as $type)
                                        @if ($type === 'A')
                                            <div class="AnnualLeave" style="flex: 1; height: 25px;"></div>
                                        @elseif ($type === 'C')
                                            <div class="CasualLeave" style="flex: 1; height: 25px;"></div>
                                        @elseif ($type === 'S')
                                            <div class="SickLeave" style="flex: 1; height: 25px;"></div>
                                        @endif
                                    @endforeach
                                </div>
                                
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



         </tbody>
     </table>
 @endif
