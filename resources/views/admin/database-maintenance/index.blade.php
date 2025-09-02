<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                🛠️ Database Maintenance
            </h2>
            <a href="{{ route('dashboard') }}" 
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

            <!-- Database Statistics -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">📊 Statistik Database</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="text-2xl font-bold text-blue-600">{{ $stats['active_cases'] }}</div>
                            <div class="text-sm text-blue-800">Kasus Aktif</div>
                        </div>
                        
                        <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                            <div class="text-2xl font-bold text-red-600">{{ $stats['deleted_cases'] }}</div>
                            <div class="text-sm text-red-800">Kasus Terhapus</div>
                        </div>
                        
                        <div class="bg-green-50 border border-green-200 rounded-lg p-4">
                            <div class="text-2xl font-bold text-green-600">{{ $stats['total_parties'] }}</div>
                            <div class="text-sm text-green-800">Total Pihak</div>
                        </div>
                        
                        <div class="bg-purple-50 border border-purple-200 rounded-lg p-4">
                            <div class="text-2xl font-bold text-purple-600">{{ $stats['total_users'] }}</div>
                            <div class="text-sm text-purple-800">Total Users</div>
                        </div>
                        
                        <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                            <div class="text-2xl font-bold text-yellow-600">{{ $stats['case_types'] }}</div>
                            <div class="text-sm text-yellow-800">Jenis Sengketa</div>
                        </div>

                        <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                            <div class="text-2xl font-bold text-orange-600">{{ $stats['deleted_case_types'] }}</div>
                            <div class="text-sm text-orange-800">Kategori Terhapus</div>
                        </div>
                        
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <div class="text-2xl font-bold text-gray-600">{{ $stats['database_size'] }} MB</div>
                            <div class="text-sm text-gray-800">Ukuran Database</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">⚡ Quick Actions</h3>
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <a href="{{ route('admin.database.deleted-records') }}" 
                           class="bg-red-100 hover:bg-red-200 border border-red-300 rounded-lg p-4 block transition-colors">
                            <div class="text-lg font-medium text-red-900">🗑️ Lihat Data Terhapus</div>
                            <div class="text-sm text-red-700">Kelola data yang sudah dihapus ({{ $stats['deleted_cases'] }} kasus, {{ $stats['deleted_case_types'] }} kategori)</div>
                        </a>
                        
                        <div class="bg-blue-100 border border-blue-300 rounded-lg p-4">
                            <div class="text-lg font-medium text-blue-900 mb-2">🔧 Optimasi Database</div>
                            <div class="text-sm text-blue-700 mb-3">Optimasi tabel database untuk performa</div>
                            <form method="POST" action="{{ route('admin.database.optimize') }}" class="inline">
                                @csrf
                                <button type="submit" 
                                        class="bg-blue-500 hover:bg-blue-700 text-white text-sm font-bold py-2 px-4 rounded"
                                        onclick="return confirm('Yakin ingin mengoptimasi database?')">
                                    Optimasi Sekarang
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Danger Zone (Development Only) -->
            @if (!app()->environment('production'))
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg border-2 border-red-300">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-red-900 mb-4">⚠️ Danger Zone (Development Only)</h3>
                        
                        <div class="space-y-4">
                            <div class="bg-red-50 border border-red-200 rounded-lg p-4">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <div class="font-medium text-red-900">Bersihkan Data Test</div>
                                        <div class="text-sm text-red-700">Hapus permanen semua data yang sudah dihapus</div>
                                    </div>
                                    <form method="POST" action="{{ route('admin.database.cleanup-test-data') }}" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                class="bg-red-500 hover:bg-red-700 text-white text-sm font-bold py-2 px-4 rounded"
                                                onclick="return confirm('PERINGATAN: Ini akan menghapus permanen semua data test. Yakin?')">
                                            Bersihkan Data
                                        </button>
                                    </form>
                                </div>
                            </div>
                            
                            <div class="bg-orange-50 border border-orange-200 rounded-lg p-4">
                                <div class="flex justify-between items-center">
                                    <div>
                                        <div class="font-medium text-orange-900">Reset Auto Increment</div>
                                        <div class="text-sm text-orange-700">Reset nomor ID otomatis untuk semua tabel</div>
                                    </div>
                                    <form method="POST" action="{{ route('admin.database.reset-auto-increment') }}" class="inline">
                                        @csrf
                                        <button type="submit" 
                                                class="bg-orange-500 hover:bg-orange-700 text-white text-sm font-bold py-2 px-4 rounded"
                                                onclick="return confirm('Yakin ingin reset auto increment?')">
                                            Reset ID
                                        </button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
                    <strong>Production Mode:</strong> Fitur berbahaya telah dinonaktifkan untuk keamanan.
                </div>
            @endif

        </div>
    </div>
</x-app-layout>