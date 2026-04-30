@extends('layouts.app')

@section('content')

    {{-- Cek apakah sudah absen hari ini (Variabel ini dikirim dari Controller yang sudah diperbaiki) --}}
    @if (isset($sudahAbsen) && $sudahAbsen)
        <div class="max-w-2xl mx-auto py-6">
            <div class="bg-yellow-50 border-l-4 border-yellow-400 text-yellow-800 p-8 rounded-xl shadow-lg text-center">
                <h1 class="text-2xl font-bold mb-4">Anda Sudah Absen Hari Ini!</h1>
                <p>Absensi hanya bisa dilakukan satu kali dalam sehari.</p>
                <a href="{{ route('absensi.index') }}" class="mt-4 inline-block text-yellow-700 underline">Lihat Riwayat Absensi</a>
            </div>
        </div>
    @else
        {{-- FORMULIR ABSENSI --}}
        <div x-data="absensiForm()" x-init="init()" class="max-w-2xl mx-auto py-6">
            <div class="text-center mb-8">
                <h1 class="text-2xl font-bold text-gray-900">Formulir Kehadiran Harian</h1>
            </div>

            @if ($errors->any())
                <div class="bg-red-50 border-l-4 border-red-400 text-red-700 p-4 rounded-md mb-6" role="alert">
                    <p class="font-bold">Oops! Terjadi kesalahan:</p>
                    <ul class="list-disc list-inside mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <div class="bg-white p-8 rounded-xl shadow-lg">
                <form action="{{ route('absensi.store') }}" method="POST" @submit.prevent="handleSubmit" x-ref="absensiForm">
                    @csrf

                    {{-- BIDANG TERSEMBUNYI KRITIS --}}
                    {{-- Lokasi harus terpisah LAT dan LON agar mudah divalidasi di backend --}}
                    <input type="hidden" name="lokasi_lat" x-model="lokasiLat">
                    <input type="hidden" name="lokasi_lon" x-model="lokasiLon">
                    <input type="hidden" name="foto" x-model="fotoData">
                    <input type="hidden" name="nama" value="{{ Auth::user()->name }}">

                    {{-- PILIHAN STATUS --}}
                    <div class="mb-6">
                        <label class="block text-gray-700 font-bold mb-2">Pilih Status Kehadiran:</label>
                        <div class="flex space-x-4 rounded-lg bg-gray-100 p-2">
                            <label class="flex-1 text-center">
                                <input type="radio" name="status" value="hadir" x-model="status" class="hidden">
                                <span :class="status === 'hadir' ? 'bg-blue-500 text-white' : 'bg-white text-gray-800'"
                                    class="block w-full p-2 rounded-md cursor-pointer transition">Hadir</span>
                            </label>
                            <label class="flex-1 text-center">
                                <input type="radio" name="status" value="izin" x-model="status" class="hidden">
                                <span :class="status === 'izin' ? 'bg-blue-500 text-white' : 'bg-white text-gray-800'"
                                    class="block w-full p-2 rounded-md cursor-pointer transition">Izin</span>
                            </label>
                            <label class="flex-1 text-center">
                                <input type="radio" name="status" value="sakit" x-model="status" class="hidden">
                                <span :class="status === 'sakit' ? 'bg-blue-500 text-white' : 'bg-white text-gray-800'"
                                    class="block w-full p-2 rounded-md cursor-pointer transition">Sakit</span>
                            </label>
                        </div>
                    </div>

                    {{-- BAGIAN UNTUK ABSENSI HADIR (KAMERA & LOKASI) --}}
                    <div x-show="status === 'hadir'" x-transition:enter>
                        <div class="mb-4 p-4 rounded-lg border"
                            :class="{ 'border-green-400 bg-green-50': lokasiStatus === 'success', 'border-yellow-400 bg-yellow-50': lokasiStatus !== 'success' }">
                            <p x-show="lokasiStatus === 'loading'" class="text-sm text-gray-700">
                                🔄 Mencari Lokasi (GPS)... **Harap izinkan akses lokasi.**
                            </p>
                            <p x-show="lokasiStatus === 'success'" class="text-sm text-green-700 font-semibold">
                                ✅ Lokasi ditemukan!
                            </p>
                            <p x-show="lokasiStatus === 'error'" class="text-sm text-red-700 font-semibold">
                                ❌ Gagal mendapatkan lokasi. Aktifkan GPS/Izin lokasi.
                            </p>
                            <span x-show="lokasiLat && lokasiLon" class="text-xs text-gray-500" x-text="`Koord: ${lokasiLat}, ${lokasiLon}`"></span>
                        </div>

                        <div class="mb-4">
                            <label class="block text-gray-700 font-bold mb-2">Foto Kehadiran:</label>
                            <div class="relative bg-gray-200 border border-gray-300 rounded-md p-2">
                                <video x-ref="video" class="w-full h-auto rounded-md" autoplay playsinline></video>
                                <canvas x-ref="canvas" class="hidden"></canvas>
                            </div>

                            <div class="flex items-center justify-center space-x-4 mt-4">
                                {{-- Preview Foto --}}
                                <img x-show="fotoData" :src="fotoData" alt="Preview Foto"
                                    class="w-16 h-16 rounded-full object-cover border-2 border-green-500">

                                {{-- Tombol Ambil Foto --}}
                                <button type="button" @click="snapPhoto()"
                                    :disabled="!videoStream || lokasiStatus !== 'success'"
                                    class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-3 px-6 rounded-lg disabled:bg-gray-400 disabled:cursor-not-allowed">Ambil Foto</button>
                                
                                {{-- Tombol Ganti Kamera --}}
                                <button type="button" @click="switchCamera()" class="p-3 bg-gray-200 hover:bg-gray-300 rounded-full">
                                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M4 4v5h5M20 20v-5h-5M4 20L20 4"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    {{-- BAGIAN UNTUK IZIN / SAKIT (KETERANGAN) --}}
                    <div x-show="status === 'sakit' || status === 'izin'" x-transition:enter class="space-y-4">
                        <div class="mb-6">
                            <label for="keterangan" class="block text-gray-700 font-bold mb-2">Alasan / Keterangan (Wajib min 10 karakter):</label>
                            <textarea id="keterangan" name="keterangan" rows="4" x-model="keterangan"
                                @input="updateControlStates()"
                                class="w-full p-2 border border-gray-300 rounded-md"
                                placeholder="Tuliskan alasan Anda di sini..."></textarea>
                                <p class="mt-1 text-xs text-gray-500"
                                x-text="`Minimal 10 karakter. Sudah: ${keterangan.length}`"></p>
                        </div>
                    </div>

                    {{-- Tombol Simpan --}}
                    <div class="text-center mt-6">
                        <button type="submit"
                            class="w-full bg-green-500 hover:bg-green-700 text-white font-bold py-3 px-6 rounded-lg text-lg disabled:bg-gray-400 disabled:cursor-not-allowed"
                            :disabled="!canSubmit || isSubmitting">
                            <span x-text="buttonText"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.data('absensiForm', () => ({
                    // Data Absensi
                    status: 'hadir',
                    keterangan: '',
                    fotoData: '', // Base64 string
                    canSubmit: false,
                    isSubmitting: false,
                    buttonText: 'Simpan Kehadiran',

                    // Data Lokasi
                    lokasiLat: '',
                    lokasiLon: '',
                    lokasiStatus: 'loading', // 'loading', 'success', 'error'

                    // Data Kamera
                    videoStream: null,
                    facingMode: 'user', // 'user' (depan) atau 'environment' (belakang)

                    init() {
                        this.getLokasi();
                        this.$watch('status', (newStatus) => {
                            this.updateControlStates();
                            if (newStatus === 'hadir') {
                                this.startCamera(this.facingMode);
                            } else {
                                this.stopCamera();
                                this.fotoData = ''; // Hapus foto jika ganti status
                            }
                        });
                        this.$watch('keterangan', () => this.updateControlStates());
                        this.$watch('fotoData', () => this.updateControlStates());
                        this.$watch('lokasiStatus', () => this.updateControlStates());
                        
                        // Mulai kamera di awal jika default status adalah 'hadir'
                        if (this.status === 'hadir') {
                             this.startCamera(this.facingMode);
                        }
                    },

                    // --- FUNGSI LOKASI ---
                    getLokasi() {
                        this.lokasiStatus = 'loading';
                        if (!navigator.geolocation) {
                            this.lokasiStatus = 'error';
                            return;
                        }

                        navigator.geolocation.getCurrentPosition(
                            (position) => {
                                this.lokasiLat = position.coords.latitude.toString();
                                this.lokasiLon = position.coords.longitude.toString();
                                this.lokasiStatus = 'success';
                            },
                            (error) => {
                                this.lokasiStatus = 'error';
                                console.error('Error Geolocation:', error.message);
                            }, {
                                enableHighAccuracy: true,
                                timeout: 15000,
                                maximumAge: 0
                            }
                        );
                    },
                    // --- END FUNGSI LOKASI ---

                    // --- FUNGSI CAMERA ---
                    startCamera(facingMode) {
                        this.stopCamera(); 
                        navigator.mediaDevices.getUserMedia({
                            video: {
                                facingMode: {
                                    exact: facingMode
                                }
                            }
                        }).then((stream) => {
                            this.videoStream = stream;
                            if (this.$refs.video) {
                                this.$refs.video.srcObject = stream;
                            }
                        }).catch((err) => {
                            console.error("Gagal mengakses kamera: ", err);
                            // Set stream ke null jika gagal
                            this.videoStream = null; 
                        });
                    },

                    stopCamera() {
                        if (this.videoStream) {
                            this.videoStream.getTracks().forEach(track => track.stop());
                            this.videoStream = null;
                        }
                    },

                    switchCamera() {
                        this.facingMode = this.facingMode === 'user' ? 'environment' : 'user';
                        this.startCamera(this.facingMode);
                    },

                    snapPhoto() {
                        const video = this.$refs.video;
                        const canvas = this.$refs.canvas;

                        if (!video || !canvas || !video.srcObject) {
                            alert("Kamera belum siap.");
                            return;
                        }

                        // Set ukuran canvas sesuai video
                        canvas.width = video.videoWidth;
                        canvas.height = video.videoHeight;
                        canvas.getContext('2d').drawImage(video, 0, 0, canvas.width, canvas.height);

                        // Ambil data URI (Base64)
                        this.fotoData = canvas.toDataURL('image/jpeg', 0.8); // Kualitas 80%

                        this.updateControlStates();
                    },
                    // --- END FUNGSI CAMERA ---

                    // --- FUNGSI KONTROL & SUBMIT ---
                    updateControlStates() {
                        this.canSubmit = false; 

                        if (this.status === 'hadir') {
                            // Wajib: Lokasi sukses dan Foto sudah diambil
                            if (this.lokasiStatus === 'success' && this.fotoData !== '') {
                                this.canSubmit = true;
                                this.buttonText = 'Simpan Kehadiran';
                            } else if (this.lokasiStatus !== 'success') {
                                this.buttonText = 'Wajib: Lokasi Aktif & Ditemukan!';
                            } else {
                                this.buttonText = 'Wajib: Ambil Foto Kehadiran!';
                            }
                        } else if (this.status === 'sakit' || this.status === 'izin') {
                            // Wajib: Keterangan min 10 karakter
                            if (this.keterangan && this.keterangan.length >= 10) {
                                this.canSubmit = true;
                                this.buttonText = 'Kirim Pengajuan';
                            } else {
                                this.buttonText = `Isi Keterangan (Min 10 Karakter - Sisa: ${Math.max(0, 10 - this.keterangan.length)})`;
                            }
                        }
                    },

                    handleSubmit() {
                        this.updateControlStates();

                        if (!this.canSubmit) {
                            alert('Harap penuhi semua persyaratan sebelum mengirim absensi.');
                            return;
                        }

                        this.isSubmitting = true;
                        this.buttonText = 'Mengirim... Tunggu sebentar.';
                        
                        this.stopCamera(); 

                        // Submit formulir
                        if (this.$refs.absensiForm) {
                            this.$refs.absensiForm.submit(); 
                        }
                    }
                }));
            });
        </script>
    @endif
@endsection