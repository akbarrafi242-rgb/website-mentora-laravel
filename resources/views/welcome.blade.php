<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Mentora - Mentor Online Perlombaan</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        * { font-family: 'Plus Jakarta Sans', sans-serif; }
        html { scroll-behavior: smooth; }
        .card-hover { transition: transform 0.25s ease, box-shadow 0.25s ease; }
        .card-hover:hover { transform: translateY(-6px); box-shadow: 0 16px 32px rgba(99,131,250,0.18); }
        .nav-link { position: relative; }
        .nav-link::after { content:''; position:absolute; bottom:-4px; left:0; width:0; height:2px; background:#6383FA; transition:width .3s; }
        .nav-link:hover::after { width:100%; }
        .nav-link.active::after { width:100%; }
        .blob-blue {
            background: #5B6CF5;
            border-radius: 60% 40% 70% 30% / 50% 60% 40% 50%;
        }
        .blob-yellow {
            background: #FBBF24;
            border-radius: 50% 50% 40% 60% / 60% 40% 60% 40%;
        }
        .blob-orange {
            background: #F97316;
            border-radius: 40% 60% 50% 50% / 50% 40% 60% 50%;
        }
    </style>
</head>
<body class="bg-white">

{{-- ===== NAVBAR ===== --}}
<nav class="fixed top-0 left-0 right-0 z-50 bg-white border-b border-gray-100">
    <div class="max-w-full mx-auto px-16 h-16 flex items-center justify-between">
        <a href="/" class="flex items-center gap-2">
            <img src="{{ asset('logo2.png') }}" class="h-10 object-contain">
        </a>
        <div class="hidden md:flex items-center gap-8">
            <a href="#home"        class="nav-link text-sm font-semibold text-gray-800" data-section="home">Home</a>
            <a href="#why-mentora" class="nav-link text-sm font-semibold text-gray-500 hover:text-gray-800" data-section="why-mentora">Why Mentora</a>
            <a href="#mentors"     class="nav-link text-sm font-semibold text-gray-500 hover:text-gray-800" data-section="mentors">Mentors</a>
            <a href="#reviews"     class="nav-link text-sm font-semibold text-gray-500 hover:text-gray-800" data-section="reviews">Review</a>
            <a href="#about"       class="nav-link text-sm font-semibold text-gray-500 hover:text-gray-800" data-section="about">About Us</a>
        </div>
        <div class="flex items-center gap-3">
            <a href="/login"
               class="px-6 py-2.5 rounded-full text-sm font-bold border-2 text-blue-600 hover:bg-blue-50 transition"
               style="border-color:#6383FA;">Login</a>
            <a href="/register"
               class="px-6 py-2.5 rounded-full text-sm font-bold text-white transition hover:opacity-90"
               style="background-color:#6383FA;">Sign Up</a>
        </div>
    </div>
</nav>

{{-- ===== HERO ===== --}}
<section id="home" class="pt-16 bg-white min-h-screen flex items-center">
    <div class="max-w-6xl mx-auto px-6 py-10 w-full">
        <div class="flex items-center gap-8">

            {{-- Teks Kiri --}}
            <div style="width:500px; flex-shrink:0; margin-left:-40px;">
                <h1 class="font-extrabold text-gray-900 leading-tight mb-4" style="font-size:3.5rem; line-height:1.1;">
                    Mentor Online<br>
                    <span style="color:#6383FA;">Perlombaan</span>
                </h1>
                <p class="text-gray-500 text-base leading-relaxed mb-8" style="max-width:360px;">
                    Mentora menghubungkan mahasiswa dengan mentor ahli yang siap mendampingi daro tahap ide, penyusunan proposal, pengembangan produk, hingga presentasi final kompetisi
                </p>
                <div style="display:flex; gap:12px; align-items:center; flex-wrap:wrap;">
                    <a href="/register" class="inline-block px-8 py-4 rounded-2xl text-white font-bold text-base hover:opacity-90 transition" style="background-color:#6383FA;">
                        Mulai Sekarang
                    </a>
                    <a href="/register-mentor" class="inline-block px-8 py-4 rounded-2xl font-bold text-base hover:bg-blue-50 transition" style="background-color:white; color:#6383FA; border:2px solid #6383FA;">
                        Daftar Sebagai Mentor
                    </a>
                </div>
            </div>

            {{-- 1 Gambar Kanan --}}
            <div class="flex-1 flex justify-end">
                <img src="{{ asset('herogroup1.png') }}"
                    alt="Hero"
                    style="max-height:450px; width:auto; object-fit:contain; margin-right:-60px;">
            </div>

        </div>
    </div>
</section>

{{-- ===== WHY MENTORA ===== --}}
<section id="why-mentora" class="py-24 bg-white">
    <div class="max-w-6xl mx-auto px-6">
        <div class="flex flex-col lg:flex-row items-center gap-16">

            {{-- Grid Foto Kiri --}}
            <div class="flex-1" style="max-width:420px;">
                <div class="flex gap-3">
                    {{-- Kolom Kiri --}}
                    <div class="flex flex-col gap-3" style="width:48%;">
                        {{-- Foto 1 - persegi biasa --}}
                        <div class="overflow-hidden" style="border-radius:16px; height:220px;">
                            <img src="{{ asset('about1.png') }}" class="w-full h-full object-cover">
                        </div>
                        {{-- Foto 3 - persegi biasa --}}
                        <div class="overflow-hidden" style="border-radius:16px; height:220px;">
                            <img src="{{ asset('about3.png') }}" class="w-full h-full object-cover">
                        </div>
                    </div>
                    {{-- Kolom Kanan --}}
                    <div class="flex flex-col gap-3" style="width:48%; margin-top:40px;">
                        {{-- Foto 2 - sudut kanan atas rounded besar --}}
                        <div class="overflow-hidden" style="border-radius:16px 60px 16px 16px; height:220px;">
                            <img src="{{ asset('about2.png') }}" class="w-full h-full object-cover">
                        </div>
                        {{-- Foto 4 - sudut kanan bawah rounded besar --}}
                        <div class="overflow-hidden" style="border-radius:16px 16px 60px 16px; height:220px;">
                            <img src="{{ asset('about4.png') }}" class="w-full h-full object-cover">
                        </div>
                    </div>
                </div>
            </div>

            {{-- Konten Kanan --}}
            <div class="flex-1" style="padding-left:40px;">
                <h2 class="text-3xl font-extrabold text-gray-900 mb-10">"Mentora: Langkah Awal Jadi Juara"</h2>
                <div class="flex flex-col gap-7">
                    <div class="flex gap-5 items-start">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0" style="background:#10B981;">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-1 text-lg">Pilih Mentor Ahli</h3>
                            <p class="text-gray-500 text-sm leading-relaxed">Konsultasi langsung dengan kakak tingkat atau profesional yang sudah sering menang lomba.</p>
                        </div>
                    </div>
                    <div class="flex gap-5 items-start">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0" style="background:#8B5CF6;">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-1 text-lg">Review Karya Maksimal</h3>
                            <p class="text-gray-500 text-sm leading-relaxed">Dapatkan feedback mendalam untuk essay, proposal, atau desain prototype kamu sebelum disubmit.</p>
                        </div>
                    </div>
                    <div class="flex gap-5 items-start">
                        <div class="w-14 h-14 rounded-2xl flex items-center justify-center flex-shrink-0" style="background:#F43F5E;">
                            <svg class="w-7 h-7 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-900 mb-1 text-lg">Strategi Menang</h3>
                            <p class="text-gray-500 text-sm leading-relaxed">Pelajari tips dan trik yang tidak ada di buku panduan agar karyamu dilirik juri.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- ===== POPULAR MENTOR ===== --}}
<section id="mentors" class="py-24 bg-white">
    <div class="max-w-6xl mx-auto px-6">
        <div class="flex justify-between items-center mb-8">
            <h2 class="text-3xl font-extrabold text-gray-900">Populer Mentor</h2>
            <a href="/register-mentor" class="px-5 py-2.5 rounded-xl text-white text-sm font-semibold hover:opacity-90 transition" style="background-color:#6383FA;">Daftar Sebagai Mentor</a>
        </div>
        <div class="flex gap-3 mb-8 flex-wrap">
            @php $cats = ['Semua','Business & Innovation','UI/UX Design','Data & AI','Web Development','Security & Network']; @endphp
            @foreach($cats as $i => $cat)
            <button onclick="filterMentorHome('{{ $cat }}')" class="lcat-btn px-5 py-2 rounded-full text-sm font-semibold border transition" data-cat="{{ $cat }}"
                style="{{ $i===0 ? 'background:#6383FA;color:white;border-color:#6383FA;' : 'background:white;color:#4B5563;border-color:#E5E7EB;' }}">
                {{ $cat }}
            </button>
            @endforeach
        </div>
        @if($mentors->isEmpty())
            <div class="text-center py-16 text-gray-400">
                <p class="text-lg font-medium">Belum ada mentor tersedia</p>
            </div>
        @else
            <div class="grid grid-cols-2 md:grid-cols-4 gap-5" id="mentorHomeGrid">
                @foreach($mentors->take(8) as $mentor)
                <div class="bg-white rounded-2xl overflow-hidden shadow-sm card-hover lmentor-card border border-gray-100" data-category="{{ $mentor->category }}">
                    <div class="relative h-48">
                        @if($mentor->photo)
                            <img src="{{ asset('storage/'.$mentor->photo) }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center" style="background:linear-gradient(135deg,#EEF2FF,#C7D2FE);">
                                <svg class="w-16 h-16 opacity-40" style="color:#6383FA" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            </div>
                        @endif
                    </div>
                    <div class="p-4">
                        <div class="flex items-center gap-1 mb-1">
                            <svg class="w-4 h-4 text-yellow-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.286 3.957a1 1 0 00.95.69h4.162c.969 0 1.371 1.24.588 1.81l-3.37 2.448a1 1 0 00-.364 1.118l1.287 3.957c.3.921-.755 1.688-1.54 1.118l-3.37-2.448a1 1 0 00-1.175 0l-3.37 2.448c-.784.57-1.838-.197-1.54-1.118l1.287-3.957a1 1 0 00-.364-1.118L2.063 9.384c-.783-.57-.38-1.81.588-1.81h4.162a1 1 0 00.95-.69l1.286-3.957z"/></svg>
                            <span class="text-sm font-bold text-gray-800">{{ $mentor->average_rating > 0 ? number_format($mentor->average_rating,1) : '4.5' }}</span>
                            <span class="text-xs text-gray-400">({{ $mentor->reviews->count() }} Ulasan)</span>
                        </div>
                        <p class="text-sm font-bold text-gray-800">{{ $mentor->category }}</p>
                        <p class="text-sm text-gray-500">{{ $mentor->name }}</p>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </div>
</section>

{{-- ===== REVIEWS ===== --}}
<section id="reviews" class="py-24 bg-white">

    {{-- Judul (tetap di tengah) --}}
    <div class="max-w-6xl mx-auto px-6">
        <h2 class="text-3xl font-extrabold text-gray-900 text-center mb-10">Ulasan dari Pengguna</h2>
    </div>

    @php
    $allReviews = $reviews->isEmpty() ? collect([
        ['name'=>'Faris Ocid','cat'=>'UI/ux Class','img'=>'https://i.pravatar.cc/48?img=1','text'=>'Sangat terkesan dengan struktur materi di sini! Mentor tidak hanya memberikan teori, tapi juga studi kasus nyata yang sangat relevan dengan kondisi industri saat ini. Roadmap belajarnya jelas, jadi saya tidak merasa tersesat meskipun baru mulai dari nol. Recommended!'],
        ['name'=>'Savira Fitri','cat'=>'Web Development','img'=>'https://i.pravatar.cc/48?img=5','text'=>'Mentor sangat sabar dan profesional. Saya berhasil menang lomba hackathon pertama saya berkat bimbingan beliau. Sangat direkomendasikan untuk mahasiswa yang ingin berprestasi!'],
        ['name'=>'Rijal Adam','cat'=>'Data & AI','img'=>'https://i.pravatar.cc/48?img=8','text'=>'Platform yang luar biasa! Fitur-fiturnya lengkap dan mentor-mentornya berkualitas tinggi. Proses booking sesi juga mudah dan cepat.'],
        ['name'=>'Rina Putri','cat'=>'Business & Innovation','img'=>'https://i.pravatar.cc/48?img=9','text'=>'Awalnya ragu, tapi setelah coba ternyata sangat membantu. Mentor memberikan feedback yang konstruktif dan memotivasi saya untuk terus berkembang.'],
        ['name'=>'Dian Pratama','cat'=>'UI/UX Design','img'=>'https://i.pravatar.cc/48?img=3','text'=>'Mentora benar-benar mengubah cara saya belajar. Dengan bimbingan mentor berpengalaman, saya bisa memahami konsep yang sulit dengan lebih mudah.'],
        ['name'=>'Fafa','cat'=>'Web Development','img'=>'https://i.pravatar.cc/48?img=7','text'=>'Investasi terbaik yang pernah saya lakukan! Mentor di sini bukan hanya mengajar, tapi juga menginspirasi. Highly recommended!'],
    ]) : $reviews;
    $chunks = collect($allReviews)->chunk(3);
    @endphp

    {{-- Carousel --}}
    <div style="position:relative; max-width:1300px; margin:0 auto;">

        {{-- Tombol Prev — tengah vertikal kotak biru --}}
        <button onclick="slideReview(-1)"
            style="position:absolute; left:-22px; top:50%; transform:translateY(-50%);
                   width:44px; height:44px; border-radius:50%; background:white;
                   border:2px solid #E5E7EB; cursor:pointer;
                   box-shadow:0 2px 8px rgba(0,0,0,0.12);
                   display:flex; align-items:center; justify-content:center; z-index:10;">
            <svg width="10" height="18" viewBox="0 0 10 18" fill="none">
                <path d="M9 1L1 9L9 17" stroke="#6383FA" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>

        {{-- Kotak Biru --}}
        <div style="overflow:hidden; border-radius:24px;">
            <div id="reviewTrack" style="display:flex; transition:transform 0.4s ease;">
                @foreach($chunks as $chunkIndex => $chunk)
                <div class="review-slide"
                     style="min-width:100%; background:#6383FA; border-radius:24px; padding:28px 24px;">
                    <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:16px;">
                        @foreach($chunk as $i => $review)
                        {{-- Kartu putih: height fixed agar sama rata --}}
                        <div style="background:white; border-radius:16px; padding:24px;
                                    height:240px; display:flex; flex-direction:column; overflow:hidden;">
                            <div style="display:flex; align-items:center; gap:12px; margin-bottom:14px; flex-shrink:0;">
                                <img src="{{ is_array($review) ? $review['img'] : 'https://i.pravatar.cc/48?img='.($i+1) }}"
                                     style="width:48px;height:48px;border-radius:50%;object-fit:cover;flex-shrink:0;">
                                <div>
                                    <p style="font-weight:600;font-size:0.9rem;color:#1F2937;">
                                        {{ is_array($review) ? $review['name'] : ($review->user->username ?? 'Pengguna') }}
                                    </p>
                                    <p style="font-size:0.75rem;color:#9CA3AF;">
                                        {{ is_array($review) ? $review['cat'] : ($review->mentor->category ?? 'Mentora') }}
                                    </p>
                                </div>
                            </div>
                            <p style="font-size:0.85rem;color:#4B5563;line-height:1.7;
                                      overflow:hidden; display:-webkit-box;
                                      -webkit-line-clamp:5; -webkit-box-orient:vertical;">
                                "{{ is_array($review) ? $review['text'] : $review->comment }}"
                            </p>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        {{-- Tombol Next --}}
        <button onclick="slideReview(1)"
            style="position:absolute; right:-22px; top:50%; transform:translateY(-50%);
                   width:44px; height:44px; border-radius:50%; background:white;
                   border:2px solid #E5E7EB; cursor:pointer;
                   box-shadow:0 2px 8px rgba(0,0,0,0.12);
                   display:flex; align-items:center; justify-content:center; z-index:10;">
            <svg width="10" height="18" viewBox="0 0 10 18" fill="none">
                <path d="M1 1L9 9L1 17" stroke="#6383FA" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"/>
            </svg>
        </button>
    </div>

    {{-- Dots --}}
    <div id="reviewDots" class="flex justify-center gap-2 mt-6">
        @foreach($chunks as $i => $chunk)
        <div onclick="goToSlide({{ $i }})"
             style="width:14px; height:14px; border-radius:50%;
                    background:{{ $i===0 ? '#6383FA' : '#D1D5DB' }};
                    cursor:pointer; transition:background 0.3s;"
             class="review-dot">
        </div>
        @endforeach
    </div>

</section>

{{-- ===== STATS ===== --}}
<section class="py-8">
    <div class="mx-auto rounded-3xl py-16 px-8" style="background:#E8FFF5; max-width:1300px;">
        <div style="display:grid; grid-template-columns:repeat(3,1fr); gap:32px; text-align:center;">
            <div>
                <p class="font-extrabold text-gray-900 mb-2" style="font-size:3.5rem;">10Rb+</p>
                <p class="text-gray-500 font-medium text-base">(Mentor Aktif)</p>
            </div>
            <div>
                <p class="font-extrabold text-gray-900 mb-2" style="font-size:3.5rem;">96%</p>
                <p class="text-gray-500 font-medium text-base">(Tingkat Kepuasan)</p>
            </div>
            <div>
                <p class="font-extrabold text-gray-900 mb-2" style="font-size:3.5rem;">2K+</p>
                <p class="text-gray-500 font-medium text-base">(Sesi Mentoring)</p>
            </div>
        </div>
    </div>
</section>

{{-- ===== CTA ===== --}}
{{-- Wrapper: posisi relative agar gambar bisa overflow ke atas --}}
<div class="mb-16" style="position:relative; padding-top:80px; max-width:1300px; margin:0 auto;">
    {{-- Gambar perempuan — di luar kotak biru, absolute ke atas --}}
    <img src="{{ asset('cta-person.png') }}"
         style="position:absolute; right:40px; top:-20px; height:300px; object-fit:contain; object-position:bottom; z-index:10;">

    {{-- Kotak biru — overflow hidden agar sudut tetap bulat --}}
    <section id="about" class="rounded-3xl" style="background:#6383FA; overflow:hidden;">
        <div style="display:flex; align-items:center; padding:40px 60px; gap:40px;">

            {{-- Teks kiri --}}
            <div style="flex:1; padding-left:40px;">
                <h2 style="font-size:2.2rem; font-weight:800; color:white; line-height:1.2; margin-bottom:12px;">
                    Siap Menang di Kompetisi<br>Bersama Mentora?
                </h2>
                <p style="color:rgba(255,255,255,0.8); font-size:0.95rem;">
                    Bergabung sekarang dan dapatkan bimbingan terbaik untuk karyamu!
                </p>
            </div>

            {{-- Tombol --}}
            <a href="/register" style="flex-shrink:0; padding:18px 40px; border-radius:16px; font-weight:700; font-size:1rem; color:#6383FA; background:white; text-decoration:none; white-space:nowrap;">
                Mulai Sekarang
            </a>

            {{-- Spacer untuk gambar --}}
            <div style="width:220px; flex-shrink:0;"></div>

        </div>
    </section>

</div>

{{-- ===== FOOTER ===== --}}
<footer class="bg-white pt-16 pb-8 border-t border-gray-100">
    <div class="max-w-6xl mx-auto px-6">
        <div style="display:grid; grid-template-columns:2fr 1fr 1fr 1fr 1fr; gap:40px; margin-bottom:48px;">

            <div>
                <a href="/"><img src="{{ asset('logo2.png') }}" style="height:32px; margin-bottom:16px;"></a>
                <p style="color:#9CA3AF; font-size:0.875rem; line-height:1.7; max-width:260px; margin-bottom:20px;">Platform mentoring online yang membantu mahasiswa meraih juara di berbagai kompetisi bersama mentor berpengalaman</p>
                <div style="display:flex; gap:8px;">
                    <a href="#" style="width:36px;height:36px;border-radius:50%;background:#F3F4F6;display:flex;align-items:center;justify-content:center;">
                        <svg width="16" height="16" fill="none" stroke="#6B7280" stroke-width="1.8" viewBox="0 0 24 24"><rect x="2" y="2" width="20" height="20" rx="5"/><circle cx="12" cy="12" r="4"/><circle cx="17.5" cy="6.5" r="1" fill="#6B7280" stroke="none"/></svg>
                    </a>
                    <a href="#" style="width:36px;height:36px;border-radius:50%;background:#F3F4F6;display:flex;align-items:center;justify-content:center;">
                        <svg width="16" height="16" fill="#6B7280" viewBox="0 0 24 24"><path d="M18 2h-3a5 5 0 00-5 5v3H7v4h3v8h4v-8h3l1-4h-4V7a1 1 0 011-1h3z"/></svg>
                    </a>
                    <a href="#" style="width:36px;height:36px;border-radius:50%;background:#F3F4F6;display:flex;align-items:center;justify-content:center;">
                        <svg width="16" height="16" fill="#6B7280" viewBox="0 0 24 24"><path d="M19.59 6.69a4.83 4.83 0 01-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 01-5.77 0V9.01a6.27 6.27 0 00-.79-.05 6.34 6.34 0 000 12.68 6.34 6.34 0 006.33-6.34V8.69a8.18 8.18 0 004.78 1.52V6.75a4.85 4.85 0 01-1.01-.06z"/></svg>
                    </a>
                    <a href="#" style="width:36px;height:36px;border-radius:50%;background:#F3F4F6;display:flex;align-items:center;justify-content:center;">
                        <svg width="16" height="16" fill="none" stroke="#6B7280" stroke-width="1.8" viewBox="0 0 24 24"><path d="M4 4h16c1.1 0 2 .9 2 2v12c0 1.1-.9 2-2 2H4c-1.1 0-2-.9-2-2V6c0-1.1.9-2 2-2z"/><polyline points="22,6 12,13 2,6"/></svg>
                    </a>
                </div>
            </div>

            <div style="text-align:center;">
                <h4 style="font-weight:700;color:#1F2937;margin-bottom:20px;font-size:0.9rem;">Platform</h4>
                <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:14px;">
                    <li><a href="#home" style="color:#9CA3AF;font-size:0.875rem;text-decoration:none;">Home</a></li>
                    <li><a href="#why-mentora" style="color:#9CA3AF;font-size:0.875rem;text-decoration:none;">Why Mentora</a></li>
                    <li><a href="#mentors" style="color:#9CA3AF;font-size:0.875rem;text-decoration:none;">Mentors</a></li>
                    <li><a href="#reviews" style="color:#9CA3AF;font-size:0.875rem;text-decoration:none;">Review</a></li>
                </ul>
            </div>

            <div style="text-align:center;">
                <h4 style="font-weight:700;color:#1F2937;margin-bottom:20px;font-size:0.9rem;">Support</h4>
                <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:14px;">
                    <li><a href="#" style="color:#9CA3AF;font-size:0.875rem;text-decoration:none;">FAQ</a></li>
                    <li><a href="#" style="color:#9CA3AF;font-size:0.875rem;text-decoration:none;">Help Center</a></li>
                    <li><a href="#" style="color:#9CA3AF;font-size:0.875rem;text-decoration:none;">Syarat & Ketentuan</a></li>
                    <li><a href="#" style="color:#9CA3AF;font-size:0.875rem;text-decoration:none;">Kebijakan Privasi</a></li>
                </ul>
            </div>

            <div style="text-align:center;">
                <h4 style="font-weight:700;color:#1F2937;margin-bottom:20px;font-size:0.9rem;">Company</h4>
                <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:14px;">
                    <li><a href="#" style="color:#9CA3AF;font-size:0.875rem;text-decoration:none;">About Us</a></li>
                    <li><a href="#" style="color:#9CA3AF;font-size:0.875rem;text-decoration:none;">Blog</a></li>
                    <li><a href="#" style="color:#9CA3AF;font-size:0.875rem;text-decoration:none;">Careers</a></li>
                    <li><a href="#" style="color:#9CA3AF;font-size:0.875rem;text-decoration:none;">Contact Us</a></li>
                </ul>
            </div>

            <div style="text-align:center;">
                <h4 style="font-weight:700;color:#1F2937;margin-bottom:20px;font-size:0.9rem;">Contact</h4>
                <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:14px;">
                    <li style="display:flex;align-items:center;justify-content:center;gap:6px;color:#9CA3AF;font-size:0.875rem;">✉ mentora@gmail.com</li>
                    <li style="display:flex;align-items:center;justify-content:center;gap:6px;color:#9CA3AF;font-size:0.875rem;">📞 +62 81234567890</li>
                    <li style="display:flex;align-items:center;justify-content:center;gap:6px;color:#9CA3AF;font-size:0.875rem;">📍 Surabaya, Indonesia</li>
                </ul>
            </div>

        </div>
        <div style="border-top:1px solid #F3F4F6;padding-top:24px;text-align:center;font-size:0.75rem;color:#D1D5DB;">
            © 2026 Mentora. All rights reserved.
        </div>
    </div>
</footer>

<script>
// Fungsi update navbar
function updateNavbar(current) {
    document.querySelectorAll('.nav-link').forEach(link => {
        const isActive = link.dataset.section === current;
        link.classList.toggle('active', isActive);
        link.style.color = isActive ? '#111827' : '#6B7280';
        link.style.fontWeight = isActive ? '700' : '600';
    });
}

// Klik navbar → langsung aktif
document.querySelectorAll('.nav-link').forEach(link => {
    link.addEventListener('click', function () {
        updateNavbar(this.dataset.section);
    });
});

// Scroll spy
const sections = ['home','why-mentora','mentors','reviews','about'];
window.addEventListener('scroll', () => {
    let current = 'home';
    sections.forEach(id => {
        // Cari section langsung atau di dalam wrapper
        const el = document.getElementById(id) || document.querySelector(`[id="${id}"]`);
        if (el) {
            const rect = el.getBoundingClientRect();
            const offsetTop = el.getBoundingClientRect().top + window.scrollY;
            if (window.scrollY >= offsetTop - 150) current = id;
        }
    });
    updateNavbar(current);
});

// Jalankan scroll spy saat load
window.dispatchEvent(new Event('scroll'));

// Filter mentor
function filterMentorHome(cat) {
    document.querySelectorAll('.lcat-btn').forEach(btn => {
        btn.style.cssText = btn.dataset.cat === cat
            ? 'background:#6383FA;color:white;border-color:#6383FA;padding:8px 20px;border-radius:9999px;font-size:0.875rem;font-weight:600;border:2px solid;transition:all .3s;'
            : 'background:white;color:#4B5563;border-color:#E5E7EB;padding:8px 20px;border-radius:9999px;font-size:0.875rem;font-weight:600;border:2px solid;transition:all .3s;';
    });
    document.querySelectorAll('.lmentor-card').forEach(card => {
        card.style.display = (cat === 'Semua' || card.dataset.category === cat) ? 'block' : 'none';
    });
}

// Carousel review
let currentSlide = 0;
const totalSlides = document.querySelectorAll('.review-slide').length;

function slideReview(dir) {
    currentSlide = (currentSlide + dir + totalSlides) % totalSlides;
    updateCarousel();
}
function goToSlide(index) {
    currentSlide = index;
    updateCarousel();
}
function updateCarousel() {
    document.getElementById('reviewTrack').style.transform = `translateX(-${currentSlide * 100}%)`;
    document.querySelectorAll('.review-dot').forEach((dot, i) => {
        dot.style.background = i === currentSlide ? '#6383FA' : '#D1D5DB';
    });
}
</script>