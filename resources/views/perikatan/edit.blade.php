<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                Edit Perikatan: {{ $legalCase->case_code }}
            </h2>
            <a href="{{ route('perikatan.show', $legalCase) }}" 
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

                    <form method="POST" action="{{ route('perikatan.update', $legalCase) }}" class="space-y-6">
                        @csrf
                        @method('PUT')

                        <!-- Basic Case Information -->
                        <div class="bg-white p-6 rounded-lg border border-gray-200">
                            <!-- Case Type -->
                            <div class="mb-6">
                                <label for="case_type" class="block text-sm font-medium text-gray-700 mb-1">
                                    Jenis Perikatan <span class="text-red-500">*</span>
                                </label>
                                <select name="case_type" id="case_type" required 
                                        class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                    <option value="">Pilih jenis perikatan...</option>
                                    @foreach($caseTypes as $type)
                                        <option value="{{ $type->id }}" {{ old('case_type', $legalCase->case_type) == $type->id ? 'selected' : '' }}>
                                            {{ $type->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Case Title -->
                            <div class="mb-6">
                                <label for="title" class="block text-sm font-medium text-gray-700 mb-1">
                                    Judul Perikatan <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="title" id="title" value="{{ old('title', $legalCase->title) }}" required
                                       placeholder="Masukkan judul perikatan yang deskriptif"
                                       class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                            </div>

                            <!-- Case Description -->
                            <div class="mb-6">
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-1">
                                    Deskripsi Perikatan <span class="text-red-500">*</span>
                                </label>
                                <textarea name="description" id="description" rows="4" required
                                          placeholder="Jelaskan detail perikatan secara lengkap"
                                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('description', $legalCase->description) }}</textarea>
                            </div>
                        </div>

                        <!-- Penggugat Data -->
                        <div class="bg-blue-50 p-6 rounded-lg border border-blue-200">
                            <h3 class="text-lg font-medium text-blue-900 mb-4 flex items-center">
                                👤 Data Penggugat
                            </h3>
                            
                            @php
                                $penggugat = $legalCase->parties->where('party_type', 'penggugat')->first();
                            @endphp
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label for="penggugat_name" class="block text-sm font-medium text-gray-700 mb-1">
                                        Nama Penggugat <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="penggugat_name" id="penggugat_name" 
                                           value="{{ old('penggugat_name', $penggugat->name ?? '') }}" required
                                           placeholder="Nama lengkap penggugat"
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                                
                                <div>
                                    <label for="penggugat_phone" class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                                    <input type="text" name="penggugat_phone" id="penggugat_phone" 
                                           value="{{ old('penggugat_phone', $penggugat->phone ?? '') }}"
                                           placeholder="Nomor telepon penggugat"
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="penggugat_address" class="block text-sm font-medium text-gray-700 mb-1">Alamat Penggugat</label>
                                <textarea name="penggugat_address" id="penggugat_address" rows="3"
                                          placeholder="Alamat lengkap penggugat"
                                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('penggugat_address', $penggugat->address ?? '') }}</textarea>
                            </div>
                        </div>

                        <!-- Tergugat Data -->
                        <div class="bg-orange-50 p-6 rounded-lg border border-orange-200">
                            <h3 class="text-lg font-medium text-orange-900 mb-4 flex items-center">
                                ⚖️ Data Tergugat
                            </h3>
                            
                            @php
                                $tergugat = $legalCase->parties->where('party_type', 'tergugat')->first();
                            @endphp
                            
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-4">
                                <div>
                                    <label for="tergugat_name" class="block text-sm font-medium text-gray-700 mb-1">
                                        Nama Tergugat <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" name="tergugat_name" id="tergugat_name" 
                                           value="{{ old('tergugat_name', $tergugat->name ?? '') }}" required
                                           placeholder="Nama lengkap tergugat"
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                                
                                <div>
                                    <label for="tergugat_phone" class="block text-sm font-medium text-gray-700 mb-1">No. Telepon</label>
                                    <input type="text" name="tergugat_phone" id="tergugat_phone" 
                                           value="{{ old('tergugat_phone', $tergugat->phone ?? '') }}"
                                           placeholder="Nomor telepon tergugat"
                                           class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">
                                </div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="tergugat_address" class="block text-sm font-medium text-gray-700 mb-1">Alamat Tergugat</label>
                                <textarea name="tergugat_address" id="tergugat_address" rows="3"
                                          placeholder="Alamat lengkap tergugat"
                                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('tergugat_address', $tergugat->address ?? '') }}</textarea>
                            </div>
                        </div>

                        <!-- Additional Notes -->
                        <div class="bg-white p-6 rounded-lg border border-gray-200">
                            <div class="mb-6">
                                <label for="notes" class="block text-sm font-medium text-gray-700 mb-1">Catatan Tambahan</label>
                                <textarea name="notes" id="notes" rows="3"
                                          placeholder="Catatan atau informasi tambahan (opsional)"
                                          class="w-full rounded-md border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500">{{ old('notes', $legalCase->notes) }}</textarea>
                            </div>
                        </div>

                        <!-- Submit Buttons -->
                        <div class="flex justify-between items-center pt-6 border-t border-gray-200">
                            <a href="{{ route('perikatan.show', $legalCase) }}" 
                               class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-6 rounded">
                                Batal
                            </a>
                            <button type="submit" 
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-6 rounded flex items-center">
                                <span class="mr-2">💾</span> Simpan Perubahan
                            </button>
                        </div>

                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>