<x-app-layout>
    <div class="max-w-5xl mx-auto space-y-6">
        <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
            <div>
                <h2 class="font-extrabold text-2xl text-[#0F2747] dark:text-slate-100 tracking-tight">
                    Detail Pegawai
                </h2>
                <p class="text-xs text-slate-500 dark:text-slate-400 font-medium mt-0.5">Informasi profil kepegawaian dan riwayat penilaian SKP</p>
            </div>
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.pegawai.edit', $pegawai) }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-[#1769AA] hover:bg-[#0F2747] text-white text-xs font-bold rounded-xl shadow-xs transition">
                    <span>Edit Pegawai</span>
                </a>
                <a href="{{ route('admin.pegawai.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-white dark:bg-slate-800 hover:bg-slate-50 dark:hover:bg-slate-700 text-slate-700 dark:text-slate-200 border border-slate-200 dark:border-slate-700 text-xs font-bold rounded-xl shadow-xs transition">
                    <span>Kembali</span>
                </a>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-xs p-6">
            <div class="flex flex-col sm:flex-row items-start sm:items-center gap-5 pb-6 border-b border-slate-100 dark:border-slate-800">
                @if($pegawai->foto_url)
                    <img src="{{ $pegawai->foto_url }}" alt="{{ $pegawai->nama }}" class="w-20 h-20 rounded-2xl object-cover border border-slate-200 dark:border-slate-700 shrink-0">
                @else
                    <div class="w-20 h-20 rounded-2xl bg-slate-200 dark:bg-slate-700 flex items-center justify-center font-extrabold text-slate-700 dark:text-slate-200 text-xl shrink-0">
                        {{ strtoupper(substr($pegawai->nama, 0, 2)) }}
                    </div>
                @endif
                <div class="space-y-1">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-lg font-extrabold text-slate-900 dark:text-white">{{ $pegawai->nama }}</h3>
                        <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold {{ $pegawai->status_kepegawaian === 'PPPK' ? 'bg-amber-100 dark:bg-amber-950/70 text-amber-800 dark:text-amber-300' : 'bg-blue-100 dark:bg-blue-950/70 text-[#1769AA] dark:text-blue-300' }}">
                            {{ $pegawai->status_kepegawaian }}
                        </span>
                    </div>
                    <p class="text-xs font-mono text-slate-500 dark:text-slate-400">NIP. {{ $pegawai->nip ?? '-' }}</p>
                    <p class="text-xs font-semibold text-slate-700 dark:text-slate-300">{{ $pegawai->jabatan ?? 'Staf Pelaksana' }}</p>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 pt-6 text-xs">
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/70 dark:border-slate-700/70">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 block">Unit Kerja</span>
                    <span class="font-bold text-slate-800 dark:text-slate-100 mt-1 block">{{ $pegawai->unitKerja?->nama_unit ?? ($pegawai->unitKerja?->nama ?? '-') }}</span>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/70 dark:border-slate-700/70">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 block">Pangkat / Golongan</span>
                    <span class="font-bold text-slate-800 dark:text-slate-100 mt-1 block">{{ $pegawai->pangkat_gol ?? '-' }}</span>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/70 dark:border-slate-700/70">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 block">Email Akun</span>
                    <span class="font-bold text-slate-800 dark:text-slate-100 mt-1 block">{{ $pegawai->user?->email ?? '-' }}</span>
                </div>
                <div class="p-3.5 rounded-xl bg-slate-50 dark:bg-slate-800/60 border border-slate-200/70 dark:border-slate-700/70">
                    <span class="text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 block">No. HP / WhatsApp</span>
                    <span class="font-bold text-slate-800 dark:text-slate-100 mt-1 block">{{ $pegawai->no_hp ?? '-' }}</span>
                </div>
            </div>
        </div>

        <div class="bg-white dark:bg-slate-900 rounded-2xl border border-slate-200/80 dark:border-slate-800 shadow-xs overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100 dark:border-slate-800 flex items-center justify-between">
                <h3 class="text-sm font-bold text-slate-900 dark:text-white">Riwayat Penilaian SKP</h3>
                <span class="text-xs font-semibold text-slate-500 dark:text-slate-400">{{ $pegawai->penilaians->count() }} Penilaian</span>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-xs">
                    <thead>
                        <tr class="bg-slate-50 dark:bg-slate-800/70 text-[10px] font-bold uppercase tracking-wider text-slate-500 dark:text-slate-400 border-b border-slate-100 dark:border-slate-800">
                            <th class="px-5 py-3">Periode</th>
                            <th class="px-4 py-3 text-center">Disiplin</th>
                            <th class="px-4 py-3 text-center">Kinerja</th>
                            <th class="px-4 py-3 text-center">Sikap</th>
                            <th class="px-4 py-3 text-center">Kepemimpinan</th>
                            <th class="px-4 py-3 text-center">Loyalitas</th>
                            <th class="px-4 py-3 text-center">IT</th>
                            <th class="px-4 py-3 text-center">Rata-rata</th>
                            <th class="px-5 py-3">Predikat</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 dark:divide-slate-800">
                        @forelse($pegawai->penilaians as $penilaian)
                            <tr class="hover:bg-slate-50/60 dark:hover:bg-slate-800/40 transition">
                                <td class="px-5 py-3.5 font-bold text-slate-800 dark:text-slate-200">{{ $penilaian->bulan }} {{ $penilaian->tahun }}</td>
                                <td class="px-4 py-3.5 text-center tabular-nums">{{ $penilaian->nilai_kedisiplinan }}</td>
                                <td class="px-4 py-3.5 text-center tabular-nums">{{ $penilaian->kinerja }}</td>
                                <td class="px-4 py-3.5 text-center tabular-nums">{{ $penilaian->sikap }}</td>
                                <td class="px-4 py-3.5 text-center tabular-nums">{{ $penilaian->kepemimpinan }}</td>
                                <td class="px-4 py-3.5 text-center tabular-nums">{{ $penilaian->loyalitas }}</td>
                                <td class="px-4 py-3.5 text-center tabular-nums">{{ $penilaian->it }}</td>
                                <td class="px-4 py-3.5 text-center font-bold tabular-nums">{{ number_format((float) $penilaian->rata_rata, 2) }}</td>
                                <td class="px-5 py-3.5 font-semibold text-slate-700 dark:text-slate-300">{{ $penilaian->predikat }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="px-6 py-8 text-center text-slate-500 dark:text-slate-400">
                                    Belum ada data penilaian SKP untuk pegawai ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</x-app-layout>
