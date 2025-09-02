<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                    Detail Kasus: {{ $legalCase->case_code }}
                </h2>
                <p class="text-sm text-gray-600 mt-1">
                    {{ $legalCase->case_type_name }} • Dibuat {{ $legalCase->created_at->format('d M Y H:i') }}
                </p>
            </div>
            <div class="flex space-x-2">
                @can('update', $legalCase)
                    @if(auth()->user()->role === 'admin')
                        <a href="{{ route('legal-cases.edit', $legalCase) }}" 
                           class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                            📝 Update
                        </a>
                    @endif
                    <a href="{{ route('legal-cases.update-status-form', $legalCase) }}" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                        📄 Update Dokumen & Status
                    </a>
                    <a href="{{ route('reports.single-legal-case-pdf', $legalCase) }}" target="_blank" class="bg-red-500 hover:bg-red-700 text-white font-bold py-2 px-4 rounded inline-flex items-center">
                        📋 Ekspor PDF
                    </a>
                @endcan
                <a href="{{ route('legal-cases.index') }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    « Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <!-- Update Dokumen & Status Form (Hidden by default) -->
    @can('update', $legalCase)
        <div id="updateForm" class="hidden bg-white shadow-sm sm:rounded-lg mx-6 mb-6">
            <div class="p-6 border-l-4 border-green-500">
                <h3 class="text-lg font-medium text-gray-900 mb-4">📄 Perbarui Dokumen & Status Kasus</h3>
                
                <form action="{{ route('legal-cases.update', $legalCase) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- Status Update -->
                        <div class="relative z-10">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Perbarui Status Kasus</label>
                            <select name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 relative z-20">
                                <option value="belum_diproses" {{ $legalCase->status == 'belum_diproses' ? 'selected' : '' }}>Belum Diproses</option>
                                <option value="sedang_diproses" {{ $legalCase->status == 'sedang_diproses' ? 'selected' : '' }}>Sedang Diproses</option>
                                <option value="selesai" {{ $legalCase->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
                        </div>
                        
                    </div>
                    
                    <!-- Upload Dokumen -->
                    <div class="mt-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Unggah Dokumen Pendukung (Opsional)</label>
                        <input type="file" name="document" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" 
                               class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500">
                        <p class="text-xs text-gray-500 mt-1">Format: PDF, DOC, DOCX, JPG, PNG. Maksimal 2MB</p>
                    </div>
                    
                    <!-- Nama Dokumen -->
                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Nama Dokumen (jika diunggah)</label>
                        <input type="text" name="document_name" placeholder="Masukkan nama dokumen..."
                               class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500">
                    </div>
                    
                    <!-- Proses -->
                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Proses</label>
                        <input type="text" name="process" placeholder="Masukkan nama proses (misal: Verifikasi Dokumen)"
                               class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500">
                    </div>
                    
                    <!-- Tahapan -->
                    <div class="mt-4">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Tahapan</label>
                        <textarea name="notes" rows="3" placeholder="Tambahkan tahapan untuk perubahan ini..."
                                  class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500"></textarea>
                    </div>
                    
                    <div class="flex space-x-3 mt-6">
                        <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-6 rounded">
                            💾 Simpan Update
                        </button>
                        <button type="button" onclick="toggleUpdateForm()" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded">
                            ❌ Batalkan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endcan

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            
            @if (session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 rounded-lg p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <span class="text-green-400">✅</span>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-green-800">
                                {{ session('success') }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                    <div class="flex">
                        <div class="flex-shrink-0">
                            <span class="text-red-400">⚠️</span>
                        </div>
                        <div class="ml-3">
                            <p class="text-sm font-medium text-red-800">
                                {{ session('error') }}
                            </p>
                        </div>
                    </div>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
                
                <!-- Main Content -->
                <div class="lg:col-span-2 space-y-6">
                    
                    <!-- Case Overview -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex justify-between items-start mb-4">
                                <h3 class="text-lg font-medium text-gray-900">{{ $legalCase->title }}</h3>
                                <div class="flex space-x-2">
                                    @if($legalCase->priority === 'kritis')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            🔥 Kritis
                                        </span>
                                    @elseif($legalCase->priority === 'tinggi')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                            ⚡ Tinggi
                                        </span>
                                    @elseif($legalCase->priority === 'sedang')
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            📋 Sedang
                                        </span>
                                    @else
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-gray-100 text-gray-800">
                                            📝 Rendah
                                        </span>
                                    @endif
                                    
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                        {{ $legalCase->case_type_name }}
                                    </span>
                                </div>
                            </div>
                            
                            <div class="prose max-w-none">
                                <p class="text-gray-700 leading-relaxed">{{ $legalCase->description }}</p>
                            </div>
                            
                            @if($legalCase->notes)
                                <div class="mt-4 p-4 bg-gray-50 rounded-lg">
                                    <h4 class="text-sm font-medium text-gray-900 mb-2">Catatan:</h4>
                                    <p class="text-sm text-gray-700">{{ $legalCase->notes }}</p>
                                </div>
                            @endif
                        </div>
                    </div>


                    <!-- Parties Section -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-medium text-gray-900">👥 Pihak Terkait</h3>
                                @can('update', $legalCase)
                                    <a href="{{ route('case-parties.create', $legalCase) }}" 
                                       class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                                        ➕ Tambah Pihak
                                    </a>
                                @endcan
                            </div>
                            
                            @if($legalCase->parties->count() > 0)
                                <!-- Parties Summary -->
                                <div class="grid grid-cols-1 md:grid-cols-4 gap-4 mb-6">
                                    @php
                                        $partyStats = $legalCase->parties->groupBy('party_type')->map->count();
                                        $partyIcons = [
                                            'penggugat' => ['icon' => '👨‍💼', 'color' => 'bg-blue-600'],
                                            'tergugat' => ['icon' => '👤', 'color' => 'bg-red-600'],
                                            'debitor' => ['icon' => '💳', 'color' => 'bg-red-500'],
                                            'penjamin' => ['icon' => '🤝', 'color' => 'bg-blue-500'],
                                            'saksi' => ['icon' => '👁️', 'color' => 'bg-green-500'],
                                            'ahli_waris' => ['icon' => '👨‍👩‍👧‍👦', 'color' => 'bg-purple-500'],
                                            'kuasa_hukum' => ['icon' => '⚖️', 'color' => 'bg-yellow-500'],
                                            'pihak_ketiga' => ['icon' => '👤', 'color' => 'bg-indigo-500'],
                                            'lainnya' => ['icon' => '📝', 'color' => 'bg-gray-500']
                                        ];
                                    @endphp
                                    
                                    @foreach(\App\Models\CaseParty::PARTY_TYPES as $type => $name)
                                        @if($partyStats->has($type))
                                            <div class="bg-white border border-gray-200 rounded-lg p-3">
                                                <div class="flex items-center">
                                                    <div class="flex-shrink-0">
                                                        <div class="w-8 h-8 {{ $partyIcons[$type]['color'] }} rounded-full flex items-center justify-center text-white text-sm">
                                                            {{ $partyIcons[$type]['icon'] }}
                                                        </div>
                                                    </div>
                                                    <div class="ml-3">
                                                        <p class="text-sm font-medium text-gray-900">{{ $name }}</p>
                                                        <p class="text-sm text-gray-500">{{ $partyStats[$type] }} orang</p>
                                                    </div>
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>

                                <!-- Quick View of Primary Parties -->
                                <div class="space-y-3">
                                    @foreach($legalCase->parties->take(3) as $party)
                                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100">
                                            <div class="flex items-center">
                                                <div class="flex-shrink-0">
                                                    <div class="h-10 w-10 rounded-full bg-gradient-to-r from-blue-500 to-purple-600 flex items-center justify-center text-white font-bold">
                                                        {{ strtoupper(substr($party->name, 0, 1)) }}
                                                    </div>
                                                </div>
                                                <div class="ml-3">
                                                    <p class="text-sm font-medium text-gray-900">{{ $party->name }}</p>
                                                    <div class="flex items-center space-x-2 text-xs text-gray-500">
                                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-blue-100 text-blue-800">
                                                            {{ $party->party_type_name }}
                                                        </span>
                                                        @if($party->phone)
                                                            <span>📱 {{ $party->phone }}</span>
                                                        @endif
                                                        @if($party->identity_number)
                                                            <span>🪪 {{ $party->identity_number }}</span>
                                                        @endif
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="flex space-x-2">
                                                <a href="{{ route('case-parties.show', [$legalCase, $party]) }}" 
                                                   class="text-blue-600 hover:text-blue-900 text-sm">
                                                    👁️ Lihat
                                                </a>
                                            </div>
                                        </div>
                                    @endforeach
                                    
                                    @if($legalCase->parties->count() > 3)
                                        <div class="text-center py-2">
                                            <a href="{{ route('case-parties.index', $legalCase) }}" 
                                               class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                                                Lihat semua {{ $legalCase->parties->count() }} pihak →
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            @else
                                <!-- Empty State -->
                                <div class="text-center py-8">
                                    <div class="text-4xl mb-4">👥</div>
                                    <h4 class="text-lg font-medium text-gray-900 mb-2">Belum ada pihak terkait</h4>
                                    <p class="text-sm text-gray-500 mb-4">Tambahkan data debitor, penjamin, saksi, atau pihak lain yang terlibat dalam kasus ini</p>
                                    @can('update', $legalCase)
                                        <a href="{{ route('case-parties.create', $legalCase) }}" 
                                           class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                                            ➕ Tambah Pihak Pertama
                                        </a>
                                    @endcan
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Riwayat Perubahan Section -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">📋 Riwayat Perubahan Kasus</h3>
                            
                            @if($legalCase->statusLogs->count() > 0)
                                <div class="overflow-x-auto">
                                    <table class="min-w-full divide-y divide-gray-200 border border-gray-300">
                                        <thead class="bg-green-600 text-white">
                                            <tr>
                                                <th class="border border-gray-300 px-4 py-2 text-left text-xs font-medium uppercase tracking-wider">Tanggal</th>
                                                <th class="border border-gray-300 px-4 py-2 text-left text-xs font-medium uppercase tracking-wider">Proses</th>
                                                <th class="border border-gray-300 px-4 py-2 text-left text-xs font-medium uppercase tracking-wider">Tahapan</th>
                                                <th class="border border-gray-300 px-4 py-2 text-left text-xs font-medium uppercase tracking-wider">Bukti Dokumen</th>
                                            </tr>
                                        </thead>
                                        <tbody class="bg-white divide-y divide-gray-200">
                                            @foreach($legalCase->statusLogs->where('field_name', 'manual_update')->sortBy('created_at') as $index => $log)
                                                <tr class="{{ $index % 2 == 0 ? 'bg-gray-50' : 'bg-white' }}">
                                                    <td class="border border-gray-300 px-4 py-2 text-sm text-gray-900">
                                                        {{ $log->created_at->setTimezone('Asia/Jakarta')->locale('id')->isoFormat('dddd, D MMMM Y H:mm') }}
                                                    </td>
                                                    <td class="border border-gray-300 px-4 py-2 text-sm font-medium text-gray-900">
                                                        {{ $log->old_value ?: 'Proses Manual' }}
                                                    </td>
                                                    <td class="border border-gray-300 px-4 py-2 text-sm">
                                                        <div class="text-gray-700">
                                                            {{ $log->new_value ?: '-' }}
                                                        </div>
                                                    </td>
                                                    <td class="border border-gray-300 px-4 py-2 text-sm text-center">
                                                        @php
                                                            // Cari dokumen yang diupload sekitar waktu log ini (dalam 1 menit)
                                                            $relatedDoc = $legalCase->documents()
                                                                ->where('uploaded_by', $log->user_id)
                                                                ->whereBetween('created_at', [
                                                                    $log->created_at->subMinute(),
                                                                    $log->created_at->addMinute()
                                                                ])
                                                                ->first();
                                                        @endphp
                                                        
                                                        @if($relatedDoc)
                                                            <a href="{{ route('documents.download', $relatedDoc) }}" 
                                                               class="text-blue-600 hover:text-blue-800 underline"
                                                               download>
                                                                📄 {{ $relatedDoc->document_name }}
                                                            </a>
                                                        @else
                                                            <span class="text-gray-500">📋 System Log</span>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-8 text-gray-500">
                                    <div class="text-4xl mb-2">📝</div>
                                    <div class="text-sm">Belum ada riwayat perubahan</div>
                                    <div class="text-xs mt-2">Riwayat akan muncul setelah ada perubahan pada kasus</div>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Feedback Section -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-medium text-gray-900">💬 Feedback & Komentar</h3>
                                <button onclick="toggleFeedbackForm()" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">
                                    ➕ Tambah Feedback
                                </button>
                            </div>

                            <!-- Add Feedback Form (Hidden by default) -->
                                <div id="feedbackForm" class="hidden mb-6 p-4 bg-green-50 border border-green-200 rounded-lg">
                                    <form action="{{ route('case-feedback.store', $legalCase) }}" method="POST">
                                        @csrf
                                        <div class="mb-4">
                                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                                Tambahkan Feedback/Komentar
                                            </label>
                                            <textarea name="feedback" rows="3" required
                                                      placeholder="Masukkan feedback, komentar, atau catatan terkait kasus ini..."
                                                      class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500"></textarea>
                                            <p class="text-xs text-gray-500 mt-1">Minimal 5 karakter, maksimal 1000 karakter</p>
                                        </div>
                                        <div class="flex space-x-2">
                                            <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-4 rounded text-sm">
                                                💾 Simpan Feedback
                                            </button>
                                            <button type="button" onclick="toggleFeedbackForm()" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm">
                                                Batal
                                            </button>
                                        </div>
                                    </form>
                                </div>

                            <!-- Display Feedbacks -->
                            @if($legalCase->feedbacks->count() > 0)
                                <div class="space-y-4">
                                    @foreach($legalCase->feedbacks->sortByDesc('created_at') as $feedback)
                                        <div class="border border-gray-200 rounded-lg p-4 bg-gray-50" id="feedback-{{ $feedback->id }}">
                                            <div class="flex justify-between items-start mb-2">
                                                <div class="flex items-center space-x-2">
                                                    <div class="flex-shrink-0">
                                                        <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center text-white text-sm font-medium">
                                                            {{ substr($feedback->user->name, 0, 1) }}
                                                        </div>
                                                    </div>
                                                    <div>
                                                        <p class="text-sm font-medium text-gray-900">{{ $feedback->user->name }}</p>
                                                        <p class="text-xs text-gray-500">
                                                            {{ $feedback->created_at->format('d/m/Y H:i') }}
                                                            @if($feedback->created_at != $feedback->updated_at)
                                                                <span class="italic">(diedit {{ $feedback->updated_at->format('d/m/Y H:i') }})</span>
                                                            @endif
                                                        </p>
                                                    </div>
                                                </div>

                                                <!-- Action buttons for editing -->
                                                @if(auth()->user()->role === 'admin' || (auth()->user()->role === 'manager' && $feedback->user_id === auth()->id()))
                                                    <div class="flex space-x-2">
                                                        <button onclick="editFeedback({{ $feedback->id }})" class="text-blue-600 hover:text-blue-900 text-xs">
                                                            ✏️ Edit
                                                        </button>
                                                        <form action="{{ route('case-feedback.destroy', $feedback) }}" method="POST" 
                                                              class="inline" onsubmit="return confirm('Yakin ingin menghapus feedback ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-red-600 hover:text-red-900 text-xs">
                                                                🗑️ Hapus
                                                            </button>
                                                        </form>
                                                    </div>
                                                @endif
                                            </div>

                                            <!-- Feedback Content -->
                                            <div class="feedback-content-{{ $feedback->id }}">
                                                <p class="text-sm text-gray-700 whitespace-pre-wrap">{{ $feedback->feedback }}</p>
                                            </div>

                                            <!-- Edit Form (Hidden) -->
                                            <div class="feedback-edit-{{ $feedback->id }} hidden">
                                                <form action="{{ route('case-feedback.update', $feedback) }}" method="POST" class="mt-2">
                                                    @csrf
                                                    @method('PUT')
                                                    <textarea name="feedback" rows="3" required
                                                              class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ $feedback->feedback }}</textarea>
                                                    <div class="flex space-x-2 mt-2">
                                                        <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-1 px-3 rounded text-xs">
                                                            💾 Update
                                                        </button>
                                                        <button type="button" onclick="cancelEdit({{ $feedback->id }})" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-1 px-3 rounded text-xs">
                                                            Batal
                                                        </button>
                                                    </div>
                                                </form>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="text-center py-8 text-gray-500">
                                    <div class="text-4xl mb-2">💬</div>
                                    <div class="text-sm">Belum ada feedback untuk kasus ini</div>
                                    <p class="text-xs mt-2">Klik tombol "Tambah Feedback" untuk memberikan komentar</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="space-y-6">
                    
                    <!-- Progress Overview -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Status Kasus</h3>
                            
                            <div class="text-center mb-4">
                                <div class="text-2xl font-bold text-gray-900 mb-1">
                                    {{ ucfirst($legalCase->status) }}
                                </div>
                                <div class="text-sm text-gray-600">
                                    Status saat ini
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Case Info -->
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Kasus</h3>
                            
                            <dl class="space-y-3">
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Status</dt>
                                    <dd class="text-sm text-gray-900">{{ $legalCase->status_name }}</dd>
                                </div>
                                
                                <div>
                                    <dt class="text-sm font-medium text-gray-500">Pembuat Kasus</dt>
                                    <dd class="text-sm text-gray-900">{{ $legalCase->creator->name }}</dd>
                                </div>
                                
                                
                                
                                @if($legalCase->estimated_resolution_days)
                                    <div>
                                        <dt class="text-sm font-medium text-gray-500">Estimasi Penyelesaian</dt>
                                        <dd class="text-sm text-gray-900">{{ $legalCase->estimated_resolution_days }} hari</dd>
                                    </div>
                                @endif
                            </dl>
                        </div>
                    </div>

                    <!-- Dokumen Kasus - Admin Only -->
                    @if(auth()->user()->role === 'admin')
                    <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                        <div class="p-6">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-medium text-gray-900">📁 Dokumen Kasus</h3>
                                <button onclick="toggleDocumentForm()" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                                    📤 Upload Dokumen
                                </button>
                            </div>

                                <!-- Upload Form (Hidden by default) -->
                                @can('update', $legalCase)
                                    <div id="documentForm" class="hidden mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                                        <form action="{{ route('documents.upload', $legalCase) }}" method="POST" enctype="multipart/form-data">
                                            @csrf
                                            <div class="grid grid-cols-1 gap-4">
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                                        Pilih File
                                                    </label>
                                                    <input type="file" name="document" accept=".pdf,.doc,.docx,.jpg,.jpeg,.png" required
                                                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                                    <p class="text-xs text-gray-500 mt-1">
                                                        Format yang didukung: PDF, DOC, DOCX, JPG, PNG. Maksimal 2MB
                                                    </p>
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                                        Nama Dokumen (Opsional)
                                                    </label>
                                                    <input type="text" name="document_name" placeholder="Masukkan nama dokumen yang mudah diingat..."
                                                           class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                                        Jenis Dokumen
                                                    </label>
                                                    <select name="document_type" required class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                                        <option value="">Pilih jenis dokumen</option>
                                                        <option value="kontrak">📄 Kontrak</option>
                                                        <option value="surat">✉️ Surat</option>
                                                        <option value="bukti">📋 Bukti</option>
                                                        <option value="foto">📷 Foto</option>
                                                        <option value="lainnya">📎 Lainnya</option>
                                                    </select>
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                                        Keterangan (Opsional)
                                                    </label>
                                                    <textarea name="description" rows="2" placeholder="Tambahkan keterangan dokumen..."
                                                              class="w-full border-gray-300 rounded-md shadow-sm focus:border-blue-500 focus:ring-blue-500"></textarea>
                                                </div>
                                            </div>
                                            <div class="flex space-x-2 mt-4">
                                                <button type="submit" class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded text-sm">
                                                    📤 Upload Dokumen
                                                </button>
                                                <button type="button" onclick="toggleDocumentForm()" class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded text-sm">
                                                    Batal
                                                </button>
                                            </div>
                                        </form>
                                    </div>
                                @endcan

                                <!-- Display Documents -->
                                @if($legalCase->documents->count() > 0)
                                    <div class="space-y-3 max-h-96 overflow-y-auto">
                                        @foreach($legalCase->documents as $document)
                                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded border">
                                                <div class="flex items-center space-x-3">
                                                    <div class="text-blue-500">
                                                        @if(in_array(pathinfo($document->file_name, PATHINFO_EXTENSION), ['pdf']))
                                                            📄
                                                        @elseif(in_array(pathinfo($document->file_name, PATHINFO_EXTENSION), ['doc', 'docx']))
                                                            📝
                                                        @elseif(in_array(pathinfo($document->file_name, PATHINFO_EXTENSION), ['jpg', 'jpeg', 'png']))
                                                            🖼️
                                                        @else
                                                            📎
                                                        @endif
                                                    </div>
                                                    <div>
                                                        <div class="text-sm font-medium text-gray-900">
                                                            {{ $document->document_name ?? $document->file_name }}
                                                        </div>
                                                        <div class="text-xs text-gray-500">
                                                            {{ number_format($document->file_size / 1024, 1) }} KB • 
                                                            Diunggah oleh {{ $document->uploader->name ?? 'Unknown' }} • 
                                                            {{ $document->created_at->format('d M Y H:i') }}
                                                        </div>
                                                    </div>
                                                </div>
                                                <div class="flex items-center space-x-2">
                                                    <a href="{{ route('documents.download', $document) }}" 
                                                       class="text-blue-600 hover:text-blue-800 text-sm">
                                                        ⬇️ Download
                                                    </a>
                                                    @can('update', $legalCase)
                                                        <form action="{{ route('documents.destroy', $document) }}" 
                                                              method="POST" class="inline"
                                                              onsubmit="return confirm('⚠️ Yakin ingin menghapus dokumen ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="text-red-600 hover:text-red-800 text-sm">
                                                                🗑️ Hapus
                                                            </button>
                                                        </form>
                                                    @endcan
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                @else
                                    <div class="text-center py-8 text-gray-500">
                                        <div class="text-4xl mb-2">📁</div>
                                        <div class="text-sm">Belum ada dokumen yang diunggah</div>
                                        @can('update', $legalCase)
                                            <p class="text-xs mt-2">Klik tombol "Upload Dokumen" untuk menambahkan file</p>
                                        @endcan
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endif

                </div>
            </div>
        </div>
    </div>

    <script>
        function toggleUpdateForm() {
            const updateForm = document.getElementById('updateForm');
            updateForm.classList.toggle('hidden');
        }

        function toggleDocumentForm() {
            const documentForm = document.getElementById('documentForm');
            documentForm.classList.toggle('hidden');
        }

        function toggleFeedbackForm() {
            const feedbackForm = document.getElementById('feedbackForm');
            feedbackForm.classList.toggle('hidden');
        }

        function editFeedback(feedbackId) {
            // Hide content, show edit form
            document.querySelector(`.feedback-content-${feedbackId}`).classList.add('hidden');
            document.querySelector(`.feedback-edit-${feedbackId}`).classList.remove('hidden');
        }

        function cancelEdit(feedbackId) {
            // Show content, hide edit form
            document.querySelector(`.feedback-content-${feedbackId}`).classList.remove('hidden');
            document.querySelector(`.feedback-edit-${feedbackId}`).classList.add('hidden');
        }
    </script>
</x-app-layout>