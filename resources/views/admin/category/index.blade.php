@extends('layouts.admin')
@section('title', 'Categories')

@section('content')
    <div class="mx-auto max-w-7xl py-2" x-data="categoryModal">
        <div class="flex flex-col gap-6">
            <div class="flex flex-col gap-4 px-4 py-2 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-900">Categories</h2>
                </div>
                <button @click="openCreateModal()"
                    class="inline-flex items-center gap-2 px-4 py-2 rounded-lg bg-[#223C51] text-white text-sm font-medium shadow-sm hover:bg-[#1c2f40] transition">
                    Add Category
                </button>
            </div>
            <hr>

            @if (session('success'))
                <div id="successMessage"
                    class="rounded-3xl border border-emerald-200 bg-emerald-50 px-4 py-4 text-emerald-800 shadow-sm">
                    <div class="flex items-center justify-between gap-4">
                        <p class="text-sm">{{ session('success') }}</p>
                        <button type="button"
                            class="rounded-full bg-emerald-100 px-2 py-1 text-sm font-semibold text-emerald-700 hover:bg-emerald-200"
                            onclick="document.getElementById('successMessage').remove()">×</button>
                    </div>
                </div>
            @endif

            <div class="overflow-hidden rounded-lg border border-slate-200 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-slate-200 text-sm">
                    <thead class="bg-slate-50">
                        <tr>
                            <th class="px-4 py-3 text-left font-semibold uppercase tracking-wide text-slate-600">#</th>
                            <th class="px-4 py-3 text-left font-semibold uppercase tracking-wide text-slate-600">Name</th>
                            <th class="px-4 py-3 text-left font-semibold uppercase tracking-wide text-slate-600">Parent</th>
                            <th class="px-4 py-3 text-center font-semibold uppercase tracking-wide text-slate-600">Actions
                            </th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        @forelse ($categories as $category)
                            <tr class="hover:bg-slate-50">
                                <td class="whitespace-nowrap px-4 py-4 text-slate-900">
                                    {{ $loop->iteration + ($categories->currentPage() - 1) * $categories->perPage() }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-4 text-slate-900">{{ $category->name }}</td>
                                <td class="whitespace-nowrap px-4 py-4 text-slate-500">
                                    {{ $category->parent?->name ?? '—' }}
                                </td>
                                <td class="whitespace-nowrap px-4 py-4">
                                    <div class="flex flex-wrap items-center justify-center gap-2">
                                        <button
                                            @click="openEditModal(
                                                {{ $category->id }},
                                                '{{ addslashes($category->name) }}',
                                                {{ $category->parent_id ?? 'null' }}
                                            )"
                                            class="text-yellow-700" aria-label="Edit">
                                            <i class="fa-regular fa-pen-to-square"></i>
                                        </button>
                                        <form method="POST" action="{{ route('admin.categories.destroy', $category->id) }}"
                                            class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="text-red-500" aria-label="Delete">
                                                <i class="fa-regular fa-trash-can"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-4 py-8 text-center text-sm text-slate-500">No categories found.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- ADD: The modal --}}
            <div x-show="showModal" class="fixed inset-0 flex items-center justify-center bg-black/50 z-50" x-cloak
                style="display: none;">
                <div class="bg-white w-full max-w-md rounded-xl shadow-xl p-6" @click.stop @click.away="closeModal()">

                    <div class="flex items-center justify-between mb-4">
                        <h2 class="text-xl font-semibold text-slate-800" x-text="modalTitle"></h2>
                        <button @click="closeModal()" class="text-gray-500 hover:text-black text-xl">✕</button>
                    </div>

                    <form :action="formAction" method="POST">
                        @csrf
                        <template x-if="isEdit">
                            <input type="hidden" name="_method" value="PUT">
                        </template>

                        {{-- Name field --}}
                        <div class="mb-4">
                            <label class="text-sm text-gray-600">Name</label>
                            <input type="text" name="name" x-model="name"
                                class="w-full mt-2 rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-indigo-200"
                                required>
                        </div>

                        {{-- Parent Category dropdown --}}
                        <div class="mb-4">
                            <label class="text-sm text-gray-600">Parent Category</label>
                            <select name="parent_id" x-model="parentId"
                                class="w-full mt-2 rounded-lg border border-gray-300 px-4 py-2 focus:ring-2 focus:ring-indigo-200">
                                <option value="">None</option>
                                @foreach ($allCategories as $cat)
                                    <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="flex justify-end gap-3 mt-6">
                            <button type="button" @click="closeModal()"
                                class="px-4 py-2 bg-gray-100 rounded-lg hover:bg-gray-200">
                                Cancel
                            </button>
                            <button type="submit" class="px-5 py-2 bg-[#223C51] text-white rounded-lg hover:bg-[#1c2f40]">
                                Save
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            {{-- END modal --}}

        </div>
        {{-- Custom Pagination --}}
        @if ($categories->hasPages())
            <div class="bg-gray-50 px-6 py-4 border-t border-gray-200 flex flex-col items-center gap-4">

                <nav aria-label="Page navigation"
                    class="bg-white rounded-full shadow-md border border-gray-200 px-3 py-2 flex items-center gap-2">

                    {{-- Previous --}}
                    @if ($categories->onFirstPage())
                        <span
                            class="w-8 h-8 flex items-center justify-center rounded-full text-gray-400 opacity-30 cursor-not-allowed">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                            </svg>
                        </span>
                    @else
                        <a href="{{ $categories->previousPageUrl() }}"
                            class="w-8 h-8 flex items-center justify-center rounded-full text-gray-500 hover:bg-gray-100 hover:text-[#2A4860] transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5" />
                            </svg>
                        </a>
                    @endif

                    {{-- Page Numbers --}}
                    <div class="flex items-center gap-1">

                        @foreach ($categories->links()->elements[0] ?? [] as $page => $url)
                            @if ($page == $categories->currentPage())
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
                    @if ($categories->hasMorePages())
                        <a href="{{ $categories->nextPageUrl() }}"
                            class="w-8 h-8 flex items-center justify-center rounded-full text-gray-500 hover:bg-gray-100 hover:text-[#2A4860] transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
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
                    <span class="text-gray-600">{{ $categories->firstItem() ?? 0 }}</span>
                    -
                    <span class="text-gray-600">{{ $categories->lastItem() ?? 0 }}</span>
                    of
                    <span class="text-gray-600">{{ $categories->total() }}</span>
                    categories
                </span>

            </div>
        @endif
    </div>
@endsection
