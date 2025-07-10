@if (count($read_and_sign) == 0)
  <p class="text-muted fs-6 text-center">No records available</p>
@else
    @foreach ($read_and_sign as $item)
        @if ($item->library)
            <div class="d-flex align-items-center justify-content-between min-h-37px">
                <a href="{{ $item->library->document ? asset('storage/attachment/' .$item->library->document) : '#' }}"
                    class="text-dark fw-semibold fs-7 me-2" {{ $item->library->document ? 'download' : '' }}>
                    <img src="{{ asset('storage/attachment/no-images.jpg') }}" height="30px" width="30px">
                </a>
                <a href="{{ $item->library->document ? asset('storage/attachment/' . $item->library->document) : '#' }}"
                    class="text-dark fw-semibold fs-7 w-175px me-2 textWrap2" target="_black" title="{{ $item->library->name ?? 'Document' }}"
                    {{ $item->library->document ? 'download' : '' }}>
                    {{ $item->library->name ?? 'Document' }}
                </a>
                {{-- 'url' => url('/hr/profileview/' . encrypt($employee->id)) . '#read-sign', --}}

                {{-- <a class="text-dark fw-semibold fs-7 me-2 w-60px text-start textWrap2" title="{{ $item->library->type ?? 'Type' }}" style="cursor: pointer">
                    {{ $item->library->type ?? 'Type' }}
                </a> --}}

                <a class="text-dark fw-semibold fs-7 me-2 text-nowrap w-90px textWrap2">
                    {{ \Carbon\Carbon::parse($item->created_at)->format('d M, Y') }}
                </a>
                @if ($item->library && $item->library->document)
                    <a href="{{ url('/hr/profileview/' . encrypt($employee->id)) . '#read-sign' }}" target="_blank"
                        class="btn btn-icon btn-sm h-auto btn-color-gray-500 btn-active-color-primary w-25px">
                        <i class="ki-duotone ki-exit-right-corner fs-2">
                            <span class="path1"></span><span class="path2"></span>
                        </i>
                    </a>
                @else
                <a href="{{ url('/hr/profileview/' . encrypt($employee->id)) . '#read-sign' }}" target="_blank"
                    class="btn btn-icon btn-sm h-auto btn-color-gray-500 btn-active-color-primary w-25px">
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
