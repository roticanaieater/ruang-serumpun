@extends('layouts.main')

@section('content')
    <x-hero />
    <x-sejarah />
    <x-budaya />
    <x-bergabung />
@endsection

@push('scripts')
    @vite('resources/js/pages/home.js')
@endpush