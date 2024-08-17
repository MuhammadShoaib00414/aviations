@foreach ($data as $sub)


@if($sub['sender_id']==Auth::user()->id )

<div class="answer right float-end">
    <div class="avatar h-30px w-30px">
        <img src="https://bootdey.com/img/Content/avatar/avatar2.png"
            class="rounded-circle" alt="User name">
        <div class="status offline"></div>
    </div>
    @if(isset($sub['message']) AND empty($sub['file_name']))
    <div class="text text-dark ">
        <div class="name text-end">{{$sub['user_name']}}
        </div>
        {{$sub['message']}}
        <div class="time text-end">{{$sub['created_at']['date']}}  {{$sub['created_at']['time']}}</div>
    </div>
    @endif

        @if(isset($sub['file_name']))

        <div class="text text-dark ">
            <div class="name text-end">{{$sub['user_name']}}
            </div>
            <div class="name text-end">Type : {{$sub['type']}}
            </div>
            @php

            $fileName = $sub['file_name'];
            $fileNameParts = explode('.', $fileName);

            $ext = end($fileNameParts);
            @endphp
            @if ($ext == 'JPG' || $ext == 'jpg'  || $ext == 'jpeg'   || $ext == 'JPEG' || $ext == 'PNG' || $ext == 'png')
            <img src="storage/attachment/image.jpg" style="height: 50px">
            @elseif ($ext == 'pdf')
            <img src="storage/attachment/pdf.png" style="height: 50px">
            @elseif ($ext == 'csv')
            <img src="storage/attachment/csv.png" style="height: 50px">
            @endif

            @if(isset($sub['message']))
            <p>{{$sub['message']}}</p>
            @endif
            <div class="time text-end">{{$sub['created_at']['date']}}  {{$sub['created_at']['time']}}</div>
        </div>

        @endif

        @if(isset($sub['other']))
        <div class="text text-dark ">
            <div class="name text-end">
                {!!$sub['other']!!}
            </div>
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
        @if(isset($sub['message']))
        <div class="text text-dark">
            <div class="name">{{$sub['user_name']}}</div>
            {{$sub['message']}}
            <div class="time">{{$sub['created_at']['date']}}  {{$sub['created_at']['time']}}</div>
        </div>
        @endif

        @if(isset($sub['file_name']))

        <div class="text text-dark">
            <div class="name">{{$sub['user_name']}}</div>
            <div class="name">Type : {{$sub['type']}}</div>
            {{$sub['file_name']}}
            <div class="time">{{$sub['created_at']['date']}}  {{$sub['created_at']['time']}}</div>
        </div>

        @endif

        @if(isset($sub['other']))

        <div class="text text-dark">
            <div class="name">
                {!!$sub['other']!!}
            </div>
        </div>

        @endif

    </div>
</div>
@endif


@endforeach
