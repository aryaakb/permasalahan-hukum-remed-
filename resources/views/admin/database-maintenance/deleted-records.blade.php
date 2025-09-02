<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                🗑️ Data Terhapus
            </h2>
            <a href="{{ route('admin.database.index') }}" 
               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                « Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">
            
            @if (session('success'))
                <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900">
                            Daftar Kasus Terhapus ({{ $deletedCases->total() }} items)
                        </h3>
                        
                        @if($deletedCases->count() > 0 && !app()->environment('production'))
                            <form method="POST" action="{{ route('admin.database.cleanup-test-data') }}" class="inline">
                                @csrf
                                <button type="submit" 
                                        class="bg-red-500 hover:bg-red-700 text-white text-sm font-bold py-2 px-4 rounded"
                                        onclick="return confirm('PERINGATAN: Ini akan menghapus permanen SEMUA data terhapus. Yakin?')">
                                    🧹 Bersihkan Semua
                                </button>
                            </form>
                        @endif
                    </div>

                    @if($deletedCases->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto border-collapse border border-gray-300">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="border border-gray-300 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Kode Sengketa
                                        </th>
                                        <th class="border border-gray-300 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Judul & Jenis
                                        </th>
                                        <th class="border border-gray-300 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Para Pihak
                                        </th>
                                        <th class="border border-gray-300 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Tanggal Dihapus
                                        </th>
                                        <th class="border border-gray-300 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Pembuat
                                        </th>
                                        <th class="border border-gray-300 px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white">
                                    @foreach($deletedCases as $case)
                                        <tr class="hover:bg-gray-50">
                                            <td class="border border-gray-300 px-4 py-4">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $case->case_code }}
                                                </div>
                                                <div class="text-xs text-red-500">
                                                    🗑️ Terhapus
                                                </div>
                                            </td>
                                            
                                            <td class="border border-gray-300 px-4 py-4">
                                                <div class="text-sm font-medium text-gray-900 mb-1">
                                                    {{ Str::limit($case->title, 40) }}
                                                </div>
                                                @if($case->caseType)
                                                    <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                                        {{ $case->caseType->name }}
                                                    </span>
                                                @endif
                                            </td>
                                            
                                            <td class="border border-gray-300 px-4 py-4 text-sm">
                                                @if($case->parties->count() > 0)
                                                    @foreach($case->parties as $party)
                                                        <div class="mb-1">
                                                            <span class="font-medium">{{ ucfirst($party->party_type) }}:</span>
                                                            {{ $party->name }}
                                                        </div>
                                                    @endforeach
                                                @else
                                                    <span class="text-gray-400 italic">Tidak ada data pihak</span>
                                                @endif
                                            </td>
                                            
                                            <td class="border border-gray-300 px-4 py-4 text-sm">
                                                <div class="text-gray-900">
                                                    {{ $case->deleted_at->format('d M Y') }}
                                                </div>
                                                <div class="text-xs text-gray-500">
                                                    {{ $case->deleted_at->format('H:i') }}
                                                </div>
                                                <div class="text-xs text-gray-400">
                                                    {{ $case->deleted_at->diffForHumans() }}
                                                </div>
                                            </td>
                                            
                                            <td class="border border-gray-300 px-4 py-4 text-sm">
                                                {{ $case->creator->name ?? 'Unknown' }}
                                            </td>
                                            
                                            <td class="border border-gray-300 px-4 py-4">
                                                <div class="flex space-x-2 justify-center">
                                                    <!-- Restore -->
                                                    <form method="POST" action="{{ route('admin.database.restore', $case->id) }}" class="inline">
                                                        @csrf
                                                        <button type="submit" 
                                                                class="bg-green-500 hover:bg-green-700 text-white text-xs font-bold py-1 px-3 rounded"
                                                                onclick="return confirm('Yakin ingin restore kasus {{ $case->case_code }}?')">
                                                            ↩️ Restore
                                                        </button>
                                                    </form>
                                                    
                                                    <!-- Force Delete -->
                                                    @if (!app()->environment('production'))
                                                        <form method="POST" action="{{ route('admin.database.force-delete', $case->id) }}" class="inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" 
                                                                    class="bg-red-500 hover:bg-red-700 text-white text-xs font-bold py-1 px-3 rounded"
                                                                    onclick="return confirm('PERINGATAN: Ini akan menghapus permanen kasus {{ $case->case_code }}. Tidak bisa di-undo! Yakin?')">
                                                                💀 Hapus Permanen
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-4">
                            {{ $deletedCases->links() }}
                        </div>
                        
                    @else
                        <div class="text-center py-12">
                            <div class="text-4xl mb-4">✨</div>
                            <h3 class="text-lg font-medium text-gray-900 mb-2">Tidak Ada Data Terhapus</h3>
                            <p class="text-gray-600">Semua data masih dalam kondisi aktif. Database bersih!</p>
                        </div>
                    @endif
                    
                </div>
            </div>

            <!-- Deleted Case Types Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex justify-between items-center mb-4">
                        <h3 class="text-lg font-medium text-gray-900">
                            Daftar Kategori Sengketa Terhapus ({{ $deletedCaseTypes->total() }} items)
                        </h3>
                    </div>

                    @if($deletedCaseTypes->count() > 0)
                        <div class="overflow-x-auto">
                            <table class="min-w-full table-auto border-collapse border border-gray-300">
                                <thead class="bg-orange-50">
                                    <tr>
                                        <th class="border border-gray-300 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Kode
                                        </th>
                                        <th class="border border-gray-300 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Nama & Kategori
                                        </th>
                                        <th class="border border-gray-300 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Deskripsi
                                        </th>
                                        <th class="border border-gray-300 px-4 py-3 text-left text-xs font-medium text-gray-500 uppercase">
                                            Tanggal Dihapus
                                        </th>
                                        <th class="border border-gray-300 px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">
                                            Aksi
                                        </th>
                                    </tr>
                                </thead>
                                <tbody class="bg-white">
                                    @foreach($deletedCaseTypes as $caseType)
                                        <tr class="hover:bg-gray-50">
                                            <td class="border border-gray-300 px-4 py-4">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $caseType->code }}
                                                </div>
                                                <div class="text-xs text-red-500">
                                                    🗑️ Terhapus
                                                </div>
                                            </td>
                                            
                                            <td class="border border-gray-300 px-4 py-4">
                                                <div class="text-sm font-medium text-gray-900 mb-1">
                                                    {{ $caseType->name }}
                                                </div>
                                                <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium {{ $caseType->category === 'hukum' ? 'bg-blue-100 text-blue-800' : 'bg-purple-100 text-purple-800' }}">
                                                    {{ $caseType->category === 'hukum' ? '⚖️ Kasus Hukum' : '📄 Perikatan' }}
                                                </span>
                                            </td>
                                            
                                            <td class="border border-gray-300 px-4 py-4 text-sm">
                                                {{ Str::limit($caseType->description ?? 'Tidak ada deskripsi', 60) }}
                                            </td>
                                            
                                            <td class="border border-gray-300 px-4 py-4 text-sm">
                                                <div class="text-gray-900">
                                                    {{ $caseType->deleted_at->format('d M Y') }}
                                                </div>
                                                <div class="text-xs text-gray-500">
                                                    {{ $caseType->deleted_at->format('H:i') }}
                                                </div>
                                                <div class="text-xs text-gray-400">
                                                    {{ $caseType->deleted_at->diffForHumans() }}
                                                </div>
                                            </td>
                                            
                                            <td class="border border-gray-300 px-4 py-4">
                                                <div class="flex space-x-2 justify-center">
                                                    <!-- Restore -->
                                                    <form method="POST" action="{{ route('admin.database.restore-case-type', $caseType->id) }}" class="inline">
                                                        @csrf
                                                        <button type="submit" 
                                                                class="bg-green-500 hover:bg-green-700 text-white text-xs font-bold py-1 px-3 rounded"
                                                                onclick="return confirm('Yakin ingin restore kategori {{ $caseType->name }}?')">
                                                            ↩️ Restore
                                                        </button>
                                                    </form>
                                                    
                                                    <!-- Force Delete -->
                                                    @if (!app()->environment('production'))
                                                        <form method="POST" action="{{ route('admin.database.force-delete-case-type', $caseType->id) }}" class="inline">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" 
                                                                    class="bg-red-500 hover:bg-red-700 text-white text-xs font-bold py-1 px-3 rounded"
                                                                    onclick="return confirm('PERINGATAN: Ini akan menghapus permanen kategori {{ $caseType->name }}. Tidak bisa di-undo! Yakin?')">
                                                                💀 Hapus Permanen
                                                            </button>
                                                        </form>
                                                    @endif
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        <div class="mt-4">
                            {{ $deletedCaseTypes->links() }}
                        </div>
                        
                    @else
                        <div class="text-center py-8">
                            <div class="text-3xl mb-3">📋</div>
                            <h3 class="text-md font-medium text-gray-900 mb-2">Tidak Ada Kategori Terhapus</h3>
                            <p class="text-gray-600 text-sm">Semua kategori sengketa masih aktif.</p>
                        </div>
                    @endif
                    
                </div>
            </div>
        </div>
    </div>
</x-app-layout>