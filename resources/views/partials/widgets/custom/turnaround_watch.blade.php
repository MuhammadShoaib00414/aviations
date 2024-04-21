<x-fullscreen-layout>
    @section('title')
        Turnaround Watch
    @endsection
    @section('breadcrumbs')
        {{-- {{ Breadcrumbs::render('turnaround_watch') }} --}}
    @endsection
    <link rel="stylesheet" href="{{ asset('assets/css/custom.mini.css') }}">
    <link href="https://maxcdn.bootstrapcdn.com/font-awesome/4.3.0/css/font-awesome.min.css" rel="stylesheet">
    <div class="row g-5 g-xl-10 mb-5 mb-xl-10">
        <div class="col-md-12 col-lg-12 col-xl-12 col-xxl-12 mb-md-5 mb-xl-12 clearfix">
            <div class="card">
                <div class="card-body">
                    @include('partials/widgets/custom/turnaround_watch_details')
                </div>
            </div>
        </div>
    </div>
</x-fullscreen-layout>
