
"use strict";

var KTCardsWidget19 = function () {
    var initChart = function () {
        var el = document.getElementById('kt_card_widget_19a_chart');

        if (!el) {
            return;
        }

        var options = {
            size: el.getAttribute('data-kt-size') ? parseInt(el.getAttribute('data-kt-size')) : 70,
            lineWidth: el.getAttribute('data-kt-line') ? parseInt(el.getAttribute('data-kt-line')) : 11,
            rotate: el.getAttribute('data-kt-rotate') ? parseInt(el.getAttribute('data-kt-rotate')) : 145,
            //percent:  el.getAttribute('data-kt-percent') ,
        }

        var canvas = document.createElement('canvas');
        var span = document.createElement('span');

        if (typeof (G_vmlCanvasManager) !== 'undefined') {
            G_vmlCanvasManager.initElement(canvas);
        }

        var ctx = canvas.getContext('2d');
        canvas.width = canvas.height = options.size;

        el.appendChild(span);
        el.appendChild(canvas);

        ctx.translate(options.size / 2, options.size / 2);

        var radius = (options.size - options.lineWidth) / 2;

        var drawCircle = function (color, lineWidth, percent) {
            percent = Math.min(Math.max(0, percent || 1), 1);
            ctx.beginPath();
            ctx.arc(0, 0, radius, 0, Math.PI * 2 * percent, false);
            ctx.strokeStyle = color;
            ctx.lineCap = 'round';
            ctx.lineWidth = lineWidth;
            ctx.stroke();
        };

  // ...

  // ...

var drawText = function (text) {
    ctx.font = '16px Arial'; // Set your desired font and size
    ctx.fillStyle = '#000'; // Set your desired color
    ctx.textAlign = 'center'; // Center the text horizontally

    // Split the text into lines
    var lines = text.split('<br>');

    // Calculate vertical offset for each line
    var lineHeight = 20; // Set your desired line height
    var totalHeight = lines.length * lineHeight;
    var offsetY = -totalHeight / 2;

    // Draw each line
    lines.forEach(function (line) {
        // Adjust baseline for proper vertical centering
        ctx.textBaseline = 'middle'; // Center the text vertically
        ctx.fillText(line, 0, offsetY);
        offsetY += lineHeight;
    });
};

        // Init
        drawCircle('#E4E6EF', options.lineWidth, 100 / 100);
        drawCircle(KTUtil.getCssVariableValue('--bs-primary'), options.lineWidth, 100 / 150);
        drawCircle(KTUtil.getCssVariableValue('--bs-success'), options.lineWidth, 100 / 250);

        // Add text to the center
        drawText('8.94%<br>126/1410');
    }

    return {
        init: function () {
            initChart();
        }
    }
}();

if (typeof module !== 'undefined') {
    module.exports = KTCardsWidget19;
}

KTUtil.onDOMContentLoaded(function () {
    KTCardsWidget19.init();
});
