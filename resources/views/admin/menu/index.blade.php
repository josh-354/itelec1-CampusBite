@extends('admin.layout')
@section('title', 'Menu Catalog')
@section('heading', 'Menu Catalog — CRUD')

@section('content')
<div class="flex items-center justify-between mb-6">
    <p class="text-sm text-slate-500">{{ $menuItems->count() }} item(s) in catalog</p>
    <a href="{{ route('admin.menu.create') }}"
       class="inline-flex items-center space-x-2 px-4 py-2 rounded-xl bg-blue-700 hover:bg-blue-800 text-white text-sm font-bold shadow transition">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
        <span>Add Menu Item</span>
    </a>
</div>

<div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50 border-b border-slate-200 text-xs uppercase text-slate-500 font-semibold">
            <tr>
                <th class="px-5 py-3 text-left">Item</th>
                <th class="px-5 py-3 text-left">Category</th>
                <th class="px-5 py-3 text-right">Price</th>
                <th class="px-5 py-3 text-center">Available</th>
                <th class="px-5 py-3 text-right">Actions</th>
            </tr>
        </thead>
        <tbody class="divide-y divide-slate-100">
            @forelse($menuItems as $item)
            <tr class="hover:bg-slate-50 transition">
                <td class="px-5 py-3">
                    <div class="flex items-center space-x-3">
                        <img src="{{ $item->image_url }}" alt="{{ $item->name }}" class="w-10 h-10 rounded-lg object-cover flex-shrink-0">
                        <div>
                            <div class="font-semibold text-slate-800">{{ $item->name }}</div>
                            <div class="text-xs text-slate-400 truncate max-w-[200px]">{{ $item->description }}</div>
                        </div>
                    </div>
                </td>
                <td class="px-5 py-3 text-slate-600">{{ $item->category->name }}</td>
                <td class="px-5 py-3 text-right font-semibold text-blue-700">₱{{ number_format($item->price, 2) }}</td>
                <td class="px-5 py-3 text-center">
                    @if($item->is_available)
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-green-100 text-green-700">Yes</span>
                    @else
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-slate-100 text-slate-500">No</span>
                    @endif
                </td>
                <td class="px-5 py-3 text-right">
                    <div class="flex items-center justify-end space-x-2">
                        <a href="{{ route('admin.menu.edit', $item->id) }}"
                           class="px-3 py-1.5 rounded-lg border border-blue-300 text-blue-700 hover:bg-blue-50 text-xs font-semibold transition">Edit</a>

                        <!-- Delete with confirmation (form, not link) -->
                        <form action="{{ route('admin.menu.destroy', $item->id) }}" method="POST"
                              x-data
                              @submit.prevent="if(confirm('Delete \"{{ addslashes($item->name) }}\"? This cannot be undone.')) $el.submit()">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="px-3 py-1.5 rounded-lg border border-rose-300 text-rose-700 hover:bg-rose-50 text-xs font-semibold transition">
                                Delete
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="px-5 py-12 text-center text-slate-400 text-sm">
                    No menu items yet. <a href="{{ route('admin.menu.create') }}" class="text-blue-600 hover:underline">Add the first one →</a>
                </td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
