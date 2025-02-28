<!DOCTYPE html>
<html>
<head>
    <title>Flight Handling Report (FHR)</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f7f7f7;
        }
        .container {
            width: 750px;
            margin: 0 auto;
            background-color: #ffffff;
            padding: 20px;
            border: 1px solid #ddd;
        }
        .section {
            border: 1px solid #b3d9ff;
            padding: 10px;
            margin-bottom: 10px;
        }
        .section-title {
            font-weight: bold;
            margin-bottom: 8px;
        }
        .row {
            display: flex;
            justify-content: space-between;
        }
        .col {
            width: 48%;
        }
        table {
            width: 100%;
            border-collapse: collapse;
        }
        td, th {
            padding: 5px;
            border: 1px solid #ddd;
        }
        .graph-bar {
            width: 30px;
            height: 84px;
            background-color: #69b3ff;
            text-align: center;
            color: white;
            line-height: 84px;
            margin: 10px auto;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h2 {
            margin: 5px 0;
        }
        .header div {
            font-size: 14px;
            color: #666;
        }
        .icon-title {
            font-weight: bold;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h2>Flight Handling Report (FHR)</h2>
        <div>Flight No: <strong>{{ $flight->flight_info }}</strong> | Date: <strong>20 Feb 2025</strong> | Airport: <strong>DUS</strong></div>
    </div>

    <div class="row">
        <div class="col section">
            <div class="icon-title">✈️ Flights Information</div>
            <table>
                <tr><td>Outbound</td><td>DUS-LHR</td></tr>
                <tr><td>Flight No</td><td>BA 935</td></tr>
                <tr><td>A/C Type</td><td>A20N</td></tr>
                <tr><td>A/C Reg</td><td>G-TTNB</td></tr>
                <tr><td>SOBT | STD</td><td>06:05</td></tr>
                <tr><td>AOBT | ATD</td><td>05:59</td></tr>
                <tr><td>ATOT | ABN</td><td>06:15</td></tr>
            </table>
        </div>

        <div class="col section">
            <div class="icon-title">👥 PAX</div>
            <table>
                <tr>
                    <th></th>
                    <th>C</th>
                    <th>M</th>
                    <th>Total</th>
                    <th>INF</th>
                </tr>
                <tr>
                    <td>Configuration</td><td>20</td><td>150</td><td>170</td><td></td>
                </tr>
                <tr>
                    <td>Booked Pax</td><td></td><td></td><td></td><td></td>
                </tr>
                <tr>
                    <td>Actual Pax</td><td>11</td><td>104</td><td>115</td><td></td>
                </tr>
            </table>
        </div>
    </div>

    <div class="row">
        <div class="col section">
            <div class="icon-title">📦 Payload</div>
            <table>
                <tr>
                    <th></th>
                    <th>PCS</th>
                    <th>WT</th>
                </tr>
                <tr>
                    <td>Cargo</td><td>-</td><td>637</td>
                </tr>
                <tr>
                    <td>Baggage</td><td>-</td><td>934</td>
                </tr>
                <tr>
                    <td>Mail</td><td>-</td><td>-</td>
                </tr>
                <tr>
                    <td>Total Weight</td><td colspan="2">1,571</td>
                </tr>
            </table>
        </div>

        <div class="col section">
            <div class="icon-title">⏱️ PTS</div>
            <div>Actual Ground Time: 01:24</div>
        </div>
    </div>

    <div class="row">
        <div class="col section">
            <div class="icon-title">🧍 Staff</div>
        </div>
        <div class="col section">
            <div class="icon-title">📋 Check-In / Boarding</div>
        </div>
    </div>

    <div class="row">
        <div class="col section">
            <div class="icon-title">📑 Other</div>
        </div>
        <div class="col section">
            <div class="icon-title">🛬 RAMP</div>
        </div>
    </div>

    <div class="section">
        <div class="icon-title">📊 Graph</div>
        <div style="text-align: center;">
            <div class="graph-bar">84</div>
            <div>Ground Time</div>
        </div>
    </div>

    <div class="section">
        <div class="icon-title">💬 Feedback - Check-In / Gate / Ramp / Other</div>
    </div>
</div>

</body>
</html>
