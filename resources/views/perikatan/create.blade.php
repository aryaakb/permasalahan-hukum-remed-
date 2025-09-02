<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Tambah Perikatan Baru
            </h2>
            <a href="{{ route('perikatan.index') }}" 
               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded">
                « Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    
                    @if ($errors->any())
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                            <strong>Terdapat kesalahan:</strong>
                            <ul class="mt-2">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (session('error'))
                        <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                            {{ session('error') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('perikatan.store') }}" enctype="multipart/form-data" class="space-y-6">
                        @csrf

                        <!-- Basic Case Information -->
                        <div class="bg-white p-6 rounded-lg border border-gray-200">
                            <!-- Case Type -->
                            <div class="mb-6">
                                <label for="case_type" class="block text-sm font-medium text-gray-700 mb-1">
                                    Jenis Sengketa <span class="text-red-500">*</span>
                                </label>
                                <select name="case_type" id="case_type" required 
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                                        onchange="updateCaseCodePreview()">
                                    <option value="">Pilih jenis sengketa...</option>
                                    @foreach($caseTypes as $type)
                                        <option value="{{ $type->id }}" {{ old('case_type') == $type->id ? 'selected' : '' }}
                                                data-code="{{ $type->code }}">
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <p class="text-sm text-gray-500 mt-1" id="case-code-preview">
                                    Kode sengketa akan auto-generate berdasarkan jenis (contoh: MOU-{{ date('Y-m') }}-001)
                                </p>
                            </div>

                            <!-- Case Title -->
                            <div class="mb-6">
                                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                                    Judul Kasus <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="title" id="title" value="{{ old('title') }}" required
                                       placeholder="Masukkan judul sengketa yang deskriptif"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <!-- Case Description -->
                            <div class="mb-6">
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                                    Deskripsi Kasus <span class="text-red-500">*</span>
                                </label>
                                <textarea name="description" id="description" rows="4" required
                                          placeholder="Jelaskan detail kasus secara lengkap"
                                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description') }}</textarea>
                            </div>

                        </div>

                        <!-- Penggugat Data -->
                        <div class="bg-blue-50 p-6 rounded-lg border border-blue-200">
                            <h3 class="text-lg font-medium text-blue-900 mb-4 flex items-center">
                                👤 Data Penggugat
                            </h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label for="penggugat_name" class="block text-sm font-medium text-gray-700 mb-1">
                                        Nama Penggugat <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="penggugat_name" id="penggugat_name" value="{{ old('penggugat_name') }}" required
                                           placeholder="Nama lengkap penggugat"
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                                
                                <div>
                                    <label for="penggugat_phone" class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                                    <input type="text" name="penggugat_phone" id="penggugat_phone" value="{{ old('penggugat_phone') }}"
                                           placeholder="Nomor telepon penggugat"
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="penggugat_address" class="block text-sm font-medium text-gray-700 mb-1">Alamat Penggugat</label>
                                <textarea name="penggugat_address" id="penggugat_address" rows="3"
                                          placeholder="Alamat lengkap penggugat"
                                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('penggugat_address') }}</textarea>
                            </div>
                        </div>

                        <!-- Tergugat Data -->
                        <div class="bg-orange-50 p-6 rounded-lg border border-orange-200">
                            <h3 class="text-lg font-medium text-orange-900 mb-4 flex items-center">
                                ⚖️ Data Tergugat
                            </h3>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label for="tergugat_name" class="block text-sm font-medium text-gray-700 mb-1">
                                        Nama Tergugat <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="tergugat_name" id="tergugat_name" value="{{ old('tergugat_name') }}" required
                                           placeholder="Nama lengkap tergugat"
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                                
                                <div>
                                    <label for="tergugat_phone" class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                                    <input type="text" name="tergugat_phone" id="tergugat_phone" value="{{ old('tergugat_phone') }}"
                                           placeholder="Nomor telepon tergugat"
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="tergugat_address" class="block text-sm font-medium text-gray-700 mb-1">Alamat Tergugat</label>
                                <textarea name="tergugat_address" id="tergugat_address" rows="3"
                                          placeholder="Alamat lengkap tergugat"
                                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('tergugat_address') }}</textarea>
                            </div>
                        </div>

                        <!-- Additional Notes -->
                        <div class="bg-white p-6 rounded-lg border border-gray-200">
                            <div class="mb-6">
                                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Catatan Tambahan</label>
                                <textarea name="notes" id="notes" rows="3"
                                          placeholder="Catatan atau informasi tambahan (opsional)"
                                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('notes') }}</textarea>
                            </div>
                        </div>

                        <!-- Upload Document -->
                        <div class="bg-purple-50 p-6 rounded-lg border border-purple-200">
                            <h3 class="text-lg font-medium text-purple-900 mb-4 flex items-center">
                                📄 Upload Dokumen Pendukung
                            </h3>
                            <p class="text-sm text-gray-600 mb-4">
                                Upload dokumen pendukung seperti surat, kontrak, bukti, dll (opsional)
                            </p>
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label for="document" class="block text-sm font-medium text-gray-700 mb-1">Pilih File</label>
                                    <input type="file" name="document" id="document" accept=".pdf,.doc,.docx,.jpg,.png"
                                           class="w-full text-sm text-gray-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-sm file:font-semibold file:bg-purple-50 file:text-purple-700 hover:file:bg-purple-100">
                                    <p class="text-xs text-gray-500 mt-1">Format: PDF, DOC, DOCX, JPG, PNG (Max: 2MB)</p>
                                </div>
                                
                                <div>
                                    <label for="document_type" class="block text-sm font-medium text-gray-700 mb-1">Jenis Dokumen</label>
                                    <select name="document_type" id="document_type" 
                                            class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                        <option value="">Pilih jenis dokumen...</option>
                                        <option value="kontrak" {{ old('document_type') == 'kontrak' ? 'selected' : '' }}>Kontrak</option>
                                        <option value="mou" {{ old('document_type') == 'mou' ? 'selected' : '' }}>MOU</option>
                                        <option value="surat_kuasa" {{ old('document_type') == 'surat_kuasa' ? 'selected' : '' }}>Surat Kuasa</option>
                                        <option value="bukti_pembayaran" {{ old('document_type') == 'bukti_pembayaran' ? 'selected' : '' }}>Bukti Pembayaran</option>
                                        <option value="lainnya" {{ old('document_type') == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
                                    </select>
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="document_description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Dokumen</label>
                                <textarea name="document_description" id="document_description" rows="2"
                                          placeholder="Jelaskan isi atau tujuan dokumen ini (opsional)"
                                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('document_description') }}</textarea>
                            </div>

                            <div class="bg-blue-100 border border-blue-300 rounded p-3">
                                <div class="flex items-start">
                                    <div class="text-blue-600 text-lg mr-2">💡</div>
                                    <div class="text-sm text-blue-800">
                                        <strong>Info:</strong> Dokumen akan otomatis tersimpan setelah kasus dibuat. Anda juga dapat menambahkan dokumen lain setelah kasus disimpan.
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                            <a href="{{ route('perikatan.index') }}" 
                               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded">
                                Batal
                            </a>
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded flex items-center">
                                <span class="mr-2">💾</span> Simpan Perikatan
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        function updateCaseCodePreview() {
            const select = document.getElementById('case_type');
            const preview = document.getElementById('case-code-preview');
            const selectedOption = select.options[select.selectedIndex];
            
            if (selectedOption.value) {
                const code = selectedOption.getAttribute('data-code');
                const now = new Date();
                const year = now.getFullYear();
                const month = String(now.getMonth() + 1).padStart(2, '0');
                preview.textContent = `Kode sengketa akan auto-generate berdasarkan jenis (contoh: ${code}-${year}-${month}-001)`;
            } else {
                preview.textContent = 'Kode sengketa akan auto-generate berdasarkan jenis (contoh: MOU-{{ date("Y-m") }}-001)';
            }
        }
    </script>
</x-app-layout>