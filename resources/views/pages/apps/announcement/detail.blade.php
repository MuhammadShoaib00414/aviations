<x-default-layout>
    @section('title')
        Announcement Datail
    @endsection
    <style>
        .innerbanner {
            position: relative;
            width: 100%;
            height: 400px;
            background-size: cover !important;
            background-attachment: fixed !important;
        }

        .innerbanner:after {
            width: 100%;
            height: 100%;
            content: "";
            position: absolute;
            top: 0;
            left: 0;
            z-index: 0;
            background: #171513;
            background: linear-gradient(90deg,
                    rgba(23, 21, 19, 1) 0%,
                    rgba(0, 0, 0, 0.20960259103641454) 100%);
        }

        .innerbanner h3 {
            padding-top: 17%;
            font-size: 40px;
            font-weight: 700;
            font-style: normal;
            font-stretch: normal;
            line-height: 1.41;
            letter-spacing: 0.6px;
            color: #fff;
            position: relative;
            z-index: 1;
        }

        /* CSV Preview Specific Styles */
        .csv-preview-container {
            border: 1px solid #dee2e6;
            border-radius: 4px;
            background: white;
        }

        #csvTable {
            font-family: 'Courier New', monospace;
            font-size: 0.9rem;
            margin-bottom: 0;
        }

        #csvTable th {
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.8rem;
            letter-spacing: 0.5px;
        }

        #csvTable tr:hover td {
            background-color: #f8f9fa !important;
        }

        #csvTable td {
            border: 1px solid #ececec;
            vertical-align: top;
        }

        .csv-info {
            padding: 6px 12px;
            background: #f8f9fa;
            border-top: 1px solid #dee2e6;
        }
    </style>
    <div class="d-flex align-items-start">
        <div aria-label="Breadcrumb" class="steps rounded">
            <ul class="d-flex mb-0 list-style-none ps-0">
                <li><a href="#">Admin</a></li>
                <li><a href="#" class="secondStep w-275px">Announcement Details</a></li>
            </ul>
        </div>
    </div>
    <div class="row mt-5">
        <div class="col-md-12">
            <div class="innerbanner banner-overlay"
                style="{{ $announcement->banner_img &&
                file_exists(public_path('announcementFiles/banner/' . $announcement->banner_img))
                    ? 'background: url(' . asset('announcementFiles/banner/' . $announcement->banner_img) . ')'
                    : 'background: url(' . asset('storage/uploads/sample/Banner-image.jpg') . ')' }};">
                <div class="container">
                    <h3 class="heading-bold text-center aos-init aos-animate">{{ ucwords($announcement->title) }}</h3>
                </div>
            </div>
            <div class="container pt-60">
                <div class="row my-5">
                    <div class="col-md-12">
                        <h1 class="fs-1 fw-bold">{{ ucwords($announcement->title) }}</h1>
                    </div>
                    <div class="col-md-12">
                        <p style="font-weight: 400;text-align:justify"><span>{{ $announcement->announcement }}.</span>
                        </p>
                    </div>
                    <div class="col-md-12">
                        <h1 class="fs-1 fw-bold">Attachments</h1>
                    </div>
                    <div class="col-md-12">
                        @php
                            $iconImage = [
                                'pdf' => 'pdf.png',
                                'doc' => 'doc.png',
                                'docx' => 'doc.png',
                                'xls' => 'excel.png',
                                'xlsx' => 'csv.png',
                                'txt' => 'text.png',
                            ];
                        @endphp
                        <div class="row">
                            @if (!empty($announcement->attachments))
                                @foreach ($announcement->attachments as $attachment)
                                    @php
                                        $fileName = $attachment->file_path;
                                        $FileExt = pathinfo($fileName, PATHINFO_EXTENSION);
                                        $icon = $iconImage[$FileExt] ?? 'default.png';
                                    @endphp
                                    <div class="col-lg-2 col-sm-6">
                                        <div class="card">
                                            <div
                                                class="card-body p-3 d-flex justify-content-center align-items-center flex-column">
                                                <img src="{{ asset('storage/uploads/sample/icon/' . $icon) }}" height="100px"
                                                    width="110px">
                                            </div>
                                            <div class="card-footer p-3 d-flex justify-content-between">
                                                <button data-name="{{ $fileName }}"
                                                    class="attachment-view-btn greenBtn rounded">View</button>

                                                <a href="{{ asset('announcementFiles/attachments/' . $fileName) }}"
                                                    download>
                                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none"
                                                        viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                                                        class="h-25px cursor-pointer">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M3 16.5v2.25A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75V16.5M16.5 12 12 16.5m0 0L7.5 12m4.5 4.5V3" />
                                                    </svg>
                                                </a>


                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="modal fade" id="viewDocument" tabindex="-1" role="dialog" aria-labelledby="toddlersLabel"
        aria-hidden="true">
        <div class="modal-dialog modal-lg" role="document">
            <div class="modal-content bg-light">
                <form method="POST" action="{{ route('admin.airlines.store') }}">
                    @csrf
                    <div class="modal-header darkbluebg text-white px-2 py-0">
                        <h5 class="modal-title fs-6 text-white fw-bold">
                            <img class="py-2 px-1" src="{{ asset('assets/media/modal-icon.png') }}" height="35px">
                            Viewer
                        </h5>
                        <button type="button" class="close w-30px rounded-circle deleteBtn d-flex justify-content-center align-items-center" data-bs-dismiss="modal"
                            aria-label="Close">
                            <span class="fs-3 pt-0" aria-hidden="true">×</span>
                        </button>
                    </div>
                    <div class="modal-body py-2">
                        <div class="row">
                            <div class="col-sm-12 d-flex my-5" id="ViewerModalBody">

                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>


    @push('scripts')
        <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.10.377/pdf.min.js"></script>
        <script>
            $(document).ready(function() {
                $(document).on("click", ".attachment-view-btn", function() {
                    let FileName = $(this).data("name");
                    let ext = FileName.split('.').pop().toLowerCase();
                    let html = "";
                    let fileUrl = FileName ? `{{ asset('announcementFiles/attachments/${FileName}') }}` : null;

                    if (ext == "pdf") {
                        html = `<object class="pdfViewer" data="" type="application/pdf"
                 style="width: 100%; height: 550px;">
              </object>`;
                        $("#ViewerModalBody").html(html);
                        $('.pdfViewer').attr('data', fileUrl);

                    } else if (ext == "jpg" || ext == "jpeg" || ext == "png" || ext == "gif") {
                        html =
                            `<img src="${fileUrl}" alt="Attachment File" style="width: 100%; height: 550px;">`;
                        $("#ViewerModalBody").html(html);

                    } else if (ext == "txt") {
                        html =
                            `<div class="txt-preview-container" style="width: 100%; height: 550px; overflow: auto; white-space: pre-wrap; padding: 10px; background: #f8f9fa; border: 1px solid #ddd;"></div>`;
                        $("#ViewerModalBody").html(html);

                        $.ajax({
                            url: fileUrl,
                            dataType: "text",
                            success: function(data) {
                                $(".txt-preview-container").text(data);
                            },
                            error: function() {
                                $(".txt-preview-container").text(
                                    "Error: File could not be loaded.");
                            }
                        });

                    } else if (ext == "doc" || ext == "docx" || ext == "xls" || ext == "xlsx" || ext == "ppt" ||
                        ext == "pptx") {
                        html = `<iframe src="https://view.officeapps.live.com/op/embed.aspx?src=${encodeURIComponent(fileUrl)}"
                style="width: 100%; height: 550px;" frameborder="0"></iframe>`;
                        $("#ViewerModalBody").html(html);

                    } else if (ext == "csv") {
                        html = `<div class="csv-preview-container" style="max-height: 550px; overflow: auto;">
              <table class="table table-striped table-hover table-bordered" id="csvTable">
                  <thead class="thead-dark"></thead>
                  <tbody></tbody>
              </table>
              <div class="csv-info mt-2 text-muted small"></div>
            </div>`;
                        $("#ViewerModalBody").html(html);

                        $.ajax({
                            url: fileUrl,
                            dataType: "text",
                            success: function(data) {
                                let lines = data.split('\n').filter(line => line.trim() !== '');
                                let tableHead = '';
                                let tableBody = '';
                                let rowCount = 0;
                                let colCount = 0;

                                if (lines.length > 0) {
                                    // Process headers
                                    let headers = lines[0].split(',');
                                    colCount = headers.length;
                                    tableHead += '<tr>';
                                    headers.forEach(header => {
                                        tableHead +=
                                            `<th style="position: sticky; top: 0; background: #7DD7FF; color: white; min-width: 120px;">${header.trim()}</th>`;
                                    });
                                    tableHead += '</tr>';

                                    // Process rows
                                    for (let i = 1; i < lines.length; i++) {
                                        let cells = lines[i].split(',');
                                        if (cells.length === colCount) { // Only add complete rows
                                            rowCount++;
                                            tableBody += '<tr>';
                                            cells.forEach(cell => {
                                                tableBody +=
                                                    `<td style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; max-width: 300px;" title="${cell.trim()}">${cell.trim()}</td>`;
                                            });
                                            tableBody += '</tr>';
                                        }
                                    }
                                }

                                $("#csvTable thead").html(tableHead);
                                $("#csvTable tbody").html(tableBody);
                                $(".csv-info").html(
                                    `Showing ${rowCount} rows × ${colCount} columns`);

                                // Apply additional styling after table is loaded
                                $("#csvTable").css('width', '100%');
                                $("#csvTable td, #csvTable th").css('padding', '8px 12px');
                                $("#csvTable").addClass('table-sm'); // For more compact view
                            },
                            error: function() {
                                $("#csvTable").html(
                                    '<tr><td colspan="10" class="text-center text-danger">Error loading CSV file</td></tr>'
                                );
                            }
                        });
                    } else {
                        html = `<div class="alert alert-warning" style="width: 100%; height: 550px; display: flex; align-items: center; justify-content: center;">
                  <h4>Preview not available for .${ext} files</h4>
                </div>`;
                        $("#ViewerModalBody").html(html);
                    }

                    $("#viewDocument").modal("show");
                });

            })
        </script>
    @endpush
</x-default-layout>
