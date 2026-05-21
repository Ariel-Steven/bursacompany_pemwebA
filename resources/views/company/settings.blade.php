@extends('layouts.app')

@section('title', 'Pengaturan - Bursa Tenaga Kerja')

@section('header_title')
<div>
    <h1 class="text-3xl font-extrabold text-[#113255] tracking-tight mb-1">Pengaturan Akun & Perusahaan</h1>
    <p class="text-slate-500 text-sm">Kelola preferensi akun pribadi dan identitas profil perusahaan Anda.</p>
</div>
@endsection

@section('content')
<div class="space-y-6 lg:space-y-8 max-w-5xl">

    <!-- MAIN GRID LAYOUT: Tempat kerangka kotak-kotak (Cards) -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
        
        <!-- Kiri: Informasi Pribadi & Tim (Mengambil 2 Kolom) -->
        <div class="lg:col-span-2 space-y-6">
            <!-- Tempat untuk Form Informasi Pribadi -->
            <div class="bg-white rounded-[24px] p-6 shadow-sm border border-slate-100">
                <h3 class="text-lg font-extrabold text-[#113255] mb-4">Informasi Pribadi</h3>
                <p class="text-slate-400 text-sm text-center py-10 border-2 border-dashed border-slate-200 rounded-xl">Form informasi pribadi akan ditambahkan di sini.</p>
            </div>

            <!-- Tempat untuk Manajemen Tim -->
            <div class="bg-white rounded-[24px] p-6 shadow-sm border border-slate-100">
                <h3 class="text-lg font-extrabold text-[#113255] mb-4">Manajemen Tim</h3>
                <p class="text-slate-400 text-sm text-center py-10 border-2 border-dashed border-slate-200 rounded-xl">Daftar anggota tim akan ditambahkan di sini.</p>
            </div>
        </div>

        <!-- Kanan: Profil Perusahaan & Keamanan (Mengambil 1 Kolom) -->
        <div class="space-y-6">
            <!-- Tempat untuk Profil Perusahaan -->
            <div class="bg-white rounded-[24px] p-6 shadow-sm border border-slate-100">
                <h3 class="text-lg font-extrabold text-[#113255] mb-4">Profil Perusahaan</h3>
                <p class="text-slate-400 text-sm text-center py-10 border-2 border-dashed border-slate-200 rounded-xl">Form profil perusahaan akan ditambahkan di sini.</p>
            </div>

            <!-- Tempat untuk Keamanan Akun -->
            <div class="bg-[#11243E] rounded-[24px] p-6 shadow-sm text-white">
                <h3 class="text-lg font-extrabold mb-4">Keamanan Akun</h3>
                <p class="text-slate-300 text-sm text-center py-10 border-2 border-dashed border-slate-600 rounded-xl">Pengaturan password akan ditambahkan di sini.</p>
            </div>
        </div>
    </div>

    <!-- Bawah: Preferensi Notifikasi -->
    <div class="bg-[#FAFAFA] rounded-[24px] p-6 shadow-sm border border-slate-100 mt-6">
        <h3 class="text-lg font-extrabold text-[#113255] mb-4">Preferensi Notifikasi</h3>
        <p class="text-slate-400 text-sm text-center py-10 border-2 border-dashed border-slate-200 rounded-xl bg-white">Pengaturan notifikasi akan ditambahkan di sini.</p>
    </div>

</div>
@endsection
