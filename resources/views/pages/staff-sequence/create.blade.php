<form action="{{url('api/staff-sequence/create-staff-sequence')}}" method="GET">
    @csrf
    <input type="date" name="start_date" required>
    <select name="airport_id" required>
        <option value="" selected disabled>Select Airport</option>
        @foreach ($airports as $airport)
            <option value="{{ $airport->id }}">{{ $airport->iata_code ?? 'X' }} {{ $airport->icao_code ?? 'X' }}</option>
        @endforeach
    </select>
                  
    <button type="submit" >submit</button>
</form>