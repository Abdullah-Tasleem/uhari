@extends('layouts.admin')
@section('title', 'Add New Blog')

@section('content')

    <div x-data="summernoteEditor()" x-init="init()" class="">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold text-gray-800">Add New Blog</h1>
            <a href="{{ route('admin.blogs.index') }}"
                class="inline-flex items-center gap-1.5 text-sm text-gray-500 border border-gray-200 px-3 py-1.5 rounded-lg hover:bg-gray-50 transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back
            </a>
        </div>

        <form method="POST" action="{{ route('admin.blogs.store') }}" enctype="multipart/form-data">
            @csrf

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- LEFT COLUMN --}}
                <div class="space-y-5">

                    {{-- Featured Image --}}
                    <div x-data="imagePreview()" class="bg-white rounded-xl border border-gray-200 p-5">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Featured Image</label>
                        <div class="w-full aspect-video rounded-lg border-2 border-dashed border-gray-200 bg-gray-50
                    flex flex-col items-center justify-center cursor-pointer hover:border-indigo-300 transition mb-3"
                            @click="$refs.fileInput.click()">
                            <template x-if="previewUrl">
                                <img :src="previewUrl" class="w-full h-full object-cover rounded-lg">
                            </template>
                            <template x-if="!previewUrl">
                                <div class="flex flex-col items-center">
                                    <svg class="w-8 h-8 text-gray-300 mb-2" fill="none" stroke="currentColor"
                                        viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                            d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                    <p class="text-xs text-gray-400">Click to upload image</p>
                                </div>
                            </template>
                        </div>
                        <input type="file" name="featured_image" accept="image/*" class="hidden" x-ref="fileInput"
                            @change="handleFileChange">
                    </div>

                    {{-- Status --}}
                    <div class="bg-white rounded-xl border border-gray-200 p-5">
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">Status</label>
                        <select name="status" id="status"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                            @foreach (['published' => 'Published', 'draft' => 'Draft', 'archived' => 'Archived'] as $value => $label)
                                <option value="{{ $value }}"
                                    {{ old('status', 'draft') === $value ? 'selected' : '' }}>
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Category --}}
                    <div class="bg-white rounded-xl border border-gray-200 p-5">
                        <label for="blog_category_id" class="block text-sm font-medium text-gray-700 mb-2">Category</label>
                        <select name="blog_category_id" id="blog_category_id"
                            class="w-full border border-gray-200 rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                            <option value="">Select Category</option>
                            @foreach ($categories as $category)
                                {{-- Parent category — selectable, bold styling via data attribute --}}
                                <option value="{{ $category->id }}" data-type="parent"
                                    style="font-weight: 600; color: #1e293b;"
                                    {{ old('blog_category_id') == $category->id ? 'selected' : '' }}>
                                     {{ $category->name }}
                                </option>

                                @foreach ($category->children as $child)
                                    <option value="{{ $child->id }}" data-type="child" style="color: #475569;"
                                        {{ old('blog_category_id') == $child->id ? 'selected' : '' }}>
                                        &nbsp;&nbsp;&nbsp;└─ {{ $child->name }}
                                    </option>
                                @endforeach
                            @endforeach
                        </select>
                    </div>

                    {{-- Tags --}}
                    <div class="bg-white rounded-xl border border-gray-200 p-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tags</label>

                        <select id="tags" name="tags[]" multiple placeholder="Select tags...">
                            @foreach ($tags as $tag)
                                <option value="{{ $tag->id }}"
                                    {{ in_array($tag->id, old('tags', [])) ? 'selected' : '' }}>
                                    {{ $tag->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- Blog Type --}}
                    <div class="bg-white rounded-xl border border-gray-200 p-5">
                        <label class="block text-sm font-medium text-gray-700 mb-3">Blog Type</label>
                        <div class="flex gap-6">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="type" value="free"
                                    class="text-indigo-500 focus:ring-indigo-300"
                                    {{ old('type', 'free') === 'free' ? 'checked' : '' }}>
                                <span class="text-sm text-gray-700">Free</span>
                            </label>
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="radio" name="type" value="premium"
                                    class="text-indigo-500 focus:ring-indigo-300"
                                    {{ old('type', 'free') === 'premium' ? 'checked' : '' }}>
                                <span class="text-sm text-gray-700">Premium</span>
                            </label>
                        </div>
                    </div>

                </div>

                {{-- RIGHT COLUMN --}}
                <div class="lg:col-span-2 space-y-5">

                    {{-- Blog Title --}}
                    <div class="bg-white rounded-xl border border-gray-200 p-5">
                        <label for="title" class="block text-sm font-medium text-gray-700 mb-2">
                            Blog Title <span class="text-red-400">*</span>
                        </label>
                        <input type="text" name="title" id="title" value="{{ old('title') }}"
                            placeholder="Enter blog title"
                            class="w-full border {{ $errors->has('title') ? 'border-red-400' : 'border-gray-200' }} rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        @if ($errors->has('title'))
                            <p class="mt-2 text-sm text-red-600">{{ $errors->first('title') }}</p>
                        @endif
                    </div>

                    {{-- Slug --}}
                    <div class="bg-white rounded-xl border border-gray-200 p-5">
                        <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">Slug</label>
                        <input type="text" name="slug" id="slug" required value="{{ old('slug') }}"
                            placeholder="Enter slug"
                            class="w-full border {{ $errors->has('slug') ? 'border-red-400' : 'border-gray-200' }} rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300">
                        @if ($errors->has('slug'))
                            <p class="mt-2 text-sm text-red-600">{{ $errors->first('slug') }}</p>
                        @endif
                    </div>

                    {{-- Short Description --}}
                    <div class="bg-white rounded-xl border border-gray-200 p-5">
                        <label for="short_description" class="block text-sm font-medium text-gray-700 mb-2">Short
                            Description</label>
                        <textarea name="short_description" id="short_description" rows="3" placeholder="Brief summary of the blog..."
                            class="w-full border {{ $errors->has('short_description') ? 'border-red-400' : 'border-gray-200' }} rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 resize-none">{{ old('short_description') }}</textarea>
                        @if ($errors->has('short_description'))
                            <p class="mt-2 text-sm text-red-600">{{ $errors->first('short_description') }}</p>
                        @endif
                    </div>

                    {{-- Content --}}
                    <div class="bg-white rounded-xl border border-gray-200 p-5">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Content</label>
                        <textarea name="content" id="summernote">{{ old('content') }}</textarea>
                        @if ($errors->has('content'))
                            <p class="mt-2 text-sm text-red-600">{{ $errors->first('content') }}</p>
                        @endif
                    </div>

                    {{-- Meta Description --}}
                    <div class="bg-white rounded-xl border border-gray-200 p-5">
                        <label for="meta_description" class="block text-sm font-medium text-gray-700 mb-2">Meta
                            Description (SEO)</label>
                        <textarea name="meta_description" id="meta_description" rows="3"
                            placeholder="Meta description for search engines..."
                            class="w-full border {{ $errors->has('meta_description') ? 'border-red-400' : 'border-gray-200' }} rounded-lg px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-indigo-300 resize-none">{{ old('meta_description') }}</textarea>
                        @if ($errors->has('meta_description'))
                            <p class="mt-2 text-sm text-red-600">{{ $errors->first('meta_description') }}</p>
                        @endif
                    </div>

                    {{-- Actions --}}
                    <div class="flex items-center justify-end gap-3 pb-4">
                        <a href="{{ route('admin.blogs.index') }}"
                            class="px-5 py-2 text-sm text-gray-600 border border-gray-200 rounded-lg hover:bg-gray-50 transition">
                            Back
                        </a>
                        <button type="submit"
                            class="px-6 py-2 bg-[#1e2d40] hover:bg-[#2a3d52] text-white text-sm font-medium rounded-lg transition">
                            Save
                        </button>
                    </div>

                </div>
        </form>
    </div>

@endsection
