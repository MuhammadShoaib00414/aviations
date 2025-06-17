<div class="card" id="kt_chat_messenger">
    <div class="card-header p-2 pb-0" id="kt_chat_messenger_header">
        <div class="row w-100">
            <div class="col-md-12">
                <h5 class="align-items ps-5 pt-6 ">Please select a flight</h5>
            </div>
        </div>
        {{-- <ul class="nav nav-tabs nav-line-tabs mt-4 fs-6" role="tablist">
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                <a class="nav-link active " data-bs-toggle="tab" href="#kt_tab_pane_0" aria-selected="true"
                    role="tab">Chat</a>
            </li>
            @can('TRC View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_1" aria-selected="false" role="tab"
                        tabindex="-1">TRC</a>
                </li>
            @endcan

            @can('CHECK IN View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_2" aria-selected="false" role="tab"
                        tabindex="-1">CKIN</a>
                </li>
            @endcan

            @can('ARR View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_3" aria-selected="false" role="tab"
                        tabindex="-1">ARR</a>
                </li>
            @endcan

            @can('PIC View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_4" aria-selected="false" role="tab"
                        tabindex="-1">PIC</a>
                </li>
            @endcan

            @can('MVT View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_5" aria-selected="false" role="tab"
                        tabindex="-1">MVT</a>
                </li>
            @endcan

            @can('LDM View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_6" aria-selected="false" tabindex="-1"
                        role="tab">LDM</a>
                </li>
            @endcan
            @can('LIR View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_7" aria-selected="false" tabindex="-1"
                        role="tab">LIR</a>
                </li>
            @endcan
            @can('LDS View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_8" aria-selected="false" tabindex="-1"
                        role="tab">LDS</a>
                </li>
            @endcan
            @can('NOTOC View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_9" aria-selected="false" tabindex="-1"
                        role="tab">NOTOC</a>
                </li>
            @endcan
            @can('CPM View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_10" aria-selected="false" role="tab"
                        tabindex="-1">CPM</a>
                </li>
            @endcan

            @can('PAL/CAL View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_11" aria-selected="false" tabindex="-1"
                        role="tab">PAL/CAL</a>
                </li>
            @endcan
            @can('PSM View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_12" aria-selected="false"
                        tabindex="-1" role="tab">PSM</a>
                </li>
            @endcan


            @can('PTM View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_13" aria-selected="false"
                        tabindex="-1" role="tab">PTM</a>
                </li>
            @endcan

            @can('SOD View')
                <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                    <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_14" aria-selected="false"
                        tabindex="-1" role="tab">SOD</a>
                </li>
            @endcan



        </ul> --}}
    </div>

    <div class="tab-content">
        <div class="chat tab-pane active show" id="kt_tab_pane_0">
            <div class="card-body" id="kt_chat_messenger_body">
                <div class="scroll-y h-500px mt-4 chat_body" data-kt-element="messages" data-kt-scroll="true"
                    data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto"
                    data-kt-scroll-dependencies="#kt_header, #kt_app_header, #kt_app_toolbar, #kt_toolbar, #kt_footer, #kt_app_footer, #kt_chat_messenger_header, #kt_chat_messenger_footer"
                    data-kt-scroll-wrappers="#kt_content, #kt_app_content, #kt_chat_messenger_body"
                    data-kt-scroll-offset="5px">

                    <div class="container">
                        <div class="content container-fluid bootstrap snippets bootdey w-100 p-0 min-w-100 min-h-100">
                            <div class="row row-broken">

                                <div class="col-sm-12 col-xs-12 chat" tabindex="5001">
                                    <div class=" decor-default">
                                        <div id="chat-body">


                                        </div>

                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer pt-4c pb-0" id="kt_chat_messenger_footer" style="height:90px;">
                <div class="d-flex justify-content-around align-items-center">


                </div>
            </div>
        </div>
    </div>
</div>
