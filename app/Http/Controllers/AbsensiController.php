<?php

namespace App\Http\Controllers;

use App\Models\Absensi;
use App\Models\Siswa;
use App\Models\Setting; // Pastikan ini ada
use Illuminate\Http\Request;
use Illuminate\Support\Carbon; // Pastikan ini ada
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Models\Jurusan; // Tambahkan ini
use App\Models\Kelas; // Tambahkan ini

class AbsensiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $search = $request->input('search');

        // Mulai query, bedakan antara admin dan siswa
        if ($user->role == 'admin') {
            $query = Absensi::with('user.siswa'); // Asumsi relasi User -> Siswa
        } else {
            $query = Absensi::with('user.siswa')->where('user_id', $user->id); // Filter berdasarkan user_id yang login
        }

        if ($search) {
             // Mencari berdasarkan nama user
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', '%'.$search.'%');
            });
        }

        $semua_absensi = $query->latest()->paginate(10);

        return view('absensi.index', compact('semua_absensi'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $user = Auth::user();
        // Cek apakah sudah absen hari ini
        $sudahAbsen = Absensi::where('user_id', $user->id)
            ->whereDate('created_at', today())
            ->exists();

        return view('absensi.create', compact('sudahAbsen'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $user = Auth::user();

        // Cek Absensi Hari Ini
        $absensiHariIni = Absensi::where('user_id', $user->id)
            ->whereDate('created_at', today())
            ->exists();

        if ($absensiHariIni) {
            return redirect()->route('absensi.create')->with('error', 'Anda sudah melakukan absensi hari ini.');
        }

        // 1. Validasi dinamis berdasarkan status
        $rules = [
            'status' => 'required|in:hadir,sakit,izin',
            'keterangan' => 'nullable|string|max:1000',
        ];

        if ($request->status == 'hadir') {
            $rules['foto'] = 'required';
            $rules['lokasi_lat'] = 'required|numeric'; // Wajib ada
            $rules['lokasi_lon'] = 'required|numeric'; // Wajib ada
        } elseif ($request->status == 'sakit' || $request->status == 'izin') {
            $rules['keterangan'] = 'required|string|min:10|max:1000'; // Minimal 10 karakter untuk alasan
        }
        
        $request->validate($rules);
        
        $finalStatus = $request->status;
        $isApproved = true; // Default untuk hadir

        // Inisialisasi data yang akan disimpan
        $dataToStore = [
            'user_id' => $user->id,
            'nama' => $user->name,
            'keterangan' => $request->keterangan,
            'foto' => null, // Default
            'lokasi' => null, // Default
            'nama_lokasi' => null, // Default
        ];

        // 2. Logika berdasarkan status yang dipilih
        if ($request->status == 'hadir') {
            // Logika Keterlambatan
            $batasJamTelat = Setting::where('key', 'batas_jam_telat')->first()->value ?? '07:00:00';
            if (now()->format('H:i:s') > $batasJamTelat) {
                $finalStatus = 'telat';
            }

            // Proses dan simpan foto (gunakan helper)
            $fotoPath = $this->saveBase64Image($request->foto, $user->id);

            // Gabungkan koordinat dan tambahkan data lokasi
            $lokasiKoord = $request->lokasi_lat . ',' . $request->lokasi_lon;
            $namaLokasi = $this->reverseGeocode($request->lokasi_lat, $request->lokasi_lon);
            
            $dataToStore['foto'] = $fotoPath;
            $dataToStore['lokasi'] = $lokasiKoord;
            $dataToStore['nama_lokasi'] = $namaLokasi;
            $dataToStore['is_approved'] = true; 

        } else { 
            // Untuk 'sakit' atau 'izin'
            $dataToStore['is_approved'] = false; // Perlu persetujuan admin
        }

        $dataToStore['status'] = $finalStatus;

        // 3. Simpan ke database
        Absensi::create($dataToStore);

        // 4. Redirect
        return redirect()->route('dashboard')->with('success', 'Absensi berhasil disimpan dengan status: '.strtoupper($finalStatus).'!');
    }

    /**
     * Helper: Menyimpan Base64 Image.
     */
    private function saveBase64Image($base64Image, $userId)
    {
        if (preg_match('/^data:image\/(\w+);base64,/', $base64Image, $type)) {
            $data = substr($base64Image, strpos($base64Image, ',') + 1);
            $type = strtolower($type[1]);

            if (!in_array($type, ['jpg', 'jpeg', 'gif', 'png'])) {
                return null;
            }

            $data = base64_decode($data);
            if ($data === false) {
                return null;
            }
        } else {
            return null;
        }

        $folder = 'absensi_photos';
        $fileName = 'absen_'.$userId.'_'.time().'.'.$type;
        $path = $folder.'/'.$fileName;

        Storage::disk('public')->put($path, $data);
        return $path;
    }

    /**
     * Helper: Reverse Geocoding (mengubah koordinat menjadi nama lokasi).
     */
    private function reverseGeocode($lat, $lon)
    {
        try {
            // Ganti ini dengan API Reverse Geocoding yang Anda gunakan (misalnya Google Maps, LocationIQ)
            // Pastikan Anda telah mengonfigurasi ENV('LOCATIONIQ_API_KEY')
            $apiKey = env('LOCATIONIQ_API_KEY');
            if (!$apiKey) return "Lokasi GPS Terdeteksi (API Key Hilang)";
            
            $response = Http::get('https://us1.locationiq.com/v1/reverse.php', [
                'key' => $apiKey, 
                'lat' => $lat, 
                'lon' => $lon, 
                'format' => 'json',
            ]);
            
            if ($response->successful() && isset($response->json()['display_name'])) {
                return $response->json()['display_name'];
            }
            return "Lokasi GPS Terdeteksi";
        } catch (\Exception $e) { 
            return "Lokasi GPS Terdeteksi (Error API)";
        }
    }


    // --- FUNGSI LAIN (laporan, exportLaporan, showPersetujuan, setujui, tolak) ---

    // Sisa fungsi (index, laporan, exportLaporan, showPersetujuan, setujui, tolak) 
    // akan menggunakan kode dari AbsensiController.php yang telah Anda kirim, 
    // tetapi perlu disesuaikan dengan struktur Model Anda (Kelas, Jurusan, dll.).
    // Saya sarankan Anda merujuk kembali ke perbaikan sebelumnya untuk bagian laporan
    // karena kode yang Anda kirimkan tidak menyertakan Model Jurusan/Kelas yang benar.


    public function laporan(Request $request)
    {
        // ... (Gunakan logika laporan yang sudah disempurnakan atau pastikan model Siswa punya kolom kelas/jurusan)
        // KODE LAMA ANDA:
        $tanggal_mulai = $request->input('tanggal_mulai', now()->startOfMonth()->toDateString());
        $tanggal_selesai = $request->input('tanggal_selesai', now()->endOfMonth()->toDateString());
        $daftar_kelas = Siswa::select('kelas')->whereNotNull('kelas')->distinct()->orderBy('kelas')->get();
        $daftar_jurusan = Siswa::select('jurusan')->whereNotNull('jurusan')->distinct()->orderBy('jurusan')->get();
        $query = Siswa::query();
        if ($request->filled('kelas')) {
            $query->where('kelas', $request->kelas);
        }
        if ($request->filled('jurusan')) {
            $query->where('jurusan', $request->jurusan);
        }

        $rekapSiswa = $query->withCount([
            'absensi as hadir_count' => fn ($q) => $q->where('status', 'hadir')->whereBetween('created_at', [$tanggal_mulai, $tanggal_selesai]),
            'absensi as telat_count' => fn ($q) => $q->where('status', 'telat')->whereBetween('created_at', [$tanggal_mulai, $tanggal_selesai]),
            'absensi as sakit_count' => fn ($q) => $q->where('status', 'sakit')->where('is_approved', true)->whereBetween('created_at', [$tanggal_mulai, $tanggal_selesai]),
            'absensi as izin_count' => fn ($q) => $q->where('status', 'izin')->where('is_approved', true)->whereBetween('created_at', [$tanggal_mulai, $tanggal_selesai]),
            'absensi as alpha_count' => fn ($q) => $q->where('status', 'alpha')->whereBetween('created_at', [$tanggal_mulai, $tanggal_selesai]),
        ])->paginate(20);

        return view('admin.absensi.laporan', compact('rekapSiswa', 'daftar_kelas', 'daftar_jurusan'));
    }

    public function showPersetujuan()
    {
        // KODE LAMA ANDA:
        $pengajuan = Absensi::where('is_approved', false)
            ->whereIn('status', ['sakit', 'izin'])
            ->latest()
            ->paginate(10);
        return view('admin.absensi.persetujuan', compact('pengajuan'));
    }

    public function setujui(Absensi $absensi)
    {
        // KODE LAMA ANDA:
        $absensi->update(['is_approved' => true]);
        return back()->with('success', 'Pengajuan telah disetujui.');
    }

    public function tolak(Absensi $absensi)
    {
        // KODE LAMA ANDA:
        $absensi->update([
            'status' => 'alpha',
            'is_approved' => true,
        ]);
        return back()->with('success', 'Pengajuan telah ditolak dan status diubah menjadi Alpha.');
    }

    public function exportLaporan(Request $request)
    {
        // KODE LAMA ANDA:
        $tanggal_mulai = $request->input('tanggal_mulai', now()->startOfMonth()->toDateString());
        $tanggal_selesai = $request->input('tanggal_selesai', now()->endOfMonth()->toDateString());
        $kelas = $request->input('kelas');
        $jurusan = $request->input('jurusan');
        $namaFile = 'rekap-absensi-'.now()->format('d-m-Y').'.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="'.$namaFile.'"',
        ];
        $query = Siswa::query();
        if ($kelas) {
            $query->where('kelas', $kelas);
        }
        if ($jurusan) {
            $query->where('jurusan', $jurusan);
        }

        $rekapSiswa = $query->withCount([
            'absensi as hadir_count' => fn ($q) => $q->where('status', 'hadir')->whereBetween('created_at', [$tanggal_mulai, $tanggal_selesai]),
            'absensi as telat_count' => fn ($q) => $q->where('status', 'telat')->whereBetween('created_at', [$tanggal_mulai, $tanggal_selesai]),
            'absensi as sakit_count' => fn ($q) => $q->where('status', 'sakit')->where('is_approved', true)->whereBetween('created_at', [$tanggal_mulai, $tanggal_selesai]),
            'absensi as izin_count' => fn ($q) => $q->where('status', 'izin')->where('is_approved', true)->whereBetween('created_at', [$tanggal_mulai, $tanggal_selesai]),
            'absensi as alpha_count' => fn ($q) => $q->where('status', 'alpha')->whereBetween('created_at', [$tanggal_mulai, $tanggal_selesai]),
        ])->get(); 

        $callback = function () use ($rekapSiswa) {
            $file = fopen('php://output', 'w');
            $headerRow = ['NAMA SISWA', 'NIS', 'KELAS', 'JURUSAN', 'HADIR', 'TELAT', 'SAKIT', 'IZIN', 'ALPHA'];
            fputcsv($file, $headerRow, ';');
            foreach ($rekapSiswa as $siswa) {
                $dataRow = [
                    $siswa->nama,
                    $siswa->nis,
                    $siswa->kelas,
                    $siswa->jurusan,
                    $siswa->hadir_count,
                    $siswa->telat_count,
                    $siswa->sakit_count,
                    $siswa->izin_count,
                    $siswa->alpha_count,
                ];
                fputcsv($file, $dataRow, ';');
            }
            fclose($file);
        };
        return new StreamedResponse($callback, 200, $headers);
    }

    public function show(Absensi $absensi) 
    {
        return view('absensi.show', compact('absensi'));
    }
}