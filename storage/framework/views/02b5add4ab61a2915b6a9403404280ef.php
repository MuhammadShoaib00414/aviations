<div class="card">
    <div class="card-body">
        <div id="sked2"></div>
    </div>
</div>
<hr>
<?php echo $__env->make('partials/widgets/tables/_widget-16', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?>
<?php $__env->startPush('scripts'); ?>
    <link href="//lexkrstn.github.io/jquery-sked-tape/jquery.skedTape.css" rel="stylesheet">
    <script src="//lexkrstn.github.io/jquery-sked-tape/jquery.skedTape.js"></script>
    <script>
        function today(hours, minutes) {
            var date = new Date();
            date.setHours(hours, minutes, 0, 0);
            return date;
        }
        function yesterday(hours, minutes) {
            var date = today(hours, minutes);
            date.setTime(date.getTime() - 24 * 60 * 60 * 1000);
            return date;
        }
        function tomorrow(hours, minutes) {
            var date = today(hours, minutes);
            date.setTime(date.getTime() + 24 * 60 * 60 * 1000);
            return date;
        }
        var locations = [
            {id: '1', name: 'airBaltic', tzOffset: 7 * 60},
            {id: '2', name: 'airBaltic', tzOffset: -10 * 60},
            {id: '3', name: 'easyJet', tzOffset: 4 * 60},
            {id: '4', name: 'Pegasus', tzOffset: -1 * 60},
            {id: '5', name: 'Pegasus', tzOffset: -2 * 60},
            {id: '6', name: 'airBaltic', tzOffset: -2 * 60},
            {id: '7', name: 'easyJet', tzOffset: 4 * 60},
            {id: '8', name: 'easyJet', tzOffset: 4 * 60},
        ];
        var events = [
            {
                name: 'TAS - HY321 / A2ON - FRA',
                location: '4',
                start: today(4, 0),
                end: today(7, 30)
            },
            {
                name: 'FRA - HY322 / A2ON - TAS',
                location: '4',
                start: today(8, 0),
                end: today(11, 30)
            },
            {
                name: 'BCN - VY 1812 / EC-NBT - MUC',
                location: '1',
                start: today(0, 0),
                end: today(3, 30)
            },
            {
                name: 'MUC - VY 1897 / EC-NBT - BCN',
                location: '1',
                start: today(4, 0),
                end: today(10, 30)
            },
            {
                name: 'Meeting',
                location: '5',
                start: today(0, 0),
                end: today(1, 30)
            },
            {
                name: 'Meeting with custom class',
                location: '2',
                start: yesterday(22, 0),
                end: today(1, 30),
                class: 'custom-class'
            },
            {
                name: 'Meeting just after the previous one',
                location: '2',
                start: today(1, 45),
                end: today(2, 45),
                class: 'custom-class'
            },
            {
                name: 'And another one...',
                location: '2',
                start: today(3, 10),
                end: today(5, 30),
                class: 'custom-class'
            },
            {
                name: 'Disabled meeting',
                location: '3',
                start: yesterday(22, 15),
                end: yesterday(23, 30),
                disabled: true
            },
            {
                name: 'Meeting',
                location: '3',
                start: yesterday(23, 45),
                end: today(1, 30)
            },
            {
                name: 'Meeting that started early',
                location: '6',
                start: yesterday(21, 45),
                end: today(0, 45)
            },
            {
                name: 'Late meeting',
                location: '5',
                start: today(11, 15),
                end: today(13, 45)
            },
        ];
        var sked2Config = {
            caption: 'Airline',
            start: yesterday(23, 0),
            end: tomorrow(0, 0),
            showEventTime: false,
            showEventDuration: false,
            locations: locations.map(function(location) {
                var newLocation = $.extend({}, location);
                delete newLocation.tzOffset;
                return newLocation;
            }),
            events: events.slice(),
            tzOffset: 0,
            sorting: true,
            orderBy: 'name',
        };
        var $sked2 = $.skedTape(sked2Config);
        $sked2.appendTo('#sked2').skedTape('render');
        $sked2.skedTape(sked2Config);
    </script>
<?php $__env->stopPush(); ?>
<?php /**PATH D:\laragon\www\ams_fr\resources\views\partials\widgets\custom\flight_watch.blade.php ENDPATH**/ ?>