<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Company;
use Illuminate\Support\Facades\Storage;

class CompanyDashboardController extends Controller
{
    /**
     * Display the company recruiter dashboard.
     */
    public function index()
    {
        // Fetch company from database
        $company = Company::first();

        // If no company exists, fallback to empty object
        if (!$company) {
            $company = new Company([
                'name' => 'Tokopedia',
                'description' => 'E-commerce technology leader shaping the future of digital economy in Indonesia.',
            ]);
        }

        // 2. Mock Statistics Cards
        $stats = [
            'lowongan_aktif' => [
                'value' => 8,
                'note' => '+2 bulan ini'
            ],
            'total_pelamar' => [
                'value' => 245,
                'note' => 'Live'
            ],
            'perlu_ditinjau' => [
                'value' => 12,
                'note' => 'MENDESAK'
            ],
            'diterima_bulan_ini' => [
                'value' => 15,
                'note' => ''
            ]
        ];

        // 3. Mock Active Jobs Table Data
        $activeJobs = [
            [
                'posisi' => 'Senior Product Designer',
                'team' => 'Product Team',
                'lokasi' => 'Jakarta',
                'pelamar_count' => 84,
                'status' => 'AKTIF',
                'tanggal_dibuat' => '12 Okt 2023'
            ],
            [
                'posisi' => 'Lead Frontend Engineer',
                'team' => 'Engineering',
                'lokasi' => 'Remote',
                'pelamar_count' => 42,
                'status' => 'AKTIF',
                'tanggal_dibuat' => '15 Okt 2023'
            ],
            [
                'posisi' => 'HR Business Partner',
                'team' => 'People Ops',
                'lokasi' => 'Jakarta',
                'pelamar_count' => 12,
                'status' => 'TUTUP',
                'tanggal_dibuat' => '01 Sep 2023'
            ]
        ];

        // 4. Mock Recent Applicants Data
        $recentApplicants = [
            [
                'nama' => 'Chelsea Emely',
                'posisi' => 'Senior UI Designer',
                'badge' => 'BARU',
                'waktu' => '2 jam yang lalu',
                'avatar_bg' => 'bg-emerald-100 text-emerald-800'
            ],
            [
                'nama' => 'Clarance A',
                'posisi' => 'UX Researcher',
                'badge' => 'REVIEW',
                'waktu' => '5 jam yang lalu',
                'avatar_bg' => 'bg-blue-100 text-blue-800'
            ],
            [
                'nama' => 'Nana Lego',
                'posisi' => 'Product Manager',
                'badge' => 'REVIEW',
                'waktu' => 'Kemarin',
                'avatar_bg' => 'bg-indigo-100 text-indigo-800'
            ],
            [
                'nama' => 'Bryan L',
                'posisi' => 'Web Developer',
                'badge' => 'REVIEW',
                'waktu' => 'Kemarin',
                'avatar_bg' => 'bg-amber-100 text-amber-800'
            ]
        ];

        return view('company.dashboard', compact('company', 'stats', 'activeJobs', 'recentApplicants'));
    }

    /**
     * Show the company profile page.
     */
    public function profile()
    {
        $company = Company::with(['perks', 'galleries'])->first();
        
        if (!$company) {
            abort(404, 'Company profile not found.');
        }

        return view('company.profile', compact('company'));
    }

    /**
     * Show the company profile edit page.
     */
    public function editProfile()
    {
        $company = Company::first();

        if (!$company) {
            abort(404, 'Company profile not found.');
        }
        
        return view('company.edit-profile', compact('company'));
    }

    /**
     * Update the company profile.
     */
    public function updateProfile(Request $request)
    {
        $company = Company::firstOrFail();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'website' => 'nullable|url|max:255',
            'industry' => 'nullable|string|max:255',
            'size' => 'nullable|string|max:50',
            'hq' => 'nullable|string|max:255',
            'address' => 'nullable|string',
            'description' => 'nullable|string',
            'about' => 'nullable|string',
            'mission' => 'nullable|string',
            'culture' => 'nullable|string',
            'perks' => 'nullable|array',
            'perks.*' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,svg|max:2048',
            'banner' => 'nullable|image|mimes:jpeg,png,jpg|max:4096',
        ]);

        if ($request->hasFile('logo')) {
            if ($company->logo_path) {
                Storage::disk('public')->delete($company->logo_path);
            }
            $validated['logo_path'] = $request->file('logo')->store('company_images', 'public');
        }

        if ($request->hasFile('banner')) {
            if ($company->banner_path) {
                Storage::disk('public')->delete($company->banner_path);
            }
            $validated['banner_path'] = $request->file('banner')->store('company_images', 'public');
        }

        $company->update($validated);

        if ($request->has('perks')) {
            $company->perks()->delete();
            $perksToInsert = [];
            foreach ($request->perks as $perk) {
                if (!empty(trim($perk))) {
                    $perksToInsert[] = ['perk_name' => trim($perk)];
                }
            }
            if (count($perksToInsert) > 0) {
                $company->perks()->createMany($perksToInsert);
            }
        } else {
            $company->perks()->delete();
        }

        return redirect()->route('company.profile')->with('success', 'Profil perusahaan berhasil diperbarui.');
    }

    /**
     * Show the company settings page.
     */
    public function settings()
    {
        return view('company.settings');
    }
}
