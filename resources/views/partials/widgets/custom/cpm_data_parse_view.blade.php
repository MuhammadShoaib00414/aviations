<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Cargo Load Plan</title>
    <style>
        body {
            font-family: Arial, sans-serif;
        }

        .container {
            display: flex;
            flex-direction: column;
            align-items: center;
            margin: 20px;
        }

        .cargo-layout {
            display: flex;
            border: 2px solid black;
            margin: 10px;
            padding: 10px;
        }

        .cargo-section {
            border: 1px solid gray;
            padding: 20px;
            margin: 5px;
            text-align: center;
        }

        .highlight {
            background-color: lightgreen;
        }

        .warning {
            background-color: lightcoral;
        }
    </style>
</head>

<body>
    <div class="container">
        <h2>Cargo Load Plan</h2>
        @foreach ($cpmData as $cpm)
            <div class="cargo-layout">
            @foreach ($cpm->details as $data)

                <div class="cargo-section highlight">
                    <h4>Cargo unit:{{ $data->container_code}}</h4>
                    <p>Cargo Type: {{ $data->destination_code }}</p>
                    <p>Position: {{ $data->airline_code }}</p>
                    <p>Weight: {{ $data->weight}} / {{ $data->weight}} kg</p>
                </div>
                
                @endforeach
                <!-- <div class="cargo-section warning">
                    <h4>AAZ6261PO</h4>
                    <p>PO / MRS</p>
                    <p>2580 / 2380 kg</p>
                </div>
                <div class="cargo-section">
                    <h4>AAZ6374PO</h4>
                    <p>PO / MRV</p>
                    <p>770 / 570 kg</p>
                </div>
                <div class="cargo-section highlight">
                    <h4>UYK0185PO</h4>
                    <p>PO / MRS</p>
                    <p>2008 / 1900 kg</p>
                </div>
                <div class="cargo-section">
                    <h4>UYK0093PO</h4>
                    <p>PO / MRS</p>
                    <p>1208 / 1100 kg</p>
                </div>
                <div class="cargo-section">
                    <h4>UYK0023PO</h4>
                    <p>PO / MRS</p>
                    <p>1008 / 900 kg</p>
                </div> -->
            </div>


            <div class="cargo-layout">
                @foreach ($cpm->details as $data)

                    <div class="cargo-section">
                        <h4>container N0:{{ $data->container_number}}</h4>
                        <p>Destination: {{ $data->destination_code }}</p>
                        <p>Weight :{{ $data->weight}} / {{ $data->weight}} kg</p>
                    </div>



                @endforeach
            </div>
        @endforeach
    </div>
</body>

</html>


<!-- 
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cargo Layout</title>
    <style>
        body {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
            background-color: #f4f4f4;
        }
        .container {
            display: grid;
            grid-template-columns: repeat(6, 1fr);
            gap: 10px;
            width: 80%;
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        .cargo {
            padding: 10px;
            background: lightgreen;
            text-align: center;
            border: 2px solid darkgreen;
        }
        .tools {
            background: lightblue;
            border: 2px solid darkblue;
        }
        .structure {
            background: lightgray;
            border: 2px solid gray;
        }
        .cross {
            color: red;
            font-weight: bold;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="cargo">O2<br>85kg+</div>
        <div class="cargo tools">TOOLS<br>90kg+</div>
        <div class="cargo tools">CAT STD<br>1000kg+</div>
        <div class="cargo">O1<br>85kg+</div>
        <div class="cargo">AAZ6143PO<br>PO / MRS<br>2400 / 2200</div>
        <div class="structure">BR</div>
        <div class="structure">BL</div>
        <div class="structure cross">CR</div>
        <div class="structure cross">CL</div>
        <div class="structure">DR</div>
        <div class="structure">DL</div>
        <div class="cargo">AAZ6261PO<br>PO / MRS<br>2580 / 2380</div>
        <div class="cargo">AAZ6374PO<br>PO / MRV<br>770 / 570</div>
        <div class="structure">GR</div>
        <div class="cargo">UYK0093PO<br>PO / MRS<br>1208 / 1100</div>
        <div class="cargo">UYK0185PO<br>PO / MRS<br>2008 / 1900</div>
        <div class="cargo">UYK0023PO<br>PO / MRS<br>1008 / 900</div>
    </div>
</body>
</html> -->
