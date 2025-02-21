"use strict";

// Class definition
var KTChartsWidget6 = function () {
    var chart = {
        self: null,
        rendered: false
    };

    // Private methods
    var initChart = function(chart) {
        var element = document.getElementById("kt_charts_widget_6");

        if (!element) {
            return;
        }

        var labelColor = KTUtil.getCssVariableValue('--bs-gray-800');
        var borderColor = KTUtil.getCssVariableValue('--bs-border-dashed-color');
        var maxValue = 18;

        var options = {
            series: [{
                name: 'Time',
                data: [10, 12, 8, 3]
            }],
            chart: {
                fontFamily: 'inherit',
                type: 'bar',
                height: 350,
                toolbar: {
                    show: false
                }
            },
            plotOptions: {
                bar: {
                    borderRadius: 0,
                    vertical: true,
                    distributed: true,
                    barHeight: 50,
                    dataLabels: {
                        position: 'bottom' // use 'bottom' for left and 'top' for right align(textAnchor)
                    }
                }
            },
            // dataLabels: {  // Docs: https://apexcharts.com/docs/options/datalabels/
            //     enabled: true,
            //     textAnchor: 'start',
            //     offsetX: -25,
            // 	formatter: function (val) {
            // 		return val + ' mins';
            // 	}
            // },
            legend: {
                show: false
            },
            colors: ['#50CD89', '#3E97FF', '#FFC700', '#F1416C'],
            xaxis: {
                categories: ["On-Time", "Within 15 min", 'Within 30 min', 'Above 1 hr'],
                labels: {
                    style: {
                        colors: [labelColor],
                        fontSize: '10px',
                        fontWeight: '600',
                        align: 'left'
                    }
                },
                axisBorder: {
                    show: false
                }
            },
            yaxis: {
                labels: {
                    style: {
                        colors: labelColor,
                        fontSize: '11px',
                        fontWeight: '600'
                    },
                    offsetY: 2,
                    align: 'left'
                }
            },
            grid: {
                borderColor: borderColor,
                xaxis: {
                    lines: {
                        show: true
                    }
                },
                yaxis: {
                    lines: {
                        show: false
                    }
                },
                strokeDashArray: 4
            },
            tooltip: {
                style: {
                    fontSize: '12px'
                },
                y: {
                    formatter: function (val) {
                        return val + ' mins';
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
            initChart(chart);

            // Update chart on theme mode change
            KTThemeMode.on("kt.thememode.change", function() {
                if (chart.rendered) {
                    chart.self.destroy();
                }

                initChart(chart);
            });
        }
    }
}();


// Webpack support
if (typeof module !== 'undefined') {
    module.exports = KTChartsWidget6;
}

// On document ready
KTUtil.onDOMContentLoaded(function() {
    KTChartsWidget6.init();
});
