<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Tambah Kasus Hukum Baru
            </h2>
            <a href="{{ route('legal-cases.index') }}" 
               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                « Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    
                    @if ($errors->any())
                        <div class="mb-6 bg-red-50 border border-red-200 rounded-lg p-4">
                            <div class="flex">
                                <div class="flex-shrink-0">
                                    <span class="text-red-400">⚠️</span>
                                </div>
                                <div class="ml-3">
                                    <h3 class="text-sm font-medium text-red-800">
                                        Ada beberapa error yang perlu diperbaiki:
                                    </h3>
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

                    <form method="POST" action="{{ route('legal-cases.store') }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf
                        
                        <!-- Case Type -->
                        <div>
                            <label for="case_type" class="block text-sm font-medium text-gray-700 mb-1">
                                Jenis Sengketa <span class="text-red-500">*</span>
                            </label>
                            <select id="case_type" name="case_type" required
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                <option value="">Pilih jenis sengketa...</option>
                                @foreach($caseTypes as $caseType)
                                    <option value="{{ $caseType->code }}" {{ old('case_type') == $caseType->code ? 'selected' : '' }}>
                                        {{ $caseType->name }}
                                    </option>
                                @endforeach
                            </select>
                            <p class="mt-1 text-sm text-gray-500">
                                Kode sengketa akan auto-generate berdasarkan jenis (contoh: KB-2025-08-001)
                            </p>
                        </div>

                        <!-- Title -->
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                                Judul Kasus <span class="text-red-500">*</span>
                            </label>
                            <input type="text" id="title" name="title" value="{{ old('title') }}" required
                                   placeholder="Masukkan judul sengketa yang deskriptif (min. 10 karakter)"
                                   class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                                Deskripsi Kasus <span class="text-red-500">*</span>
                            </label>
                            <textarea id="description" name="description" rows="4" required
                                      placeholder="Jelaskan detail kasus secara lengkap (min. 20 karakter)"
                                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description') }}</textarea>
                        </div>

                        <!-- Priority -->
                        <div>
                            <label for="priority" class="block text-sm font-medium text-gray-700 mb-1">
                                Prioritas
                            </label>
                            <select id="priority" name="priority"
                                    class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                @foreach(\App\Models\LegalCase::PRIORITY_OPTIONS as $key => $name)
                                    <option value="{{ $key }}" {{ old('priority', 'sedang') == $key ? 'selected' : '' }}>
                                        {{ $name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <!-- Primary Party Information -->
                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-6">
                            <h3 class="text-lg font-medium text-blue-900 mb-4">👤 Informasi Para Pihak</h3>
                            <p class="text-sm text-blue-700 mb-4">
                                Masukkan data penggugat dan tergugat dalam kasus ini
                            </p>
                            
                            <!-- Penggugat Section -->
                            <div class="mb-6">
                                <h4 class="text-md font-medium text-blue-800 mb-3">📝 Data Penggugat</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="penggugat_name" class="block text-sm font-medium text-gray-700 mb-1">
                                            Nama Penggugat <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" id="penggugat_name" name="penggugat_name" 
                                               value="{{ old('penggugat_name') }}" required
                                               placeholder="Nama lengkap penggugat"
                                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                    <div>
                                        <label for="penggugat_phone" class="block text-sm font-medium text-gray-700 mb-1">
                                            No. Telepon
                                        </label>
                                        <input type="text" id="penggugat_phone" name="penggugat_phone" 
                                               value="{{ old('penggugat_phone') }}"
                                               placeholder="Nomor telepon penggugat"
                                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>
                                    <div class="md:col-span-2">
                                        <label for="penggugat_address" class="block text-sm font-medium text-gray-700 mb-1">
                                            Alamat Penggugat
                                        </label>
                                        <textarea id="penggugat_address" name="penggugat_address" rows="2"
                                                  placeholder="Alamat lengkap penggugat"
                                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('penggugat_address') }}</textarea>
                                    </div>
                                </div>
                            </div>
                            
                            <!-- Tergugat Section -->
                            <div>
                                <h4 class="text-md font-medium text-red-800 mb-3">⚖️ Data Tergugat</h4>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="tergugat_name" class="block text-sm font-medium text-gray-700 mb-1">
                                            Nama Tergugat <span class="text-red-500">*</span>
                                        </label>
                                        <input type="text" id="tergugat_name" name="tergugat_name" 
                                               value="{{ old('tergugat_name') }}" required
                                               placeholder="Nama lengkap tergugat"
                                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                                    </div>
                                    <div>
                                        <label for="tergugat_phone" class="block text-sm font-medium text-gray-700 mb-1">
                                            No. Telepon
                                        </label>
                                        <input type="text" id="tergugat_phone" name="tergugat_phone" 
                                               value="{{ old('tergugat_phone') }}"
                                               placeholder="Nomor telepon tergugat"
                                               class="w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">
                                    </div>
                                    <div class="md:col-span-2">
                                        <label for="tergugat_address" class="block text-sm font-medium text-gray-700 mb-1">
                                            Alamat Tergugat
                                        </label>
                                        <textarea id="tergugat_address" name="tergugat_address" rows="2"
                                                  placeholder="Alamat lengkap tergugat"
                                                  class="w-full rounded-md border-gray-300 shadow-sm focus:border-red-500 focus:ring-red-500">{{ old('tergugat_address') }}</textarea>
                                    </div>
                                </div>
                            </div>

                        </div>

                        <!-- Notes -->
                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">
                                Catatan Tambahan
                            </label>
                            <textarea id="notes" name="notes" rows="3"
                                      placeholder="Catatan atau informasi tambahan (opsional)"
                                      class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('notes') }}</textarea>
                        </div>

                        <!-- Upload Dokumen -->
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-6">
                            <h3 class="text-lg font-medium text-gray-900 mb-4">📄 Upload Dokumen Pendukung</h3>
                            <p class="text-sm text-gray-600 mb-4">
                                Upload dokumen pendukung seperti surat, kontrak, bukti, dll (opsional)
                            </p>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="document" class="block text-sm font-medium text-gray-700 mb-1">
                                        Pilih File
                                    </label>
                                    <input type="file" id="document" name="document" 
                                           accept=".pdf,.doc,.docx,.jpg,.jpeg,.png"
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <p class="mt-1 text-sm text-gray-500">
                                        Format: PDF, DOC, DOCX, JPG, PNG (Max: 2MB)
                                    </p>
                                </div>
                                
                                <div>
                                    <label for="document_type" class="block text-sm font-medium text-gray-700 mb-1">
                                        Jenis Dokumen
                                    </label>
                                    <select id="document_type" name="document_type"
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Pilih jenis dokumen...</option>
                                        <option value="surat_permohonan">Surat Permohonan</option>
                                        <option value="kontrak">Kontrak/Perjanjian</option>
                                        <option value="bukti_pembayaran">Bukti Pembayaran</option>
                                        <option value="identitas">Identitas</option>
                                        <option value="laporan">Laporan</option>
                                        <option value="foto">Foto/Gambar</option>
                                        <option value="lainnya">Lainnya</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mt-4">
                                <label for="document_description" class="block text-sm font-medium text-gray-700 mb-1">
                                    Deskripsi Dokumen
                                </label>
                                <textarea id="document_description" name="document_description" rows="2"
                                          placeholder="Jelaskan isi atau tujuan dokumen ini (opsional)"
                                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('document_description') }}</textarea>
                            </div>
                            
                            <div class="mt-4 bg-blue-50 border border-blue-200 rounded-md p-3">
                                <div class="flex">
                                    <div class="flex-shrink-0">
                                        <span class="text-blue-500">💡</span>
                                    </div>
                                    <div class="ml-3">
                                        <p class="text-sm text-blue-800">
                                            <strong>Info:</strong> Dokumen akan otomatis tersimpan setelah kasus dibuat. 
                                            Anda juga dapat menambah dokumen lain setelah kasus disimpan.
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>


                        <!-- Submit Buttons -->
                        <div class="flex justify-end space-x-3 pt-6 border-t">
                            <a href="{{ route('legal-cases.index') }}" 
                               class="bg-gray-300 hover:bg-gray-400 text-gray-800 font-bold py-2 px-4 rounded">
                                Batal
                            </a>
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded">
                                💾 Simpan Kasus
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>