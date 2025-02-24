<!-- <!DOCTYPE html>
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
<!-- </div> -->
<!-- 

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

</html> -->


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


<x-default-layout>
    <style>
        .aircraft {
            padding: 10px;
            height: 200px;
        }

        .aircraft1 {
            background-image: url('storage/uploads/sample/Cabin-layout.png');
            background-repeat: no-repeat;
            background-size: contain;
            background-position: center;
            width: 100%;
        }

        .aircraft2 {
            background-image: url('storage/uploads/sample/Cabin-layout-2.png');
            background-repeat: no-repeat;
            background-size: contain;
            background-position: right;
        }

        .box {
            --b: 3px;
            --c: #0000 25%, darkblue 0;
            padding: 5px;
            background:
                conic-gradient(from 90deg at top var(--b) left var(--b), var(--c)) 0 0,
                conic-gradient(from 180deg at top var(--b) right var(--b), var(--c)) 100% 0,
                conic-gradient(from 0deg at bottom var(--b) left var(--b), var(--c)) 0 100%,
                conic-gradient(from -90deg at bottom var(--b) right var(--b), var(--c)) 100% 100%;
            background-size: 14px 12px;
            background-repeat: no-repeat;
            transition: .6s;
            cursor: pointer;
        }

        .box2 {
            --b: 3px;
            --c: #0000 25%, rgb(221, 11, 11) 0;
            position: relative;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            font-weight: bold;
            color: rgb(221, 11, 11);
            padding: 5px;
            background: conic-gradient(from 90deg at top var(--b) left var(--b), var(--c)) 0 0, conic-gradient(from 180deg at top var(--b) right var(--b), var(--c)) 100% 0, conic-gradient(from 0deg at bottom var(--b) left var(--b), var(--c)) 0 100%, conic-gradient(from -90deg at bottom var(--b) right var(--b), var(--c)) 100% 100%;
            background-size: 14px 12px;
            background-repeat: no-repeat;
        }

        /* Adding diagonal cross lines */
        .box2::before,
        .box2::after {
            content: "";
            position: absolute;
            width: 100%;
            height: 2px;
            background: rgb(221, 11, 11);
        }

        .box2::before {
            transform: rotate(21deg);
        }

        .box2::after {
            transform: rotate(-21deg);
        }
    </style>
    <div class="aircraft">
        <div class="aircraft1 py-8">
            <div class="container">
                <div class="row py-4 align-items-center">
                    <div class="col-1 mt-1 px-1"></div>
                    <div class="col-1 mt-1 px-1 w-125px">
                        <div class="d-flex text-primary justify-content-end">
                            <div class="w-45px text-center lh-sm fs-7">02 85kg +</div>
                            <div class="w-65px text-center lh-sm fs-7">TOOLS 90kg +</div>
                        </div>
                        <div class="d-flex text-primary justify-content-end">
                            <div class="w-65px text-center lh-sm fs-7">CAT STD 1000kg +</div>
                            <div class="w-45px text-center lh-sm fs-7">01 85kg +</div>
                        </div>
                    </div>
                    <div class="col-1 mt-1 px-1">
                        <div
                            class="bg-success bg-opacity-50 fs-xxl-6 fs-lg-8 fs-md-10 border border-success text-center border-3">
                            <p>AAZ6143PO</p>
                            <p>PO / MRS</p>
                            <p class="mb-1 text-nowrap">2400 / 2002</p>
                        </div>
                    </div>
                    <div class="col-1 mt-1 px-0">
                        <div class="box text-center fs-xxl-1 fs-lg-2 fs-md-4">
                            BR
                        </div>
                        <div class="box text-center fs-xxl-1 fs-lg-2 fs-md-4 mt-1">
                            BL
                        </div>
                    </div>
                    <div class="col-1 mt-1 px-0">
                        <div class="box2 text-center fs-xxl-1 fs-lg-2 fs-md-4">
                            CR
                        </div>
                        <div class="box2 text-center fs-xxl-1 fs-lg-2 fs-md-4 mt-1">
                            CL
                        </div>
                    </div>
                    <div class="col-1 mt-1 px-0">
                        <div class="box text-center fs-xxl-1 fs-lg-2 fs-md-4">
                            DR
                        </div>
                        <div class="box text-center fs-xxl-1 fs-lg-2 fs-md-4 mt-1">
                            DL
                        </div>
                    </div>
                    <div class="col-1 mt-1 px-1">
                        <div
                            class="bg-success bg-opacity-50 fs-xxl-6 fs-lg-8 fs-md-10 border border-info text-center border-3">
                            <p>AAZ6261PO</p>
                            <p>PO / MRS</p>
                            <p class="mb-1 text-nowrap">2580 / 2380</p>
                        </div>
                    </div>
                    <div class="col-1 mt-1 px-1">
                        <div class="border border-success fs-xxl-6 fs-lg-8 fs-md-10 text-center border-3"
                            style="background-color: rgba(135, 207, 235, 0.439)">
                            <p>AAZ6261PO</p>
                            <p>PO / MRS</p>
                            <p class="mb-1 text-nowrap">2580 / 2380</p>
                        </div>
                    </div>
                    <div class="col-1 mt-1 px-1">
                        <div class="box text-center fs-xxl-1 fs-lg-2 fs-md-4">
                            GR
                        </div>
                        <div
                            class="bg-success bg-opacity-50 fs-xxl-6 fs-lg-8 fs-md-10 border border-info text-center border-3 mt-1">
                            <p class="mb-0">AAZ6261PO</p>
                            <p class="mb-0 mt-n2">PO / MRS</p>
                            <p class="mb-0 mt-n1 lh-1 text-nowrap">2580 / 2380</p>
                        </div>
                    </div>
                    <div class="col-1 mt-1 px-1">
                        <div
                            class="bg-success bg-opacity-50 fs-xxl-6 fs-lg-8 fs-md-10 border border-success text-center border-2">
                            <p class="mb-0  mt-n1">AAZ6261PO</p>
                            <p class="mb-0 mt-n2">PO / MRS</p>
                            <p class="mb-0 mt-n2 text-nowrap">2580 / 2380</p>
                        </div>
                        <div
                            class="bg-success bg-opacity-50 fs-xxl-6 fs-lg-8 fs-md-10 border border-success text-center border-2 mt-1">
                            <p class="mb-0  mt-n1">AAZ6261PO</p>
                            <p class="mb-0 mt-n2">PO / MRS</p>
                            <p class="mb-0 mt-n2 text-nowrap">2580 / 2380</p>
                        </div>
                    </div>
                    <div class="col-1 mt-1 px-1"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="aircraft">
        <div class="aircraft2 py-8">
            <div class="container">
                <div class="row py-4 align-items-center">
                    <div class="col-3 mt-1 px-1"></div>
                    <div class="col-1 mt-1 px-1 w-150px">
                    <div class="d-flex justify-content-end">
                        @foreach ($cpm->details as $data)

                            <!-- <div class="cargo-section">
                                <h4>container N0:{{ $data->container_number}}</h4>
                                <p>Destination: {{ $data->destination_code }}</p>
                                <p>Weight :{{ $data->weight}} / {{ $data->weight}} kg</p>
                            </div> -->


                           
                            <div
                                class="bg-secondary bg-opacity-50 fs-xxl-6 fs-lg-8 fs-md-10 border border-success text-center border-3">
                                <p class="my-2">{{ $data->container_number}}</p>
                                <p class=" text-nowrap">{{ $data->destination_code }}</p>
                                <p class=" text-nowrap">{{ $data->weight}} / {{ $data->weight}}</p>
                            </div>
                            <!-- <div
                                class="bg-secondary bg-opacity-50 fs-xxl-6 fs-lg-8 fs-md-10 border border-success text-center border-3 ms-2">
                                <p class="my-2">12</p>
                                <p class=" text-nowrap">PO / MRS</p>
                                <p class=" text-nowrap">0 / 0</p>
                            </div> -->
                      
                        @endforeach
                        </div>
                    </div>
                    <!-- <div class="col-1 mt-1 px-1">
                        <div
                            class="bg-secondary bg-opacity-50 fs-xxl-6 fs-lg-8 fs-md-10 border border-success text-center border-3">
                            <p class="my-2">13</p>
                            <p class="">PO / MRS</p>
                            <p class=" text-nowrap">0 / 0</p>
                        </div>
                    </div>
                    <div class="col-2 mt-1 px-1"></div>
                    <div class="col-2 mt-1 px-1">
                        <div
                            class="bg-secondary bg-opacity-50 fs-xxl-6 fs-lg-8 fs-md-10 border border-success text-center border-3">
                            <p class="my-2">41</p>
                            <p class="">PO / MRS</p>
                            <p class=" text-nowrap">353 / 353</p>
                        </div>
                    </div>
                    <div class="col-1 mt-1 px-1 w-75px">
                        <div
                            class="bg-secondary bg-opacity-50 fs-xxl-6 fs-lg-8 fs-md-10 border border-success text-center border-3">
                            <p class="my-2">42</p>
                            <p class=" text-nowrap">PO / MRS</p>
                            <p class=" text-nowrap">0 / 0</p>
                        </div>
                    </div>
                    <div class="col-1 mt-1 px-1">
                        <div
                            class="bg-secondary bg-opacity-50 fs-xxl-6 fs-lg-8 fs-md-10 border border-success text-center border-3">
                            <p class="my-2">43</p>
                            <p class="">PO / MRS</p>
                            <p class=" text-nowrap">250 / 250</p>
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </div>

</x-default-layout>