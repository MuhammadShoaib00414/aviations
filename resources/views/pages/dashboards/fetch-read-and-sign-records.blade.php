@if (count($read_and_sign) == 0)
    <p class="text-center">Data Not Available</p>
@else
    @foreach ($read_and_sign as $item)
        @if ($item->library)
            <div class="d-flex flex-stack">
                <a href="{{ $item->library->document ? asset('storage/attachment/' .$item->library->document) : '#' }}"
                    class="text-dark fw-semibold fs-8 me-2" {{ $item->library->document ? 'download' : '' }}>
                    <img src="{{ asset('storage/attachment/no-images.jpg') }}" height="35px" width="35px">
                </a>
                <a href="{{ $item->library->document ? asset('storage/attachment/' . $item->library->document) : '#' }}"
                    class="text-dark fw-semibold fs-8 w-100px me-2 textWrap2" target="_black" title="{{ $item->library->name ?? 'Document' }}"
                    {{ $item->library->document ? 'download' : '' }}>
                    {{ $item->library->name ?? 'Document' }}
                </a>
                {{-- 'url' => url('/hr/profileview/' . encrypt($employee->id)) . '#read-sign', --}}

                <a class="text-dark fw-semibold fs-8 me-2 w-35px text-start textWrap2" title="{{ $item->library->type ?? 'Type' }}" style="cursor: pointer">
                    {{ $item->library->type ?? 'Type' }}
                </a>

                <a class="text-dark fw-semibold fs-8 me-2 text-nowrap w-70px textWrap2">
                    {{ \Carbon\Carbon::parse($item->created_at)->format('d M, Y') }}
                </a>
                @if ($item->library && $item->library->document)
                    <a href="{{ url('/hr/profileview/' . encrypt($employee->id)) . '#read-sign' }}" target="_blank"
                        class="btn btn-icon btn-sm h-auto btn-color-gray-500 btn-active-color-primary justify-content-end">
                        <i class="ki-duotone ki-exit-right-corner fs-2">
                            <span class="path1"></span><span class="path2"></span>
                        </i>
                    </a>
                @else
                <a href="{{ url('/hr/profileview/' . encrypt($employee->id)) . '#read-sign' }}" target="_blank"
                    class="btn btn-icon btn-sm h-auto btn-color-gray-500 btn-active-color-primary justify-content-end">
                    <i class="ki-duotone ki-exit-right-corner fs-2">
                        <span class="path1"></span><span class="path2"></span>
                    </i>
                </a>
                @endif
            </div>
            <div class="separator separator-dashed my-3"></div>
        @endif
    @endforeach
@endif
