@extends('layouts.app')

@section('title', 'Dashboard Perusahaan - Tokopedia')

@php
    $hasCompanyProfile = false; // set false untuk mensimulasikan profil kosong
    $activeJobsCount = 0;
    $totalApplicantsCount = 0;
    $pendingReviewCount = 0;
    $acceptedThisMonthCount = 0;
    $activeJobs = collect([]); // array lowongan kosong
    $recentApplicants = collect([]); // array pelamar kosong
@endphp

@section('content')
<div class="space-y-8">

    <!-- 1. BANNER PROFIL PERUSAHAAN -->
    <div class="bg-white border border-[#EBE8DF] rounded-3xl p-6 flex flex-col xl:flex-row items-start xl:items-center justify-between gap-6 shadow-sm overflow-hidden">
        @if($hasCompanyProfile)
            <div class="flex items-center gap-4 xl:gap-6 flex-1 min-w-0">
                <!-- Tokopedia Owl Bag SVG Logo -->
                <div class="w-20 h-20 bg-white rounded-2xl flex items-center justify-center border border-slate-100 shadow-inner flex-shrink-0">
                    @if(isset($company) && $company->logo_path)
                        <img src="{{ asset('storage/' . $company->logo_path) }}" alt="Logo" class="w-full h-full object-contain rounded-xl">
                    @else
                        <svg class="w-14 h-14" viewBox="0 0 48 48" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <rect width="48" height="48" rx="10" fill="#42B549"/>
                            <circle cx="17" cy="22" r="7" fill="white"/>
                            <circle cx="31" cy="22" r="7" fill="white"/>
                            <circle cx="17" cy="22" r="3.5" fill="#2E7E33"/>
                            <circle cx="31" cy="22" r="3.5" fill="#2E7E33"/>
                            <circle cx="18.5" cy="20.5" r="1.2" fill="white"/>
                            <circle cx="32.5" cy="20.5" r="1.2" fill="white"/>
                            <path d="M24 26L21.5 30H26.5L24 26Z" fill="#F7A11E"/>
                        </svg>
                    @endif
                </div>
                
                <div class="space-y-1.5 flex-1 min-w-0">
                    <div class="flex items-center gap-2">
                        <h2 class="text-3xl xl:text-4xl text-[#113255] truncate" style="font-family: 'Super Wonder', sans-serif;">{{ $company->name ?? 'Nama Perusahaan' }}</h2>
                        <!-- VERIFIED BADGE -->
                        <span class="inline-flex items-center justify-center gap-[4px] bg-[#E6F2FE] text-[#143E72] text-[10px] font-bold px-[8px] py-[3px] rounded-full uppercase tracking-wider">
                            <img src="{{ asset('images/verified.png') }}" class="w-[12px] h-[12px] object-contain" alt="Verified">
                            TERVERIFIKASI
                        </span>
                    </div>
                    <p class="text-sm font-medium text-slate-500 max-w-xl leading-relaxed">
                        {{ $company->description ?? 'Deskripsi' }}
                    </p>
                </div>
            </div>

            <!-- ACTION BUTTONS -->
            <div class="flex items-center gap-3 w-full xl:w-auto flex-shrink-0">
                <a href="{{ route('company.profile.edit') }}" class="flex-1 xl:flex-none flex items-center justify-center gap-2 bg-white hover:bg-slate-50 text-[#143E72] font-extrabold text-sm py-3 px-5 rounded-2xl border-2 border-[#143E72]/15 hover:border-[#143E72] transition-all duration-200">
                    <svg class="w-4 h-4 text-[#143E72]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                        <path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4z" />
                    </svg>
                    Edit Profil
                </a>
                <a href="{{ route('company.profile') }}" class="flex-1 xl:flex-none flex items-center justify-center bg-[#143E72] hover:bg-[#0c2c54] text-white font-extrabold text-sm py-3.5 px-6 rounded-2xl transition-all duration-200 shadow-md shadow-blue-900/10">
                    Lihat Profil
                </a>
            </div>
        @else
            <!-- EMPTY STATE: Company Profile -->
            <div class="flex items-center gap-4 xl:gap-6 flex-1 min-w-0">
                <!-- Placeholder Gedung Abu-abu -->
                <div class="w-20 h-20 bg-slate-100 rounded-2xl flex items-center justify-center border border-slate-200 shadow-inner flex-shrink-0">
                    <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                
                <div class="space-y-1.5 flex-1 min-w-0">
                    <h2 class="text-2xl xl:text-3xl text-slate-800 font-extrabold truncate tracking-tight" style="font-family: 'Super Wonder', sans-serif;">Belum Ada Profil</h2>
                    <p class="text-sm font-medium text-slate-500 max-w-xl leading-relaxed">
                        Profil perusahaan Anda belum lengkap. Silakan lengkapi identitas perusahaan agar menarik minat pelamar.
                    </p>
                </div>
            </div>

            <div class="flex items-center gap-3 w-full xl:w-auto flex-shrink-0">
                <a href="{{ route('company.profile.edit') }}" class="flex-1 xl:flex-none flex items-center justify-center gap-2 bg-[#143E72] hover:bg-[#0c2c54] text-white font-extrabold text-sm py-3.5 px-6 rounded-2xl transition-all duration-200 shadow-md shadow-blue-900/10">
                    <svg class="w-4 h-4 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                        <path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7" />
                        <path d="M18.5 2.5a2.121 2.121 0 1 1 3 3L12 15l-4 1 1-4z" />
                    </svg>
                    Lengkapi Profil
                </a>
            </div>
        @endif
    </div>

    <!-- 2. STATS CARDS GRID -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
        
        <!-- CARD 1: LOWONGAN AKTIF -->
        <div class="bg-white border-l-[6px] border-[#143E72] border-y border-r border-[#EBE8DF] rounded-2xl p-5 shadow-sm hover:shadow-md transition-shadow">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Lowongan Aktif</p>
            <div class="flex items-baseline gap-2">
                <span class="text-4xl font-extrabold text-[#113255]">{{ $activeJobsCount }}</span>
                @if($activeJobsCount > 0)
                <span class="text-xs font-bold text-[#143E72] bg-blue-50 px-2 py-0.5 rounded">+2 bulan ini</span>
                @endif
            </div>
        </div>

        <!-- CARD 2: TOTAL PELAMAR -->
        <div class="bg-white border border-[#EBE8DF] rounded-2xl p-5 shadow-sm hover:shadow-md transition-shadow">
            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-2">Total Pelamar</p>
            <div class="flex items-baseline gap-2">
                <span class="text-4xl font-extrabold text-[#113255]">{{ $totalApplicantsCount }}</span>
                @if($totalApplicantsCount > 0)
                <span class="text-xs font-bold text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded">Live</span>
                @endif
            </div>
        </div>

        <!-- CARD 3: PERLU DITINJAU (BLUE BACKGROUND) -->
        <div class="bg-[#CFEDFC] border border-[#BCE1F5] rounded-2xl p-5 shadow-sm hover:shadow-md transition-all">
            <p class="text-[11px] font-bold text-[#1F5472] uppercase tracking-wider mb-2">Perlu Ditinjau</p>
            <div class="flex items-baseline justify-between">
                <span class="text-4xl font-extrabold text-[#113255]">{{ $pendingReviewCount }}</span>
                @if($pendingReviewCount > 0)
                <span class="text-[10px] font-extrabold bg-[#113255] text-white px-2.5 py-1 rounded-md uppercase tracking-wider">MENDESAK</span>
                @endif
            </div>
        </div>

        <!-- CARD 4: DITERIMA BULAN INI -->
        <div class="bg-white border border-[#EBE8DF] rounded-2xl p-5 shadow-sm hover:shadow-md transition-shadow flex flex-col justify-between">
            <div>
                <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider mb-1">Diterima Bulan Ini</p>
                <span class="text-4xl font-extrabold text-[#113255]">{{ $acceptedThisMonthCount }}</span>
            </div>
            
            @if($acceptedThisMonthCount > 0)
            <!-- OVERLAPPING AVATARS STACK -->
            <div class="flex items-center -space-x-2.5 mt-2">
                <div class="w-6 h-6 rounded-full bg-sky-200 border-2 border-white flex items-center justify-center text-[9px] font-bold text-sky-800">C</div>
                <div class="w-6 h-6 rounded-full bg-amber-200 border-2 border-white flex items-center justify-center text-[9px] font-bold text-amber-800">A</div>
                <div class="w-6 h-6 rounded-full bg-slate-900 border-2 border-white flex items-center justify-center text-[9px] font-bold text-white">+13</div>
            </div>
            @endif
        </div>

    </div>

    <!-- 3. MAIN TABLES & LISTS GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        
        <!-- LEFT COLUMN: TABEL LOWONGAN AKTIF (col-span-2) -->
        <div class="lg:col-span-2 space-y-4">
            <div class="flex items-center justify-between">
                <h3 class="text-2xl font-extrabold text-[#113255] tracking-tight">Tabel Lowongan Aktif</h3>
                <a href="#" class="text-sm font-bold text-[#143E72] hover:underline">Lihat Semua</a>
            </div>

            @forelse($activeJobs as $job)
                @if($loop->first)
                <div class="bg-white border border-[#EBE8DF] rounded-3xl overflow-hidden shadow-sm">
                    <div class="overflow-x-auto">
                    <table class="w-full border-collapse min-w-[500px]">
                        <thead>
                            <tr class="border-b border-[#F3EFE0] bg-slate-50/50">
                                <th class="px-4 py-4 lg:px-6 lg:py-4.5 text-left text-[11px] font-extrabold text-slate-400 uppercase tracking-wider w-full">Posisi</th>
                                <th class="px-4 py-4 lg:px-6 lg:py-4.5 text-left text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">Pelamar</th>
                                <th class="px-4 py-4 lg:px-6 lg:py-4.5 text-left text-[11px] font-extrabold text-slate-400 uppercase tracking-wider">Tanggal Dibuat</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-[#F3EFE0]">
                @endif
                        <tr class="hover:bg-slate-50/40 transition-colors">
                            <td class="px-4 py-4 lg:px-6 lg:py-5.5 whitespace-normal w-full">
                                <p class="text-sm font-extrabold text-[#113255] leading-tight mb-1">{{ $job['posisi'] }}</p>
                                <span class="text-xs font-semibold text-slate-400">{{ $job['team'] }} • {{ $job['lokasi'] }}</span>
                            </td>
                            
                            <td class="px-4 py-4 lg:px-6 lg:py-5.5">
                                <div class="flex items-center gap-3 w-full max-w-[120px]">
                                    <span class="text-sm font-bold text-[#113255] w-6">{{ $job['pelamar_count'] }}</span>
                                    <div class="flex-1 h-2 bg-slate-100 rounded-full overflow-hidden">
                                        <div class="h-full bg-[#143E72] rounded-full" style="width: {{ min(($job['pelamar_count'] / 100) * 100, 100) }}%"></div>
                                    </div>
                                </div>
                            </td>

                            <td class="px-4 py-4 lg:px-6 lg:py-5.5 whitespace-nowrap">
                                <span class="text-sm font-semibold text-slate-500">{{ $job['tanggal_dibuat'] }}</span>
                            </td>
                        </tr>
                @if($loop->last)
                        </tbody>
                    </table>
                    </div>
                    
                    <!-- Load More Button -->
                    <div class="px-6 py-4.5 border-t border-[#F3EFE0] text-center bg-slate-50/20">
                        <button class="text-sm font-extrabold text-[#113255] hover:text-[#143E72] transition-colors">
                            Muat Lebih Banyak
                        </button>
                    </div>
                </div>
                @endif
            @empty
                <div class="bg-white border-2 border-dashed border-slate-300 rounded-3xl p-12 flex flex-col items-center justify-center text-center shadow-sm">
                    <div class="w-16 h-16 bg-blue-50 text-[#143E72] rounded-full flex items-center justify-center mb-4">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 13.255A23.931 23.931 0 0112 15c-3.183 0-6.22-.62-9-1.745M16 6V4a2 2 0 00-2-2h-4a2 2 0 00-2 2v2m4 6h.01M5 20h14a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <h4 class="text-xl font-extrabold text-[#113255] mb-2">Belum ada lowongan aktif</h4>
                    <p class="text-sm text-slate-500 mb-6 max-w-sm">Anda belum memiliki lowongan aktif saat ini. Buat lowongan baru untuk mulai merekrut kandidat terbaik.</p>
                    <a href="#" class="bg-[#143E72] hover:bg-[#0c2c54] text-white font-extrabold text-sm py-3 px-6 rounded-2xl transition-all shadow-md shadow-blue-900/10 inline-flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4" /></svg>
                        Buat Lowongan Pertama Anda
                    </a>
                </div>
            @endforelse
        </div>

        <!-- RIGHT COLUMN: PELAMAR TERBARU -->
        <div class="space-y-4">
            <div class="flex items-center gap-2.5">
                <h3 class="text-xl xl:text-2xl font-extrabold text-[#113255] tracking-tight whitespace-nowrap">Pelamar Terbaru</h3>
                <!-- NEW BADGE -->
                <span class="bg-[#FEE2E2] text-[#EF4444] text-[9px] font-extrabold px-2 py-0.5 rounded-md uppercase tracking-wider">New</span>
            </div>

            <!-- List of applicants -->
            <div class="flex flex-col gap-[16px]">
                @forelse($recentApplicants as $applicant)
                <div class="w-full max-w-[331px] h-[126px] flex items-start justify-between p-[20px] bg-white border border-[#EBE8DF] rounded-[16px] shadow-sm hover:shadow-md transition-all">
                    
                    <!-- Sisi Kiri (Foto & Teks) -->
                    <div class="flex items-start gap-[12px] flex-1 min-w-0">
                        <div class="w-[44px] h-[44px] rounded-[10px] {{ $applicant['avatar_bg'] }} flex items-center justify-center font-extrabold text-sm tracking-tight border border-white shadow-inner flex-shrink-0 object-cover">
                            @php
                                $words = explode(' ', $applicant['nama']);
                                $initials = isset($words[1]) ? substr($words[0], 0, 1) . substr($words[1], 0, 1) : substr($words[0], 0, 2);
                            @endphp
                            {{ strtoupper($initials) }}
                        </div>
                        
                        <div class="flex flex-col min-w-0">
                            <h4 class="text-sm font-bold text-[#113255] whitespace-normal break-words mb-[4px]">{{ $applicant['nama'] }}</h4>
                            <p class="text-[11px] text-slate-400 font-medium">{{ $applicant['posisi'] }}</p>
                            <span class="text-[11px] text-slate-400 font-medium mt-[16px] ml-[4px]">{{ $applicant['waktu'] }}</span>
                        </div>
                    </div>

                    <!-- Sisi Kanan (Badge & Tombol) -->
                    <div class="flex flex-col items-end justify-between h-full flex-shrink-0 ml-[16px]">
                        @if($applicant['badge'] === 'BARU')
                            <span class="flex items-center justify-center h-[18px] px-[6px] py-[2px] rounded-[4px] bg-blue-900 text-white text-[10px] font-bold uppercase tracking-wider">BARU</span>
                        @else
                            <span class="flex items-center justify-center h-[18px] px-[6px] py-[2px] rounded-[4px] bg-slate-100 text-slate-500 border border-slate-200 text-[10px] font-bold uppercase tracking-wider">REVIEW</span>
                        @endif
                        
                        <button class="bg-[#143E72] hover:bg-[#0c2c54] text-white text-[11px] font-bold w-[77px] h-[28px] flex items-center justify-center text-center mt-auto rounded-[8px] transition-all shadow-sm">
                            Review
                        </button>
                    </div>
                </div>
                @empty
                <div class="p-6 text-center text-slate-500 bg-white border border-[#EBE8DF] rounded-2xl shadow-sm text-sm font-medium">
                    Belum ada pelamar yang masuk. Pelamar akan muncul di sini setelah Anda mempublikasikan lowongan kerja.
                </div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection