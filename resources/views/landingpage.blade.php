@extends('layouts.app')

@section('page', 'home')

@section('content')

@include('homepage.hero')
@include('homepage.programsoffered')
{{-- @include('homepage.campusfacilities') --}}
{{-- @include('homepage.spccbugle') --}}
@include('homepage.whychoosespcc')



@endsection

