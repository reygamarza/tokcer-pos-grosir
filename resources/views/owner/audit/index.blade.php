<x-app-layout>
    @section('title', 'Audit Trail Aktivitas Sistem')

    <div class="bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        <div class="mb-6">
            <h2 class="text-base font-bold text-slate-800">Riwayat Perubahan Data Penting (FR-22 & NFR-10)</h2>
            <p class="text-xs text-slate-500">Mencatat pelaku, waktu, nilai lama, dan nilai baru secara otomatis untuk keamanan data toko.</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse text-sm">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-slate-600">
                        <th class="py-3 px-4 font-semibold">Waktu</th>
                        <th class="py-3 px-4 font-semibold">Pelaku</th>
                        <th class="py-3 px-4 font-semibold">Aktivitas</th>
                        <th class="py-3 px-4 font-semibold">Detail Perubahan (Nilai Lama → Baru)</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-200">
                    @forelse($logs as $log)
                    <tr class="hover:bg-slate-50">
                        <td class="py-3 px-4 text-xs text-slate-500 whitespace-nowrap">{{ $log->created_at->format('d/m/Y H:i:s') }}</td>
                        <td class="py-3 px-4 font-semibold text-slate-800">{{ $log->causer->name ?? 'Sistem / Seeder' }}</td>
                        <td class="py-3 px-4">
                            <span class="px-2 py-0.5 text-xs rounded bg-blue-50 text-blue-700 font-medium">
                                {{ $log->description }}
                            </span>
                        </td>
                        <td class="py-3 px-4 text-xs font-mono text-slate-600">
                            @if($log->properties->has('old'))
                                <div class="text-rose-600">Lama: {{ json_encode($log->properties['old']) }}</div>
                            @endif
                            @if($log->properties->has('attributes'))
                                <div class="text-emerald-700">Baru: {{ json_encode($log->properties['attributes']) }}</div>
                            @endif
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-8 text-center text-slate-400">Belum ada aktivitas tercatat.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">{{ $logs->links() }}</div>
    </div>
</x-app-layout>
