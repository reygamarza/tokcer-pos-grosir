<x-app-layout>
    @section('title', 'Audit Trail Aktivitas Sistem')

    <div class="space-y-5">
        <div class="bg-white rounded-2xl border border-[#E6E2DA] shadow-[0_1px_3px_rgba(28,25,23,0.03)] overflow-hidden">
            <div class="px-6 py-4 border-b border-[#F0EDE7] bg-[#FAF9F6] flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                <div>
                    <h2 class="text-base font-extrabold text-[#1C1917] tracking-tight">Riwayat Perubahan Data Penting</h2>
                    <p class="text-xs text-[#78716C] mt-0.5">Mencatat pelaku, waktu, nilai lama, dan nilai baru secara otomatis untuk keamanan data toko.</p>
                </div>
                <span class="self-start sm:self-auto px-3 py-1 rounded-full bg-[#F1EFEA] text-[#57534E] text-xs font-bold tabular-nums">
                    {{ $logs->total() }} Log
                </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr class="bg-[#FAF9F6]/60 border-b border-[#ECE8E1] text-[11px] font-bold uppercase tracking-wider text-[#78716C]">
                            <th class="py-3.5 px-6 whitespace-nowrap">Waktu</th>
                            <th class="py-3.5 px-4 whitespace-nowrap">Pelaku</th>
                            <th class="py-3.5 px-4 whitespace-nowrap">Aktivitas</th>
                            <th class="py-3.5 px-6">Detail Perubahan (Nilai Lama → Baru)</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-[#F0EDE7]">
                        @forelse($logs as $log)
                            <tr class="hover:bg-[#FAF9F6]/70 transition-colors align-top">
                                <td class="py-4 px-6 text-xs text-[#78716C] whitespace-nowrap tabular-nums">
                                    {{ $log->created_at->setTimezone('Asia/Jakarta')->format('d/m/Y H:i:s') }} WIB
                                </td>

                                <td class="py-4 px-4 font-bold text-[#1C1917] whitespace-nowrap">
                                    {{ $log->causer->name ?? 'Sistem / Seeder' }}
                                </td>

                                <td class="py-4 px-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 text-[11px] font-bold rounded-full bg-[#EEF4FA] text-[#1E4F7A] border border-[#CEE0F0]">
                                        {{ $log->description }}
                                    </span>
                                </td>

                                <td class="py-4 px-6 space-y-1.5 text-xs font-mono min-w-[260px]">
                                    @if($log->properties->has('old'))
                                        <div class="px-2.5 py-1.5 rounded-lg bg-[#FEF2EE] border border-[#F6CEC2] text-[#9A3412] break-all">
                                            <span class="font-bold font-sans">Lama:</span> {{ json_encode($log->properties['old']) }}
                                        </div>
                                    @endif
                                    @if($log->properties->has('attributes'))
                                        <div class="px-2.5 py-1.5 rounded-lg bg-[#EAF2EE] border border-[#CBE0D6] text-[#1F4E3D] break-all">
                                            <span class="font-bold font-sans">Baru:</span> {{ json_encode($log->properties['attributes']) }}
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-16 px-4 text-center">
                                    <span class="text-3xl block mb-2">🛡️</span>
                                    <p class="text-sm font-bold text-[#1C1917]">Belum ada aktivitas tercatat</p>
                                    <p class="text-xs text-[#78716C] mt-1">Setiap perubahan data penting akan muncul otomatis di sini.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            @if($logs->hasPages())
                <div class="px-6 py-4 border-t border-[#F0EDE7] bg-[#FAF9F6]/50">
                    {{ $logs->links() }}
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
