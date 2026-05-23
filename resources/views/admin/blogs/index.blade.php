@extends('layouts.admin')
@section('title', 'Blog — Uhari')

@section('content')

    <div class="max-w-7xl mx-auto py-12">

        <div class="flex flex-col gap-6">
            <hr>
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-semibold text-gray-900">Blogs</h1>
                </div>
                <div class="flex items-center justify-end">
                    <a href="{{ route('admin.blogs.create') }}"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#223C51] text-white text-sm font-medium shadow-sm hover:bg-[#1c2f40] transition">
                        <i class="fa-solid fa-plus"></i>
                        Add Blog
                    </a>
                </div>
            </div>
            <hr>

            <div class="overflow-hidden rounded-lg border border-gray-200 bg-white shadow-sm">

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 text-sm text-left">
                        <thead class="bg-gray-50 text-xs uppercase tracking-wide text-gray-500">
                            <tr>
                                <th scope="col" class="px-6 py-4">#</th>
                                <th scope="col" class="px-6 py-4">Image</th>
                                <th scope="col" class="px-6 py-4">Title</th>
                                <th scope="col" class="px-6 py-4">Category</th>
                                <th scope="col" class="px-6 py-4">Type</th>
                                <th scope="col" class="px-6 py-4">Status</th>
                                <th scope="col" class="px-6 py-4">Uploaded</th>
                                <th scope="col" class="px-6 py-4 text-right">Actions</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200 bg-white">
                            @forelse($blogs as $blog)
                                <tr class="hover:bg-gray-50">
                                    <td class="whitespace-nowrap px-6 py-3 text-gray-600">
                                        {{ $loop->iteration + ($blogs->currentPage() - 1) * $blogs->perPage() }}</td>
                                    <td class="px-6 py-3">
                                        <div
                                            class="flex h-12 w-20 items-center justify-center overflow-hidden rounded-xl bg-gray-100">
                                            @if ($blog->featured_image)
                                                <img src="{{ asset('storage/' . $blog->featured_image) }}"
                                                    alt="{{ $blog->title }}" class="h-full w-full object-cover" />
                                            @else
                                                <span class="text-gray-400 text-xs">No image</span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="px-6 py-3 font-medium text-gray-900">{{ $blog->title }}</td>
                                    <td class="px-6 py-3 text-gray-600">{{ $blog->category?->name ?? 'Uncategorized' }}</td>
                                    <td class="px-6 py-3">
                                        <span
                                            class="inline-flex rounded-full px-3 py-1 text-xs font-semibold {{ $blog->type === 'free' ? 'bg-green-100 text-green-700' : 'bg-amber-100 text-amber-800' }}">
                                            {{ ucfirst($blog->type) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-3">

                                        <form action="{{ route('admin.blogs.change-status', $blog) }}" method="POST">

                                            @csrf
                                            @method('PATCH')

                                            <button type="button" data-status="{{ $blog->status }}"
                                                class="change-blog-status inline-flex rounded-full px-3 py-1 text-xs font-semibold cursor-pointer transition hover:scale-105
            {{ $blog->status === 'published' ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-700' }}">

                                                {{ ucfirst($blog->status) }}

                                            </button>

                                        </form>

                                    </td>
                                    <td class="px-6 py-3 text-gray-600">
                                        {{ $blog->created_at->diffForHumans(['short' => true, 'parts' => 1]) }}</td>
                                    <td class="px-6 py-3 text-right text-gray-500">
                                        <div class="inline-flex items-center gap-3">
                                            <a href="{{ route('admin.blogs.show', $blog) }}" class="text-blue-700"
                                                aria-label="View">
                                                <i class="fa-regular fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.blogs.edit', $blog) }}" class="text-yellow-700"
                                                aria-label="Edit">
                                                <i class="fa-regular fa-pen-to-square"></i>
                                            </a>
                                            <form action="{{ route('admin.blogs.destroy', $blog) }}" method="POST"
                                                onsubmit="return confirm('Delete this blog?');" class="inline-block">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="text-gray-400 text-red-500"
                                                    aria-label="Delete">
                                                    <i class="fa-regular fa-trash-can"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-8 text-center text-gray-500">No blog posts found.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        {{-- Custom Pagination --}}
        @if ($blogs->hasPages())
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex flex-col items-center gap-4">

                <nav aria-label="Page navigation"
                    class="bg-white rounded-full shadow-md border border-gray-200 px-3 py-2 flex items-center gap-2">

                    {{-- Previous --}}
                    @if ($blogs->onFirstPage())
                        <span
                            class="w-8 h-8 flex items-center justify-center rounded-full text-gray-400 opacity-30 cursor-not-allowed">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                            </svg>
                        </span>
                    @else
                        <a href="{{ $blogs->previousPageUrl() }}"
                            class="w-8 h-8 flex items-center justify-center rounded-full text-gray-500 hover:bg-gray-100 hover:text-[#2A4860] transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                            </svg>
                        </a>
                    @endif

                    {{-- Page Numbers --}}
                    <div class="flex items-center gap-1">

                        @foreach ($blogs->links()->elements[0] ?? [] as $page => $url)
                            @if ($page == $blogs->currentPage())
                                <span
                                    class="w-8 h-8 flex items-center justify-center rounded-full bg-[#2A4860] text-white text-sm font-semibold shadow-md scale-110">
                                    {{ $page }}
                                </span>
                            @else
                                <a href="{{ $url }}"
                                    class="w-8 h-8 flex items-center justify-center rounded-full text-sm font-semibold text-gray-600 hover:bg-gray-100 hover:text-[#2A4860] transition-all duration-200">
                                    {{ $page }}
                                </a>
                            @endif
                        @endforeach

                    </div>

                    {{-- Next --}}
                    @if ($blogs->hasMorePages())
                        <a href="{{ $blogs->nextPageUrl() }}"
                            class="w-8 h-8 flex items-center justify-center rounded-full text-gray-500 hover:bg-gray-100 hover:text-[#2A4860] transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                            </svg>
                        </a>
                    @else
                        <span
                            class="w-8 h-8 flex items-center justify-center rounded-full text-gray-400 opacity-30 cursor-not-allowed">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5" />
                            </svg>
                        </span>
                    @endif

                </nav>

                {{-- Showing Results --}}
                <span class="text-xs font-medium text-gray-400">
                    Showing
                    <span class="text-gray-600">{{ $blogs->firstItem() ?? 0 }}</span>
                    -
                    <span class="text-gray-600">{{ $blogs->lastItem() ?? 0 }}</span>
                    of
                    <span class="text-gray-600">{{ $blogs->total() }}</span>
                    blogs
                </span>

            </div>
        @endif
    </div>

@endsection
