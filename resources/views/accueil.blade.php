@extends('layouts.app')

@section('content')

    @include('sections.hero')
    @include('sections.arguments')
    @include('sections.about')
    @include('sections.processus')
    @include('sections.services')
    @include('sections.controle')      {{-- Mécanique + Électrique (même place) --}}
    @include('sections.reservation')
    @include('sections.contact')

@endsection