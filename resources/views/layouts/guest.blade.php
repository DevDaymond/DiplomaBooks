@extends('layouts.base')

@section('body-class', 'min-h-screen bg-slate-50 text-slate-800 antialiased')

@section('body')
    {{ $slot }}
@endsection
