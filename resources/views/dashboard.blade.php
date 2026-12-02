@extends('layout.master')

@section('title', 'Dashboard')

@section('content')
    @if (session('active_form') !== 'users_management')
        @include('includes.messages')
    @endif
    @if (auth()->user()->hasModule('Add New Users'))
        @include('includes.users-management-modal')
    @endif
    @include('includes.change-password-card')
    @include('includes.profile-card')
@endsection
