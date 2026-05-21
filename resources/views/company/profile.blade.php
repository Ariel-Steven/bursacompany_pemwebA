@extends('layouts.app')

@php
    $companyName = "PT Perusahaan Dummy"; // Ini data yang pasti ada
    $logo = null;
    $banner = null;
    $tagline = null;
    $about = null;
    $mission = null;
    $culture = null;
    $details = ['scale' => null, 'industry' => null, 'location' => null, 'address' => null, 'website' => null];
    $perks = collect([]);
@endphp

@section('title', 'Company Profile - ' . $companyName)

@section('content')
<div class="space-y-6 lg:space-y-8">

    <div class="relative w-full rounded-3xl overflow-hidden shadow-sm flex-shrink-0 min-w-0 min-h-[160px]">
        
        @if($banner)
            <img src="{{ asset('storage/' . $banner) }}" class="absolute inset-0 w-full h-full object-cover" alt="Banner Perusahaan">
        @else
            <!-- Placeholder Banner Estetik -->
            <img src="https://images.unsplash.com/photo-1497366216548-37526070297c?auto=format&fit=crop&q=80&w=1200" class="absolute inset-0 w-full h-full object-cover grayscale opacity-80" alt="Banner Perusahaan">
        @endif
        
        <div class="absolute inset-0 bg-gradient-to-r from-[#0C1A2B]/95 via-[#0C1A2B]/60 to-transparent"></div>
        
        <div class="absolute inset-0 p-4 md:p-6 flex items-center justify-between gap-6">
            
            <!-- Logo & Text Container -->
            <div class="flex items-center gap-5 flex-1 min-w-0">
                
                <!-- Kotak Logo Putih -->
                <div class="w-20 h-20 sm:w-24 sm:h-24 bg-white rounded-2xl flex items-center justify-center p-2.5 shadow-lg border border-white/20 flex-shrink-0">
                    @if($logo)
                        <img src="{{ asset('storage/' . $logo) }}" alt="Logo" class="w-full h-full object-contain">
                    @else
                        <!-- Placeholder Logo Gedung -->
                        <div class="w-full h-full bg-slate-100 rounded-xl flex items-center justify-center">
                            <svg class="w-10 h-10 text-slate-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            </svg>
                        </div>
                    @endif
                </div>
                
                <!-- Teks Judul & Deskripsi -->
                <div class="space-y-1 flex-1 min-w-0">
                    <h2 class="text-3xl sm:text-4xl text-white drop-shadow-md truncate" style="font-family: 'Super Wonder', sans-serif;">{{ $companyName }}</h2>
                    <p class="text-sm font-semibold {{ $tagline ? 'text-slate-200' : 'text-slate-400 italic' }} drop-shadow truncate md:whitespace-normal line-clamp-2">
                        {{ $tagline ?? 'Slogan atau deskripsi singkat belum ditambahkan.' }}
                    </p>
                </div>
                
            </div>

            <!-- Buttons Container -->
            <div class="flex justify-end gap-3 flex-wrap flex-shrink-0">
                <a href="#" class="flex items-center gap-2 bg-white/20 hover:bg-white/30 backdrop-blur-md text-white font-extrabold text-xs py-2.5 px-4 rounded-xl border border-white/30 transition-all shadow-sm">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z" />
                    </svg>
                    <span class="hidden md:inline">Preview as Candidate</span>
                    <span class="md:hidden">Preview</span>
                </a>
                
                <a href="{{ route('company.profile.edit') }}" class="flex items-center gap-2 bg-[#143E72] hover:bg-[#0c2c54] text-white font-extrabold text-xs py-2.5 px-5 rounded-xl transition-all shadow-md">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 4H4a2 2 0 00-2 2v14a2 2 0 002 2h14a2 2 0 002-2v-7" />
                        <path stroke-linecap="round" stroke-linejoin="round" d="M18.5 2.5a2.121 2.121 0 013 3L12 15l-4 1 1-4z" />
                    </svg>
                    <span class="hidden md:inline">Edit Profile</span>
                    <span class="md:hidden">Edit</span>
                </a>
            </div>

        </div>
    </div>
    
    <!-- MAIN CONTENT GRID -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- LEFT COLUMN (About, Mission, Culture) -->
        <div class="lg:col-span-2 flex flex-col gap-6">
            
            <!-- ABOUT THE COMPANY -->
            <div class="bg-white rounded-[24px] p-6 sm:p-8 shadow-sm flex flex-col h-fit">
                <h3 class="text-[22px] font-extrabold text-[#113255] mb-5 tracking-tight">Tentang Perusahaan</h3>
                <div class="text-[15px] leading-relaxed {{ $about ? 'text-slate-600' : 'text-slate-400 italic' }}">
                    <p>{{ $about ?? 'Belum ada informasi tentang perusahaan. Klik Edit Profil untuk melengkapi bagian ini agar lebih menarik bagi kandidat.' }}</p>
                </div>
            </div>

            <!-- MISSION & CULTURE -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <!-- MISSION -->
                <div class="bg-kuning-renyah rounded-[24px] p-6 sm:p-8 shadow-sm border border-[#F3EFE0] flex flex-col h-fit">
                    <svg class="w-8 h-8 text-[#113255] mb-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M20.5 3.5C18.5 2 14.5 2 10.5 6L8.5 8L4.5 8C3.7 8 3 8.7 3 9.5C3 10.1 3.4 10.6 3.9 10.9L8.5 13.5L7 15L3 14L2 15L5.5 18.5L9 22L10 21L9 17L10.5 15.5L13.1 20.1C13.4 20.6 13.9 21 14.5 21C15.3 21 16 20.3 16 19.5L16 15.5L18 13.5C22 9.5 22 5.5 20.5 3.5ZM16.5 8.5C15.4 8.5 14.5 7.6 14.5 6.5C14.5 5.4 15.4 4.5 16.5 4.5C17.6 4.5 18.5 5.4 18.5 6.5C18.5 7.6 17.6 8.5 16.5 8.5Z" />
                    </svg>
                    <h3 class="text-[18px] font-extrabold text-[#113255] mb-3 tracking-tight">Misi Kami</h3>
                    <div class="text-[14px] leading-relaxed {{ $mission ? 'text-slate-600' : 'text-slate-400 italic' }}">
                        <p>{{ $mission ?? 'Belum ada informasi tentang misi perusahaan. Klik Edit Profil untuk melengkapi bagian ini.' }}</p>
                    </div>
                </div>

                <!-- CULTURE -->
                <div class="bg-white rounded-[24px] p-6 sm:p-8 shadow-sm border border-[#F3EFE0] flex flex-col h-fit">
                    <svg class="w-8 h-8 text-[#113255] mb-5" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M19 15L17.5 18.5L14 20L17.5 21.5L19 25L20.5 21.5L24 20L20.5 18.5L19 15ZM10 1L7 8L0 11L7 14L10 21L13 14L20 11L13 8L10 1ZM10 15.1L8.7 12.3L5.9 11L8.7 9.7L10 6.9L11.3 9.7L14.1 11L11.3 12.3L10 15.1Z" />
                    </svg>
                    <h3 class="text-[18px] font-extrabold text-[#113255] mb-3 tracking-tight">Kultur Kami</h3>
                    <div class="text-[14px] leading-relaxed {{ $culture ? 'text-slate-600' : 'text-slate-400 italic' }}">
                        <p>{{ $culture ?? 'Belum ada informasi tentang kultur perusahaan. Klik Edit Profil untuk melengkapi bagian ini.' }}</p>
                    </div>
                </div>
            </div>

            <!-- COMPANY PHOTOS PLACEHOLDER -->
            <div class="flex flex-col gap-4 mt-2">
                <h3 class="text-[22px] font-extrabold text-[#113255] tracking-tight">Gallery Di {{ $companyName }}</h3>
                
                @if(isset($galleries) && $galleries->count() > 0)
                <div class="grid grid-cols-2 md:grid-cols-3 gap-4">
                    @foreach($galleries as $gallery)
                    <div class="w-full h-40 rounded-[24px] overflow-hidden border border-slate-200 shadow-sm">
                        <img src="{{ asset('storage/' . $gallery->image_path) }}" alt="Galeri" class="w-full h-full object-cover">
                    </div>
                    @endforeach
                </div>
                @else
                <!-- Upload Placeholder Box -->
                <div class="w-full h-[256px] rounded-[24px] border-2 border-dashed border-slate-300 bg-slate-50 flex items-center justify-center text-slate-400">
                    <div class="flex flex-col items-center gap-3">
                        <svg class="w-8 h-8 opacity-70" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
                        <span class="text-sm font-semibold italic">Belum ada foto aktivitas perusahaan.</span>
                    </div>
                </div>
                @endif
            </div>

        </div>

        <!-- RIGHT COLUMN (Detail, Perks) -->
        <div class="lg:col-span-1 flex flex-col gap-6">
            
            <!-- COMPANY DETAILS -->
            <div class="bg-white rounded-[24px] p-6 sm:p-8 shadow-sm flex flex-col h-fit">
            <h3 class="text-[18px] font-extrabold text-[#113255] mb-6 tracking-tight">Detail Perusahaan</h3>
            
            <div class="space-y-6">
                <!-- Size -->
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-[#E6F2FE] flex items-center justify-center flex-shrink-0 text-[#143E72]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Skala Karyawan</p>
                        <p class="text-[14px] font-extrabold {{ $details['scale'] ? 'text-slate-800' : 'text-slate-400 italic' }}">{{ $details['scale'] ?? 'Belum diatur' }}</p>
                    </div>
                </div>

                <!-- Industry -->
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-[#E6F2FE] flex items-center justify-center flex-shrink-0 text-[#143E72]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Industri</p>
                        <p class="text-[14px] font-extrabold {{ $details['industry'] ? 'text-slate-800' : 'text-slate-400 italic' }} leading-snug">
                            {{ $details['industry'] ?? 'Belum diatur' }}
                        </p>
                    </div>
                </div>

                <!-- Headquarters -->
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-[#E6F2FE] flex items-center justify-center flex-shrink-0 text-[#143E72]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.243-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Kantor Pusat</p>
                        <p class="text-[14px] font-extrabold {{ $details['location'] ? 'text-slate-800' : 'text-slate-400 italic' }}">{{ $details['location'] ?? 'Belum diatur' }}</p>
                    </div>
                </div>

                <!-- Address -->
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-[#E6F2FE] flex items-center justify-center flex-shrink-0 text-[#143E72]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Alamat</p>
                        <p class="text-[14px] font-extrabold {{ $details['address'] ? 'text-slate-800' : 'text-slate-400 italic' }} leading-snug">{{ $details['address'] ?? 'Belum diatur' }}</p>
                    </div>
                </div>

                <!-- Website -->
                <div class="flex items-start gap-4">
                    <div class="w-10 h-10 rounded-xl bg-[#E6F2FE] flex items-center justify-center flex-shrink-0 text-[#143E72]">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"></path></svg>
                    </div>
                    <div>
                        <p class="text-[10px] font-bold text-slate-400 uppercase tracking-widest mb-1">Situs Web</p>
                        @if($details['website'])
                            <a href="{{ str_starts_with($details['website'], 'http') ? $details['website'] : 'https://'.$details['website'] }}" target="_blank" class="text-[14px] font-extrabold text-[#387CD9] hover:text-[#143E72] transition-colors">{{ $details['website'] }}</a>
                        @else
                            <p class="text-[14px] font-extrabold text-slate-400 italic">Belum diatur</p>
                        @endif
                    </div>
                </div>
            </div>

            </div>

            <!-- HIRING PERKS -->
            <div class="bg-kuning-renyah rounded-[24px] p-6 sm:p-8 shadow-sm border border-[#F3EFE0] flex flex-col flex-1">
                <div class="flex items-center gap-3 mb-6">
                    <svg class="w-6 h-6 text-[#143E72]" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/>
                    </svg>
                    <h3 class="text-[18px] font-extrabold text-[#113255] tracking-tight">Hiring Perks</h3>
                </div>
                
                @if($perks->count() > 0)
                <ul class="space-y-4">
                    @foreach($perks as $perk)
                    <li class="flex items-start gap-3">
                        <div class="mt-0.5 bg-white rounded-full p-1 shadow-sm border border-slate-100 flex-shrink-0">
                            <svg class="w-3.5 h-3.5 text-emerald-500" fill="none" stroke="currentColor" stroke-width="4" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg>
                        </div>
                        <span class="text-[14px] font-bold text-slate-700 leading-snug">{{ $perk->perk_name }}</span>
                    </li>
                    @endforeach
                </ul>
                @else
                <div class="flex items-center gap-2 p-4 rounded-xl bg-white/50 border border-[#F3EFE0]">
                    <span class="text-[14px] font-medium text-slate-400 italic">Belum ada benefit yang ditambahkan.</span>
                </div>
                @endif
            </div>

        </div>

    </div>
    
</div>
@endsection