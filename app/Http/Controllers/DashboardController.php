<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Semester;
use App\Models\Setting;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Ambil semua pengaturan target (Dibutuhkan untuk performa Siswa)
        $settings = Setting::pluck('value', 'key');
        $targetHadir = (int) ($settings['total_hari_efektif'] ?? 40);
        $batasIzin = (int) ($settings['batas_izin'] ?? 3);
        $batasSakit = (int) ($settings['batas_sakit'] ?? 5);
        $semesterAktif = Semester::where('is_active', true)->first();
        $bulanIni = now()->month;

        if ($user->role == 'admin') {
            // ... (Logika untuk admin) ...

            // Variabel-variabel Admin
            $jumlahSiswa = Siswa::count();
            $absensiHariIni = Absensi::whereDate('created_at', today())->count();
            $menungguPersetujuan = Absensi::where('is_approved', false)
                ->whereIn('status', ['sakit', 'izin'])
                ->count();

            $hadirCount = Absensi::whereIn('status', ['hadir', 'telat'])->whereMonth('created_at', $bulanIni)->count();
            $telatCount = Absensi::where('status', 'telat')->whereMonth('created_at', $bulanIni)->count();
            $sakitCount = Absensi::where('status', 'sakit')->where('is_approved', true)->whereMonth('created_at', $bulanIni)->count();
            $izinCount = Absensi::where('status', 'izin')->where('is_approved', true)->whereMonth('created_at', $bulanIni)->count();
            $alphaCount = Absensi::where('status', 'alpha')->whereMonth('created_at', $bulanIni)->count();
            $chartData = [$hadirCount, $telatCount, $sakitCount, $izinCount, $alphaCount];

            return view('dashboard', compact('jumlahSiswa', 'absensiHariIni', 'menungguPersetujuan', 'chartData'));

        } else {
            // --- LOGIKA LENGKAP UNTUK SISWA (Dashboard Singkat) ---

            // 1. Ambil rekap absensi user (TOTAL SEMESTER)
            $rekap = Absensi::where('user_id', $user->id)
                ->when($semesterAktif, function ($query, $semester) {
                    return $query->where('semester_id', $semester->id);
                })
                ->selectRaw("
                    SUM(CASE WHEN status IN ('hadir', 'telat') THEN 1 ELSE 0 END) as total_hadir,
                    SUM(CASE WHEN status = 'sakit' AND is_approved = 1 THEN 1 ELSE 0 END) as total_sakit,
                    SUM(CASE WHEN status = 'izin' AND is_approved = 1 THEN 1 ELSE 0 END) as total_izin,
                    SUM(CASE WHEN status = 'alpha' THEN 1 ELSE 0 END) as total_alpha
                ")
                ->first();

            // 2. Hitung rekap absensi siswa di bulan ini (untuk chart atau progress bulanan)
            $hadirCount = Absensi::where('user_id', $user->id)
                ->where('status', 'hadir') // HANYA HADIR
                ->whereMonth('created_at', $bulanIni)
                ->count();

            // TAMBAHKAN PERHITUNGAN TELAT BULAN INI
            $telatCount = Absensi::where('user_id', $user->id)
                ->where('status', 'telat') // HANYA TELAT
                ->whereMonth('created_at', $bulanIni)
                ->count();

            $sakitCount = Absensi::where('user_id', $user->id)
                ->where('status', 'sakit')
                ->where('is_approved', true)
                ->whereMonth('created_at', $bulanIni)
                ->count();

            $izinCount = Absensi::where('user_id', $user->id)
                ->where('status', 'izin')
                ->where('is_approved', true)
                ->whereMonth('created_at', $bulanIni)
                ->count();

            // TAMBAHKAN PERHITUNGAN ALPHA BULAN INI
            $alphaCount = Absensi::where('user_id', $user->id)
                ->where('status', 'alpha')
                ->whereMonth('created_at', $bulanIni)
                ->count();

            // 3. Ambil 5 riwayat absensi terakhir
            $riwayatAbsensi = Absensi::where('user_id', $user->id)
                ->latest()
                ->take(5)
                ->get();

            // Tentukan status performa
            $rekapNonNull = $rekap ?? (object) ['total_hadir' => 0, 'total_sakit' => 0, 'total_izin' => 0, 'total_alpha' => 0];

            $performa = 'Good';
            if ($rekapNonNull->total_sakit > $batasSakit || $rekapNonNull->total_izin > $batasIzin || $rekapNonNull->total_alpha > 0) {
                $performa = 'Perlu Perhatian';
            }

            $persenHadir = $targetHadir > 0 ? ($rekapNonNull->total_hadir / $targetHadir) * 100 : 0;
            if ($performa == 'Good' && $persenHadir < 80) {
                $performa = 'Cukup';
            }

            $rekap = $rekapNonNull;

            // 4. SUSUN DATA CHART BULAN INI
            // Urutan: Hadir, Telat, Sakit, Izin, Alpha
            $chartData = [
                'labels' => ['Hadir', 'Telat', 'Sakit', 'Izin', 'Alpha'],
                'datasets' => [
                    [
                        'label' => 'Statistik Bulan Ini',
                        'data' => [
                            $hadirCount,
                            $telatCount,
                            $sakitCount,
                            $izinCount,
                            $alphaCount,
                        ],
                        'backgroundColor' => [
                            'rgba(16, 185, 129, 0.7)', // Hijau (Hadir)
                            'rgba(245, 158, 11, 0.7)', // Oranye (Telat)
                            'rgba(251, 191, 36, 0.7)', // Kuning (Sakit)
                            'rgba(14, 165, 233, 0.7)', // Biru (Izin)
                            'rgba(239, 68, 68, 0.7)',  // Merah (Alpha)
                        ],
                        'borderColor' => [
                            'rgb(16, 185, 129)',
                            'rgb(245, 158, 11)',
                            'rgb(251, 191, 36)',
                            'rgb(14, 165, 233)',
                            'rgb(239, 68, 68)',
                        ],
                        'borderWidth' => 1,
                    ],
                ],
            ];

            // Kirim SEMUA variabel yang dibutuhkan oleh dashboard.blade.php
            return view('dashboard', compact(
                'rekap',
                'targetHadir',
                'batasIzin',
                'batasSakit',
                'performa',
                'riwayatAbsensi',
                'hadirCount',
                'sakitCount',
                'izinCount',
                'chartData' // <--- VARIABEL CHART BARU WAJIB DIKIRIMKAN
            ));
        }
    }
    // -------------------------------------------------------------------
    // -------------------------------------------------------------------

    public function laporanPribadi()
    {
        $user = Auth::user();

        // Ambil semua pengaturan target
        $settings = Setting::pluck('value', 'key');
        $targetHadir = (int) ($settings['total_hari_efektif'] ?? 40);
        $batasIzin = (int) ($settings['batas_izin'] ?? 3);
        $batasSakit = (int) ($settings['batas_sakit'] ?? 5);
        $semesterAktif = Semester::where('is_active', true)->first();
        $bulanIni = now()->month;

        // 1. Ambil rekap absensi user (TOTAL SEMESTER)
        $rekap = Absensi::where('user_id', $user->id)
            // Menggunakan when() untuk hanya memfilter jika semesterAktif ADA
            ->when($semesterAktif, function ($query, $semester) {
                return $query->where('semester_id', $semester->id);
            })
            ->selectRaw("
                SUM(CASE WHEN status IN ('hadir', 'telat') THEN 1 ELSE 0 END) as total_hadir,
                SUM(CASE WHEN status = 'sakit' AND is_approved = 1 THEN 1 ELSE 0 END) as total_sakit,
                SUM(CASE WHEN status = 'izin' AND is_approved = 1 THEN 1 ELSE 0 END) as total_izin,
                SUM(CASE WHEN status = 'alpha' THEN 1 ELSE 0 END) as total_alpha
            ")
            ->first();

        // 2. Hitung rekap absensi siswa di bulan ini
        $hadirCount = Absensi::where('user_id', $user->id)
            ->whereIn('status', ['hadir', 'telat'])
            ->whereMonth('created_at', $bulanIni)
            ->count();

        $sakitCount = Absensi::where('user_id', $user->id)
            ->where('status', 'sakit')
            ->where('is_approved', true)
            ->whereMonth('created_at', $bulanIni)
            ->count();

        $izinCount = Absensi::where('user_id', $user->id)
            ->where('status', 'izin')
            ->where('is_approved', true)
            ->whereMonth('created_at', $bulanIni)
            ->count();

        // Tentukan status performa
        // Pastikan $rekap tidak null sebelum diakses
        $rekapNonNull = $rekap ?? (object) ['total_hadir' => 0, 'total_sakit' => 0, 'total_izin' => 0, 'total_alpha' => 0];

        $performa = 'Good';
        if ($rekapNonNull->total_sakit > $batasSakit || $rekapNonNull->total_izin > $batasIzin || $rekapNonNull->total_alpha > 0) {
            $performa = 'Bad';
        } elseif ($rekapNonNull->total_hadir < ($targetHadir * 0.9)) {
            $performa = 'Nice';
        }

        $rekap = $rekapNonNull;

        return view('laporan_pribadi', compact(
            'rekap',
            'targetHadir',
            'batasIzin',
            'batasSakit',
            'performa',
            'hadirCount',
            'sakitCount',
            'izinCount',
            'semesterAktif'
        ));
    }
}
