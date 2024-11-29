
    @if($read_and_sign->isEmpty())
        <p class="text-center">Data Not Available</p>
    @else
        @foreach ($read_and_sign as $item)
            @if($item->library)
                <div class="d-flex flex-stack">
                    <a href="{{ $item->library->document ? asset($item->library->document) : '#' }}"
                        class="text-dark fw-semibold fs-6 me-2" {{ $item->library->document ? 'download' : '' }}>
                        <img src="{{ asset('storage/attachment/no-images.jpg') }}" height="50px" width="50px">
                    </a>
                    <a href="{{ $item->library->document ? asset($item->library->document) : '#' }}"
                        class="text-dark fw-semibold fs-6 me-2" {{ $item->library->document ? 'download' : '' }}>
                        {{ $item->library->name ?? 'Document' }}
                    </a>
                    <a class="text-dark fw-semibold fs-6 me-2">
                        {{ $item->library->type ?? 'Type' }}
                    </a>

                    <a class="text-dark fw-semibold fs-6 me-2">
                    {{ \Carbon\Carbon::parse($item->created_at)->format('d M, Y') }}
                    
                    </a>
                    @if($item->library && $item->library->document)
                        <a href="{{ asset($item->library->document) }}" target="_blank"
                            class="btn btn-icon btn-sm h-auto btn-color-gray-500 btn-active-color-primary justify-content-end">
                            <i class="ki-duotone ki-exit-right-corner fs-2"><span class="path1"></span><span class="path2"></span></i>
                        </a>
                    @else
                        <button type="button"
                            class="btn btn-icon btn-sm h-auto btn-color-gray-500 btn-active-color-primary justify-content-end" disabled>
                            <i class="ki-duotone ki-exit-right-corner fs-2"><span class="path1"></span><span class="path2"></span></i>
                        </button>
                    @endif
                </div>
                <div class="separator separator-dashed my-3"></div>
            @endif
        @endforeach
    @endif
