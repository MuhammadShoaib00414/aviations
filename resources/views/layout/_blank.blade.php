@extends('layout.master')

@section('content')
    <div style="background-color: #294763;">
        <div class="container position-relative z-index-1 d-flex justify-content-center flex-center text-center align-items-center" style="min-height: 100vh;">
            {{ $slot }}
        </div>
    </div>
@endsection
