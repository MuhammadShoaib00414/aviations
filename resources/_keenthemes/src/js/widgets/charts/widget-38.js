"use strict";

// Class definition
// var KTChartsWidget38 = function () {
//     var chart = {
//         self: null,
//         rendered: false
//     };
//
//     // Private methods
//     var initChart = function() {
//         var element = document.getElementById("kt_charts_widget_38_chart");
//
//         if (!element) {
//             return;
//         }
//
//         var height = parseInt(KTUtil.css(element, 'height'));
//         var labelColor = KTUtil.getCssVariableValue('--bs-gray-900');
//         var borderColor = KTUtil.getCssVariableValue('--bs-border-dashed-color');
//
//         var options = {
//             series: [{
//                 name: 'On-Time',
//                 data: [43, 35, 62, 25, 50,]
//             }],
//             chart: {
//                 fontFamily: 'inherit',
//                 type: 'bar',
//                 height: height,
//                 toolbar: {
//                     show: false
//                 }
//             },
//             plotOptions: {
//                 bar: {
//                     horizontal: false,
//                     columnWidth: ['28%'],
//                     borderRadius: 5,
//                     dataLabels: {
//                         position: "top" // top, center, bottom
//                     },
//                     startingShape: 'flat'
//                 },
//             },
//             legend: {
//                 show: false
//             },
//             dataLabels: {
//                 enabled: true,
//                 offsetY: -28,
//                 style: {
//                     fontSize: '11px',
//                     colors: [labelColor]
//                 },
//                     formatter: function(val) {
//                         return val;// + "H";
//                     }
//             },
//             stroke: {
//                 show: true,
//                 width: 2,
//                 colors: ['transparent']
//             },
//             xaxis: {
//                 categories: ['FRA', 'MUC', 'HAM', 'DUS', 'STR'],
//                 axisBorder: {
//                     show: false,
//                 },
//                 axisTicks: {
//                     show: false
//                 },
//                 labels: {
//                     style: {
//                         colors: KTUtil.getCssVariableValue('--bs-gray-500'),
//                         fontSize: '11px'
//                     }
//                 },
//                 crosshairs: {
//                     fill: {
//                         gradient: {
//                             opacityFrom: 0,
//                             opacityTo: 0
//                         }
//                     }
//                 }
//             },
//             yaxis: {
//                 labels: {
//                     style: {
//                         colors: KTUtil.getCssVariableValue('--bs-gray-500'),
//                         fontSize: '11px'
//                     },
//                     formatter: function(val) {
//                         return val;
//                     }
//                 }
//             },
//             fill: {
//                 opacity: 1
//             },
//             states: {
//                 normal: {
//                     filter: {
//                         type: 'none',
//                         value: 0
//                     }
//                 },
//                 hover: {
//                     filter: {
//                         type: 'none',
//                         value: 0
//                     }
//                 },
//                 active: {
//                     allowMultipleDataPointsSelection: false,
//                     filter: {
//                         type: 'none',
//                         value: 0
//                     }
//                 }
//             },
//             tooltip: {
//                 style: {
//                     fontSize: '12px'
//                 },
//                 y: {
//                     formatter: function (val) {
//                         return  + val
//                     }
//                 }
//             },
//             colors: [KTUtil.getCssVariableValue('--bs-green'), KTUtil.getCssVariableValue('--bs-success-light')],
//             grid: {
//                 borderColor: borderColor,
//                 strokeDashArray: 5,
//                 yaxis: {
//                     lines: {
//                         show: true
//                     }
//                 }
//             }
//         };
//
//         chart.self = new ApexCharts(element, options);
//
//         // Set timeout to properly get the parent elements width
//         setTimeout(function() {
//             chart.self.render();
//             chart.rendered = true;
//         }, 200);
//     }
//
//     // Public methods
//     return {
//         init: function () {
//             initChart();
//
//             // Update chart on theme mode change
//             KTThemeMode.on("kt.thememode.change", function() {
//                 if (chart.rendered) {
//                     chart.self.destroy();
//                 }
//
//                 initChart();
//             });
//         }
//     }
// }();
//
// // Webpack support
// if (typeof module !== 'undefined') {
//     module.exports = KTChartsWidget38;
// }
//
// // On document ready
// KTUtil.onDOMContentLoaded(function() {
//     KTChartsWidget38.init();
// });
"use strict";

// Class definition
var KTChartsWidget38_2 = function () {
    var chart = {
        self: null,
        rendered: false
    };

    // Private methods
    var initChart = function() {
        var element = document.getElementById("kt_charts_widget_38_chart_2");

        if (!element) {
            return;
        }

        var height = parseInt(KTUtil.css(element, 'height'));
        var labelColor = KTUtil.getCssVariableValue('--bs-gray-900');
        var borderColor = KTUtil.getCssVariableValue('--bs-border-dashed-color');

        var options = {
            series: [{
                name: 'Within 30 min',
                data: [43, 35, 62, 25,43]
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
                categories: ['FRA', 'MUC', 'HAM', 'DUS', 'STR'],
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
    module.exports = KTChartsWidget38_2;
}

// On document ready
KTUtil.onDOMContentLoaded(function() {
    KTChartsWidget38_2.init();
});
//         "use strict";
//
// // Class definition
// var KTChartsWidget38_1 = function () {
//     var chart = {
//         self: null,
//         rendered: false
//     };
//
//     // Private methods
//     var initChart = function() {
//         var element = document.getElementById("kt_charts_widget_38_chart_1");
//
//         if (!element) {
//             return;
//         }
//
//         var height = parseInt(KTUtil.css(element, 'height'));
//         var labelColor = KTUtil.getCssVariableValue('--bs-gray-900');
//         var borderColor = KTUtil.getCssVariableValue('--bs-border-dashed-color');
//
//         var options = {
//             series: [{
//                 name: 'Within 10 min',
//                 data: [29, 68, 100, 80,92]
//             }],
//             chart: {
//                 fontFamily: 'inherit',
//                 type: 'bar',
//                 height: height,
//                 toolbar: {
//                     show: false
//                 }
//             },
//             plotOptions: {
//                 bar: {
//                     horizontal: false,
//                     columnWidth: ['28%'],
//                     borderRadius: 5,
//                     dataLabels: {
//                         position: "top" // top, center, bottom
//                     },
//                     startingShape: 'flat'
//                 },
//             },
//             legend: {
//                 show: false
//             },
//             dataLabels: {
//                 enabled: true,
//                 offsetY: -28,
//                 style: {
//                     fontSize: '11px',
//                     colors: [labelColor]
//                 },
//                     formatter: function(val) {
//                         return val;// + "H";
//                     }
//             },
//             stroke: {
//                 show: true,
//                 width: 2,
//                 colors: ['transparent']
//             },
//             xaxis: {
//                 categories: ['FRA', 'MUC', 'HAM', 'DUS', 'STR'],
//                 axisBorder: {
//                     show: false,
//                 },
//                 axisTicks: {
//                     show: false
//                 },
//                 labels: {
//                     style: {
//                         colors: KTUtil.getCssVariableValue('--bs-gray-500'),
//                         fontSize: '11px'
//                     }
//                 },
//                 crosshairs: {
//                     fill: {
//                         gradient: {
//                             opacityFrom: 0,
//                             opacityTo: 0
//                         }
//                     }
//                 }
//             },
//             yaxis: {
//                 labels: {
//                     style: {
//                         colors: KTUtil.getCssVariableValue('--bs-gray-500'),
//                         fontSize: '11px'
//                     },
//                     formatter: function(val) {
//                         return val;
//                     }
//                 }
//             },
//             fill: {
//                 opacity: 1
//             },
//             states: {
//                 normal: {
//                     filter: {
//                         type: 'none',
//                         value: 0
//                     }
//                 },
//                 hover: {
//                     filter: {
//                         type: 'none',
//                         value: 0
//                     }
//                 },
//                 active: {
//                     allowMultipleDataPointsSelection: false,
//                     filter: {
//                         type: 'none',
//                         value: 0
//                     }
//                 }
//             },
//             tooltip: {
//                 style: {
//                     fontSize: '12px'
//                 },
//                 y: {
//                     formatter: function (val) {
//                         return  + val
//                     }
//                 }
//             },
//             colors: [KTUtil.getCssVariableValue('--bs-blue'), KTUtil.getCssVariableValue('--bs-warning-light')],
//             grid: {
//                 borderColor: borderColor,
//                 strokeDashArray: 4,
//                 yaxis: {
//                     lines: {
//                         show: true
//                     }
//                 }
//             }
//         };
//
//         chart.self = new ApexCharts(element, options);
//
//         // Set timeout to properly get the parent elements width
//         setTimeout(function() {
//             chart.self.render();
//             chart.rendered = true;
//         }, 200);
//     }
//
//     // Public methods
//     return {
//         init: function () {
//             initChart();
//
//             // Update chart on theme mode change
//             KTThemeMode.on("kt.thememode.change", function() {
//                 if (chart.rendered) {
//                     chart.self.destroy();
//                 }
//
//                 initChart();
//             });
//         }
//     }
// }();
//
// // Webpack support
// if (typeof module !== 'undefined') {
//     module.exports = KTChartsWidget38_1;
// }
//
// // On document ready
// KTUtil.onDOMContentLoaded(function() {
//     KTChartsWidget38_1.init();
// });
"use strict";

// Class definition
var KTChartsWidget38_3 = function () {
    var chart = {
        self: null,
        rendered: false
    };

    // Private methods
    var initChart = function() {
        var element = document.getElementById("kt_charts_widget_38_chart_3");

        if (!element) {
            return;
        }

        var height = parseInt(KTUtil.css(element, 'height'));
        var labelColor = KTUtil.getCssVariableValue('--bs-gray-900');
        var borderColor = KTUtil.getCssVariableValue('--bs-border-dashed-color');

        var options = {
            series: [{
                name: 'Above 1 hr',
                data: [43, 35, 62, 25,49]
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
                categories: ['FRA', 'MUC', 'HAM', 'DUS', 'STR'],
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
    module.exports = KTChartsWidget38_3;
}

// On document ready
KTUtil.onDOMContentLoaded(function() {
    KTChartsWidget38_3.init();
});
