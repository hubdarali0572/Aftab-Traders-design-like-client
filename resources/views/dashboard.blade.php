@extends('layout.master')

@section('title', 'Dashboard')

@section('content')
    @if (session('active_form') !== 'users_management')
        @include('includes.messages')
    @endif
    @include('includes.users-management-modal')
    @include('includes.change-password-card')
    @include('includes.profile-card')
@endsection
