<div class="card" id="kt_chat_messenger">
    <div class="card-header p-2 pb-0" id="kt_chat_messenger_header">
        <div class="row width100">
            <div class="col-md-12">
                <h5 class="align-items">Please select a flight</h5 >
            </div>
        </div>
        <ul class="nav nav-tabs nav-line-tabs mt-4 fs-6" role="tablist">
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                <a class="nav-link active " data-bs-toggle="tab" href="#kt_tab_pane_0" aria-selected="true"
                    role="tab">Chat</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_1" aria-selected="false" role="tab"
                    tabindex="-1">TRC</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_2" aria-selected="false" role="tab"
                    tabindex="-1">CKIN</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_3" aria-selected="false" role="tab"
                    tabindex="-1">ARR</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_4" aria-selected="false" role="tab"
                    tabindex="-1">PIC</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_5" aria-selected="false" role="tab"
                    tabindex="-1">MVT</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_6" aria-selected="false" tabindex="-1"
                    role="tab">LDM</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_7" aria-selected="false" tabindex="-1"
                    role="tab">LIR</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_8" aria-selected="false" tabindex="-1"
                    role="tab">LDS</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_9" aria-selected="false" tabindex="-1"
                    role="tab">NOTOC</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_10" aria-selected="false"
                    role="tab" tabindex="-1">CPM</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_11" aria-selected="false"
                    tabindex="-1" role="tab">PAL/CAL</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_12" aria-selected="false"
                    tabindex="-1" role="tab">PSM</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_13" aria-selected="false"
                    tabindex="-1" role="tab">PTM</a>
            </li>
            <li class="nav-item px-1 ms-1 h-20px fs-8" role="presentation">
                <a class="nav-link" data-bs-toggle="tab" href="#kt_tab_pane_14" aria-selected="false"
                    tabindex="-1" role="tab">SOD</a>
            </li>

        </ul>
    </div>

    <div class="tab-content">
        <div class="chat tab-pane active show" id="kt_tab_pane_0">
            <div class="card-body" id="kt_chat_messenger_body">
                <div class="scroll-y h-400px chat_body" data-kt-element="messages" data-kt-scroll="true"
                    data-kt-scroll-activate="{default: false, lg: true}" data-kt-scroll-max-height="auto"
                    data-kt-scroll-dependencies="#kt_header, #kt_app_header, #kt_app_toolbar, #kt_toolbar, #kt_footer, #kt_app_footer, #kt_chat_messenger_header, #kt_chat_messenger_footer"
                    data-kt-scroll-wrappers="#kt_content, #kt_app_content, #kt_chat_messenger_body"
                    data-kt-scroll-offset="5px">

                    <div class="container">
                        <div class="content container-fluid bootstrap snippets bootdey">
                            <div class="row row-broken">

                                <div class="col-sm-12 col-xs-12 chat" tabindex="5001">
                                    <div class=" decor-default">
                                        <div class="chat-body" id="chat-body">

                                            {{-- @foreach ($chat_flight as $sub)
                                            @if ($sub->sender_id == '1')

                                            <div class="answer right float-end">
                                                <div class="avatar h-40px w-40px">
                                                    <img src="https://bootdey.com/img/Content/avatar/avatar2.png"
                                                        class="rounded-circle" alt="User name">
                                                    <div class="status offline"></div>
                                                </div>
                                                <div class="text text-dark ">
                                                    <div class="name text-end">Alexander Herthic - FRA
                                                    </div>
                                                    {{$sub->message}}
                                                    <div class="time text-end">07 NOV, 2023 22:00</div>
                                                </div>
                                            </div>
                                            @else
                                            <div>
                                                <div class="answer left text-start float-start">
                                                    <div class="avatar h-40px w-40px">
                                                        <img src="https://bootdey.com/img/Content/avatar/avatar1.png"
                                                            class="rounded-circle" alt="User name">
                                                        <div class="status online"></div>
                                                    </div>
                                                    <div class="text text-dark">
                                                        <div class="name">Alexander Herthic - HAM</div>
                                                        {{$sub->message}}
                                                        <div class="time">07 NOV, 2023 22:00</div>
                                                    </div>
                                                </div>
                                            </div>
                                            @endif
                                            @endforeach --}}




                                        </div>

                                        {{-- <div class="appendme ">
                                            <div id="appendTemplate" style="display: none">
                                                <div class="answer right float-end ">
                                                    <div class="avatar h-40px w-40px">
                                                        <img src="https://bootdey.com/img/Content/avatar/avatar2.png"
                                                            class="rounded-circle" alt="User name">
                                                        <div class="status offline"></div>
                                                    </div>
                                                    <div class="text text-dark check">
                                                        <div class="name text-end">Alexander Herthic - FRA
                                                        </div>
                                                        <div id="chat_message_show"></div>
                                                        <div class="time text-end">07 NOV, 2023 22:00</div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div> --}}
                                    </div>

                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="card-footer pt-4c pb-0" id="kt_chat_messenger_footer" style="height:90px;">
                <div class="d-flex justify-content-around align-items-center" >

                   
                </div>
            </div>
        </div>
    </div>
</div>