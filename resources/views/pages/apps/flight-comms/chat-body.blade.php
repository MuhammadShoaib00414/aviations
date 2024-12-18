@foreach ($chats as $sub)
    @if($sub->sender_id == Auth::user()->id )
        <div class="answer right float-end">
            <div class="avatar h-30px w-30px">
                <img src="https://bootdey.com/img/Content/avatar/avatar2.png"
                    class="rounded-circle" alt="User name">
                <div class="status offline"></div>
            </div>

            {{--
            @if(isset($sub->message) AND empty($sub->file_name))
                <div class="text text-dark ">
                    <div class="name text-end">{{$sub->user_name}}</div>
                    {{$sub->message}}

                    <div class="time text-end">{{formatTimestamps($sub->created_at)['date']}}  {{formatTimestamps($sub->created_at)['time']}}</div>
                </div>
            @endif
            --}}

            @if(!empty($sub->file_name)  || !empty($sub->message) || !empty($sub->other))
                <div class="chat-message text text-dark">
                    <div class="name text-end" style="border-bottom:1px solid lightgrey;margin-bottom: 5px; padding-top: 5px;padding-bottom: 5px;">{{$sub->user?->airport->iata_code}}, {{$sub->user?->name}}</div>

                    {{-- Display the attachment --}}
                    @if(!empty($sub->file_name))
                    <div class="image-box">
                        @php
                            $fileName = $sub['file_name'];
                            $fileNameParts = explode('.', $fileName);
                            $e_ext = end($fileNameParts);
                            $ext = strtolower($e_ext);
                        @endphp

                        @if ($ext == 'JPG' || $ext == 'jpg' || $ext == 'jpeg' || $ext == 'JPEG' || $ext == 'PNG' || $ext == 'png')
                            <a href="{{asset($sub->attachment)}}" target="_blank"><img src="{{asset($sub->attachment)}}" alt="{{$sub->type}}" class="image-content"></a>
                        @elseif ($ext == 'pdf')
                            <a href="{{asset($sub->attachment)}}" target="_blank"><img src="{{asset('assets/media/logo/icon/pdf.png')}}" class="image-content"></a>
                        @elseif ($ext == 'csv')
                            <a href="{{asset($sub->attachment)}}" target="_blank"><img src="{{asset('assets/media/logo/icon/csv.png')}}" class="image-content"></a>
                        @elseif ($ext == 'xlsx')
                            <a href="{{asset($sub->attachment)}}" target="_blank"><img src="{{asset('assets/media/logo/icon/excel.png')}}" class="image-content"></a>
                        @endif

                        <div class="image-caption">{{$sub->type}}</div>
                    </div>
                    @endif

                    {{-- Display the message --}}
                    @if(!empty($sub->message))
                        <p class="message-text">{{$sub['message']}}</p>
                    @endif

                    {{-- Display the other --}}
                    @if(!empty($sub->other))
                        {!!$sub['other']!!}
                    @endif

                    <div class="time text-start" style="border-top:1px solid lightgrey; padding-top: 5px;">{{formatTimestamps($sub->created_at)['date']}}  {{formatTimestamps($sub->created_at)['time']}}</div>
                </div>
            @endif



        </div>
    @else
        <div>
            <div class="answer left text-start float-start">
                <div class="avatar h-30px w-30px">
                    <img src="https://bootdey.com/img/Content/avatar/avatar1.png"
                        class="rounded-circle" alt="User name">
                    <div class="status online"></div>
                </div>


                @if(!empty($sub->file_name)  || !empty($sub->message) || !empty($sub->other))
                    <div class="text text-dark">
                        <div class="name text-start" style="border-bottom:1px solid lightgrey;margin-bottom: 5px; padding-top: 5px;padding-bottom: 5px;">{{$sub->user?->name}}, {{$sub->user?->airport->iata_code}}</div>

                        {{-- Display the attachment --}}
                        @if(!empty($sub->file_name))
                            <div class="image-box">
                                @php
                                    $fileName = $sub['file_name'];
                                    $fileNameParts = explode('.', $fileName);
                                    $ext = end($fileNameParts);
                                @endphp

                                @if ($ext == 'JPG' || $ext == 'jpg' || $ext == 'jpeg' || $ext == 'JPEG' || $ext == 'PNG' || $ext == 'png')
                                    <img src="{{asset($sub->attachment)}}" alt="{{$sub->type}}" class="image-content">
                                @elseif ($ext == 'pdf')
                                    <img src="storage/attachment/pdf.png" class="attachment-image">
                                @elseif ($ext == 'csv')
                                    <img src="storage/attachment/csv.png" class="attachment-image">
                                @endif

                                <div class="image-caption">{{$sub->type}}</div>
                            </div>
                        @endif

                        @if(!empty($sub->message))
                            <p class="message-text">{{$sub['message']}}</p>
                        @endif

                        {{-- Display the other --}}
                        @if(!empty($sub->other))
                            {!!$sub['other']!!}
                        @endif

                        <div class="time text-end" style="border-top:1px solid lightgrey; padding-top: 5px;">{{formatTimestamps($sub->created_at)['date']}}  {{formatTimestamps($sub->created_at)['time']}}</div>
                    </div>

                @endif

{{--                @if(isset($sub['other']))--}}
{{--                    <div class="text text-dark">--}}
{{--                        <div class="name">--}}
{{--                            {!!$sub['other']!!}--}}
{{--                        </div>--}}
{{--                    </div>--}}
{{--                @endif--}}

            </div>
        </div>
    @endif
@endforeach
