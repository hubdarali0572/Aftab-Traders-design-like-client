@extends('layout.master')

@section('title', 'Dashboard')

@section('content')
    @include('includes.messages')
    @include('includes.users-management-modal')
    @include('includes.change-password-card')
    @include('includes.profile-card')
@endsection
