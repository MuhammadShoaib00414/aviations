<style>
    /* CSS for delete button hover effects */
    .delete-chat-btn {
        opacity: 0;
        transition: all 0.3s ease;
        border: none !important;
        box-shadow: 0 2px 4px rgba(0,0,0,0.2);
    }

    .answer:hover .delete-chat-btn {
        opacity: 1;
    }

    .delete-chat-btn:hover {
        background-color: #dc3545 !important;
        transform: scale(1.2);
        box-shadow: 0 3px 6px rgba(0,0,0,0.3);
    }

    /* Make sure the answer div has relative positioning for absolute positioning of delete button */
    .answer {
        position: relative;
        margin-bottom: 10px;
    }
</style>



@php
    $sameName = "";
@endphp
@foreach ($chats as $sub)



    @if($sub->sender_id == Auth::user()->id )
        @if($sub->deleted_at ==  null)
            @if(!empty($sub->file_name)  || !empty($sub->message) || !empty($sub->other))
            <div class="answer right float-end">
                <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle" style="background-color: #E6F6FE; color: #071437;border: 1px solid #93BAF9; font-weight: bold;">

                    <button class="btn btn-danger btn-sm delete-chat-btn position-absolute"
                            data-id="{{ $sub->id }}"
                            style="bottom: 5px; left: 5px; z-index: 10; padding: 3px 5px; font-size: 10px; border-radius: 50%; width: 20px; height: 20px;"
                            title="Delete Message">
                        <i class="fas fa-trash" style="font-size: 8px;"></i>
                    </button>

                    @if($sub->user?->image)
                        <img src="{{ $sub->user->image }}" class="rounded-circle" alt="{{ $sub->user?->name }}">
                    @else
                        @php
                            $name = $sub->user?->name ?? 'N/A';
                            $initials = collect(explode(' ', $name))->map(fn($word) => strtoupper($word[0]))->join('');
                        @endphp
                        {{ $initials }}
                    @endif
                    <div class="status online"></div>
                </div>

                <div class="chat-message text text-dark">
                    @if($sameName != $sub->user?->name)
                        @if(!empty($sub->message_from))
                            <div  style="border-bottom:1px solid #93BAF9 !important;height: 28px;">
                                    <span class="messageFromRight">{{$sub->message_from}}</span>

                                    <span class="name text-end" style="padding-top: 8px;font-size: 11px!important;float: right;">{{$sub->user?->name}} - {{$sub->user?->airport->iata_code}}</span>
                            </div>
                        @else
                            <div class="name text-end" style="border-bottom:1px solid #93BAF9 !important;padding-top: 3px;padding-bottom:3px ;font-size: 11px!important;">{{$sub->user?->name}} - {{$sub->user?->airport->iata_code}}</div>
                        @endif
                        @php
                            $sameName = $sub->user?->name
                        @endphp
                    @else
                        @if(!empty($sub->message_from))
                            <div style="height: 28px;border-bottom:1px solid #93BAF9 !important">
                                <span class="messageFromRight">{{$sub->message_from}}</span>
                            </div>
                        @endif
                    @endif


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
                                <a href="javascript:void(0);" file-path="{{asset($sub->attachment)}}" class="viewAttachmentBtn"><img src="{{asset($sub->attachment)}}" alt="{{$sub->type}}" class="image-content"></a>
                            @elseif ($ext == 'pdf')
                                <a href="javascript:void(0);" file-path="{{asset($sub->attachment)}}" class="viewAttachmentBtn"><img src="{{asset('assets/media/logo/icon/pdf.png')}}" class="image-content"></a>
                            @elseif ($ext == 'csv')
                                <a href="{{asset($sub->attachment)}}" target="_blank"><img src="{{asset('assets/media/logo/icon/csv.png')}}" class="image-content"></a>
                            @elseif ($ext == 'xlsx')
                                <a href="javascript:void(0);" file-path="{{asset($sub->attachment)}}" class="viewAttachmentBtn"><img src="{{asset('assets/media/logo/icon/excel.png')}}" class="image-content"></a>
                            @elseif ($ext == 'doc' || $ext == 'docx')
                                <a href="javascript:void(0);" file-path="{{asset($sub->attachment)}}" class="viewAttachmentBtn"><img src="{{asset('assets/media/logo/icon/doc.png')}}" class="image-content"></a>
                            @elseif ($ext == 'txt')
                                <a href="javascript:void(0);" file-path="{{asset($sub->attachment)}}" class="viewAttachmentBtn"><img src="{{asset('assets/media/logo/icon/text.png')}}" class="image-content"></a>
                            @endif

                            <div class="image-caption">{{$sub->type}}</div>
                        </div>
                    @endif

                    {{-- Display the message --}}
                    @if(!empty($sub->message))
                        <div class="message-text p-1 rounded">{{$sub['message']}}</div>
                    @endif

                    {{-- Display the other --}}
                    @if(!empty($sub->other))
                        {!!$sub['other']!!}
                    @endif

                    <div class="text-end chat-datetime">{{formatTimestamps($sub->created_at)['date']}}&nbsp;&nbsp;{{formatTimestamps($sub->created_at)['time']}}</div>
                </div>
            </div>
            @endif
        @else
            <div class="chat-message text text-dark">
            You Deleted This Message
            </div>
        @endif
    @else
        @if($sub->deleted_at ==  null)
          @if(!empty($sub->file_name)  || !empty($sub->message) || !empty($sub->other))
            <div class="answer left text-start float-start">

                <div class="avatar h-35px w-35px d-flex justify-content-center align-items-center rounded-circle" style="background-color: #FFF4E8; color: #071437;border: 1px solid #bcbaae; font-weight: bold;">
                    @if($sub->user?->image)
                        <img src="{{ $sub->user->image }}" class="rounded-circle" alt="{{ $sub->user?->name }}">
                    @else
                        @php
                            $name = $sub->user?->name ?? 'N/A';
                            $initials = collect(explode(' ', $name))->map(fn($word) => strtoupper($word[0]))->join('');
                        @endphp
                        {{ $initials }}
                    @endif
                    <div class="status online"></div>
                </div>

                <div class="chat-message text text-dark">

                    @if($sameName != $sub->user?->name)
                        @if(!empty($sub->message_from))
                            <div  style="border-bottom: 1px solid #93BAF9 !important;height: 28px;width: 100%">
                                <span style="float:right" class="messageFromLeft">{{$sub->message_from}}</span>

                                <span class="name text-start" style="padding-top: 8px;font-size: 11px!important;float: left;">{{$sub->user?->name}} - {{$sub->user?->airport->iata_code}}</span>
                            </div>
                        @else
                            <div class="name text-start" style="border-bottom:1px solid #93BAF9 !important;padding-top: 3px;padding-bottom:3px ;font-size: 11px!important;">{{$sub->user?->name}} - {{$sub->user?->airport->iata_code}}</div>
                        @endif
                        @php
                            $sameName = $sub->user?->name
                        @endphp
                    @else
                        @if(!empty($sub->message_from))
                            <div style="float:right; border-bottom:1px solid #93BAF9 !important;height:28px;width: 100%;">
                                <span class="messageFromLeft">{{$sub->message_from}}</span>
                            </div>
                        @endif
                    @endif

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
                                <a href="javascript:void(0);" file-path="{{asset($sub->attachment)}}" class="viewAttachmentBtn"><img src="{{asset($sub->attachment)}}" alt="{{$sub->type}}" class="image-content"></a>
                            @elseif ($ext == 'pdf')
                                <a href="javascript:void(0);" file-path="{{asset($sub->attachment)}}" class="viewAttachmentBtn"><img src="{{asset('assets/media/logo/icon/pdf.png')}}" class="image-content"></a>
                            @elseif ($ext == 'csv')
                                <a href="{{asset($sub->attachment)}}" target="_blank"><img src="{{asset('assets/media/logo/icon/csv.png')}}" class="image-content"></a>
                            @elseif ($ext == 'xlsx')
                                <a href="javascript:void(0);" file-path="{{asset($sub->attachment)}}" class="viewAttachmentBtn"><img src="{{asset('assets/media/logo/icon/excel.png')}}" class="image-content"></a>
                            @elseif ($ext == 'doc' || $ext == 'docx')
                                <a href="javascript:void(0);" file-path="{{asset($sub->attachment)}}" class="viewAttachmentBtn"><img src="{{asset('assets/media/logo/icon/doc.png')}}" class="image-content"></a>
                            @elseif ($ext == 'txt')
                                <a href="javascript:void(0);" file-path="{{asset($sub->attachment)}}" class="viewAttachmentBtn"><img src="{{asset('assets/media/logo/icon/text.png')}}" class="image-content"></a>
                            @endif

                            <div class="image-caption">{{$sub->type}}</div>
                        </div>
                    @endif

                    @if(!empty($sub->message))
                        <div class="message-text p-1 rounded">{{$sub['message']}}</div>
                    @endif

                    {{-- Display the other --}}
                    @if(!empty($sub->other))
                        {!!$sub['other']!!}
                    @endif

                    <div class="text-end chat-datetime">{{formatTimestamps($sub->created_at)['date']}}&nbsp;&nbsp;{{formatTimestamps($sub->created_at)['time']}}</div>





                </div>
            </div>
        @endif
        @else
            <div class="chat-message text text-dark">
               This message was deleted
            </div>
        @endif
    @endif



@endforeach


{{--<script>--}}
{{--    $(document).ready(function () {--}}
{{--        $('.delete-chat-btn').on('click', function () {--}}

{{--            let chatId = $(this).data('id');--}}
{{--            let $chatBox = $(this).closest('.chat-wrapper');--}}

{{--            if (confirm("Are you sure you want to delete this message?")) {--}}
{{--                $.ajax({--}}
{{--                    url: '/delete-message/' + chatId,--}}
{{--                    type: 'GET',--}}
{{--                    headers: {--}}
{{--                        'X-CSRF-TOKEN': '{{ csrf_token() }}'--}}
{{--                    },--}}
{{--                    success: function (response) {--}}
{{--                        if (response.success) {--}}
{{--                            $chatBox.remove(); // Remove the chat message from DOM--}}
{{--                        } else {--}}
{{--                            alert('Delete failed. Try again.');--}}
{{--                        }--}}
{{--                    },--}}
{{--                    error: function (xhr) {--}}
{{--                        alert('Something went wrong. Check console.');--}}
{{--                        console.error(xhr.responseText);--}}
{{--                    }--}}
{{--                });--}}
{{--            }--}}
{{--        });--}}
{{--    });--}}
{{--</script>--}}


