@extends('layouts.app')

@section('title', 'Beranda')

@section('hero')
    @include('home.banner')
@endsection

@section('content')
    @include('home.daftar-jadwal')
    @include('home.cara-pesan')
    @include('home.statistik')
    @include('home.kelas-armada')
    @include('home.popup-lokasi')
@endsection

@push('scripts')
    @include('home.script')
@endpush
