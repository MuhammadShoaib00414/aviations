<!DOCTYPE html>
<html lang="en">
<head>
  <title>Bootstrap Example</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
</head>
<body>

<div class="container">
           
  <table class="table">
    <thead>
      <tr>
        <th>flight_id</th>
        <th>Paired_Id</th>
        <th>airline_id</th>
        <th>Day</th>
        <th>flight_datetime</th>
        <th>flight_info</th>
        <th>scheduled_departure_time</th>
        <th>scheduled_arrival_time</th>
        <th>departure_airport_id</th>
        <th>arrival_airport_id</th>
        <th>rows</th>
        <th>column</th>
      </tr>
    </thead>
    <tbody>
      @foreach($records as $record)
      <tr>
        <td>{{$record['id']}}</td>
        <td>{{$record['paired_id']}}</td>
        <td>{{$record['airline_id']}}</td>
        <td>{{$record['flight_day']}}</td>
        <td>{{$record['flight_datetime']}}</td>
        <td>{{$record['flight_info']}}</td>
        <td>{{$record['scheduled_departure_time']}}</td>
        <td>{{$record['scheduled_arrival_time']}}</td>
        <td>{{$record['departure_airport_id']}}</td>
        <td>{{$record['arrival_airport_id']}}</td>
        <td>{{$record['row']}}</td>
        <td>{{$record['column']}}</td>
      </tr>
      @endforeach
      
    </tbody>
  </table>
</div>

</body>
</html>
