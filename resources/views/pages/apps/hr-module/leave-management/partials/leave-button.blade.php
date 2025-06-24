
@foreach ($monthList as $index => $m)
    @php
        $monthName = \Carbon\Carbon::createFromDate(null, $m['month'], 1)->format('M');
        $isActive = $index === 0 ? 'active' : '';
    @endphp
    <button type="button" class="btn btn-primary mx-2 my-2 p-3 h-35px py-1 month-button {{ $isActive }}" data-month="{{  $m['month'] }}"
        data-year="{{  $m['year'] }}" >{{ $monthName }} {{  $m['year'] }}</button>
@endforeach
