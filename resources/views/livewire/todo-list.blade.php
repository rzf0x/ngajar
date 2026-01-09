<div class="p-4 md:p-8">
    <div class="max-w-5xl mx-auto">
        <!-- Header -->
        <div class="text-center mb-8 slide-in">
            <h1 class="text-5xl md:text-7xl font-black text-gray-900 mb-3 uppercase tracking-tight">
                ✨ TODO LIST ✨
            </h1>
        </div>

        <!-- Form Section -->
        <div class="bg-gradient-to-br from-amber-200 to-yellow-300 smooth-border smooth-rounded neo-brutal-shadow p-6 md:p-8 mb-8 slide-in">
            <!-- <h2 class="text-2xl md:text-3xl font-black text-gray-900 mb-6 uppercase flex items-center gap-3">
                {{ $editingIndex !== null ? '✏️ Edit Todo' : '➕ Tambah Todo Baru' }}
            </h2> -->
            
            <form wire:submit.prevent="save" class="space-y-5">
                <!-- Title Input -->
                <div>
                    <label class="block text-gray-900 font-bold mb-2 uppercase text-sm tracking-wide">
                        📝 Judul Todo <span class="text-rose-600">*</span>
                    </label>
                    <input 
                        type="text" 
                        wire:model.blur="title"
                        class="w-full px-5 py-4 smooth-border smooth-rounded font-medium text-lg bg-white transition-all"
                        placeholder="Contoh: Belajar Livewire..."
                        maxlength="255"
                    >
                    @error('title') 
                        <p class="mt-2 text-rose-700 font-bold text-sm bg-rose-100 smooth-border smooth-rounded p-3">
                            ⚠️ {{ $message }}
                        </p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-700 font-medium">{{ strlen($title) }}/255 karakter</p>
                </div>

                <!-- Description Input -->
                <div>
                    <label class="block text-gray-900 font-bold mb-2 uppercase text-sm tracking-wide">
                        📄 Deskripsi (Opsional)
                    </label>
                    <textarea 
                        wire:model.blur="description"
                        rows="4"
                        class="w-full px-5 py-4 smooth-border smooth-rounded font-medium bg-white resize-none transition-all"
                        placeholder="Tambahkan detail lebih lanjut..."
                        maxlength="500"
                    ></textarea>
                    @error('description') 
                        <p class="mt-2 text-rose-700 font-bold text-sm bg-rose-100 smooth-border smooth-rounded p-3">
                            ⚠️ {{ $message }}
                        </p>
                    @enderror
                    <p class="mt-1 text-xs text-gray-700 font-medium">{{ strlen($description) }}/500 karakter</p>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3 flex-wrap">
                    <button 
                        type="submit"
                        class="bg-gradient-to-br from-pink-400 to-rose-400 hover:from-pink-500 hover:to-rose-500 text-white font-black py-4 px-8 smooth-border smooth-rounded neo-brutal-shadow-sm neo-brutal-shadow-hover uppercase text-lg flex-1 min-w-[200px]"
                    >
                        {{ $editingIndex !== null ? '💾 Perbarui Todo' : '➕ Tambah Todo' }}
                    </button>
                    
                    @if($editingIndex !== null)
                        <button 
                            type="button"
                            wire:click="resetForm"
                            class="bg-gradient-to-br from-slate-300 to-gray-400 hover:from-slate-400 hover:to-gray-500 text-gray-900 font-black py-4 px-8 smooth-border smooth-rounded neo-brutal-shadow-sm neo-brutal-shadow-hover uppercase text-lg"
                        >
                            ❌ Batal
                        </button>
                    @endif
                </div>
            </form>
        </div>

        <!-- Stats & Filter Buttons -->
        <div class="mb-6 slide-in">
            <div class="bg-white smooth-border smooth-rounded neo-brutal-shadow p-4 mb-4">
                <div class="grid grid-cols-3 gap-4 text-center">
                    <div>
                        <div class="text-3xl font-black text-blue-600">{{ count($todos) }}</div>
                        <div class="text-sm font-bold text-gray-700">Total</div>
                    </div>
                    <div>
                        <div class="text-3xl font-black text-emerald-600">{{ collect($todos)->where('is_completed', false)->count() }}</div>
                        <div class="text-sm font-bold text-gray-700">Aktif</div>
                    </div>
                    <div>
                        <div class="text-3xl font-black text-purple-600">{{ collect($todos)->where('is_completed', true)->count() }}</div>
                        <div class="text-sm font-bold text-gray-700">Selesai</div>
                    </div>
                </div>
            </div>
            
            <div class="flex gap-3 flex-wrap">
                <button 
                    wire:click="setFilter('all')"
                    class="font-black py-3 px-6 smooth-border smooth-rounded neo-brutal-shadow-sm neo-brutal-shadow-hover uppercase transition-all
                        {{ $filter === 'all' ? 'bg-gradient-to-br from-blue-400 to-indigo-500 text-white scale-105' : 'bg-white hover:bg-blue-50 text-gray-900' }}"
                >
                    📋 Semua
                </button>
                <button 
                    wire:click="setFilter('active')"
                    class="font-black py-3 px-6 smooth-border smooth-rounded neo-brutal-shadow-sm neo-brutal-shadow-hover uppercase transition-all
                        {{ $filter === 'active' ? 'bg-gradient-to-br from-emerald-400 to-green-500 text-white scale-105' : 'bg-white hover:bg-green-50 text-gray-900' }}"
                >
                    ⚡ Aktif
                </button>
                <button 
                    wire:click="setFilter('completed')"
                    class="font-black py-3 px-6 smooth-border smooth-rounded neo-brutal-shadow-sm neo-brutal-shadow-hover uppercase transition-all
                        {{ $filter === 'completed' ? 'bg-gradient-to-br from-purple-400 to-violet-500 text-white scale-105' : 'bg-white hover:bg-purple-50 text-gray-900' }}"
                >
                    ✅ Selesai
                </button>
            </div>
        </div>

        <!-- Todo List -->
        <div class="space-y-4">
            @forelse($this->filteredTodos as $index => $todo)
                @php
                    $realIndex = array_search($todo, $todos);
                @endphp
                <div class="bg-white smooth-border smooth-rounded neo-brutal-shadow todo-card p-6 slide-in {{ $todo['is_completed'] ? 'opacity-70' : '' }}">
                    <div class="flex items-start gap-4">
                        <!-- Checkbox -->
                        <input 
                            type="checkbox" 
                            wire:click="toggle({{ $realIndex }})"
                            class="checkbox-custom mt-1"
                            {{ $todo['is_completed'] ? 'checked' : '' }}
                        >
                        
                        <!-- Content -->
                        <div class="flex-1 min-w-0">
                            <h3 class="text-xl md:text-2xl font-black text-gray-900 mb-2 break-words {{ $todo['is_completed'] ? 'line-through text-gray-500' : '' }}">
                                {{ $todo['title'] }}
                            </h3>
                            
                            @if($todo['description'])
                                <p class="text-base md:text-lg text-gray-700 mb-3 break-words {{ $todo['is_completed'] ? 'line-through text-gray-400' : '' }}">
                                    {{ $todo['description'] }}
                                </p>
                            @endif
                            
                            <div class="flex items-center gap-2 text-xs font-bold text-gray-500">
                                <span class="bg-gray-100 px-3 py-1 smooth-border smooth-rounded">
                                    📅 {{ $todo['created_at'] }}
                                </span>
                                @if($todo['is_completed'])
                                    <span class="bg-emerald-100 px-3 py-1 smooth-border smooth-rounded text-emerald-700">
                                        ✓ SELESAI
                                    </span>
                                @endif
                            </div>
                        </div>
                        
                        <!-- Action Buttons -->
                        <div class="flex flex-col md:flex-row gap-2 flex-shrink-0">
                            @if(!$todo['is_completed'])
                                <button 
                                    wire:click="edit({{ $realIndex }})"
                                    class="bg-gradient-to-br from-sky-400 to-blue-500 hover:from-sky-500 hover:to-blue-600 text-white font-black py-3 px-5 smooth-border smooth-rounded neo-brutal-shadow-sm neo-brutal-shadow-hover text-xl"
                                    title="Edit Todo"
                                >
                                    ✏️
                                </button>
                            @endif
                            
                            <button 
                                wire:click="confirmDelete({{ $realIndex }})"
                                class="bg-gradient-to-br from-rose-400 to-red-500 hover:from-rose-500 hover:to-red-600 text-white font-black py-3 px-5 smooth-border smooth-rounded neo-brutal-shadow-sm neo-brutal-shadow-hover text-xl"
                                title="Hapus Todo"
                            >
                                🗑️
                            </button>
                        </div>
                    </div>
                </div>
            @empty
                <!-- Empty State -->
                <div class="bg-gradient-to-br from-cyan-100 via-sky-100 to-indigo-100 smooth-border smooth-rounded neo-brutal-shadow p-12 md:p-16 text-center slide-in">
                    <div class="text-7xl md:text-8xl mb-6 pulse-animation">
                        @if($filter === 'completed')
                            🎯
                        @elseif($filter === 'active')
                            🎉
                        @else
                            📭
                        @endif
                    </div>
                    <h3 class="text-2xl md:text-4xl font-black text-gray-900 mb-4 uppercase">
                        @if($filter === 'completed')
                            Belum Ada Todo Selesai!
                        @elseif($filter === 'active')
                            Semua Todo Sudah Selesai! 🎉
                        @else
                            Belum Ada Todo!
                        @endif
                    </h3>
                    <p class="text-base md:text-xl text-gray-700 font-bold">
                        @if($filter === 'active')
                            Sembahhh! Semua tugas sudah selesai! 🚀
                        @elseif($filter === 'completed')
                            Yuk mulai selesaikan todo-mu! 💪
                        @else
                            Mulai tambahkan todo pertamamu di atas ☝️
                        @endif
                    </p>
                </div>
            @endforelse
        </div>

        <!-- Footer -->
        <div class="mt-12 text-center slide-in">
            <div class="bg-gradient-to-r from-gray-900 to-slate-800 text-white smooth-border smooth-rounded neo-brutal-shadow p-6">
                <p class="text-lg font-bold">
                    Made with ❤️ using <span class="text-rose-400">Laravel Livewire</span> & <span class="text-amber-400">Neo-Brutalism Design</span>
                </p>
                <p class="text-sm font-medium mt-2 text-gray-300">
                    Real-time Updates • No Database • Pure Magic ✨
                </p>
            </div>
        </div>
    </div>

    <!-- Custom Delete Confirmation Modal -->
    @if($showDeleteModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 modal-backdrop" style="background: rgba(0, 0, 0, 0.5);">
            <div 
                class="bg-gradient-to-br from-rose-100 to-red-200 smooth-border smooth-rounded neo-brutal-shadow p-8 max-w-md w-full modal-content relative"
                style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"
            >
                <!-- Modal Header -->
                <div class="text-center mb-6">
                    <div class="text-6xl mb-4">⚠️</div>
                    <h3 class="text-3xl font-black text-gray-900 uppercase mb-2">Hapus Todo?</h3>
                    <p class="text-lg text-gray-700 font-medium">
                        Apakah kamu yakin ingin menghapus todo ini? <br>
                        <span class="font-bold">Tindakan ini tidak bisa dibatalkan!</span>
                    </p>
                </div>

                <!-- Todo Preview -->
                @if($todoToDelete !== null && isset($todos[$todoToDelete]))
                    <div class="bg-white smooth-border smooth-rounded p-4 mb-6">
                        <p class="font-black text-gray-900 text-lg mb-1">{{ $todos[$todoToDelete]['title'] }}</p>
                        @if($todos[$todoToDelete]['description'])
                            <p class="text-gray-600 text-sm">{{ $todos[$todoToDelete]['description'] }}</p>
                        @endif
                    </div>
                @endif

                <!-- Modal Actions -->
                <div class="flex gap-3">
                    <button 
                        wire:click="delete"
                        class="flex-1 bg-gradient-to-br from-rose-500 to-red-600 hover:from-rose-600 hover:to-red-700 text-white font-black py-4 px-6 smooth-border smooth-rounded neo-brutal-shadow-sm neo-brutal-shadow-hover uppercase text-lg"
                    >
                        🗑️ Ya, Hapus!
                    </button>
                    <button 
                        wire:click="cancelDelete"
                        class="flex-1 bg-gradient-to-br from-slate-200 to-gray-300 hover:from-slate-300 hover:to-gray-400 text-gray-900 font-black py-4 px-6 smooth-border smooth-rounded neo-brutal-shadow-sm neo-brutal-shadow-hover uppercase text-lg"
                    >
                        ❌ Batal
                    </button>
                </div>
            </div>
        </div>
    @endif

    <!-- Appreciation Modal (Todo Completed) -->
    @if($showAppreciationModal)
        <div class="fixed inset-0 z-50 flex items-center justify-center p-4 modal-backdrop" style="background: rgba(0, 0, 0, 0.5);">
            <div 
                class="bg-gradient-to-br from-emerald-100 via-green-100 to-teal-100 smooth-border smooth-rounded neo-brutal-shadow p-8 max-w-md w-full modal-content relative"
                style="position: fixed; top: 50%; left: 50%; transform: translate(-50%, -50%);"
            >
                <!-- Modal Header -->
                <div class="text-center mb-6">
                    <div class="text-7xl mb-4 pulse-animation">🎉</div>
                    <h3 class="text-3xl font-black text-gray-900 uppercase mb-3">Selamat!</h3>
                    <p class="text-lg text-gray-800 font-bold mb-2">
                        Todo telah selesai dikerjakan! 🚀
                    </p>
                    <p class="text-base text-gray-600 font-medium">
                        Keren! Kamu satu langkah lebih dekat dengan tujuanmu! 💪
                    </p>
                </div>

                <!-- Completed Todo Preview -->
                <div class="bg-white smooth-border smooth-rounded p-4 mb-6">
                    <div class="flex items-center gap-2 mb-2">
                        <span class="text-2xl">✓</span>
                        <p class="font-black text-gray-900 text-lg flex-1">{{ $completedTodoTitle }}</p>
                    </div>
                    <p class="text-sm text-emerald-600 font-bold">Status: Selesai ✨</p>
                </div>

                <!-- Motivational Quote -->
                <div class="bg-gradient-to-r from-yellow-200 to-amber-200 smooth-border smooth-rounded p-4 mb-6">
                    <p class="text-center text-gray-800 font-bold italic text-sm">
                        "{{ collect([
                            'Kesuksesan adalah hasil dari persiapan, kerja keras, dan belajar dari kegagalan.',
                            'Satu langkah kecil hari ini, satu lompatan besar untuk masa depan!',
                            'Tetap semangat! Setiap pencapaian dimulai dari satu langkah kecil.',
                            'Kamu luar biasa! Terus lanjutkan perjuanganmu!',
                            'Progress, bukan kesempurnaan. Kamu sudah melakukannya dengan baik!'
                        ])->random() }}"
                    </p>
                </div>

                <!-- Modal Action -->
                <button 
                    wire:click="closeAppreciationModal"
                    class="w-full bg-gradient-to-br from-emerald-500 to-green-600 hover:from-emerald-600 hover:to-green-700 text-white font-black py-4 px-6 smooth-border smooth-rounded neo-brutal-shadow-sm neo-brutal-shadow-hover uppercase text-lg"
                >
                    😊 Terima Kasih!
                </button>
            </div>
        </div>
    @endif
</div>
