@foreach($records AS $k => $record)
	<div class="row">
		<div class="col-md-4">
			<stron>{{$record->flight_info}}</stron>
		</div>
		<div class="col-md-4">
			<stron>{{$record->created_at}}</stron>
		</div>
		<div class="col-md-4">
			<stron>{{$record->type}}</stron>
		</div>
	</div>
	<div class="row">
		<div class="col-md-12"><p><pre>{{ json_encode(json_decode($record->api_response,true), JSON_PRETTY_PRINT) }}</pre></p></div>
	</div>
@endforeach