@extends('layouts.admin')

@section('title', 'Blog Details')

@section('content')

<div class="space-y-6">

    {{-- Header --}}
    <div class="flex items-center justify-between">
        <h1 class="text-3xl font-bold text-[#1e3551]">
            Blog Details
        </h1>

        <a href="{{ route('admin.blogs.index') }}"
            class="px-5 py-2 bg-gray-100 hover:bg-gray-200 text-gray-700 text-sm font-medium rounded-xl transition">
            Back
        </a>
    </div>

    {{-- Main Card --}}
    <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden">

        <div class="grid grid-cols-1 lg:grid-cols-2">

            {{-- LEFT SIDE --}}
            <div class="p-6 border-r border-gray-200">

                {{-- Main Image --}}
                <div>
                    <p class="text-xs font-semibold tracking-widest text-gray-400 uppercase mb-4">
                        Image Preview
                    </p>

                    <div
                        class="w-full h-[430px] bg-gray-100 rounded-2xl overflow-hidden border border-gray-200 shadow-sm">

                        @if($blog->featured_image)
                            <img
                                src="{{ asset('storage/' . $blog->featured_image) }}"
                                alt="{{ $blog->title }}"
                                class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-gray-400">
                                No Image
                            </div>
                        @endif

                    </div>
                </div>

                {{-- Small Preview Images --}}
                <div class="mt-8">

                    <div class="flex items-center gap-4">

                        {{-- Active Image --}}
                        <div
                            class="w-24 h-24 rounded-2xl border-[3px] border-[#1e3551] p-1 bg-white shadow-sm">

                            @if($blog->featured_image)
                                <img
                                    src="{{ asset('storage/' . $blog->featured_image) }}"
                                    class="w-full h-full object-cover rounded-xl">
                            @endif

                        </div>

                    </div>

                    <p class="text-xs text-gray-400 mt-4 text-center">
                        Click any image to preview
                    </p>
                </div>

            </div>

            {{-- RIGHT SIDE --}}
            <div class="p-6">

                {{-- Blog Title --}}
                <h2 class="text-3xl font-bold text-gray-800 mb-6">
                    {{ $blog->title }}
                </h2>

                {{-- Headline --}}
                <div class="bg-gray-50 rounded-2xl p-5 border border-gray-100 mb-6">
                    <p class="text-xs font-semibold uppercase tracking-wider text-gray-400 mb-2">
                        Headline
                    </p>

                    <p class="text-gray-700 text-sm leading-relaxed">
                        {{ $blog->short_description ?? 'No short description available.' }}
                    </p>
                </div>

                {{-- Details Card --}}
                <div class="bg-gray-50 rounded-2xl border border-gray-100 overflow-hidden">

                    {{-- Status --}}
                    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200">
                        <span class="text-gray-500 text-sm">Status</span>

                        <span class="px-4 py-1 rounded-full text-xs font-semibold
                            {{ $blog->status == 'published'
                                ? 'bg-green-100 text-green-700'
                                : ($blog->status == 'draft'
                                    ? 'bg-yellow-100 text-yellow-700'
                                    : 'bg-red-100 text-red-700') }}">
                            {{ ucfirst($blog->status) }}
                        </span>
                    </div>

                    {{-- Category --}}
                    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200">
                        <span class="text-gray-500 text-sm">Category</span>

                        <span class="font-semibold text-gray-700 text-sm">
                            {{ $blog->category->name ?? 'N/A' }}
                        </span>
                    </div>

                    {{-- Type --}}
                    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200">
                        <span class="text-gray-500 text-sm">Blog Type</span>

                        <span class="px-3 py-1 bg-white border border-gray-200 rounded-full text-xs font-semibold text-gray-700">
                            {{ ucfirst($blog->type) }}
                        </span>
                    </div>

                    {{-- Slug --}}
                    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200">
                        <span class="text-gray-500 text-sm">Slug</span>

                        <span class="font-semibold text-[#1e3551] text-sm">
                            {{ $blog->slug }}
                        </span>
                    </div>

                    {{-- Author --}}
                    <div class="flex items-center justify-between px-5 py-4 border-b border-gray-200">
                        <span class="text-gray-500 text-sm">Author</span>

                        <span class="font-semibold text-gray-700 text-sm">
                            {{ $blog->author->first_name ?? 'Unknown' }}
                        </span>
                    </div>

                    {{-- Created --}}
                    <div class="flex items-center justify-between px-5 py-4">
                        <span class="text-gray-500 text-sm">Uploaded</span>

                        <span
                            class="px-3 py-1 bg-white border border-gray-200 rounded-full text-xs font-semibold text-gray-500">
                            {{ $blog->created_at->diffForHumans() }}
                        </span>
                    </div>

                </div>

                {{-- Tags --}}
                @if($blog->tags->count())
                <div class="mt-6">
                    <p class="text-sm font-semibold text-gray-700 mb-3">
                        Tags
                    </p>

                    <div class="flex flex-wrap gap-2">
                        @foreach($blog->tags as $tag)
                            <span
                                class="px-4 py-2 bg-[#eef3f8] text-[#1e3551] text-xs font-medium rounded-full">
                                {{ $tag->name }}
                            </span>
                        @endforeach
                    </div>
                </div>
                @endif

            </div>

        </div>

        {{-- Description --}}
        <div class="border-t border-gray-200 p-6">

            <h3 class="text-2xl font-bold text-gray-800 mb-5">
                Description
            </h3>

            <div class="prose max-w-none text-gray-700 leading-8">
                {!! $blog->content !!}
            </div>

        </div>

    </div>

</div>

@endsection