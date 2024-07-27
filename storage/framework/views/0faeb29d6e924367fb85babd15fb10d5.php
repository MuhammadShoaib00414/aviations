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
      <?php $__currentLoopData = $records; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $record): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
      <tr>
        <td><?php echo e($record['id']); ?></td>
        <td><?php echo e($record['paired_id']); ?></td>
        <td><?php echo e($record['airline_id']); ?></td>
        <td><?php echo e($record['flight_day']); ?></td>
        <td><?php echo e($record['flight_datetime']); ?></td>
        <td><?php echo e($record['flight_info']); ?></td>
        <td><?php echo e($record['scheduled_departure_time']); ?></td>
        <td><?php echo e($record['scheduled_arrival_time']); ?></td>
        <td><?php echo e($record['departure_airport_id']); ?></td>
        <td><?php echo e($record['arrival_airport_id']); ?></td>
        <td><?php echo e($record['row']); ?></td>
        <td><?php echo e($record['column']); ?></td>
      </tr>
      <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
      
    </tbody>
  </table>
</div>

</body>
</html>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\flight-sequences.blade.php ENDPATH**/ ?>