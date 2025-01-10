@foreach($chat_flight as $item)
    @if(isset($item->attachment))
        <div class="image-box" style="max-width:120px!important;">
            @php
                $attachment     =   $item->attachment;
                $fileName = $item->file_name;
                $fileNameParts = explode('.', $fileName);
                $ext = end($fileNameParts);
                $fileExtension = strtolower($ext);
            @endphp
            @if (in_array($fileExtension, ['jpg', 'jpeg', 'png', 'gif']))
                <div class="chat-attachment">
                    <img src="{{ asset($attachment) }}" alt="Attachment" class="img-thumbnail image-content" style="max-width: 200px; max-height: 200px;" data-index="{{ $loop->index }}">
                </div>
            @elseif(in_array($fileExtension, ['pdf']))
                <div class="chat-attachment">
                    <a href="javascript:void(0);" file-path="{{asset($attachment)}}" class="viewAttachmentBtn"><img src="{{asset('assets/media/logo/icon/pdf.png')}}" class="image-content"></a>
                </div>
            @elseif(in_array($fileExtension, ['txt']))
                <div class="chat-attachment">
                    <a href="javascript:void(0);" file-path="{{asset($attachment)}}" class="viewAttachmentBtn"><img src="{{asset('assets/media/logo/icon/text.png')}}" class="image-content"></a>
                </div>
            @elseif(in_array($fileExtension, ['doc','docx']))
                <div class="chat-attachment">
                    <a href="javascript:void(0);" file-path="{{asset($attachment)}}" class="viewAttachmentBtn"><img src="{{asset('assets/media/logo/icon/doc.png')}}" class="image-content"></a>
                </div>
            @endif

            <div class="image-caption">{{$item->type}}</div>
        </div>
    @endif
@endforeach
