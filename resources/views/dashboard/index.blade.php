@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-6">Dashboard</h1>
        <div class="bg-white overflow-hidden shadow-sm rounded-lg p-6">
            <p class="text-gray-600">Welcome, {{ Auth::user()->name }}!</p>
            <p class="mt-4">
                <a href="{{ url('/customers') }}" class="text-blue-600 hover:underline">Manage Customers</a>
            </p>
        </div>
    </div>
@endsection
