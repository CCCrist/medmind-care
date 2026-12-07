<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            <div class="flex items-center justify-between">
                <div>
                    <a href="{{ route('dashboard') }}" class="text-xs font-semibold text-[#0F4C81] hover:underline">&larr; Kembali ke Dasbor</a>
                    <h1 class="text-2xl font-extrabold text-slate-900 mt-1">
                        {{ $category === 'psychological' ? 'Skrining Awal Konseling Psikolog' : 'Skrining Awal Konsultasi Dokter' }}
                    </h1>
                </div>
                <span class="px-3 py-1 rounded-full text-xs font-semibold bg-teal-50 text-[#0D9488] border border-teal-200">
                    Kerahasiaan Terjamin (UU PDP)
                </span>
            </div>

            <div class="bg-blue-50/80 border border-blue-200 rounded-2xl p-4 flex gap-3 items-start">
                <svg class="w-5 h-5 text-[#0F4C81] shrink-0 mt-0.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z" />
                </svg>
                <div class="text-xs text-slate-700 leading-relaxed">
                    <p class="font-bold text-[#0F4C81]">Informasi Privasi Data Klinis</p>
                    <p class="mt-0.5">Jawaban Anda hanya digunakan untuk membantu {{ $category === 'psychological' ? 'psikolog' : 'dokter' }} memahami kondisi Anda sebelum sesi dimulai. Untuk mencegah salah tafsir mandiri (<em>self-diagnosis</em>), analisis skor hanya dibuka di ruang kerja praktisi.</p>
                </div>
            </div>

            @if ($errors->any())
                <div class="bg-rose-50 border border-rose-200 text-rose-700 px-4 py-3 rounded-xl text-sm">
                    <p class="font-bold">Mohon lengkapi seluruh pertanyaan sebelum mengirim:</p>
                    <ul class="list-disc list-inside mt-1 text-xs">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('triage.store', $category) }}" class="space-y-6">
                @csrf

                @if ($category === 'psychological')
                    @php
                        $questions = [
                            1 => 'Kurang berminat atau tidak bersemangat dalam melakukan aktivitas sehari-hari?',
                            2 => 'Merasa murung, sedih mendalam, atau putus asa?',
                            3 => 'Sulit tidur, sering terbangun di malam hari, atau justru tidur terlalu lama?',
                            4 => 'Merasa sangat lelah atau kurang bertenaga sepanjang hari?',
                            5 => 'Nafsu makan berkurang drastis atau justru makan berlebihan?',
                            6 => 'Merasa cemas, gelisah, atau tegang secara berlebihan?',
                            7 => 'Sulit menghentikan atau mengendalikan rasa khawatir yang muncul?',
                            8 => 'Sulit berkonsentrasi saat belajar, bekerja, atau membaca sesuatu?',
                            9 => 'Merasa mudah tersinggung, marah, atau gelisah hingga sulit duduk tenang?',
                            10 => 'Terlintas pikiran bahwa lebih baik mengakhiri hidup atau menyakiti diri sendiri?',
                        ];
                        $options = [
                            0 => 'Tidak pernah sama sekali',
                            1 => 'Beberapa hari',
                            2 => 'Lebih dari separuh waktu',
                            3 => 'Hampir setiap hari',
                        ];
                    @endphp

                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-6">
                        <div class="border-b border-slate-100 pb-4">
                            <h2 class="text-lg font-bold text-[#0F4C81]">Kuesioner Kondisi Emosional & Pikiran</h2>
                            <p class="text-xs text-slate-500 mt-1">Dalam <strong>2 minggu terakhir</strong>, seberapa sering Anda mengalami hal-hal berikut?</p>
                        </div>

                        @foreach ($questions as $num => $text)
                            <div class="p-4 rounded-xl bg-slate-50/70 border border-slate-200/80 space-y-3">
                                <p class="text-sm font-semibold text-slate-900">
                                    <span class="inline-block w-6 h-6 text-center leading-6 rounded-full bg-[#0F4C81] text-white text-xs mr-2">{{ $num }}</span>
                                    {{ $text }}
                                </p>

                                <div class="grid sm:grid-cols-2 gap-2.5 pt-1">
                                    @foreach ($options as $val => $label)
                                        <label class="flex items-center gap-3 p-3 rounded-xl bg-white border border-slate-200 cursor-pointer hover:border-[#0D9488] transition">
                                            <input type="radio"
                                                   name="answers[PSY-{{ str_pad($num, 2, '0', STR_PAD_LEFT) }}]"
                                                   value="{{ $val }}"
                                                   required
                                                   class="text-[#0D9488] focus:ring-[#0D9488]">
                                            <span class="text-xs font-medium text-slate-700">{{ $label }}</span>
                                        </label>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>

                @else
                    <div class="bg-rose-50 border border-rose-200 rounded-2xl p-6 space-y-4">
                        <div>
                            <span class="px-2.5 py-0.5 rounded-full text-xs font-bold bg-rose-600 text-white">Pengecekan Keamanan Darurat</span>
                            <h2 class="text-base font-bold text-rose-900 mt-2">Apakah Anda mengalami salah satu gejala bahaya berikut saat ini?</h2>
                            <p class="text-xs text-rose-700 mt-0.5">Biarkan kosong jika tidak ada. Jika salah satu dicentang, Anda akan langsung diarahkan ke layanan darurat IGD.</p>
                        </div>

                        @php
                            $redFlags = [
                                'MED-RF1' => 'Nyeri dada berat seperti ditekan beban atau menjalar ke lengan kiri/punggung',
                                'MED-RF2' => 'Sesak napas berat hingga sulit berbicara dalam kalimat penuh',
                                'MED-RF3' => 'Pingsan, kejang, bicara tiba-tiba pelo, atau kelemahan separuh tubuh',
                                'MED-RF4' => 'Perdarahan hebat yang tidak berhenti',
                            ];
                        @endphp

                        <div class="space-y-2.5">
                            @foreach ($redFlags as $code => $desc)
                                <label class="flex items-start gap-3 p-3 rounded-xl bg-white border border-rose-200 cursor-pointer hover:bg-rose-100/40 transition">
                                    <input type="checkbox" name="red_flags[]" value="{{ $code }}" class="mt-0.5 rounded text-rose-600 focus:ring-rose-500">
                                    <span class="text-xs font-medium text-slate-800">{{ $desc }}</span>
                                </label>
                            @endforeach
                        </div>
                    </div>

                    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm p-6 space-y-5">
                        <div class="border-b border-slate-100 pb-3">
                            <h2 class="text-lg font-bold text-[#0F4C81]">Detail Keluhan Kesehatan Anda</h2>
                            <p class="text-xs text-slate-500 mt-0.5">Isi informasi di bawah ini dengan bahasa sehari-hari agar dokter dapat menyiapkan saran terbaik.</p>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-800 mb-1.5">Kategori Keluhan Utama</label>
                            <select name="keluhan_utama" required class="w-full rounded-xl border-slate-300 text-sm focus:border-[#0F4C81] focus:ring-[#0F4C81]">
                                <option value="">-- Pilih keluhan yang paling terasa --</option>
                                <option value="Demam">Demam / Badan Meriang</option>
                                <option value="Batuk & Pilek">Batuk, Pilek, atau Sakit Tenggorokan</option>
                                <option value="Nyeri Lambung & Mual">Sakit Maag, Nyeri Ulu Hati, atau Mual</option>
                                <option value="Sakit Kepala">Sakit Kepala atau Pusing Berputar</option>
                                <option value="Alergi & Ruam Kulit">Gatal-gatal, Alergi, atau Ruam Kulit</option>
                                <option value="Lainnya">Keluhan Fisik Lainnya</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-800 mb-1.5">Ceritakan Gejala yang Dirasakan</label>
                            <textarea name="deskripsi_keluhan" rows="3" required placeholder="Contoh: Demam sejak kemarin malam disertai tenggorokan sakit saat menelan..."
                                      class="w-full rounded-xl border-slate-300 text-sm focus:border-[#0F4C81] focus:ring-[#0F4C81]"></textarea>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-slate-800 mb-1.5">Sudah Berapa Lama Dirasakan?</label>
                                <select name="durasi_skor" required class="w-full rounded-xl border-slate-300 text-sm focus:border-[#0F4C81] focus:ring-[#0F4C81]">
                                    <option value="1">Baru hari ini (kurang dari 24 jam)</option>
                                    <option value="2">1 – 3 hari</option>
                                    <option value="3">4 – 7 hari</option>
                                    <option value="4">Lebih dari 1 minggu</option>
                                </select>
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-800 mb-1.5">Tingkat Rasa Sakit / Tidak Nyaman (1–10)</label>
                                <input type="number" name="skala_nyeri" min="1" max="10" value="4" required
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-[#0F4C81] focus:ring-[#0F4C81]">
                                <p class="text-[11px] text-slate-500 mt-1">1 = Sangat ringan, 5 = Sedang, 10 = Sangat berat</p>
                            </div>
                        </div>

                        <div class="grid sm:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-semibold text-slate-800 mb-1.5">Suhu Tubuh Saat Ini (°C) <span class="text-xs font-normal text-slate-400">(Opsional)</span></label>
                                <input type="number" step="0.1" name="suhu" placeholder="Contoh: 37.5"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-[#0F4C81] focus:ring-[#0F4C81]">
                            </div>

                            <div>
                                <label class="block text-sm font-semibold text-slate-800 mb-1.5">Riwayat Alergi Obat <span class="text-xs font-normal text-slate-400">(Opsional)</span></label>
                                <input type="text" name="alergi" placeholder="Contoh: Tidak ada / Alergi Amoxicillin"
                                       class="w-full rounded-xl border-slate-300 text-sm focus:border-[#0F4C81] focus:ring-[#0F4C81]">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-slate-800 mb-1.5">Apakah Anda memiliki penyakit bawaan / kronis? <span class="text-xs font-normal text-slate-500">(Contoh: Diabetes, Darah Tinggi, Asma, Penyakit Jantung)</span></label>
                            <div class="flex gap-4 mt-1">
                                <label class="flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                                    <input type="radio" name="ada_komorbid" value="0" checked class="text-[#0F4C81]">
                                    <span>Tidak ada</span>
                                </label>
                                <label class="flex items-center gap-2 text-sm text-slate-700 cursor-pointer">
                                    <input type="radio" name="ada_komorbid" value="1" class="text-[#0F4C81]">
                                    <span>Ya, ada</span>
                                </label>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="flex justify-end">
                    <button type="submit" class="px-6 py-3.5 rounded-xl bg-[#0F4C81] hover:bg-[#0c3c66] text-white font-bold text-sm shadow-md transition">
                        Kirim & Mulai Sesi Konsultasi &rarr;
                    </button>
                </div>
            </form>

        </div>
    </div>
</x-app-layout>