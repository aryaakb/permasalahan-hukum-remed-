<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Daftar Perikatan (MOU & Kontrak)
            </h2>
            <div class="flex space-x-2">
                @can('create', App\Models\LegalCase::class)
                    <a href="{{ route('perikatan.create') }}" 
                       class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                        + Tambah Perikatan Baru
                    </a>
                @endcan
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Search & Filter Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 border-l-4 border-purple-500">
                    <form method="GET" action="{{ route('perikatan.index') }}" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                            <!-- Search -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Cari Sengketa</label>
                                <input type="text" name="search" value="{{ request('search') }}" 
                                       placeholder="Ketik untuk mencari sengketa..."
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500">
                            </div>
                            
                            <!-- Case Type Filter -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Kategori Sengketa</label>
                                <select name="case_type" onchange="this.form.submit()" class="w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500">
                                    <option value="">Pilih Kategori Sengketa</option>
                                    <option value="SEMUA" {{ request('case_type') == 'SEMUA' ? 'selected' : '' }}>📋 Semua Kasus ({{ $totalCasesCount }} kasus)</option>
                                    @foreach($caseTypes as $caseType)
                                        <option value="{{ $caseType->code }}" {{ request('case_type') == $caseType->code ? 'selected' : '' }}>
                                            {{ $caseType->name }} ({{ $caseType->legal_cases_count }} kasus)
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <!-- Status Filter -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                <select name="status" onchange="this.form.submit()" class="w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500">
                                    <option value="">Semua Status</option>
                                    <option value="belum_diproses" {{ request('status') == 'belum_diproses' ? 'selected' : '' }}>Belum Diproses</option>
                                    <option value="sedang_diproses" {{ request('status') == 'sedang_diproses' ? 'selected' : '' }}>Sedang Diproses</option>
                                    <option value="selesai" {{ request('status') == 'selesai' ? 'selected' : '' }}>Selesai</option>
                                </select>
                            </div>
                            
                            <!-- Month Filter -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Bulan</label>
                                <select name="month" onchange="this.form.submit()" class="w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500">
                                    <option value="">Semua Bulan</option>
                                    <option value="01" {{ request('month') == '01' ? 'selected' : '' }}>Januari</option>
                                    <option value="02" {{ request('month') == '02' ? 'selected' : '' }}>Februari</option>
                                    <option value="03" {{ request('month') == '03' ? 'selected' : '' }}>Maret</option>
                                    <option value="04" {{ request('month') == '04' ? 'selected' : '' }}>April</option>
                                    <option value="05" {{ request('month') == '05' ? 'selected' : '' }}>Mei</option>
                                    <option value="06" {{ request('month') == '06' ? 'selected' : '' }}>Juni</option>
                                    <option value="07" {{ request('month') == '07' ? 'selected' : '' }}>Juli</option>
                                    <option value="08" {{ request('month') == '08' ? 'selected' : '' }}>Agustus</option>
                                    <option value="09" {{ request('month') == '09' ? 'selected' : '' }}>September</option>
                                    <option value="10" {{ request('month') == '10' ? 'selected' : '' }}>Oktober</option>
                                    <option value="11" {{ request('month') == '11' ? 'selected' : '' }}>November</option>
                                    <option value="12" {{ request('month') == '12' ? 'selected' : '' }}>Desember</option>
                                </select>
                            </div>
                            
                            <!-- Year Filter -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tahun</label>
                                <select name="year" onchange="this.form.submit()" class="w-full rounded-md border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500">
                                    <option value="">Semua Tahun</option>
                                    @for($y = date('Y'); $y >= 2020; $y--)
                                        <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                                    @endfor
                                </select>
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <div class="flex space-x-2">
                                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    🔍 Cari
                                </button>
                                <a href="{{ route('perikatan.index') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                                    ⟲ Reset
                                </a>
                                <button type="button" onclick="exportToPDF()" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded">
                                    📄 Ekspor PDF
                                </button>
                            </div>
                            <div class="text-sm text-gray-600">
                                Total: {{ $cases->total() }} perikatan
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Cases Table -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="overflow-x-auto">
                    <table class="min-w-full table-auto border-collapse border border-gray-300">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="border border-gray-300 px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Kode Sengketa
                                </th>
                                <th class="border border-gray-300 px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Judul & Jenis
                                </th>
                                <th class="border border-gray-300 px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Status
                                </th>
                                <th class="border border-gray-300 px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Penggugat
                                </th>
                                <th class="border border-gray-300 px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tergugat
                                </th>
                                <th class="border border-gray-300 px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tanggal Register
                                </th>
                                <th class="border border-gray-300 px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                            @forelse($cases as $case)
                                <tr class="hover:bg-gray-50">
                                    <td class="border border-gray-300 px-6 py-4 whitespace-nowrap">
                                        <div class="flex items-center">
                                            <div>
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ $case->case_code }}
                                                </div>
                                                <div class="text-sm text-gray-500">
                                                    {{ $case->created_at->format('d/m/Y') }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    
                                    <td class="border border-gray-300 px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900 mb-1">
                                            {{ Str::limit($case->title, 40) }}
                                        </div>
                                        <div class="flex items-center space-x-2">
                                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                                {{ $case->case_type_name }}
                                            </span>
                                            @if($case->priority === 'kritis')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                                    🔥 Kritis
                                                </span>
                                            @elseif($case->priority === 'tinggi')
                                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                                    ⚡ Tinggi
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    
                                    <td class="border border-gray-300 px-6 py-4 text-center">
                                        @php
                                            $statusColors = [
                                                'aktif' => 'bg-green-100 text-green-800',
                                                'ditutup' => 'bg-gray-100 text-gray-800',
                                                'ditangguhkan' => 'bg-yellow-100 text-yellow-800',
                                                'menunggu_dokumen' => 'bg-blue-100 text-blue-800'
                                            ];
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$case->status] ?? 'bg-gray-100 text-gray-800' }}">
                                            {{ $case->status_name }}
                                        </span>
                                    </td>
                                    
                                    <td class="border border-gray-300 px-6 py-4 text-sm text-gray-900">
                                        @php
                                            $penggugat = $case->parties->where('party_type', 'penggugat')->first();
                                        @endphp
                                        
                                        @if($penggugat)
                                            <span class="text-sm">{{ $penggugat->name }}</span>
                                        @else
                                            <span class="text-gray-400 italic">-</span>
                                        @endif
                                    </td>
                                    
                                    <td class="border border-gray-300 px-6 py-4 text-sm text-gray-900">
                                        @php
                                            $tergugat = $case->parties->where('party_type', 'tergugat')->first();
                                        @endphp
                                        
                                        @if($tergugat)
                                            <span class="text-sm">{{ $tergugat->name }}</span>
                                        @else
                                            <span class="text-gray-400 italic">-</span>
                                        @endif
                                    </td>
                                    
                                    <td class="border border-gray-300 px-6 py-4 whitespace-nowrap text-sm text-center">
                                        <span class="text-gray-900 font-medium">
                                            {{ $case->created_at->format('d/m/Y') }}
                                        </span>
                                        <div class="text-xs text-gray-500">
                                            {{ $case->created_at->format('H:i') }}
                                        </div>
                                    </td>
                                    
                                    <td class="border border-gray-300 px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex space-x-2">
                                            <a href="{{ route('perikatan.show', $case) }}" 
                                               class="text-blue-600 hover:text-blue-900">
                                                👁️ Lihat
                                            </a>
                                            @can('update', $case)
                                                @if(in_array(auth()->user()->role, ['admin', 'manager']))
                                                    <a href="{{ route('perikatan.edit', $case) }}" 
                                                       class="text-indigo-600 hover:text-indigo-900">
                                                        ✏️ Edit
                                                    </a>
                                                @endif
                                            @endcan
                                            @can('delete', $case)
                                                @if(auth()->user()->role === 'admin')
                                                    <form method="POST" action="{{ route('perikatan.destroy', $case) }}" 
                                                          onsubmit="return confirm('Yakin ingin hapus perikatan {{ $case->case_code }}?')" 
                                                          class="inline">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900">
                                                            🗑️ Hapus
                                                        </button>
                                                    </form>
                                                @endif
                                            @endcan
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="border border-gray-300 px-6 py-12 text-center">
                                        <div class="text-gray-500">
                                            @if(!request('case_type') && !request('search') && !request('status'))
                                                <div class="text-4xl mb-4">📋</div>
                                                <div class="text-lg font-medium mb-2">Pilih Jenis Perikatan</div>
                                                <div class="text-sm mb-4">
                                                    Silakan pilih jenis perikatan di filter atas untuk menampilkan daftar perikatan
                                                </div>
                                                <div class="text-xs text-gray-400">
                                                    💡 Tip: Pilih "MOU" atau "KONTRAK" untuk melihat data
                                                </div>
                                            @else
                                                <div class="text-4xl mb-4">🔍</div>
                                                <div class="text-lg font-medium mb-2">Tidak Ada Perikatan Ditemukan</div>
                                                <div class="text-sm mb-4">
                                                    Tidak ada perikatan yang sesuai dengan filter yang dipilih
                                                </div>
                                                <div class="text-xs text-gray-400">
                                                    💡 Tip: Coba ubah filter atau reset untuk melihat semua perikatan
                                                </div>
                                            @endif
                                        </div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                
                <!-- Pagination -->
                <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                    {{ $cases->appends(request()->query())->links() }}
                </div>
            </div>
        </div>
    </div>

    <script>
        let searchTimeout;
        
        function autoSearch() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(function() {
                document.querySelector('form').submit();
            }, 500);
        }

        function exportToPDF() {
            // Get current filter values directly from form elements
            const form = document.querySelector('form');
            const params = new URLSearchParams();
            
            // Debug form
            console.log('Form found:', form);
            
            // Explicitly get form values
            const caseTypeSelect = form.querySelector('select[name="case_type"]');
            console.log('Case type select found:', caseTypeSelect);
            console.log('Case type value:', caseTypeSelect ? caseTypeSelect.value : 'NOT_FOUND');
            
            if (caseTypeSelect && caseTypeSelect.value && caseTypeSelect.value !== '') {
                params.append('case_type', caseTypeSelect.value);
                console.log(`Added case_type: ${caseTypeSelect.value}`);
            } else {
                console.log('Case type NOT added - empty or not found');
            }
            
            const statusSelect = form.querySelector('select[name="status"]');
            if (statusSelect && statusSelect.value && statusSelect.value !== '') {
                params.append('status', statusSelect.value);
                console.log(`Added status: ${statusSelect.value}`);
            }
            
            const monthSelect = form.querySelector('select[name="month"]');
            if (monthSelect && monthSelect.value && monthSelect.value !== '') {
                params.append('month', monthSelect.value);
                console.log(`Added month: ${monthSelect.value}`);
            }
            
            const yearSelect = form.querySelector('select[name="year"]');
            if (yearSelect && yearSelect.value && yearSelect.value !== '') {
                params.append('year', yearSelect.value);
                console.log(`Added year: ${yearSelect.value}`);
            }
            
            const searchInput = form.querySelector('input[name="search"]');
            if (searchInput && searchInput.value && searchInput.value !== '') {
                params.append('search', searchInput.value);
                console.log(`Added search: ${searchInput.value}`);
            }
            
            // Add date range only if month/year are not specified
            if (!params.get('month') && !params.get('year')) {
                const today = new Date().toISOString().split('T')[0];
                const lastMonth = new Date();
                lastMonth.setMonth(lastMonth.getMonth() - 1);
                const fromDate = lastMonth.toISOString().split('T')[0];
                
                params.append('date_from', fromDate);
                params.append('date_to', today);
            }
            
            // Debug - log all parameters
            console.log('All export parameters:', params.toString());
            console.log('Case type parameter:', params.get('case_type'));
            
            // Open PDF export in new tab
            const exportUrl = '{{ route("reports.perikatan-pdf") }}?' + params.toString();
            console.log('Export URL:', exportUrl);
            window.open(exportUrl, '_blank');
        }
    </script>
</x-app-layout>