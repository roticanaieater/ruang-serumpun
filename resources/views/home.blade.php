@extends('layouts.main')

@section('content')
    <x-home.hero />
    <x-home.sejarah />
    <x-home.budaya />
    <x-home.falsafah />
    <x-home.bergabung />
@endsection

@push('scripts')
    @vite('resources/js/pages/home.js')
@endpush