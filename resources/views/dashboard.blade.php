<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>TerraVu - Carbon Tracker</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        /* Palet warna khusus: Sage White, Forest Green, Emerald */
        .bg-nature { background-color: #f1f5f2; } 
        .text-deep-green { color: #164a32; } 
        .bg-deep-green { background-color: #164a32; }
        .border-nature { border-color: #e2e8e4; }
        
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(15px); }
            to { opacity: 1; transform: translateY(0); }
        }
        @keyframes bounceSlow {
            0%, 100% { transform: translateY(0); }
            50% { transform: translateY(-10px); }
        }
        .animate-fade-in {
            animation: fadeIn 0.8s cubic-bezier(0.16, 1, 0.3, 1) forwards;
        }
        .animate-bounce-slow {
            animation: bounceSlow 4s ease-in-out infinite;
        }
    </style>
</head>
<body class="bg-nature font-sans text-slate-700">

    <!-- SPLIT-SCREEN AUTHENTICATION PAGE -->
    <div id="loginPage" class="min-h-screen grid grid-cols-1 lg:grid-cols-12 hidden bg-[#f1f5f2]">
        <!-- Left Side: Auth Forms -->
        <div class="lg:col-span-5 flex flex-col justify-between p-8 sm:p-12 md:p-16 bg-[#f1f5f2] relative z-10 animate-fade-in">
            <!-- Header Brand -->
            <div class="flex items-center gap-3">
                <svg class="w-10 h-10 text-[#059669]" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M50 10C50 10 20 40 20 65C20 81.5 33.5 90 50 90C66.5 90 80 81.5 80 65C80 40 50 10 50 10Z" fill="#164a32" />
                    <path d="M50 25C50 25 30 48 30 65C30 76 39 82 50 82C61 82 70 76 70 65C70 48 50 25 50 25Z" fill="#059669" />
                    <path d="M50 10V90" stroke="#f1f5f2" stroke-width="3" stroke-linecap="round" />
                    <path d="M50 40C43 45 35 48 35 48" stroke="#f1f5f2" stroke-width="2.5" stroke-linecap="round" />
                    <path d="M50 55C57 60 65 63 65 63" stroke="#f1f5f2" stroke-width="2.5" stroke-linecap="round" />
                </svg>
                <span class="text-2xl font-black text-[#164a32] tracking-tighter">TerraVu</span>
            </div>

            <!-- Forms Container -->
            <div class="my-auto py-8">
                <!-- Login Box -->
                <div id="loginBox" class="transition-all duration-300">
                    <h2 class="text-3xl font-black text-[#164a32] tracking-tight mb-2">Selamat Datang Kembali! 👋</h2>
                    <p class="text-slate-500 text-sm mb-8">
                        Karbonmu tebal? Waduh, yuk kurangi biar bumi nggak ikutan kepanasan kayak kamu pas liat doi jalan sama yang lain. 😜
                    </p>
                    
                    <form id="loginForm" class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-[#164a32] uppercase tracking-wider mb-2">Email</label>
                            <input type="email" id="email" class="w-full p-4 bg-white border border-[#e2e8e4] rounded-2xl focus:ring-2 focus:ring-[#059669] outline-none transition-all text-slate-800" placeholder="nama@email.com" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#164a32] uppercase tracking-wider mb-2">Password</label>
                            <input type="password" id="password" class="w-full p-4 bg-white border border-[#e2e8e4] rounded-2xl focus:ring-2 focus:ring-[#059669] outline-none transition-all text-slate-800" placeholder="••••••••" required>
                        </div>
                        <button type="submit" class="w-full bg-[#164a32] text-white p-4 rounded-2xl font-bold hover:bg-[#059669] hover:scale-[1.02] active:scale-[0.98] transition-all duration-300 shadow-lg shadow-[#164a32]/10 hover:shadow-xl hover:shadow-[#059669]/20">
                            Masuk Ke TerraVu
                        </button>
                    </form>
                    
                    <p class="mt-8 text-center text-sm text-slate-500">
                        Belum punya akun? <a href="#" onclick="toggleAuth()" class="text-[#059669] font-extrabold hover:underline">Daftar Akun Baru</a>
                    </p>
                </div>

                <!-- Register Box -->
                <div id="registerBox" class="hidden transition-all duration-300">
                    <h2 class="text-3xl font-black text-[#164a32] tracking-tight mb-2">Ayo Gabung Gerakan! 🌱</h2>
                    <p class="text-slate-500 text-sm mb-8">
                        Join TerraVu hari ini! Kurangi jejak karbonmu, sebelum jejak digitalmu yang duluan ketahuan. 👀
                    </p>
                    
                    <form id="registerForm" class="space-y-4">
                        <div>
                            <label class="block text-xs font-bold text-[#164a32] uppercase tracking-wider mb-2">Nama Lengkap</label>
                            <input type="text" id="reg_name" class="w-full p-4 bg-white border border-[#e2e8e4] rounded-2xl focus:ring-2 focus:ring-[#059669] outline-none transition-all text-slate-800" placeholder="Ketik namamu di sini..." required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#164a32] uppercase tracking-wider mb-2">Email</label>
                            <input type="email" id="reg_email" class="w-full p-4 bg-white border border-[#e2e8e4] rounded-2xl focus:ring-2 focus:ring-[#059669] outline-none transition-all text-slate-800" placeholder="email@kamu.com" required>
                        </div>
                        <div>
                            <label class="block text-xs font-bold text-[#164a32] uppercase tracking-wider mb-2">Password</label>
                            <input type="password" id="reg_password" class="w-full p-4 bg-white border border-[#e2e8e4] rounded-2xl focus:ring-2 focus:ring-[#059669] outline-none transition-all text-slate-800" placeholder="Minimal 6 karakter ya!" required>
                        </div>
                        <button type="submit" class="w-full bg-[#164a32] text-white p-4 rounded-2xl font-bold hover:bg-[#059669] hover:scale-[1.02] active:scale-[0.98] transition-all duration-300 shadow-lg shadow-[#164a32]/10 hover:shadow-xl hover:shadow-[#059669]/20">
                            Daftar & Selamatkan Bumi
                        </button>
                    </form>
                    
                    <p class="mt-8 text-center text-sm text-slate-500">
                        Sudah punya akun? <a href="#" onclick="toggleAuth()" class="text-[#059669] font-extrabold hover:underline">Masuk Aja</a>
                    </p>
                </div>
            </div>

            <!-- Footer Copy -->
            <div class="text-xs text-slate-400">
                &copy; 2026 TerraVu. Dibuat dengan 💚 untuk Bumi yang lebih santuy.
            </div>
        </div>

        <!-- Right Side: SVG Nature Art & Copy -->
        <div class="hidden lg:flex lg:col-span-7 bg-[#164a32] relative overflow-hidden items-center justify-center p-16 select-none">
            <!-- Modern abstract background SVG elements -->
            <div class="absolute inset-0 opacity-15">
                <svg width="100%" height="100%" xmlns="http://www.w3.org/2000/svg">
                    <defs>
                        <pattern id="leaf-pattern" x="0" y="0" width="40" height="40" patternUnits="userSpaceOnUse">
                            <path d="M20 0C20 0 10 15 10 25C10 33 14 36 20 36C26 36 30 33 30 25C30 15 20 0 20 0Z" fill="#059669" />
                        </pattern>
                    </defs>
                    <rect width="100%" height="100%" fill="url(#leaf-pattern)" />
                </svg>
            </div>
            
            <div class="absolute -right-20 -bottom-20 w-[450px] h-[450px] rounded-full bg-[#059669] opacity-25 filter blur-3xl animate-pulse"></div>
            <div class="absolute -left-20 -top-20 w-[400px] h-[400px] rounded-full bg-[#f1f5f2] opacity-10 filter blur-3xl animate-pulse"></div>

            <div class="relative z-10 text-center max-w-lg flex flex-col items-center">
                <!-- Large Elegant Nature Graphic -->
                <div class="animate-bounce-slow mb-10">
                    <svg class="w-72 h-72 text-white" viewBox="0 0 200 200" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <!-- Outer glowing orbit -->
                        <circle cx="100" cy="100" r="85" stroke="#059669" stroke-width="2" stroke-dasharray="10 15" class="opacity-80" />
                        <!-- Floating leaves / circles -->
                        <circle cx="150" cy="50" r="10" fill="#059669" class="opacity-70" />
                        <circle cx="45" cy="140" r="6" fill="#059669" class="opacity-50" />
                        <path d="M100 30 C120 70 120 130 100 170 C80 130 80 70 100 30 Z" fill="#f1f5f2" class="opacity-95" />
                        <path d="M100 50 C112 80 112 120 100 150 C88 120 88 80 100 50 Z" fill="#059669" class="opacity-90" />
                        <path d="M100 30 V170" stroke="#164a32" stroke-width="2" />
                        <path d="M80 85 C90 90 100 90 100 90" stroke="#164a32" stroke-width="2" stroke-linecap="round" />
                        <path d="M120 115 C110 120 100 120 100 120" stroke="#164a32" stroke-width="2" stroke-linecap="round" />
                    </svg>
                </div>
                
                <h3 class="text-4xl font-extrabold text-[#f1f5f2] mb-4 tracking-tight leading-tight">
                    Mulai Aksi Hijaumu, Pantau Jejak Karbonmu!
                </h3>
                <p class="text-slate-300 font-medium text-base mb-8">
                    Kurangi gas emisi, lestarikan alam, dan gabung bareng ribuan anak muda lainnya untuk wujudin bumi yang lebih adem!
                </p>

                <!-- Dynamic facts/tips widgets container -->
                <div class="grid grid-cols-1 gap-4 w-full text-left">
                    <div class="bg-white/10 backdrop-blur-md border border-white/10 p-5 rounded-3xl transform hover:scale-[1.02] transition-all duration-300">
                        <p class="text-emerald-300 text-xs font-bold uppercase tracking-wider mb-1">💡 Tips Santuy Hari Ini</p>
                        <p class="text-white text-sm">Cabut colokan charger pas HP udah penuh. Baterai awet, bumi adem, dompet aman sentosa!</p>
                    </div>
                    <div class="bg-white/10 backdrop-blur-md border border-white/10 p-5 rounded-3xl transform hover:scale-[1.02] transition-all duration-300">
                        <p class="text-emerald-300 text-xs font-bold uppercase tracking-wider mb-1">🌱 1 Pohon = 1000 Kebaikan</p>
                        <p class="text-white text-sm">Jangan biarkan mantanmu lebih banyak ngasilin emisi carbon daripada pohon di sekitarmu.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- MAIN APP DASHBOARD AND NAVIGATION -->
    <div id="mainDashboard" class="hidden">
        <nav class="bg-white border-b border-nature sticky top-0 z-30 shadow-sm">
            <div class="max-w-7xl mx-auto px-6 h-20 flex justify-between items-center">
                <!-- Brand & Desktop Tabs -->
                <div class="flex items-center gap-6">
                    <div class="flex items-center gap-3">
                        <svg class="w-8 h-8 text-[#059669]" viewBox="0 0 100 100" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M50 10C50 10 20 40 20 65C20 81.5 33.5 90 50 90C66.5 90 80 81.5 80 65C80 40 50 10 50 10Z" fill="#164a32" />
                            <path d="M50 25C50 25 30 48 30 65C30 76 39 82 50 82C61 82 70 76 70 65C70 48 50 25 50 25Z" fill="#059669" />
                            <path d="M50 10V90" stroke="#f1f5f2" stroke-width="3" />
                        </svg>
                        <span class="text-xl font-black text-deep-green tracking-tighter">TerraVu</span>
                    </div>

                    <!-- Navigation Tabs Frame -->
                    <div class="hidden md:flex items-center gap-2 border-l border-nature pl-6">
                        <button onclick="switchTab('dashboard')" id="nav-btn-dashboard" class="px-4 py-2 rounded-xl text-sm font-bold bg-[#164a32] text-white transition-all hover:scale-105">
                            📊 Dashboard
                        </button>
                        <button onclick="switchTab('leaderboard')" id="nav-btn-leaderboard" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-500 hover:text-[#164a32] hover:bg-[#f1f5f2] transition-all hover:scale-105">
                            🏆 Leaderboard
                        </button>
                        <button onclick="switchTab('ramalan')" id="nav-btn-ramalan" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-500 hover:text-[#164a32] hover:bg-[#f1f5f2] transition-all hover:scale-105">
                            🔮 Ramalan
                        </button>
                        <button onclick="switchTab('kalender')" id="nav-btn-kalender" class="px-4 py-2 rounded-xl text-sm font-bold text-slate-500 hover:text-[#164a32] hover:bg-[#f1f5f2] transition-all hover:scale-105">
                            📅 Kalender
                        </button>
                    </div>
                </div>

                <!-- Profile & Logout -->
                <div class="flex items-center gap-6">
                    <div class="text-right hidden sm:block border-r border-nature pr-6">
                        <p class="text-[10px] uppercase tracking-widest text-slate-400 font-bold">Pengguna</p>
                        <p class="text-sm font-bold text-deep-green" id="userName">User</p>
                    </div>
                    <button onclick="logout()" class="text-rose-800 text-xs font-black uppercase tracking-widest hover:text-rose-500 transition hover:scale-105">Logout</button>
                </div>
            </div>
        </nav>

        <!-- Mobile Navigation Tabs -->
        <div class="flex md:hidden bg-white border-b border-nature px-4 py-3 gap-2 overflow-x-auto scrollbar-none sticky top-20 z-20 shadow-sm">
            <button onclick="switchTab('dashboard')" id="mob-btn-dashboard" class="flex-shrink-0 px-4 py-2 rounded-xl text-xs font-bold bg-[#164a32] text-white transition-all">
                📊 Dashboard
            </button>
            <button onclick="switchTab('leaderboard')" id="mob-btn-leaderboard" class="flex-shrink-0 px-4 py-2 rounded-xl text-xs font-bold text-slate-500 hover:bg-[#f1f5f2] transition-all">
                🏆 Leaderboard
            </button>
            <button onclick="switchTab('ramalan')" id="mob-btn-ramalan" class="flex-shrink-0 px-4 py-2 rounded-xl text-xs font-bold text-slate-500 hover:bg-[#f1f5f2] transition-all">
                🔮 Ramalan
            </button>
            <button onclick="switchTab('kalender')" id="mob-btn-kalender" class="flex-shrink-0 px-4 py-2 rounded-xl text-xs font-bold text-slate-500 hover:bg-[#f1f5f2] transition-all">
                📅 Kalender
            </button>
        </div>

        <!-- APP SECTIONS (TABS CONTENT) -->
        <main class="max-w-7xl mx-auto px-6 py-10">
            
            <!-- 1. DASHBOARD TAB PANEL -->
            <div id="tab-dashboard" class="tab-content">
                <div class="mb-10 bg-emerald-100/50 border border-emerald-200 p-6 rounded-[2rem] flex items-center gap-4">
                    <span class="text-3xl">💡</span>
                    <div>
                        <p class="text-[10px] font-bold text-emerald-700 uppercase tracking-widest">Tips Hijau Hari Ini</p>
                        <p class="text-emerald-900 font-medium italic" id="dailyTipText">Memuat tips...</p>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mb-10">
                    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-nature relative overflow-hidden group">
                        <div class="absolute -right-4 -top-4 p-8 opacity-5 group-hover:scale-110 transition-transform">
                            <svg class="w-24 h-24 text-deep-green" fill="currentColor" viewBox="0 0 20 20"><path d="M2 10a8 8 0 018-8v8h8a8 8 0 11-16 0z"></path><path d="M12 2.252A8.014 8.014 0 0117.748 8H12V2.252z"></path></svg>
                        </div>
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Total Jejak Karbon</p>
                        <h3 class="text-4xl font-black text-deep-green" id="totalCarbon">0 <small class="text-sm font-medium text-slate-400 uppercase">kg co2</small></h3>
                    </div>
                    <div class="bg-white p-8 rounded-[2rem] shadow-sm border border-nature">
                        <p class="text-[10px] font-black text-slate-400 uppercase tracking-widest mb-2">Aktivitas</p>
                        <h3 class="text-4xl font-black text-emerald-800" id="totalActivities">0</h3>
                    </div>
                    <div class="bg-deep-green p-8 rounded-[2rem] shadow-xl flex items-center justify-between text-white group cursor-pointer hover:bg-[#059669] hover:scale-105 active:scale-95 transition-all duration-300" onclick="openModal()">
                        <div>
                            <p class="text-emerald-200/50 text-[10px] font-black uppercase tracking-widest mb-1">Kontribusi Baru</p>
                            <p class="text-lg font-bold">Tambah Data</p>
                        </div>
                        <div class="bg-emerald-500/20 text-white p-4 rounded-2xl group-hover:rotate-90 transition-transform duration-300">
                            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="3"><path d="M12 4v16m8-8H4"/></svg>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">
                    <div class="lg:col-span-2 bg-white rounded-[2.5rem] shadow-sm border border-nature overflow-hidden">
                        <div class="p-8 border-b border-nature flex justify-between items-center bg-slate-50/50">
                            <h3 class="font-black text-deep-green text-xs uppercase tracking-widest">Riwayat Langkah Hijau</h3>
                            <div class="flex items-center gap-2 bg-white px-4 py-2 rounded-xl border border-nature shadow-sm">
                                <select id="filterType" onchange="updateFilterInput()" class="bg-transparent text-xs font-bold text-slate-500 outline-none cursor-pointer">
                                    <option value="all">Semua</option>
                                    <option value="day">Harian</option>
                                    <option value="month">Bulan Ini</option>
                                    <option value="year">Tahun Ini</option>
                                </select>
                                <input type="date" id="filterDate" onchange="fetchActivities()" class="hidden text-xs border-l border-nature pl-3 bg-transparent outline-none text-emerald-800 font-bold">
                            </div>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead class="bg-slate-50 text-[9px] font-black text-slate-400 uppercase tracking-widest">
                                    <tr>
                                        <th class="px-8 py-6">Aktivitas</th>
                                        <th class="px-8 py-6 text-center">Tanggal</th>
                                        <th class="px-8 py-6 text-center">Kategori</th>
                                        <th class="px-8 py-6 text-right">Emisi</th>
                                        <th class="px-8 py-6 text-center">Opsi</th>
                                    </tr>
                                </thead>
                                <tbody id="activityTable" class="divide-y divide-nature text-slate-600"></tbody>
                            </table>
                        </div>
                    </div>

                    <div class="space-y-10">
                        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-nature">
                            <h3 class="font-black text-deep-green text-xs uppercase tracking-widest mb-8 text-center">Sebaran Emisi</h3>
                            <div class="relative h-64"><canvas id="categoryChart"></canvas></div>
                        </div>

                        <div class="bg-white p-8 rounded-[2.5rem] shadow-sm border border-nature">
                            <h3 class="font-black text-deep-green text-xs uppercase tracking-widest mb-6">Pencapaian (Badge)</h3>
                            <div id="badgeList" class="flex flex-wrap gap-4">
                                <p class="text-xs text-slate-400 italic">Belum ada badge yang didapat.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 2. LEADERBOARD TAB PANEL -->
            <div id="tab-leaderboard" class="tab-content hidden">
                <div class="bg-white p-8 sm:p-12 rounded-[2.5rem] shadow-sm border border-nature max-w-4xl mx-auto my-10 animate-fade-in">
                    <div class="text-center mb-10">
                        <div class="w-20 h-20 mx-auto mb-4 bg-emerald-50 rounded-full flex items-center justify-center text-4xl shadow-sm border border-nature animate-bounce-slow">🏆</div>
                        <h2 class="text-3xl font-black text-deep-green mb-2">Leaderboard Komunitas TerraVu</h2>
                        <p class="text-slate-500 text-sm max-w-lg mx-auto">
                            Siapa jagoan hijau paling adem minggu ini? Balapan kurangi karbon biar naik tahta dan dapet gelar kehormatan absurd dari TerraVu!
                        </p>
                    </div>

                    <div class="border border-nature rounded-3xl overflow-hidden shadow-sm bg-white">
                        <div class="overflow-x-auto">
                            <table class="w-full text-left">
                                <thead class="bg-slate-50 border-b border-nature text-[10px] font-black text-slate-400 uppercase tracking-widest">
                                    <tr>
                                        <th class="px-8 py-5 text-center w-24">Peringkat</th>
                                        <th class="px-8 py-5">Nama Pejuang Bumi</th>
                                        <th class="px-8 py-5">Gelar Kehormatan</th>
                                        <th class="px-8 py-5 text-center">Total Aksi</th>
                                        <th class="px-8 py-5 text-right">Total Emisi</th>
                                    </tr>
                                </thead>
                                <tbody id="leaderboardList" class="divide-y divide-nature text-slate-600">
                                    <tr>
                                        <td colspan="5" class="px-8 py-8 text-center text-slate-400 italic">Memuat peringkat pahlawan bumi... 🌍</td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 3. RAMALAN TAB PANEL -->
            <div id="tab-ramalan" class="tab-content hidden">
                <div class="bg-white p-8 sm:p-12 rounded-[2.5rem] shadow-sm border border-nature max-w-4xl mx-auto my-10 animate-fade-in">
                    <div class="text-center mb-10">
                        <div class="w-20 h-20 mx-auto mb-4 bg-emerald-50 rounded-full flex items-center justify-center text-4xl shadow-sm border border-nature animate-bounce-slow">🔮</div>
                        <h2 class="text-3xl font-black text-deep-green mb-2">Ramalan Jejak Karbon Masa Depan</h2>
                        <p class="text-slate-500 text-sm max-w-lg mx-auto">
                            Mbah Terra bakal menerawang masa depan karbonmu berdasarkan kebiasaan mencatat aktivitasmu saat ini!
                        </p>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-10">
                        <!-- Left Side: Projected chart & values -->
                        <div class="bg-slate-50 border border-nature p-8 rounded-3xl flex flex-col justify-between">
                            <div>
                                <h3 class="font-black text-deep-green text-sm uppercase tracking-widest mb-6">Masa Depan Karbonmu</h3>
                                <div class="space-y-4">
                                    <div class="flex justify-between items-center border-b border-nature pb-3">
                                        <span class="text-sm font-bold text-slate-500">1 Bulan Ke Depan</span>
                                        <span class="font-black text-slate-700" id="forecast-1m">0 kg</span>
                                    </div>
                                    <div class="flex justify-between items-center border-b border-nature pb-3">
                                        <span class="text-sm font-bold text-slate-500">6 Bulan Ke Depan</span>
                                        <span class="font-black text-slate-700 text-orange-700" id="forecast-6m">0 kg</span>
                                    </div>
                                    <div class="flex justify-between items-center pb-1">
                                        <span class="text-sm font-bold text-slate-500">1 Tahun Ke Depan</span>
                                        <span class="font-black text-lg text-rose-700 animate-pulse" id="forecast-1y">0 kg</span>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="mt-8 border-t border-nature pt-6">
                                <p class="text-xs text-slate-400 font-bold uppercase tracking-wider mb-2">Pemberitahuan Darurat 🚨</p>
                                <p class="text-xs text-slate-500" id="forecast-alert">Catat setidaknya satu aktivitas untuk memulai penerawangan Mbah Terra!</p>
                            </div>
                        </div>

                        <!-- Right Side: Carbon Zodiac Card -->
                        <div class="bg-deep-green text-white p-8 rounded-3xl relative overflow-hidden flex flex-col justify-between shadow-xl">
                            <div class="absolute -right-10 -top-10 w-40 h-40 bg-[#059669] opacity-40 rounded-full filter blur-2xl"></div>
                            
                            <div>
                                <span class="bg-[#059669]/30 text-emerald-300 border border-emerald-500/20 px-3 py-1 rounded-full text-[10px] font-black uppercase tracking-widest">Zodiak Karbon</span>
                                <h3 class="text-2xl font-black mt-4 mb-2" id="zodiac-title">Menunggu Energi...</h3>
                                <p class="text-emerald-200/80 text-sm font-medium leading-relaxed italic" id="zodiac-desc">
                                    "Mbah Terra butuh data aktivitas karbonmu untuk menyelaraskan frekuensi spiritual emisi karbonmu..."
                                </p>
                            </div>
                            
                            <div class="mt-8 border-t border-white/10 pt-6">
                                <p class="text-[10px] text-emerald-300 font-bold uppercase tracking-widest mb-1">Mbah Terra Bersabda:</p>
                                <p class="text-xs text-slate-200 font-medium" id="zodiac-advice">"Jangan lupa kurangi emisi hari ini ya!"</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- 4. KALENDER TAB PANEL -->
            <div id="tab-kalender" class="tab-content hidden">
                <div class="bg-white p-8 sm:p-12 rounded-[2.5rem] shadow-sm border border-nature max-w-4xl mx-auto my-10 animate-fade-in">
                    <div class="text-center mb-10">
                        <div class="w-20 h-20 mx-auto mb-4 bg-emerald-50 rounded-full flex items-center justify-center text-4xl shadow-sm border border-nature animate-bounce-slow">📅</div>
                        <h2 class="text-3xl font-black text-deep-green mb-2">Kalender Janji Hijau</h2>
                        <p class="text-slate-500 text-sm max-w-lg mx-auto">
                            Rencanakan aksi hijaumu ke depan. Klik tanggal pada kalender untuk menulis atau memperbarui komitmen ramah lingkungan kustom kamu!
                        </p>
                    </div>

                    <!-- Month Navigation Header -->
                    <div class="flex justify-between items-center mb-6 max-w-md mx-auto">
                        <button onclick="navigateMonth(-1)" class="w-10 h-10 rounded-full bg-[#f1f5f2] border border-nature hover:bg-[#e2e8e4] flex items-center justify-center text-slate-600 font-bold transition-all hover:scale-105">&lt;</button>
                        <h3 class="text-lg font-black text-deep-green" id="calendarMonthYear">Mei 2026</h3>
                        <button onclick="navigateMonth(1)" class="w-10 h-10 rounded-full bg-[#f1f5f2] border border-nature hover:bg-[#e2e8e4] flex items-center justify-center text-slate-600 font-bold transition-all hover:scale-105">&gt;</button>
                    </div>

                    <!-- Calendar Grid Frame -->
                    <div class="border border-nature rounded-[2rem] overflow-hidden bg-white shadow-sm p-4 sm:p-6">
                        <!-- Days of the week header -->
                        <div class="grid grid-cols-7 gap-2 mb-4 text-center font-black text-[10px] sm:text-xs text-slate-400 uppercase tracking-wider">
                            <div>Min</div>
                            <div>Sen</div>
                            <div>Sel</div>
                            <div>Rab</div>
                            <div>Kam</div>
                            <div>Jum</div>
                            <div>Sab</div>
                        </div>

                        <!-- Date Grid cells generated dynamically -->
                        <div class="grid grid-cols-7 gap-2" id="promiseCalendarGrid"></div>
                    </div>
                </div>
            </div>

        </main>
    </div>

    <!-- MODAL DATA ENTRY -->
    <div id="modalData" class="fixed inset-0 bg-slate-900/40 backdrop-blur-md z-50 flex items-center justify-center hidden p-4">
        <div class="bg-white rounded-[2.5rem] w-full max-w-lg shadow-2xl overflow-hidden border border-nature">
            <div class="p-8 border-b border-nature flex justify-between items-center">
                <h3 class="text-xl font-black text-deep-green">Catat Aktivitas Hijau</h3>
                <button onclick="closeModal()" class="text-slate-300 hover:text-rose-500 transition text-3xl">&times;</button>
            </div>
            <form id="addActivityForm" class="p-8 space-y-5">
                <input type="text" id="act_name" placeholder="Nama Aktivitas (misal: Naik Sepeda Ke Kampus)" class="w-full p-4 bg-slate-50 border border-nature rounded-2xl outline-none focus:ring-2 focus:ring-[#059669]" required>
                <div class="grid grid-cols-2 gap-5">
                    <select id="act_category" class="w-full p-4 bg-slate-50 border border-nature rounded-2xl outline-none focus:ring-2 focus:ring-[#059669]">
                        <option value="transport">Transportasi</option>
                        <option value="energy">Energi</option>
                        <option value="food">Makanan</option>
                        <option value="waste">Limbah</option>
                        <option value="other">Lainnya</option>
                    </select>
                    <input type="number" step="0.01" id="act_carbon" placeholder="CO2 (kg)" class="w-full p-4 bg-slate-50 border border-nature rounded-2xl outline-none focus:ring-2 focus:ring-[#059669]" required>
                </div>
                <input type="date" id="act_date" class="w-full p-4 bg-slate-50 border border-nature rounded-2xl outline-none focus:ring-2 focus:ring-[#059669]" required>
                <button type="submit" class="w-full bg-deep-green text-white p-5 rounded-2xl font-black uppercase tracking-widest text-xs hover:bg-[#059669] hover:scale-[1.02] active:scale-[0.98] transition-all duration-300 shadow-xl">Simpan Langkah Hijau</button>
            </form>
        </div>
    </div>

    <!-- MODAL EDIT DATA -->
    <div id="modalEdit" class="fixed inset-0 bg-slate-900/40 backdrop-blur-md z-50 flex items-center justify-center hidden p-4">
        <div class="bg-white rounded-[2.5rem] w-full max-w-lg shadow-2xl overflow-hidden border border-nature">
            <div class="p-8 border-b border-nature flex justify-between items-center bg-slate-50">
                <h3 class="text-xl font-black text-deep-green">Update Data Aktivitas</h3>
                <button onclick="closeEditModal()" class="text-slate-300 hover:text-rose-500 transition text-3xl">&times;</button>
            </div>
            <form id="editActivityForm" class="p-8 space-y-5">
                <input type="hidden" id="edit_id">
                <input type="text" id="edit_name" class="w-full p-4 bg-white border border-nature rounded-2xl outline-none focus:ring-2 focus:ring-[#059669]" required>
                <div class="grid grid-cols-2 gap-5">
                    <select id="edit_category" class="w-full p-4 bg-white border border-nature rounded-2xl outline-none focus:ring-2 focus:ring-[#059669]">
                        <option value="transport">Transportasi</option>
                        <option value="energy">Energi</option>
                        <option value="food">Makanan</option>
                        <option value="waste">Limbah</option>
                        <option value="other">Lainnya</option>
                    </select>
                    <input type="number" step="0.01" id="edit_carbon" class="w-full p-4 bg-white border border-nature rounded-2xl outline-none focus:ring-2 focus:ring-[#059669]" required>
                </div>
                <input type="date" id="edit_date" class="w-full p-4 bg-white border border-nature rounded-2xl outline-none focus:ring-2 focus:ring-[#059669]" required>
                <button type="submit" class="w-full bg-[#164a32] text-white p-5 rounded-2xl font-black uppercase tracking-widest text-xs hover:bg-[#059669] hover:scale-[1.02] active:scale-[0.98] transition-all duration-300 shadow-xl">Update Aktivitas</button>
            </form>
        </div>
    </div>

    <!-- MODAL GREEN PROMISE (JANJI HIJAU) -->
    <div id="modalPromise" class="fixed inset-0 bg-slate-900/40 backdrop-blur-md z-50 flex items-center justify-center hidden p-4 animate-fade-in">
        <div class="bg-white rounded-[2.5rem] w-full max-w-lg shadow-2xl overflow-hidden border border-nature">
            <div class="p-8 border-b border-nature flex justify-between items-center bg-slate-50">
                <div>
                    <h3 class="text-xl font-black text-deep-green">Janji Hijau</h3>
                    <p class="text-xs text-slate-400 mt-1" id="promiseModalDateLabel">Rencana Aksi</p>
                </div>
                <button onclick="closePromiseModal()" class="text-slate-300 hover:text-rose-500 transition text-3xl">&times;</button>
            </div>
            <form id="promiseForm" class="p-8 space-y-5">
                <input type="hidden" id="promise_date">
                <div>
                    <label class="block text-xs font-bold text-deep-green uppercase tracking-wider mb-2">Apa aksi ramah lingkungan yang mau kamu lakukan?</label>
                    <textarea id="promise_content" rows="4" class="w-full p-4 bg-slate-50 border border-nature rounded-2xl outline-none focus:ring-2 focus:ring-[#059669] text-slate-800 font-medium placeholder-slate-400" placeholder="Contoh: Besok mau jalan kaki ke kampus biar sehat dan kurangi karbon..." required></textarea>
                </div>
                <div class="flex gap-4">
                    <button type="button" onclick="deletePromise()" id="btnDeletePromise" class="w-1/3 bg-rose-50 text-rose-700 hover:bg-rose-100 p-4 rounded-2xl font-bold transition-all duration-300">Hapus</button>
                    <button type="submit" class="flex-1 bg-deep-green text-white p-4 rounded-2xl font-bold hover:bg-[#059669] hover:scale-[1.02] active:scale-[0.98] transition-all duration-300 shadow-xl">Simpan Rencana</button>
                </div>
            </form>
        </div>
    </div>

    <!-- CHATBOT WIDGET -->
    <div id="terraChatWidget" class="fixed bottom-6 right-6 z-50 flex flex-col items-end font-sans">
        <!-- Chat Panel -->
        <div id="terraChatPanel" class="hidden w-80 sm:w-96 h-[450px] bg-white border border-[#e2e8e4] rounded-[2rem] shadow-2xl flex flex-col overflow-hidden mb-4 transition-all duration-300 transform translate-y-4 opacity-0">
            <!-- Header -->
            <div class="bg-[#164a32] text-[#f1f5f2] p-5 flex items-center justify-between border-b border-[#059669]/10">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-full bg-[#059669] flex items-center justify-center text-xl shadow-inner animate-bounce-slow">🌱</div>
                    <div>
                        <h4 class="font-black text-sm tracking-tight text-white flex items-center gap-1.5">Terra AI <span class="w-2 h-2 rounded-full bg-emerald-400 animate-pulse"></span></h4>
                        <p class="text-[10px] text-[#f1f5f2]/80 font-bold uppercase tracking-wider">Mascot & AI Agent</p>
                    </div>
                </div>
                <button onclick="toggleTerraChat()" class="text-[#f1f5f2] hover:text-white transition text-2xl font-black">&times;</button>
            </div>
            
            <!-- Messages List -->
            <div id="terraChatMessages" class="flex-1 p-5 overflow-y-auto space-y-4 bg-[#f1f5f2]/40 scrollbar-thin scrollbar-thumb-rounded">
                <!-- Initial Terra Message -->
                <div class="flex gap-2 max-w-[85%]">
                    <div class="w-7 h-7 rounded-full bg-[#164a32] text-white flex items-center justify-center text-xs flex-shrink-0">🌱</div>
                    <div class="bg-white text-slate-700 p-3 rounded-2xl rounded-tl-none border border-[#e2e8e4] shadow-sm text-xs leading-relaxed">
                        Halo rek! Aku <strong>Terra</strong>, penjaga bumi paling kece dari UNESA. Ada yang bisa kubantu? Kamu bisa laporkan aksi lingkunganmu atau bikin rencana aksi di sini lho! 💚
                    </div>
                </div>
            </div>
            
            <!-- Loading Indicator -->
            <div id="terraChatLoading" class="hidden px-5 py-2 flex items-center gap-2 text-xs text-[#164a32] font-bold italic">
                <span class="w-2 h-2 rounded-full bg-[#059669] animate-bounce"></span>
                <span class="w-2 h-2 rounded-full bg-[#059669] animate-bounce [animation-delay:0.2s]"></span>
                <span class="w-2 h-2 rounded-full bg-[#059669] animate-bounce [animation-delay:0.4s]"></span>
                <span>Terra lagi ngetik dengan semangat...</span>
            </div>

            <!-- Footer Input -->
            <form id="terraChatForm" class="p-4 border-t border-[#e2e8e4] bg-white flex gap-2 items-center">
                <input type="text" id="terraChatInput" placeholder="Ketik pesan ke Terra..." class="flex-1 p-3 bg-[#f1f5f2] border border-[#e2e8e4] rounded-2xl outline-none text-xs focus:ring-2 focus:ring-[#059669] text-slate-800" required>
                <button type="submit" class="bg-[#164a32] hover:bg-[#059669] text-white p-3 rounded-2xl transition duration-300 font-bold text-xs flex-shrink-0 shadow-md">Kirim</button>
            </form>
        </div>

        <!-- Floating Button -->
        <button onclick="toggleTerraChat()" id="terraChatBtn" class="bg-[#164a32] hover:bg-[#059669] text-[#f1f5f2] w-14 h-14 rounded-full flex items-center justify-center shadow-2xl hover:scale-110 active:scale-95 transition-all duration-300 relative group">
            <span class="absolute inset-0 rounded-full bg-[#059669] opacity-40 animate-ping group-hover:animate-none"></span>
            <span class="text-2xl relative z-10">💬</span>
        </button>
    </div>

    <script>
        let isChatOpen = false;
        let chatHistory = [];

        function toggleTerraChat() {
            const panel = document.getElementById('terraChatPanel');
            isChatOpen = !isChatOpen;
            if (isChatOpen) {
                panel.classList.remove('hidden');
                setTimeout(() => {
                    panel.classList.remove('translate-y-4', 'opacity-0');
                    panel.classList.add('translate-y-0', 'opacity-100');
                }, 10);
            } else {
                panel.classList.remove('translate-y-0', 'opacity-100');
                panel.classList.add('translate-y-4', 'opacity-0');
                setTimeout(() => {
                    panel.classList.add('hidden');
                }, 300);
            }
        }

        document.getElementById('terraChatForm').onsubmit = async (e) => {
            e.preventDefault();
            const inputEl = document.getElementById('terraChatInput');
            const message = inputEl.value.trim();
            if (!message) return;

            inputEl.value = '';
            
            // Add user message to chat list
            appendMessage('user', message);
            
            // Show loading
            document.getElementById('terraChatLoading').classList.remove('hidden');
            scrollToBottom();

            const token = localStorage.getItem('access_token');
            try {
                const res = await fetch('/api/v1/chat', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'Authorization': `Bearer ${token}`,
                        'Accept': 'application/json'
                    },
                    body: JSON.stringify({ message, history: chatHistory })
                });

                const data = await res.json();
                document.getElementById('terraChatLoading').classList.add('hidden');

                if (res.ok && data.status === 'success') {
                    // Append bot reply
                    appendMessage('bot', data.reply);
                    
                    // Keep history
                    chatHistory.push({ role: 'user', text: message });
                    chatHistory.push({ role: 'model', text: data.reply });
                    if (chatHistory.length > 20) chatHistory.shift();

                    // If action executed, show badge
                    if (data.action_executed) {
                        appendSystemMessage(data.action_message || 'Sistem: Terra berhasil memasukkan data ke database secara otomatis!');
                        
                        // Dynamically refresh dashboard data if on dashboard tab
                        if (typeof updateSummary === 'function') updateSummary();
                        if (typeof fetchActivities === 'function') fetchActivities();
                        if (typeof fetchBadges === 'function') fetchBadges();
                        if (typeof fetchPromises === 'function') fetchPromises();
                    }
                } else {
                    appendMessage('bot', 'Aduh rek, kayaknya ada gangguan jaringan nih. Coba lagi nanti ya! 😢');
                }
            } catch (err) {
                document.getElementById('terraChatLoading').classList.add('hidden');
                appendMessage('bot', 'Waduh, servernya lagi mogok kayak angkot Wonokromo. Coba lagi ya! 🚌');
            }
            scrollToBottom();
        };

        function appendMessage(sender, text) {
            const container = document.getElementById('terraChatMessages');
            const wrapper = document.createElement('div');
            wrapper.className = 'flex gap-2 max-w-[85%] ' + (sender === 'user' ? 'justify-end ml-auto' : '');
            
            let avatar = '';
            if (sender === 'bot') {
                avatar = '<div class="w-7 h-7 rounded-full bg-[#164a32] text-white flex items-center justify-center text-xs flex-shrink-0">🌱</div>';
            }
            
            const contentClass = sender === 'user' 
                ? 'bg-[#164a32] text-white rounded-tr-none border border-[#164a32]' 
                : 'bg-white text-slate-700 rounded-tl-none border border-[#e2e8e4]';
                
            wrapper.innerHTML = `
                ${avatar}
                <div class="${contentClass} p-3 rounded-2xl shadow-sm text-xs leading-relaxed">
                    ${text}
                </div>
            `;
            container.appendChild(wrapper);
        }

        function appendSystemMessage(text) {
            const container = document.getElementById('terraChatMessages');
            const wrapper = document.createElement('div');
            wrapper.className = 'flex justify-center w-full my-2';
            wrapper.innerHTML = `
                <div class="bg-emerald-100 border border-emerald-300 text-[#164a32] px-3 py-1.5 rounded-xl text-[10px] font-black uppercase tracking-wider text-center shadow-sm animate-pulse">
                    ${text}
                </div>
            `;
            container.appendChild(wrapper);
        }

        function scrollToBottom() {
            const container = document.getElementById('terraChatMessages');
            container.scrollTop = container.scrollHeight;
        }
    </script>

    <script src="{{ asset('js/dashboard.js') }}"></script>
</body>
</html>