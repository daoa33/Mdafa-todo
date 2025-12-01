<!-- File: resources/views/todo/show-list.blade.php -->
<!-- Halaman detail list dan task-tasknya -->

@extends('layouts.app')

@section('title', $list->name)

@section('content')
<div class="max-w-4xl mx-auto">
    
    <!-- Breadcrumb -->
    <div class="mb-6">
        <a href="{{ route('todo.index') }}" class="text-blue-500 hover:text-blue-700">
            <i class="fas fa-arrow-left mr-2"></i>Kembali ke Daftar List
        </a>
    </div>

    <!-- List Header -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $list->name }}</h1>
                @if($list->description)
                    <p class="text-gray-600">{{ $list->description }}</p>
                @endif
                <div class="mt-3 text-sm text-gray-500">
                    <i class="fas fa-clock mr-1"></i>
                    Dibuat {{ $list->created_at->diffForHumans() }}
                </div>
            </div>
            
            <!-- Delete List Button -->
            <form action="{{ route('lists.delete', $list->id) }}" 
                  method="POST" 
                  onsubmit="return confirm('Yakin ingin menghapus list ini? Semua task akan ikut terhapus!')">
                @csrf
                @method('DELETE')
                <button type="submit" 
                        class="bg-red-500 text-white px-4 py-2 rounded-lg hover:bg-red-600 transition">
                    <i class="fas fa-trash mr-2"></i>Hapus List
                </button>
            </form>
        </div>
    </div>

    <!-- Form Add Task -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">
            <i class="fas fa-plus-circle text-green-500 mr-2"></i>Tambah Task Baru
        </h2>

        <form action="{{ route('tasks.store', $list->id) }}" method="POST">
            @csrf

            <!-- Input Title Task -->
            <div class="mb-4">
                <label for="title" class="block text-gray-700 font-semibold mb-2">
                    Judul Task <span class="text-red-500">*</span>
                </label>
                <input type="text" 
                       name="title" 
                       id="title" 
                       value="{{ old('title') }}"
                       class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500 @error('title') border-red-500 @enderror"
                       placeholder="Apa yang perlu dikerjakan?"
                       required>
                
                @error('title')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Input Description Task (Optional) -->
            <div class="mb-4">
                <label for="description" class="block text-gray-700 font-semibold mb-2">
                    Deskripsi <span class="text-gray-400 text-sm">(Opsional)</span>
                </label>
                <textarea name="description" 
                          id="description" 
                          rows="2"
                          class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:border-blue-500"
                          placeholder="Detail tambahan tentang task ini...">{{ old('description') }}</textarea>
            </div>

            <!-- Submit Button -->
            <button type="submit" 
                    class="w-full bg-green-500 text-white py-2 rounded-lg hover:bg-green-600 transition font-semibold">
                <i class="fas fa-plus mr-2"></i>Tambah Task
            </button>
        </form>
    </div>

    <!-- Task List -->
    <div class="bg-white rounded-lg shadow-md p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-4">
            <i class="fas fa-list-check text-blue-500 mr-2"></i>
            Daftar Task ({{ $list->tasks->count() }})
        </h2>

        @if($list->tasks->count() > 0)
            <div class="space-y-3">
                @foreach($list->tasks as $task)
                    <div class="border border-gray-200 rounded-lg p-4 hover:shadow-md transition {{ $task->is_completed ? 'bg-gray-50' : 'bg-white' }}">
                        <div class="flex items-start justify-between">
                            
                            <!-- Task Content -->
                            <div class="flex items-start flex-1">
                                <!-- Checkbox untuk toggle status -->
                                <form action="{{ route('tasks.toggle', $task->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="mt-1 mr-3">
                                        @if($task->is_completed)
                                            <i class="fas fa-check-circle text-green-500 text-2xl"></i>
                                        @else
                                            <i class="far fa-circle text-gray-300 text-2xl hover:text-blue-500"></i>
                                        @endif
                                    </button>
                                </form>

                                <div class="flex-1">
                                    <h3 class="font-semibold text-gray-800 {{ $task->is_completed ? 'line-through text-gray-500' : '' }}">
                                        {{ $task->title }}
                                    </h3>
                                    
                                    @if($task->description)
                                        <p class="text-gray-600 text-sm mt-1 {{ $task->is_completed ? 'line-through' : '' }}">
                                            {{ $task->description }}
                                        </p>
                                    @endif

                                    <div class="text-xs text-gray-400 mt-2">
                                        <i class="fas fa-clock mr-1"></i>
                                        {{ $task->created_at->diffForHumans() }}
                                    </div>
                                </div>
                            </div>

                            <!-- Delete Button -->
                            <form action="{{ route('tasks.delete', $task->id) }}" 
                                  method="POST" 
                                  onsubmit="return confirm('Yakin ingin menghapus task ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" 
                                        class="text-red-500 hover:text-red-700 transition ml-4">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>

            <!-- Task Statistics -->
            <div class="mt-6 pt-6 border-t border-gray-200">
                <div class="grid grid-cols-3 gap-4 text-center">
                    <div>
                        <div class="text-2xl font-bold text-blue-500">{{ $list->tasks->count() }}</div>
                        <div class="text-sm text-gray-600">Total Task</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-green-500">{{ $list->tasks->where('is_completed', true)->count() }}</div>
                        <div class="text-sm text-gray-600">Selesai</div>
                    </div>
                    <div>
                        <div class="text-2xl font-bold text-orange-500">{{ $list->tasks->where('is_completed', false)->count() }}</div>
                        <div class="text-sm text-gray-600">Belum Selesai</div>
                    </div>
                </div>
            </div>
        @else
            <!-- Empty State -->
            <div class="text-center py-12">
                <i class="fas fa-clipboard-list text-gray-300 text-6xl mb-4"></i>
                <h3 class="text-xl font-bold text-gray-700 mb-2">Belum Ada Task</h3>
                <p class="text-gray-500">Mulai tambahkan task baru menggunakan form di atas</p>
            </div>
        @endif
    </div>

</div>
@endsection