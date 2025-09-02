<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                🔐 Admin - Kode Sengketa
            </h2>
            <div class="flex space-x-2">
                <button onclick="showGenerateModal()" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                    🎲 Generate Kode Sengketa
                </button>
                <a href="{{ route('legal-cases.index') }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    « Kembali ke Sengketa
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            <!-- Success/Error Messages -->
            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <span class="text-green-400">✅</span>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-800">{{ session('success') }}</p>
                        </div>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <span class="text-red-400">❌</span>
                        </div>
                        <div class="ml-3">
                            <h3 class="text-sm font-medium text-red-800">Ada error:</h3>
                            <div class="mt-2 text-sm text-red-700">
                                <ul class="list-disc list-inside space-y-1">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
            
            <!-- Search & Filter Section -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6">
                    <form method="GET" action="{{ route('admin.case-codes') }}" class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                            <!-- Search -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Cari Kode/Judul</label>
                                <input type="text" name="search" value="{{ request('search') }}" 
                                       placeholder="Ketik kode sengketa atau judul..."
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>
                            
                            <!-- Case Type Filter -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Sengketa</label>
                                <select name="case_type" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="ALL">Semua Jenis</option>
                                    @foreach(\App\Models\LegalCase::CASE_TYPES as $code => $name)
                                        <option value="{{ $code }}" {{ request('case_type') == $code ? 'selected' : '' }}>
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <!-- Status Filter -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                                <select name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="ALL">Semua Status</option>
                                    @foreach(\App\Models\LegalCase::STATUS_OPTIONS as $key => $name)
                                        <option value="{{ $key }}" {{ request('status') == $key ? 'selected' : '' }}>
                                            {{ $name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <!-- Year Filter -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">Tahun</label>
                                <select name="year" class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="ALL">Semua Tahun</option>
                                    @foreach($years as $year)
                                        <option value="{{ $year }}" {{ request('year') == $year ? 'selected' : '' }}>
                                            {{ $year }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            
                            <!-- Submit Button -->
                            <div class="flex items-end">
                                <button type="submit" class="w-full bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                    🔍 Filter
                                </button>
                            </div>
                        </div>
                        
                        <div class="flex justify-between items-center">
                            <div class="text-sm text-gray-600">
                                Total: {{ $cases->total() }} sengketa
                            </div>
                            <a href="{{ route('admin.case-codes') }}" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-1 px-3 rounded text-sm">
                                ⟲ Reset Filter
                            </a>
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
                                <th class="border border-gray-300 px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    #
                                </th>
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
                                    Pembuat
                                </th>
                                <th class="border border-gray-300 px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Assigned To
                                </th>
                                <th class="border border-gray-300 px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Tanggal
                                </th>
                                <th class="border border-gray-300 px-6 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    Aksi
                                </th>
                            </tr>
                        </thead>
                        <tbody class="bg-white">
                            @forelse($cases as $index => $case)
                                <tr class="hover:bg-gray-50">
                                    <td class="border border-gray-300 px-4 py-4 text-center text-sm text-gray-900">
                                        {{ ($cases->currentPage() - 1) * $cases->perPage() + $index + 1 }}
                                    </td>
                                    
                                    <td class="border border-gray-300 px-6 py-4 text-center">
                                        <div class="flex items-center justify-center space-x-2">
                                            <div class="text-sm font-bold text-blue-900 font-mono bg-blue-50 px-2 py-1 rounded case-code-display-{{ $case->id }}">
                                                {{ $case->case_code }}
                                            </div>
                                            <button onclick="editCaseCode({{ $case->id }}, '{{ $case->case_code }}')" 
                                                    class="text-blue-600 hover:text-blue-900 text-xs">
                                                ✏️
                                            </button>
                                        </div>
                                        <!-- Edit form (hidden) -->
                                        <div class="case-code-edit-{{ $case->id }} hidden mt-2">
                                            <form action="{{ route('admin.update-case-code', $case) }}" method="POST" class="flex items-center space-x-1">
                                                @csrf
                                                @method('PUT')
                                                <input type="text" name="case_code" value="{{ $case->case_code }}" 
                                                       class="text-xs font-mono border-gray-300 rounded px-1 py-0.5 w-32">
                                                <button type="submit" class="text-green-600 hover:text-green-900 text-xs">✅</button>
                                                <button type="button" onclick="cancelEditCaseCode({{ $case->id }})" class="text-red-600 hover:text-red-900 text-xs">❌</button>
                                            </form>
                                        </div>
                                    </td>
                                    
                                    <td class="border border-gray-300 px-6 py-4">
                                        <div class="text-sm font-medium text-gray-900 mb-1">
                                            {{ Str::limit($case->title, 30) }}
                                        </div>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                            {{ $case->case_type_name }}
                                        </span>
                                    </td>
                                    
                                    <td class="border border-gray-300 px-6 py-4 text-center">
                                        @php
                                            $statusColors = [
                                                'belum_diproses' => 'bg-red-100 text-red-800',
                                                'sedang_diproses' => 'bg-yellow-100 text-yellow-800',
                                                'selesai' => 'bg-green-100 text-green-800'
                                            ];
                                        @endphp
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $statusColors[$case->status] ?? 'bg-gray-100 text-gray-800' }}">
                                            {{ $case->status_name }}
                                        </span>
                                    </td>
                                    
                                    <td class="border border-gray-300 px-6 py-4 text-sm text-gray-900 text-center">
                                        {{ $case->creator->name }}
                                    </td>
                                    
                                    <td class="border border-gray-300 px-6 py-4 text-sm text-gray-900 text-center">
                                        {{ $case->assignedUser?->name ?? '-' }}
                                    </td>
                                    
                                    <td class="border border-gray-300 px-6 py-4 text-center">
                                        <div class="text-sm text-gray-900">
                                            {{ $case->created_at->format('d/m/Y') }}
                                        </div>
                                        <div class="text-xs text-gray-500">
                                            {{ $case->created_at->format('H:i') }}
                                        </div>
                                    </td>
                                    
                                    <td class="border border-gray-300 px-6 py-4 text-center">
                                        <a href="{{ route('legal-cases.show', $case) }}" 
                                           class="text-blue-600 hover:text-blue-900 text-sm">
                                            👁️ Lihat
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="border border-gray-300 px-6 py-12 text-center">
                                        <div class="text-gray-500">
                                            <div class="text-4xl mb-4">📋</div>
                                            <div class="text-lg font-medium mb-2">Tidak ada sengketa ditemukan</div>
                                            <div class="text-sm">
                                                Coba ubah filter atau buat sengketa baru
                                            </div>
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

    <!-- Generate Case Code Modal -->
    <div id="generateModal" class="fixed inset-0 bg-gray-600 bg-opacity-50 overflow-y-auto h-full w-full hidden">
        <div class="relative top-20 mx-auto p-5 border w-96 shadow-lg rounded-md bg-white">
            <div class="mt-3">
                <h3 class="text-lg font-medium text-gray-900 mb-4">🎲 Generate Kode Sengketa</h3>
                <form id="generateForm">
                    @csrf
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Pilih Jenis Sengketa</label>
                        <select name="case_type" required class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            <option value="">Pilih jenis sengketa...</option>
                            @foreach(\App\Models\LegalCase::CASE_TYPES as $code => $name)
                                <option value="{{ $code }}">{{ $name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex justify-end space-x-2">
                        <button type="button" onclick="hideGenerateModal()" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                            Batal
                        </button>
                        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded">
                            🎲 Generate
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        function showGenerateModal() {
            document.getElementById('generateModal').classList.remove('hidden');
        }

        function hideGenerateModal() {
            document.getElementById('generateModal').classList.add('hidden');
        }

        document.getElementById('generateForm').addEventListener('submit', async function(e) {
            e.preventDefault();
            
            const formData = new FormData(this);
            
            try {
                const response = await fetch('{{ route("admin.generate-case-code") }}', {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    }
                });
                
                const data = await response.json();
                
                if (data.success) {
                    alert(`✅ ${data.message}`);
                    hideGenerateModal();
                    window.location.reload();
                } else {
                    alert('❌ Gagal generate kode sengketa');
                }
            } catch (error) {
                alert('❌ Terjadi kesalahan: ' + error.message);
            }
        });

        function editCaseCode(caseId, currentCode) {
            // Hide display, show edit form
            document.querySelector(`.case-code-display-${caseId}`).classList.add('hidden');
            document.querySelector(`.case-code-edit-${caseId}`).classList.remove('hidden');
        }

        function cancelEditCaseCode(caseId) {
            // Show display, hide edit form
            document.querySelector(`.case-code-display-${caseId}`).classList.remove('hidden');
            document.querySelector(`.case-code-edit-${caseId}`).classList.add('hidden');
        }

    </script>
</x-app-layout>