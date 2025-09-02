<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Dashboard Sistem Sengketa Hukum Bank
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <!-- Welcome Message -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg mb-6">
                <div class="p-6 text-gray-900">
                    <h3 class="text-lg font-medium">Selamat datang, {{ $user->name }}!</h3>
                    <p class="text-gray-600">Role: <span class="font-semibold capitalize">{{ $user->role }}</span></p>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-6">
                <!-- Total Sengketa -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                                    <span class="text-white font-bold">K</span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Total Sengketa</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $totalKasus }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sengketa Sedang Diproses -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-blue-500 rounded-full flex items-center justify-center">
                                    <span class="text-white font-bold">P</span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Sedang Diproses</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $kasusAktif }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Sengketa Selesai -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-gray-500 rounded-full flex items-center justify-center">
                                    <span class="text-white font-bold">S</span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Sengketa Selesai</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $kasusSelesai }}</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Perikatan -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="w-8 h-8 bg-purple-500 rounded-full flex items-center justify-center">
                                    <span class="text-white font-bold">📄</span>
                                </div>
                            </div>
                            <div class="ml-4">
                                <p class="text-sm font-medium text-gray-500">Perikatan</p>
                                <p class="text-2xl font-semibold text-gray-900">{{ $totalPerikatan }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Sengketa Terbaru -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Sengketa Terbaru</h3>
                        <div class="space-y-4">
                            @forelse($recentCases as $case)
                                <div class="border-l-4 {{ $case->caseType && $case->caseType->category === 'perikatan' ? 'border-purple-400' : 'border-blue-400' }} pl-4">
                                    <div class="flex items-center justify-between">
                                        <h4 class="font-medium text-gray-900">{{ $case->case_code }}</h4>
                                        <div class="flex space-x-2">
                                            <span class="text-xs px-2 py-1 {{ $case->caseType && $case->caseType->category === 'perikatan' ? 'bg-purple-100 text-purple-800' : 'bg-blue-100 text-blue-800' }} rounded-full">
                                                {{ $case->caseType && $case->caseType->category === 'perikatan' ? '📄 Perikatan' : '⚖️ Hukum' }}
                                            </span>
                                            <span class="text-xs px-2 py-1 bg-gray-100 rounded-full">
                                                {{ $case->caseType?->name ?? 'Tidak diketahui' }}
                                            </span>
                                        </div>
                                    </div>
                                    <p class="text-sm text-gray-600 mt-1">{{ Str::limit($case->title, 50) }}</p>
                                    <div class="flex items-center justify-between mt-2">
                                        <span class="text-xs text-gray-500">
                                            {{ $case->assignedUser?->name ?? 'Belum ditugaskan' }}
                                        </span>
                                        <div class="flex items-center">
                                            <span class="inline-flex items-center px-2 py-1 rounded-full text-xs font-medium
                                                {{ $case->status === 'selesai' ? 'bg-green-100 text-green-800' : 
                                                   ($case->status === 'sedang_diproses' ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800') }}">
                                                {{ ucfirst(str_replace('_', ' ', $case->status)) }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            @empty
                                <p class="text-gray-500 text-center py-4">Belum ada sengketa terbaru</p>
                            @endforelse
                        </div>
                        <div class="mt-4">
                            <a href="{{ route('legal-cases.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                Lihat semua sengketa →
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Status Statistics -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Statistik Status</h3>
                        <div class="space-y-3">
                            @foreach(['belum_diproses' => 'Belum Diproses', 'sedang_diproses' => 'Sedang Diproses', 'selesai' => 'Selesai'] as $status => $name)
                                @php
                                    $count = $statusStats[$status] ?? 0;
                                    $percentage = $totalSemuaKasus > 0 ? round(($count / $totalSemuaKasus) * 100) : 0;
                                    $colors = ['belum_diproses' => 'gray', 'sedang_diproses' => 'blue', 'selesai' => 'green'];
                                    $color = $colors[$status];
                                @endphp
                                <div>
                                    <div class="flex items-center justify-between mb-1">
                                        <span class="text-sm font-medium text-gray-700">{{ $name }}</span>
                                        <span class="text-sm text-gray-500">{{ $count }} ({{ $percentage }}%)</span>
                                    </div>
                                    <div class="w-full bg-gray-200 rounded-full h-2">
                                        <div class="bg-{{ $color }}-500 h-2 rounded-full" style="width: {{ $percentage }}%"></div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <!-- Case Type Statistics -->
            @if(!empty($caseTypeStats))
            <div class="mt-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <h3 class="text-lg font-medium text-gray-900 mb-4">Statistik Jenis Sengketa</h3>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                            @forelse($caseTypeStats as $typeName => $count)
                                <div class="text-center">
                                    <div class="text-2xl font-bold {{ str_contains($typeName, '📄') ? 'text-purple-600' : 'text-blue-600' }}">{{ $count }}</div>
                                    <div class="text-sm text-gray-500">{{ $typeName }}</div>
                                </div>
                            @empty
                                <div class="text-center col-span-4">
                                    <div class="text-gray-500">Belum ada data jenis sengketa</div>
                                </div>
                            @endforelse
                        </div>
                    </div>
                </div>
            </div>
            @endif


        </div>
    </div>
</x-app-layout>
