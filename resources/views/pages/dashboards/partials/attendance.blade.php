<div class="card card-flush h-lg-100 h-100">
    <!--begin::Header-->
    <div class="card-header px-5 align-items-center min-h-35px">
        <!--begin::Title-->
        <h3 class="card-title text-gray-800 fw-bold fs-xxl-4 fs-lg-6 my-0">Attendence</h3>
        <p class="text-gray-600 fw-semibold mt-2 mb-0 fs-7">
            {{ $startDate->format('d M Y') }} - {{ $endDate->format('d M Y') }}
        </p>

    </div>
    <!--end::Header-->
    <!--begin::Body-->
    <div class="card-body pt-0 px-5 max-height-scrool">
        <table class="table p-2 border-0">
            <thead class="h-20px">
                <th class= "text-center text-dark fs-7 align-middle px-2 pt-0">
                    Date
                </th>
                <th class= "text-center text-dark fs-7 align-middle px-2 pt-0">
                    IN
                </th>
                <th class= "text-center text-dark fs-7 align-middle px-2 pt-0">
                    OUT
                </th>
                <th class= "text-center text-dark fs-7 align-middle px-2 pt-0">
                    Total
                </th>
            </thead>
            <tbody>
                <tr>
                    <td colspan="4">
                        <div class="separator separator-dashed mt-3"></div>
                    </td>
                </tr>
                @if ($attendances && $attendances->isNotEmpty())
                    <!-- Loop through attendance records -->
                    @foreach ($attendances as $attendance)
                        @php
                            // Extract time from datetime (HH:MM format)
                            $timeIn = \Carbon\Carbon::parse($attendance->time_in)->format('H:i');
                            $timeOut = $attendance->time_out
                                ? \Carbon\Carbon::parse($attendance->time_out)->format('H:i')
                                : '--';

                            // Calculate the total time worked
                            if ($attendance->time_out) {
                                $timeInCarbon = \Carbon\Carbon::parse($attendance->time_in);
                                $timeOutCarbon = \Carbon\Carbon::parse($attendance->time_out);
                                $diffInMinutes = $timeOutCarbon->diffInMinutes($timeInCarbon);

                                $hours = floor($diffInMinutes / 60);
                                $minutes = $diffInMinutes % 60;
                                $totalTime = sprintf('%02d:%02d', $hours, $minutes); // Format as HH:MM
                            } else {
                                $totalTime = '--'; // Display "--" if no checkout
                            }
                        @endphp
                        <tr>
                            <td class="px-2 border-bottom border-dashed border-dark border-opacity-25 py-4 text-center">
                                {{ $attendance->date }}
                            </td>
                            <td class="px-2 border-bottom border-dashed border-dark border-opacity-25 py-4 text-center">
                                {{ $timeIn }}
                            </td>
                            <td class="px-2 border-bottom border-dashed border-dark border-opacity-25 py-4 text-center">
                                {{ $timeOut }}
                            </td>
                            <td class="px-2 border-bottom border-dashed border-dark border-opacity-25 py-4 text-center">
                                {{ $totalTime }}
                            </td>
                        </tr>
                        {{-- <tr>
                    <td>

                        <div class="separator separator-dashed my-3"></div>
                    </td>
                </tr> --}}
                    @endforeach
                @else
                    <!-- Display message if no records are available -->
                    <tr>
                        <td colspan="4" class="text-center">
                            <span class="text-gray-600 text-center fs-6">No records available</span>
                        </td>
                    </tr>
                @endif
            </tbody>
        </table>
    </div>

    <!--end::Body-->
</div>
