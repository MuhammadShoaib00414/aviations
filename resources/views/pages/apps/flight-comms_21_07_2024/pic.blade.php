@foreach($chat_flight as $item)
@if(isset($item->attachment))
    <div class="col upperPic h-100px w-100px">


        <h4>Type : {{$item->type}}</h4>
        @php

        $fileName = $item->file_name;
        $fileNameParts = explode('.', $fileName);

        $ext = end($fileNameParts);
        @endphp
        <a href={{asset('storage/attachment').'/'.$item->attachment}} download>
            @if ($ext == 'JPG' || $ext == 'jpg'  || $ext == 'jpeg'   || $ext == 'JPEG' || $ext == 'PNG' || $ext == 'png')
            <img src="storage/attachment/image.jpg" style="height: 50px">
            @elseif ($ext == 'pdf')
            <img src="storage/attachment/pdf.png" style="height: 50px">
            @elseif ($ext == 'csv')
            <img src="storage/attachment/csv.png" style="height: 50px">
            @endif
        </a>
    </div>
@endif
@endforeach
