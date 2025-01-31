<div class="card card-flush">
    <!--begin::Header-->
    <div class="card-header pt-0">
        <!--begin::Title-->
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label fw-bold text-dark me-0">OTP By Station</span>
            <span class="text-gray-400 mt-1 fw-semibold fs-6">Total : {{$flight_count}} Flights</span>
        </h3>
        <!--end::Title-->
    </div>
    <!--end::Header-->
    <!--begin::Card body-->
    <div class="card-body d-flex  p-0">

        <div class="row">
            <div class="col px-0">
                <h4 class="ps-12">On-Time</h4>
                <div id="kt_charts_widget_38chart" class="h-150px w-200px">
                </div>

            </div>
            <div class="col px-0">
                <h4 class="ps-12">Within 30 min</h4>
                <div id="kt_charts_widget_38chart_2" class="h-150px w-200px">
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col px-0">
                <h4 class="ps-12">Within 15 min</h4>
                <div id="kt_charts_widget_38chart_1" class="h-150px w-200px">
                </div>

            </div>
            <div class="col px-0">
                <h4 class="ps-12">Above 1 hr</h4>
                <div id="kt_charts_widget_38chart_3" class="h-150px w-200px">
                </div>
            </div>
        </div>
    </div>
    <!--end::Card body-->
</div>




@push('scripts')



<script>
    var airportLabels = @json($airportLabels);  // IATA codes of airports

    {{-- Chart ON Time--}}

    var onTimeData = @json($onTimeData);

    var KTChartsWidget380 = function () {
        var chart = {
            self: null,
            rendered: false
        };

        // Private methods
        var initChart = function() {
            var element = document.getElementById("kt_charts_widget_38chart");

            if (!element) {
                return;
            }

            var height = parseInt(KTUtil.css(element, 'height'));
            var labelColor = KTUtil.getCssVariableValue('--bs-gray-900');
            var borderColor = KTUtil.getCssVariableValue('--bs-border-dashed-color');

            var options = {
                series: [{
                    name: 'On-Time',
                    data: onTimeData
                }],
                chart: {
                    fontFamily: 'inherit',
                    type: 'bar',
                    height: height,
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: ['28%'],
                        borderRadius: 5,
                        dataLabels: {
                            position: "top" // top, center, bottom
                        },
                        startingShape: 'flat'
                    },
                },
                legend: {
                    show: false
                },
                dataLabels: {
                    enabled: true,
                    offsetY: -28,
                    style: {
                        fontSize: '11px',
                        colors: [labelColor]
                    },
                    formatter: function(val) {
                        return val;// + "H";
                    }
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                xaxis: {
                    categories: airportLabels,
                    axisBorder: {
                        show: false,
                    },
                    axisTicks: {
                        show: false
                    },
                    labels: {
                        style: {
                            colors: KTUtil.getCssVariableValue('--bs-gray-500'),
                            fontSize: '11px'
                        }
                    },
                    crosshairs: {
                        fill: {
                            gradient: {
                                opacityFrom: 0,
                                opacityTo: 0
                            }
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: KTUtil.getCssVariableValue('--bs-gray-500'),
                            fontSize: '11px'
                        },
                        formatter: function(val) {
                            return val;
                        }
                    }
                },
                fill: {
                    opacity: 1
                },
                states: {
                    normal: {
                        filter: {
                            type: 'none',
                            value: 0
                        }
                    },
                    hover: {
                        filter: {
                            type: 'none',
                            value: 0
                        }
                    },
                    active: {
                        allowMultipleDataPointsSelection: false,
                        filter: {
                            type: 'none',
                            value: 0
                        }
                    }
                },
                tooltip: {
                    style: {
                        fontSize: '12px'
                    },
                    y: {
                        formatter: function (val) {
                            return  + val
                        }
                    }
                },
                colors: [KTUtil.getCssVariableValue('--bs-green'), KTUtil.getCssVariableValue('--bs-success-light')],
                grid: {
                    borderColor: borderColor,
                    strokeDashArray: 5,
                    yaxis: {
                        lines: {
                            show: true
                        }
                    }
                }
            };

            chart.self = new ApexCharts(element, options);

            // Set timeout to properly get the parent elements width
            setTimeout(function() {
                chart.self.render();
                chart.rendered = true;
            }, 200);
        }

        // Public methods
        return {
            init: function () {
                initChart();

                // Update chart on theme mode change
                KTThemeMode.on("kt.thememode.change", function() {
                    if (chart.rendered) {
                        chart.self.destroy();
                    }

                    initChart();
                });
            }
        }
    }();

    // Webpack support
    if (typeof module !== 'undefined') {
        module.exports = KTChartsWidget380;
    }

    // On document ready
    KTUtil.onDOMContentLoaded(function() {
        KTChartsWidget380.init();
    });
    // End Chart ON Time

    // Chart Within 15 min

    "use strict";


    var within15MinData = @json($within15MinData);

    // Class definition
    var KTChartsWidget381 = function () {
        var chart = {
            self: null,
            rendered: false
        };

        // Private methods
        var initChart = function() {
            var element = document.getElementById("kt_charts_widget_38chart_1");

            if (!element) {
                return;
            }

            var height = parseInt(KTUtil.css(element, 'height'));
            var labelColor = KTUtil.getCssVariableValue('--bs-gray-900');
            var borderColor = KTUtil.getCssVariableValue('--bs-border-dashed-color');

            var options = {
                series: [{
                    name: 'Within 15 min',
                    data: within15MinData
                }],
                chart: {
                    fontFamily: 'inherit',
                    type: 'bar',
                    height: height,
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: ['28%'],
                        borderRadius: 5,
                        dataLabels: {
                            position: "top" // top, center, bottom
                        },
                        startingShape: 'flat'
                    },
                },
                legend: {
                    show: false
                },
                dataLabels: {
                    enabled: true,
                    offsetY: -28,
                    style: {
                        fontSize: '11px',
                        colors: [labelColor]
                    },
                    formatter: function(val) {
                        return val;// + "H";
                    }
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                xaxis: {
                    categories:  airportLabels,
                    axisBorder: {
                        show: false,
                    },
                    axisTicks: {
                        show: false
                    },
                    labels: {
                        style: {
                            colors: KTUtil.getCssVariableValue('--bs-gray-500'),
                            fontSize: '11px'
                        }
                    },
                    crosshairs: {
                        fill: {
                            gradient: {
                                opacityFrom: 0,
                                opacityTo: 0
                            }
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: KTUtil.getCssVariableValue('--bs-gray-500'),
                            fontSize: '11px'
                        },
                        formatter: function(val) {
                            return val;
                        }
                    }
                },
                fill: {
                    opacity: 1
                },
                states: {
                    normal: {
                        filter: {
                            type: 'none',
                            value: 0
                        }
                    },
                    hover: {
                        filter: {
                            type: 'none',
                            value: 0
                        }
                    },
                    active: {
                        allowMultipleDataPointsSelection: false,
                        filter: {
                            type: 'none',
                            value: 0
                        }
                    }
                },
                tooltip: {
                    style: {
                        fontSize: '12px'
                    },
                    y: {
                        formatter: function (val) {
                            return  + val
                        }
                    }
                },
                colors: [KTUtil.getCssVariableValue('--bs-blue'), KTUtil.getCssVariableValue('--bs-warning-light')],
                grid: {
                    borderColor: borderColor,
                    strokeDashArray: 4,
                    yaxis: {
                        lines: {
                            show: true
                        }
                    }
                }
            };

            chart.self = new ApexCharts(element, options);

            // Set timeout to properly get the parent elements width
            setTimeout(function() {
                chart.self.render();
                chart.rendered = true;
            }, 200);
        }

        // Public methods
        return {
            init: function () {
                initChart();

                // Update chart on theme mode change
                KTThemeMode.on("kt.thememode.change", function() {
                    if (chart.rendered) {
                        chart.self.destroy();
                    }

                    initChart();
                });
            }
        }
    }();

    // Webpack support
    if (typeof module !== 'undefined') {
        module.exports = KTChartsWidget381;
    }

    // On document ready
    KTUtil.onDOMContentLoaded(function() {
        KTChartsWidget381.init();
    });




    // Chart Within 30 min

    "use strict";

    var within30MinData = @json($within30MinData);

    // Class definition
    var KTChartsWidget382 = function () {
        var chart = {
            self: null,
            rendered: false
        };

        // Private methods
        var initChart = function() {
            var element = document.getElementById("kt_charts_widget_38chart_2");

            if (!element) {
                return;
            }

            var height = parseInt(KTUtil.css(element, 'height'));
            var labelColor = KTUtil.getCssVariableValue('--bs-gray-900');
            var borderColor = KTUtil.getCssVariableValue('--bs-border-dashed-color');

            var options = {
                series: [{
                    name: 'Within 30 min',
                    data: within30MinData
                }],
                chart: {
                    fontFamily: 'inherit',
                    type: 'bar',
                    height: height,
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: ['28%'],
                        borderRadius: 5,
                        dataLabels: {
                            position: "top" // top, center, bottom
                        },
                        startingShape: 'flat'
                    },
                },
                legend: {
                    show: false
                },
                dataLabels: {
                    enabled: true,
                    offsetY: -28,
                    style: {
                        fontSize: '11px',
                        colors: [labelColor]
                    },
                    formatter: function(val) {
                        return val;// + "H";
                    }
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                xaxis: {
                    categories: airportLabels,
                    axisBorder: {
                        show: false,
                    },
                    axisTicks: {
                        show: false
                    },
                    labels: {
                        style: {
                            colors: KTUtil.getCssVariableValue('--bs-gray-500'),
                            fontSize: '11px'
                        }
                    },
                    crosshairs: {
                        fill: {
                            gradient: {
                                opacityFrom: 0,
                                opacityTo: 0
                            }
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: KTUtil.getCssVariableValue('--bs-gray-500'),
                            fontSize: '11px'
                        },
                        formatter: function(val) {
                            return val;
                        }
                    }
                },
                fill: {
                    opacity: 1
                },
                states: {
                    normal: {
                        filter: {
                            type: 'none',
                            value: 0
                        }
                    },
                    hover: {
                        filter: {
                            type: 'none',
                            value: 0
                        }
                    },
                    active: {
                        allowMultipleDataPointsSelection: false,
                        filter: {
                            type: 'none',
                            value: 0
                        }
                    }
                },
                tooltip: {
                    style: {
                        fontSize: '12px'
                    },
                    y: {
                        formatter: function (val) {
                            return  + val
                        }
                    }
                },
                colors: [KTUtil.getCssVariableValue('--bs-orange'), KTUtil.getCssVariableValue('--bs-orange-light')],
                grid: {
                    borderColor: borderColor,
                    strokeDashArray: 4,
                    yaxis: {
                        lines: {
                            show: true
                        }
                    }
                }
            };

            chart.self = new ApexCharts(element, options);

            // Set timeout to properly get the parent elements width
            setTimeout(function() {
                chart.self.render();
                chart.rendered = true;
            }, 200);
        }

        // Public methods
        return {
            init: function () {
                initChart();

                // Update chart on theme mode change
                KTThemeMode.on("kt.thememode.change", function() {
                    if (chart.rendered) {
                        chart.self.destroy();
                    }

                    initChart();
                });
            }
        }
    }();

    // Webpack support
    if (typeof module !== 'undefined') {
        module.exports = KTChartsWidget382;
    }

    // On document ready
    KTUtil.onDOMContentLoaded(function() {
        KTChartsWidget382.init();
    });

    // End Chart Within 30 min

    // Chart Above 1 hr
    "use strict";

    var above60MinData = @json($above60MinData);
    // Class definition
    var KTChartsWidget383 = function () {
        var chart = {
            self: null,
            rendered: false
        };

        // Private methods
        var initChart = function() {
            var element = document.getElementById("kt_charts_widget_38chart_3");

            if (!element) {
                return;
            }

            var height = parseInt(KTUtil.css(element, 'height'));
            var labelColor = KTUtil.getCssVariableValue('--bs-gray-900');
            var borderColor = KTUtil.getCssVariableValue('--bs-border-dashed-color');

            var options = {
                series: [{
                    name: 'Above 1 hr',
                    data: above60MinData
                }],
                chart: {
                    fontFamily: 'inherit',
                    type: 'bar',
                    height: height,
                    toolbar: {
                        show: false
                    }
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: ['28%'],
                        borderRadius: 5,
                        dataLabels: {
                            position: "top" // top, center, bottom
                        },
                        startingShape: 'flat'
                    },
                },
                legend: {
                    show: false
                },
                dataLabels: {
                    enabled: true,
                    offsetY: -28,
                    style: {
                        fontSize: '11px',
                        colors: [labelColor]
                    },
                    formatter: function(val) {
                        return val;// + "H";
                    }
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                xaxis: {
                    categories: airportLabels,
                    axisBorder: {
                        show: false,
                    },
                    axisTicks: {
                        show: false
                    },
                    labels: {
                        style: {
                            colors: KTUtil.getCssVariableValue('--bs-gray-500'),
                            fontSize: '11px'
                        }
                    },
                    crosshairs: {
                        fill: {
                            gradient: {
                                opacityFrom: 0,
                                opacityTo: 0
                            }
                        }
                    }
                },
                yaxis: {
                    labels: {
                        style: {
                            colors: KTUtil.getCssVariableValue('--bs-gray-500'),
                            fontSize: '11px'
                        },
                        formatter: function(val) {
                            return val;
                        }
                    }
                },
                fill: {
                    opacity: 1
                },
                states: {
                    normal: {
                        filter: {
                            type: 'none',
                            value: 0
                        }
                    },
                    hover: {
                        filter: {
                            type: 'none',
                            value: 0
                        }
                    },
                    active: {
                        allowMultipleDataPointsSelection: false,
                        filter: {
                            type: 'none',
                            value: 0
                        }
                    }
                },
                tooltip: {
                    style: {
                        fontSize: '12px'
                    },
                    y: {
                        formatter: function (val) {
                            return  + val
                        }
                    }
                },
                colors: [KTUtil.getCssVariableValue('--bs-pink'), KTUtil.getCssVariableValue('--bs-danger-light')],
                grid: {
                    borderColor: borderColor,
                    strokeDashArray: 4,
                    yaxis: {
                        lines: {
                            show: true
                        }
                    }
                }
            };

            chart.self = new ApexCharts(element, options);

            // Set timeout to properly get the parent elements width
            setTimeout(function() {
                chart.self.render();
                chart.rendered = true;
            }, 200);
        }

        // Public methods
        return {
            init: function () {
                initChart();

                // Update chart on theme mode change
                KTThemeMode.on("kt.thememode.change", function() {
                    if (chart.rendered) {
                        chart.self.destroy();
                    }

                    initChart();
                });
            }
        }
    }();

    // Webpack support
    if (typeof module !== 'undefined') {
        module.exports = KTChartsWidget383;
    }

    // On document ready
    KTUtil.onDOMContentLoaded(function() {
        KTChartsWidget383.init();
    });

</script>
@endpush
