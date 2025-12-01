@extends('layouts.app')

@section('title', 'Buat List Baru')

@section('content')

<div class="max-w-2xl mx-auto">

    <!-- Breadcrumb -->
    <div class="mb-8">
        <a href="{{ route('todo.index') }}" 
           class="font-mono text-yellow-800 hover:text-yellow-900 hover-underline transition flex items-center gap-2">
            <i class="fas fa-arrow-left"></i>
            Kembali ke Daftar List
        </a>
    </div>

    <!-- Form Card -->
    <div class="bg-gradient-to-br from-yellow-50 via-orange-50 to-pink-50 p-10 rounded-2xl border border-yellow-200
                shadow-[0_8px_25px_-8px_rgba(0,0,0,0.10)]
                hover:shadow-[0_12px_32px_-6px_rgba(0,0,0,0.15)]
                transition-all duration-300">

        <h1 class="text-3xl font-mono font-bold text-yellow-900 mb-8 flex items-center gap-3">
            <i class="fas fa-folder-plus text-yellow-500 text-2xl drop-shadow-sm"></i>
            Buat List Baru
        </h1>

        <form action="{{ route('lists.store') }}" method="POST">
            @csrf

            <!-- Input Nama List -->
            <div class="mb-8">
                <label for="name" class="block font-semibold text-yellow-900 mb-2">
                    Nama List <span class="text-red-500">*</span>
                </label>

                <input type="text"
                       name="name"
                       id="name"
                       value="{{ old('name') }}"
                       class="w-full px-4 py-3 rounded-xl border border-yellow-300 bg-yellow-50
                              focus:border-yellow-400 focus:ring-2 focus:ring-yellow-300/40
                              outline-none transition @error('name') border-red-500 @enderror"
                       placeholder="Contoh: Pekerjaan, Belanja, Liburan"
                       required>

                @error('name')
                    <p class="text-red-500 text-sm mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Input Deskripsi -->
            <div class="mb-8">
                <label for="description" class="block font-semibold text-yellow-900 mb-2">
                    Deskripsi <span class="text-yellow-700 text-sm">(Opsional)</span>
                </label>

                <textarea name="description"
                          id="description"
                          rows="4"
                          class="w-full px-4 py-3 rounded-xl border border-yellow-300 bg-yellow-50
                                 focus:border-yellow-400 focus:ring-2 focus:ring-yellow-300/40
                                 outline-none resize-none transition
                                 @error('description') border-red-500 @enderror"
                          placeholder="Tambahkan deskripsi untuk list ini...">{{ old('description') }}</textarea>

                @error('description')
                    <p class="text-red-500 text-sm mt-1 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <!-- Buttons -->
            <div class="flex gap-4">

                <button type="submit"
                        class="flex-1 bg-gradient-to-r from-yellow-400 via-orange-400 to-pink-500 text-white py-3 rounded-xl font-semibold
                               hover:from-yellow-500 hover:via-orange-500 hover:to-pink-600 transition shadow-md flex items-center justify-center gap-2">
                    <i class="fas fa-save"></i>
                    Simpan List
                </button>

                <a href="{{ route('todo.index') }}"
                   class="flex-1 bg-yellow-100 text-yellow-900 text-center py-3 rounded-xl
                          hover:bg-yellow-200 transition font-semibold flex items-center justify-center gap-2">
                    <i class="fas fa-times"></i>
                    Batal
                </a>

            </div>
        </form>
    </div>

    <!-- Tip Box -->
    <div class="mt-8 p-5 rounded-2xl bg-green-50/40 border border-green-200 backdrop-blur-sm">
        <div class="flex items-start gap-3">
            <i class="fas fa-info-circle text-green-500 text-xl"></i>

            <div>
                <h4 class="font-semibold text-yellow-900 mb-1">Tips</h4>
                <p class="text-yellow-700 text-sm leading-relaxed">
                    List adalah kategori untuk mengelompokkan task Anda. 
                    Setelah membuat list, Anda dapat menambahkan task agar pekerjaan 
                    Anda lebih terorganisir, seperti merapikan pantai tropis 🌴🌊.
                </p>
            </div>
        </div>
    </div>

</div>

@endsection
