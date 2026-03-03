@extends('Admin.master')
@section('title', 'Edit Advertisement')

@section('content')
<div class="p-6 lg:p-8">
    {{-- Header --}}
    <div class="flex items-center gap-4 mb-6">
        <a href="{{ route('advertisement_list') }}" 
           class="p-2 text-gray-400 hover:text-gray-600 hover:bg-gray-100 rounded-xl transition-colors">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/></svg>
        </a>
        <div>
            <h1 class="text-2xl font-bold text-gray-900">Edit Advertisement</h1>
            <p class="text-sm text-gray-500 mt-1">Update the advertisement details</p>
        </div>
    </div>

    {{-- Form --}}
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gradient-to-r from-indigo-50 to-purple-50">
            <h2 class="font-semibold text-gray-800 flex items-center gap-2">
                <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                Advertisement Details
            </h2>
        </div>
        <form action="{{ route('advertisement_update') }}" method="POST" enctype="multipart/form-data" class="p-6">
            @csrf
            <input type="hidden" name="id" value="{{ $advertisement->id }}">
            
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                {{-- Current Image + Upload --}}
                <div class="lg:col-span-2">
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Advertisement Image</label>
                    
                    {{-- Current Image --}}
                    <div class="mb-4 p-4 bg-gray-50 rounded-xl border border-gray-200">
                        <p class="text-xs font-medium text-gray-500 mb-2">Current Image:</p>
                        <img loading="lazy" src="{{ asset('Uploads/' . $advertisement->image_path) }}" 
                             alt="{{ $advertisement->title }}" 
                             class="max-h-40 rounded-lg shadow-md"
                             onerror="this.src='{{ asset('idcard/no-image.png') }}'">
                    </div>
                    
                    <div class="relative border-2 border-dashed border-gray-200 rounded-xl hover:border-indigo-300 transition-colors bg-gray-50/50 p-8" 
                         x-data="{ isDragging: false, preview: null }"
                         @dragover.prevent="isDragging = true"
                         @dragleave.prevent="isDragging = false"
                         @drop.prevent="isDragging = false; $refs.fileInput.files = $event.dataTransfer.files; preview = URL.createObjectURL($event.dataTransfer.files[0])"
                         :class="{ 'border-indigo-500 bg-indigo-50/50': isDragging }">
                        <input type="file" name="image" id="image" accept="image/*"
                               class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10"
                               x-ref="fileInput"
                               @change="preview = $event.target.files[0] ? URL.createObjectURL($event.target.files[0]) : null">
                        <div class="text-center" x-show="!preview">
                            <svg class="w-12 h-12 text-gray-400 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                            <p class="text-sm text-gray-600 font-medium">Upload new image (optional)</p>
                            <p class="text-xs text-gray-400 mt-1">Drag & drop or click to browse (JPG, PNG, WEBP - Max 5MB)</p>
                        </div>
                        <div x-show="preview" class="relative">
                            <img :src="preview" class="max-h-48 mx-auto rounded-lg shadow-md">
                            <button type="button" @click.prevent="preview = null; $refs.fileInput.value = ''" 
                                    class="absolute top-2 right-2 p-1.5 bg-red-500 text-white rounded-lg hover:bg-red-600 transition-colors">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/></svg>
                            </button>
                        </div>
                    </div>
                    @error('image')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Title --}}
                <div>
                    <label for="title" class="block text-sm font-semibold text-gray-700 mb-2">Title (Optional)</label>
                    <input type="text" name="title" id="title" value="{{ old('title', $advertisement->title) }}"
                           class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all text-sm"
                           placeholder="Enter advertisement title">
                    @error('title')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Link URL --}}
                <div>
                    <label for="link_url" class="block text-sm font-semibold text-gray-700 mb-2">Link URL (Optional)</label>
                    <input type="url" name="link_url" id="link_url" value="{{ old('link_url', $advertisement->link_url) }}"
                           class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all text-sm"
                           placeholder="https://example.com">
                    @error('link_url')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Description --}}
                <div class="lg:col-span-2">
                    <label for="description" class="block text-sm font-semibold text-gray-700 mb-2">Description (Optional)</label>
                    <textarea name="description" id="description" rows="3"
                              class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all text-sm resize-none"
                              placeholder="Brief description of the advertisement">{{ old('description', $advertisement->description) }}</textarea>
                    @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Order --}}
                <div>
                    <label for="order" class="block text-sm font-semibold text-gray-700 mb-2">Display Order</label>
                    <input type="number" name="order" id="order" value="{{ old('order', $advertisement->order) }}" min="0"
                           class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all text-sm"
                           placeholder="0">
                    <p class="text-xs text-gray-400 mt-1">Lower numbers appear first</p>
                    @error('order')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- Active Status --}}
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">Status</label>
                    <label class="relative inline-flex items-center cursor-pointer">
                        <input type="checkbox" name="is_active" value="1" {{ $advertisement->is_active ? 'checked' : '' }} class="sr-only peer">
                        <div class="w-11 h-6 bg-gray-200 peer-focus:outline-none peer-focus:ring-4 peer-focus:ring-indigo-300 rounded-full peer peer-checked:after:translate-x-full peer-checked:after:border-white after:content-[''] after:absolute after:top-[2px] after:left-[2px] after:bg-white after:border-gray-300 after:border after:rounded-full after:h-5 after:w-5 after:transition-all peer-checked:bg-indigo-600"></div>
                        <span class="ml-3 text-sm font-medium text-gray-700">Active</span>
                    </label>
                </div>

                {{-- Start Date --}}
                <div>
                    <label for="start_date" class="block text-sm font-semibold text-gray-700 mb-2">Start Date (Optional)</label>
                    <input type="date" name="start_date" id="start_date" 
                           value="{{ old('start_date', $advertisement->start_date ? $advertisement->start_date->format('Y-m-d') : '') }}"
                           class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all text-sm">
                    <p class="text-xs text-gray-400 mt-1">Leave empty to show immediately</p>
                    @error('start_date')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                {{-- End Date --}}
                <div>
                    <label for="end_date" class="block text-sm font-semibold text-gray-700 mb-2">End Date (Optional)</label>
                    <input type="date" name="end_date" id="end_date" 
                           value="{{ old('end_date', $advertisement->end_date ? $advertisement->end_date->format('Y-m-d') : '') }}"
                           class="w-full px-4 py-2.5 bg-gray-50 border border-gray-200 rounded-xl focus:ring-2 focus:ring-indigo-500 focus:border-transparent transition-all text-sm">
                    <p class="text-xs text-gray-400 mt-1">Leave empty to show indefinitely</p>
                    @error('end_date')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            {{-- Submit Button --}}
            <div class="flex items-center justify-end gap-4 mt-8 pt-6 border-t border-gray-100">
                <a href="{{ route('advertisement_list') }}" 
                   class="px-5 py-2.5 text-gray-600 hover:text-gray-800 font-medium rounded-xl hover:bg-gray-100 transition-colors">
                    Cancel
                </a>
                <button type="submit" 
                        class="px-6 py-2.5 bg-gradient-to-r from-indigo-600 to-purple-600 text-white font-semibold rounded-xl shadow-lg shadow-indigo-500/25 hover:shadow-xl hover:shadow-indigo-500/30 transition-all duration-200 hover:-translate-y-0.5">
                    Update Advertisement
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
