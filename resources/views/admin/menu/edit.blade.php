@extends('admin.layout')
@section('title', 'Edit Menu Item')
@section('heading', 'Edit Menu Item')

@section('content')
<div class="max-w-2xl">
    <a href="{{ route('admin.menu.index') }}" class="inline-flex items-center space-x-1 text-sm text-slate-500 hover:text-slate-700 mb-6">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
        <span>Back to Catalog</span>
    </a>

    @if($errors->any())
        <div class="mb-6 p-4 rounded-xl bg-rose-50 border border-rose-200 text-sm text-rose-800">
            <div class="font-bold mb-1">Please fix the following errors:</div>
            <ul class="list-disc list-inside space-y-0.5 text-xs">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.menu.update', $menuItem->id) }}" method="POST"
          class="bg-white rounded-2xl border border-slate-200 shadow-sm p-8 space-y-5">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-700 mb-1">Item Name <span class="text-rose-500">*</span></label>
                <input type="text" name="name" value="{{ old('name', $menuItem->name) }}" placeholder="e.g. Tapsilog Special"
                       class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('name') ? 'border-rose-400' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                @error('name')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-700 mb-1">Category <span class="text-rose-500">*</span></label>
                <select name="category_id"
                        class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('category_id') ? 'border-rose-400' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-blue-500 outline-none bg-white">
                    <option value="">— Select category —</option>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ old('category_id', $menuItem->category_id) == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                    @endforeach
                </select>
                @error('category_id')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-700 mb-1">Description</label>
            <textarea name="description" rows="2" placeholder="Short description..."
                      class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 outline-none resize-none">{{ old('description', $menuItem->description) }}</textarea>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-700 mb-1">Price (₱) <span class="text-rose-500">*</span></label>
                <input type="number" step="0.01" name="price" value="{{ old('price', $menuItem->price) }}"
                       class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('price') ? 'border-rose-400' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-blue-500 outline-none">
                @error('price')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase text-slate-700 mb-1">Stall Name</label>
                <input type="text" name="stall_name" value="{{ old('stall_name', $menuItem->stall_name) }}"
                       class="w-full px-4 py-2.5 rounded-xl border border-slate-300 text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            </div>
        </div>

        <div>
            <label class="block text-xs font-semibold uppercase text-slate-700 mb-1">Image URL</label>
            <input type="url" name="image_url" value="{{ old('image_url', $menuItem->image_url) }}"
                   class="w-full px-4 py-2.5 rounded-xl border {{ $errors->has('image_url') ? 'border-rose-400' : 'border-slate-300' }} text-sm focus:ring-2 focus:ring-blue-500 outline-none">
            @error('image_url')<p class="text-xs text-rose-600 mt-1">{{ $message }}</p>@enderror
        </div>

        <div class="flex items-center space-x-3">
            <input type="hidden" name="is_available" value="0">
            <input type="checkbox" name="is_available" value="1" id="is_available"
                   {{ old('is_available', $menuItem->is_available ? '1' : '0') == '1' ? 'checked' : '' }}
                   class="w-4 h-4 rounded border-slate-300 text-blue-600 focus:ring-blue-500">
            <label for="is_available" class="text-sm font-medium text-slate-700">Available for ordering</label>
        </div>

        <div class="flex items-center space-x-3 pt-2 border-t border-slate-100">
            <button type="submit"
                    class="px-6 py-2.5 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-sm font-bold shadow transition">
                Save Changes
            </button>
            <a href="{{ route('admin.menu.index') }}" class="px-6 py-2.5 rounded-xl border border-slate-300 text-slate-600 text-sm font-semibold hover:bg-slate-50 transition">
                Cancel
            </a>
        </div>
    </form>
</div>
@endsection
