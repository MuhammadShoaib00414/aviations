@foreach($records AS $k => $record)
	<div class="row">
		<div class="col-md-4">
			<span>{{$record->flight_info}}</span>
		</div>
		<div class="col-md-4 text-center">
			<span>{{$record->created_at}}</span>
		</div>
		<div class="col-md-4" style="text-align:right;">
			<span>{{ $record->type == 'AF' ? 'AOBT/AIBT' : ($record->type == 'RF' ? 'FLT INFO' : $record->type) }}</span>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12"><p><pre>{{ json_encode(json_decode($record->api_response,true), JSON_PRETTY_PRINT) }}</pre></p></div>
	</div>
@endforeach