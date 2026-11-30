@extends('layouts.main')
<x-hero></x-hero>
<x-sejarah></x-sejarah>
<x-budaya></x-budaya>
<x-bergabung></x-bergabung>
@section('content')
@endsection

@push('scripts')
    @vite('resources/js/pages/home.js')
@endpush