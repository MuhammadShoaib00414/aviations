<x-default-layout>
    <style>
        .aircraft {
            padding: 10px;
            height: 200px;
        }

        .aircraft1 {
            background-image: url('storage/uploads/sample/Cabin-layout.png');
            background-repeat: no-repeat;
            background-size: cover;
            width: 100%;
        }

        .aircraft2 {
            background-image: url('storage/uploads/sample/Cabin-layout-2.png');
            background-repeat: no-repeat;
            background-size: cover;
        }

        .img {
            --b: 4px;
            /* border thickness */
            --c: #0000 25%, darkblue 0;
            /* define the color here */
            padding: 5px;
            background:
                conic-gradient(from 90deg at top var(--b) left var(--b), var(--c)) 0 0,
                conic-gradient(from 180deg at top var(--b) right var(--b), var(--c)) 100% 0,
                conic-gradient(from 0deg at bottom var(--b) left var(--b), var(--c)) 0 100%,
                conic-gradient(from -90deg at bottom var(--b) right var(--b), var(--c)) 100% 100%;
            background-size: 20px 20px;
            /* adjust border length here */
            background-repeat: no-repeat;
            transition: .6s;
            cursor: pointer;
        }
    </style>
    <div class="aircraft  position-relative">
        <div class="aircraft1 position-absolute">
            <div class="container">
                <div class="row py-4">
                    {{-- <div class="col-1 mt-4 px-1"></div> --}}
                    <div class="col-3 mt-4 px-1 pt-5">
                        <div class="d-flex text-primary justify-content-end">
                            <div>02 85kg +</div>
                            <div>TOOLS 90kg +</div>
                        </div>
                        <div class="d-flex text-primary justify-content-end">
                            <div>CAT STD 1000kg +</div>
                            <div>01 85kg +</div>
                        </div>
                    </div>
                    <div class="col-1 mt-4 px-1">
                        <div class="bg-success bg-opacity-50 border border-success text-center border-3">
                            <p>AAZ6143PO</p>
                            <p>PO / MRS</p>
                            <p class="mb-1">2400 / 2002</p>
                        </div>
                    </div>
                    <div class="col-1 mt-4 px-1">
                        <div class="img text-center fs-1">
                            BR
                        </div>
                        <div class="img text-center fs-1 mt-1">
                            BL
                        </div>
                    </div>
                    <div class="col-1 mt-4 px-1"></div>
                    <div class="col-1 mt-4 px-1"></div>
                    <div class="col-1 mt-4 px-1"></div>
                    <div class="col-1 mt-4 px-1"></div>
                    <div class="col-1 mt-4 px-1"></div>
                    <div class="col-1 mt-4 px-1"></div>
                    <div class="col-1 mt-4 px-1"></div>
                </div>
            </div>
        </div>
    </div>
    <div class="aircraft aircraft2">
    </div>

</x-default-layout>
