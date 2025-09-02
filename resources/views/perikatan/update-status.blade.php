<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Perbarui Status & Dokumen Perikatan') }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('perikatan.show', $legalCase) }}" 
                   class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                    ← Kembali
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Header Perikatan -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 border-l-4 border-purple-500">
                    <h3 class="text-lg font-medium text-gray-900 mb-2">{{ $legalCase->title }}</h3>
                    <div class="text-sm text-gray-600">
                        <p><strong>Kode Perikatan:</strong> {{ $legalCase->case_code }}</p>
                        <p><strong>Status Saat Ini:</strong> 
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($legalCase->status === 'selesai') bg-green-100 text-green-800
                                @elseif($legalCase->status === 'sedang_diproses') bg-yellow-100 text-yellow-800
                                @else bg-red-100 text-red-800 @endif">
                                {{ ucwords(str_replace('_', ' ', $legalCase->status)) }}
                            </span>
                        </p>
                        <p><strong>Jenis:</strong> 
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                                {{ $legalCase->caseType->name }}
                            </span>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Form Update Status & Dokumen -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-6">📄 Perbarui Status & Dokumen Perikatan</h3>
                    
                    <form action="{{ route('perikatan.update-status', $legalCase) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')
                        
                        <!-- Status Update -->
                        <div class="relative z-10 mb-6">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Perbarui Status Perikatan</label>
                            <select name="status" class="w-full rounded-md border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 relative z-20">
                                <option value="">-- Pilih Status --</option>
                                <option value="belum_diproses" {{ $legalCase->status == 'belum_diproses' ? 'selected' : '' }}>Belum Diproses</option>
                                <option value="sedang_diproses" {{ $legalCase->status == 'sedang_diproses' ? 'selected' : '' }}>Sedang Diproses</option>
                                <option value="selesai" {{ $legalCase->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                            </select>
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
                            <input type="text" name="process" placeholder="Masukkan nama proses (misal: Review Kontrak)" required
                                   class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500">
                        </div>
                        
                        <!-- Tahapan -->
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">Tahapan</label>
                            <textarea name="notes" rows="4" placeholder="Tambahkan tahapan untuk perubahan ini..." required
                                      class="w-full border-gray-300 rounded-md shadow-sm focus:border-green-500 focus:ring-green-500"></textarea>
                        </div>
                        
                        <div class="flex space-x-3 mt-6">
                            <button type="submit" class="bg-green-500 hover:bg-green-700 text-white font-bold py-2 px-6 rounded">
                                💾 Simpan Update
                            </button>
                            <a href="{{ route('perikatan.show', $legalCase) }}" 
                               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded">
                                ❌ Batalkan
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>