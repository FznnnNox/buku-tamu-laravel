<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Buku Tamu</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>

<body class="min-h-screen flex items-center justify-center p-4 md:p-6 bg-[#19191C] text-white">
    <div class="element blob1"></div>

    <div class="form-container relative p-6 md:p-8 w-full max-w-7xl">
        <div class="text-center mb-6">
            <h1 class="text-4xl font-bold text-white mb-2">
                📖 Form Buku Tamu
            </h1>
            <p class="text-gray-400 text-sm">Silahkan isi data dan ambil foto Anda</p>
        </div>

        {{-- Alert success / error --}}
        @if (session('success'))
            <div class="mb-6">
                <div
                    class="bg-green-700/30 border border-green-500 text-green-300 px-4 py-3 rounded-lg flex items-center">
                    <span class="text-xl mr-2">✅</span>
                    <span>{{ session('success') }}</span>
                </div>
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6">
                <div class="bg-red-700/30 border border-red-500 text-red-300 px-4 py-3 rounded-lg">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @endif

        <form id="guestForm" action="{{ route('tamu.store') }}" method="POST"
            class="grid grid-cols-1 lg:grid-cols-3 gap-6 lg:gap-8">
            @csrf
            <input type="hidden" name="foto" id="fotoInput">

            <!-- Kolom Kiri: Input Form -->
            <div class="space-y-6">
                <div class="p-6 rounded-xl border border-gray-700 bg-[#2F2F33]">
                    <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                        <span class="text-xl mr-2"><svg width="20" height="20" viewBox="0 0 15 15" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M7.5 0.875C5.49797 0.875 3.875 2.49797 3.875 4.5C3.875 6.15288 4.98124 7.54738 6.49373 7.98351C5.2997 8.12901 4.27557 8.55134 3.50407 9.31167C2.52216 10.2794 2.02502 11.72 2.02502 13.5999C2.02502 13.8623 2.23769 14.0749 2.50002 14.0749C2.76236 14.0749 2.97502 13.8623 2.97502 13.5999C2.97502 11.8799 3.42786 10.7206 4.17091 9.9883C4.91536 9.25463 6.02674 8.87499 7.49995 8.87499C8.97317 8.87499 10.0846 9.25463 10.8291 9.98831C11.5721 10.7206 12.025 11.8799 12.025 13.5999C12.025 13.8623 12.2376 14.0749 12.5 14.0749C12.7623 14.075 12.975 13.8623 12.975 13.6C12.975 11.72 12.4778 10.2794 11.4959 9.31166C10.7244 8.55135 9.70025 8.12903 8.50625 7.98352C10.0187 7.5474 11.125 6.15289 11.125 4.5C11.125 2.49797 9.50203 0.875 7.5 0.875ZM4.825 4.5C4.825 3.02264 6.02264 1.825 7.5 1.825C8.97736 1.825 10.175 3.02264 10.175 4.5C10.175 5.97736 8.97736 7.175 7.5 7.175C6.02264 7.175 4.825 5.97736 4.825 4.5Z"
                                    fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"></path>
                            </svg></span>
                        Data Pengunjung
                    </h3>

                    <div class="space-y-4">
                        <div>
                            <label for="nama" class="block text-sm font-medium text-gray-300 mb-2">Nama Lengkap
                                *</label>
                            <input type="text" id="nama" name="nama" required
                                class="w-full px-4 py-3 border border-gray-600 rounded-lg shadow-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-[#19191C] text-white"
                                placeholder="Masukkan nama lengkap">
                        </div>

                        <div>
                            <label for="instansi"
                                class="block text-sm font-medium text-gray-300 mb-2">Instansi/Perusahaan</label>
                            <input type="text" id="instansi" name="instansi"
                                class="w-full px-4 py-3 border border-gray-600 rounded-lg shadow-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-[#19191C] text-white"
                                placeholder="Nama instansi/perusahaan">
                        </div>

                        <div>
                            <label for="keperluan" class="block text-sm font-medium text-gray-300 mb-2">Keperluan
                                Kunjungan</label>
                            <textarea id="keperluan" name="keperluan" rows="4"
                                class="w-full px-4 py-3 border border-gray-600 rounded-lg shadow-sm focus:ring-2 focus:ring-orange-500 focus:border-orange-500 bg-[#19191C] text-white resize-none"
                                placeholder="Jelaskan tujuan kunjungan Anda"></textarea>
                        </div>
                    </div>
                </div>

                <button type="submit"
                    class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 hover:from-blue-600 hover:to-indigo-700 text-white font-semibold px-4 py-3 rounded-lg shadow-lg transition-all duration-300 transform hover:scale-105 hover:shadow-xl active:scale-95 flex items-center justify-center space-x-2">
                    <span class="text-xl">💾</span>
                    <span>Simpan Data Kunjungan</span>
                </button>

            </div>

            <!-- Kolom Tengah: Kamera -->
            <div class="space-y-4">
                <div class="p-6 rounded-xl border border-gray-700 bg-[#2F2F33]">
                    <h3 class="text-lg font-semibold text-white mb-4 flex items-center">
                        <span class="text-xl mr-2"><svg width="20" height="20" viewBox="0 0 15 15" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M2 3C1.44772 3 1 3.44772 1 4V11C1 11.5523 1.44772 12 2 12H13C13.5523 12 14 11.5523 14 11V4C14 3.44772 13.5523 3 13 3H2ZM0 4C0 2.89543 0.895431 2 2 2H13C14.1046 2 15 2.89543 15 4V11C15 12.1046 14.1046 13 13 13H2C0.895431 13 0 12.1046 0 11V4ZM2 4.25C2 4.11193 2.11193 4 2.25 4H4.75C4.88807 4 5 4.11193 5 4.25V5.75454C5 5.89261 4.88807 6.00454 4.75 6.00454H2.25C2.11193 6.00454 2 5.89261 2 5.75454V4.25ZM12.101 7.58421C12.101 9.02073 10.9365 10.1853 9.49998 10.1853C8.06346 10.1853 6.89893 9.02073 6.89893 7.58421C6.89893 6.14769 8.06346 4.98315 9.49998 4.98315C10.9365 4.98315 12.101 6.14769 12.101 7.58421ZM13.101 7.58421C13.101 9.57302 11.4888 11.1853 9.49998 11.1853C7.51117 11.1853 5.89893 9.57302 5.89893 7.58421C5.89893 5.5954 7.51117 3.98315 9.49998 3.98315C11.4888 3.98315 13.101 5.5954 13.101 7.58421Z"
                                    fill="currentColor" fill-rule="evenodd" clip-rule="evenodd"></path>
                            </svg></span>
                        Kamera Live
                    </h3>

                    <div class="relative mb-4">
                        <video id="video" autoplay muted
                            class="w-full border-2 border-gray-600 rounded-xl aspect-4-3 bg-black shadow-lg object-cover"></video>
                        <div
                            class="absolute top-3 left-3 bg-red-500 text-white text-xs font-bold px-3 py-1 rounded-full animate-pulse flex items-center space-x-1">
                            <div class="w-2 h-2 bg-white rounded-full animate-ping"></div>
                            <span>LIVE</span>
                        </div>
                    </div>

                    <canvas id="canvas" class="hidden"></canvas>

                    <button type="button" id="captureBtn" disabled
                        class="w-full bg-gradient-to-r from-blue-500 to-indigo-600 text-white font-semibold px-4 py-3 rounded-lg shadow-lg opacity-50 cursor-not-allowed">
                        <span class="text-xl">📸</span>
                        <span>Ambil Foto</span>
                    </button>

                </div>
            </div>

            <!-- Kolom Kanan: Preview Foto -->
            <div class="space-y-4">
                <div class="p-6 rounded-xl border border-gray-700 bg-[#2F2F33]">
                    <h3 class="text-lg font-semibold text-white mb-4 flex items-center">Preview Foto</h3>

                    <div id="previewContainer"
                        class="border-2 border-dashed border-gray-500 rounded-xl aspect-4-3 flex items-center justify-center bg-[#19191C] mb-4 overflow-hidden">
                        <div id="placeholderText" class="text-gray-500 text-center p-4">
                            <p class="text-base font-medium">Foto akan tampil di sini</p>
                            <p class="text-sm text-gray-400 mt-2">Klik "Ambil Foto" untuk memulai</p>
                        </div>
                        <img id="preview" class="hidden w-full h-full object-cover">
                    </div>

                    <button type="button" id="retakeBtn"
                        class="hidden w-full bg-gradient-to-r from-gray-500 to-gray-600 hover:from-gray-600 hover:to-gray-700 text-white font-semibold px-4 py-2 rounded-lg shadow transition-all duration-300 transform hover:scale-105 active:scale-95 flex items-center justify-center space-x-2">
                        <span class="text-lg">🔄</span>
                        <span>Ambil Ulang</span>
                    </button>
                </div>

                <div id="photoStatus"
                    class="hidden bg-green-700/30 border border-green-500 text-green-300 px-4 py-3 rounded-lg text-sm flex items-center">
                    <span class="text-lg mr-2">✅</span>
                    <span>Foto berhasil diambil dan siap disimpan!</span>
                </div>
            </div>
        </form>
    </div>

    <script>
        const video = document.getElementById('video');
        const canvas = document.getElementById('canvas');
        const captureBtn = document.getElementById('captureBtn');
        const preview = document.getElementById('preview');
        const placeholderText = document.getElementById('placeholderText');
        const retakeBtn = document.getElementById('retakeBtn');
        const guestForm = document.getElementById('guestForm');
        const photoStatus = document.getElementById('photoStatus');
        const fotoInput = document.getElementById('fotoInput');

        const namaInput = document.getElementById('nama');
        const instansiInput = document.getElementById('instansi');
        const keperluanInput = document.getElementById('keperluan');

        let photoData = null;

        // Akses webcam
        navigator.mediaDevices.getUserMedia({
                video: {
                    width: {
                        ideal: 1280
                    },
                    height: {
                        ideal: 720
                    },
                    facingMode: "user"
                }
            })
            .then(stream => {
                video.srcObject = stream;
            })
            .catch(err => {
                console.error("Tidak bisa akses kamera:", err);
                document.getElementById('previewContainer').innerHTML = `
                <div class="text-red-400 text-center p-6">
                    <div class="text-6xl mb-3">❌</div>
                    <p class="text-base font-medium">Kamera tidak dapat diakses</p>
                    <p class="text-sm text-red-500 mt-2">Pastikan browser memiliki izin kamera</p>
                </div>`;
            });

        // 🔹 Fungsi cek form sebelum enable tombol kamera
        function checkForm() {
            if (namaInput.value.trim() !== "" && instansiInput.value.trim() !== "" && keperluanInput.value.trim() !== "") {
                captureBtn.disabled = false;
                captureBtn.classList.remove("opacity-50", "cursor-not-allowed");
            } else {
                captureBtn.disabled = true;
                captureBtn.classList.add("opacity-50", "cursor-not-allowed");
            }
        }

        [namaInput, instansiInput, keperluanInput].forEach(input => {
            input.addEventListener("input", checkForm);
        });

        // Ambil foto
        captureBtn.addEventListener('click', () => {
            const context = canvas.getContext('2d');
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            context.drawImage(video, 0, 0, canvas.width, canvas.height);

            photoData = canvas.toDataURL('image/png');
            fotoInput.value = photoData;

            placeholderText.classList.add('hidden');
            preview.src = photoData;
            preview.classList.remove('hidden');
            retakeBtn.classList.remove('hidden');
            photoStatus.classList.remove('hidden');

            captureBtn.innerHTML = `<span class="text-xl">✅</span><span>Foto Tersimpan</span>`;
        });

        // Ulang foto
        retakeBtn.addEventListener('click', () => {
            photoData = null;
            fotoInput.value = '';
            preview.classList.add('hidden');
            placeholderText.classList.remove('hidden');
            retakeBtn.classList.add('hidden');
            photoStatus.classList.add('hidden');
            captureBtn.innerHTML = `<span class="text-xl">📸</span><span>Ambil Foto</span>`;
        });

        // Validasi submit
        guestForm.addEventListener('submit', (e) => {
            if (!fotoInput.value) {
                e.preventDefault();
                alert('Harap ambil foto terlebih dahulu!');
            }
        });

        checkForm();
    </script>
</body>

</html>
