@extends('layouts.app')
@section('title', 'Data Barang')
@section('barang-active', 'active')
@section('content')
    @livewire('superadmin.barang.index')
@endsection