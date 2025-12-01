@extends('layouts.app')

@section('title', 'Daftar TodoList')

@section('content')

<div class="max-w-6xl mx-auto">

    <!-- Header -->
    <div class="mb-10">
        <h1 class="text-4xl font-mono font-bold text-yellow-900 mb-2">
            Daftar TodoList
        </h1>
        <p class="text-yellow-700">
            Kelola semua list dan task Anda dengan suasana tropis ala Hawaii 🌺🌴.
        </p>
    </div>

    <!-- Lists Available -->
    @if ($lists->count() > 0)

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-7">

            @foreach ($lists as $list)

                <div class="bg-yellow-50 border border-yellow-200 rounded-2xl 
                            shadow-[0_8px_25px_-10px_rgba(0,0,0,0.1)]
                            hover:shadow-[0_12px_32px_-8px_rgba(0,0,0,0.15)]
                            transition-all duration-300 overflow-hidden">

                    <!-- Tropical Accent Bar -->
                    <div class="h-1.5 w-full bg-gradient-to-r from-yellow-400 via-orange-400 to-pink-500"></div>

                    <!-- Card Body -->
                    <div class="p-6">

                        <!-- Title & Description -->
                        <h2 class="text-xl font-bold font-mono text-yellow-900 mb-1">
                            {{ $list->name }}
                        </h2>

                        @if ($list->description)
                            <p class="text-yellow-700 text-sm mb-4 leading-relaxed">
                                {{ Str::limit($list->description, 70) }}
                            </p>
                        @else
                            <p class="text-yellow-500 text-sm mb-4 italic">
                                Tidak ada deskripsi
                            </p>
                        @endif

                        <!-- Stats Row -->
                        <div class="flex items-center justify-between mb-5">

                            <span class="px-3 py-1 bg-green-100 text-green-600 
                                         rounded-full text-xs font-semibold">
                                {{ $list->tasks_count }} Task
                            </span>

                            <span class="text-xs text-yellow-600">
                                {{ $list->created_at->diffForHumans() }}
                            </span>
                        </div>

                        <!-- Action Buttons -->
                        <div class="flex gap-3">

                            <a href="{{ route('lists.show', $list->id) }}"
                               class="flex-1 bg-blue-500 text-white text-center py-2.5 rounded-lg
                                      hover:bg-blue-600 transition font-semibold shadow-md">
                                <i class="fas fa-eye mr-1"></i>
                                Detail
                            </a>

                            <form action="{{ route('lists.delete', $list->id) }}" 
                                  method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus list ini?')">
                                  @csrf
                                  @method('DELETE')

                                <button type="submit"
                                        class="bg-red-500 text-white px-4 py-2.5 rounded-lg
                                               hover:bg-red-600 transition shadow-md">
                                    <i class="fas fa-trash"></i>
                                </button>

                            </form>

                        </div>

                    </div>
                </div>

            @endforeach

        </div>

    @else

        <!-- Empty State -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-2xl shadow p-14 text-center">

            <i class="fas fa-inbox text-yellow-400 text-6xl mb-5"></i>

            <h3 class="text-2xl font-bold font-mono text-yellow-900 mb-2">
                Belum Ada List
            </h3>

            <p class="text-yellow-700 mb-6">
                Buat list baru untuk mulai mengorganisir task Anda dengan suasana tropis 🌴.
            </p>

            <a href="{{ route('lists.create') }}"
               class="inline-block bg-gradient-to-r from-yellow-400 via-orange-400 to-pink-500 text-white px-6 py-3 rounded-full
                      hover:from-yellow-500 hover:via-orange-500 hover:to-pink-600 transition font-semibold shadow-md">
                <i class="fas fa-plus mr-2"></i> List Pertama
            </a>
        </div>

    @endif

</div>

@endsection
