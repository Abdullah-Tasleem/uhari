@extends('layouts.admin')
@section('title', 'Admin Dashboard')
@section('content')

    {{-- Page Heading --}}
    <div class="mb-6">
        <h1 class="text-2xl sm:text-3xl font-bold text-[#2A4860]">Dashboard Overview</h1>
        <hr class="mt-4 border-gray-200">
    </div>

    {{-- Stats Cards --}}
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">

        {{-- Total Users --}}
        <div
            class="bg-white rounded-2xl p-6 shadow-[0_2px_10px_-3px_rgba(6,81,237,0.1)] border border-gray-100 hover:shadow-lg transition-all duration-300 group">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Trove Items</p>
                    <h3 class="text-3xl font-bold text-gray-900 group-hover:text-blue-600 transition-colors">
                        0
                    </h3>
                </div>
                <div
                    class="w-12 h-12 rounded-full bg-blue-50 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-shopping-cart text-xl text-blue-600"></i>
                </div>
            </div>
        </div>

        {{-- Trove Items --}}
        <div role="button" tabindex="0" @click="navigate('whispers')" @keydown.enter="navigate('whispers')"
            class="bg-white rounded-2xl p-6 shadow-[0_2px_10px_-3px_rgba(6,81,237,0.1)] border border-gray-100 hover:shadow-lg transition-all duration-300 group cursor-pointer">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-medium text-gray-500 mb-1">Total Whispers</p>
                    <h3 class="text-3xl font-bold text-gray-900 group-hover:text-indigo-600 transition-colors">
                        0
                    </h3>
                </div>
                <div
                    class="w-12 h-12 rounded-full bg-indigo-50 flex items-center justify-center group-hover:scale-110 transition-transform duration-300">
                    <i class="fas fa-comment-dots text-xl text-indigo-600"></i>
                </div>
            </div>
        </div>

    </div>

@endsection
