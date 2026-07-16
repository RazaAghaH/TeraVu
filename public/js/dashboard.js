const BASE_URL = 'http://127.0.0.1:8000/api/v1';
let myChart = null;

// 1. INISIALISASI HALAMAN
window.onload = () => {
    const token = localStorage.getItem('access_token');
    if (!token) {
        document.getElementById('loginPage').classList.remove('hidden');
    } else {
        initDashboard();
    }
};

async function initDashboard() {
    document.getElementById('mainDashboard').classList.remove('hidden');
    
    // Ambil data profil user
    fetchUserProfile();
    
    // Ambil data pendukung (Fitur Unik)
    fetchDailyTip();
    fetchBadges();
    
    // Ambil data utama aktivitas
    updateSummary();
    fetchActivities();
}

// 2. FUNGSI AUTH
document.getElementById('loginForm').onsubmit = async (e) => {
    e.preventDefault();
    try {
        const res = await fetch(`${BASE_URL}/auth/login`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({
                email: document.getElementById('email').value,
                password: document.getElementById('password').value
            })
        });
        const data = await res.json();
        if (data.access_token) {
            localStorage.setItem('access_token', data.access_token);
            location.reload();
        } else {
            alert('Login Gagal! Periksa kembali akun Anda.');
        }
    } catch (err) { alert('Kesalahan Server.'); }
};

document.getElementById('registerForm').onsubmit = async (e) => {
    e.preventDefault();
    try {
        const res = await fetch(`${BASE_URL}/auth/register`, {
            method: 'POST',
            headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' },
            body: JSON.stringify({
                name: document.getElementById('reg_name').value,
                email: document.getElementById('reg_email').value,
                password: document.getElementById('reg_password').value
            })
        });
        const data = await res.json();
        if (data.status === 'success') {
            alert('Pendaftaran Berhasil! Silakan login.');
            toggleAuth();
        } else {
            alert(data.message || 'Pendaftaran gagal! Periksa kembali data Anda.');
        }
    } catch (err) { alert('Kesalahan Server.'); }
};

async function fetchUserProfile() {
    const token = localStorage.getItem('access_token');
    const res = await fetch(`${BASE_URL}/auth/me`, {
        headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
    });
    const data = await res.json();
    if (data.name) {
        document.getElementById('userName').innerText = data.name;
    }
}

function logout() {
    localStorage.removeItem('access_token');
    location.reload();
}

function toggleAuth() {
    document.getElementById('loginBox').classList.toggle('hidden');
    document.getElementById('registerBox').classList.toggle('hidden');
}

// 2.5 TAB SWITCHER SYSTEM
function switchTab(tabId) {
    const tabs = ['dashboard', 'leaderboard', 'ramalan', 'kalender'];
    tabs.forEach(tab => {
        const content = document.getElementById(`tab-${tab}`);
        if (content) {
            content.classList.toggle('hidden', tab !== tabId);
        }
        
        // Update desktop nav styling
        const btn = document.getElementById(`nav-btn-${tab}`);
        if (btn) {
            if (tab === tabId) {
                btn.className = "px-4 py-2 rounded-xl text-sm font-bold bg-[#164a32] text-white transition-all hover:scale-105";
            } else {
                btn.className = "px-4 py-2 rounded-xl text-sm font-bold text-slate-500 hover:text-[#164a32] hover:bg-[#f1f5f2] transition-all hover:scale-105";
            }
        }

        // Update mobile nav styling
        const mobBtn = document.getElementById(`mob-btn-${tab}`);
        if (mobBtn) {
            if (tab === tabId) {
                mobBtn.className = "flex-shrink-0 px-4 py-2 rounded-xl text-xs font-bold bg-[#164a32] text-white transition-all";
            } else {
                mobBtn.className = "flex-shrink-0 px-4 py-2 rounded-xl text-xs font-bold text-slate-500 hover:bg-[#f1f5f2] transition-all";
            }
        }
    });

    // Trigger tab-specific fetches/logic
    if (tabId === 'leaderboard') {
        fetchLeaderboard();
    } else if (tabId === 'ramalan') {
        fetchForecast();
    } else if (tabId === 'kalender') {
        fetchPromises();
    } else if (tabId === 'dashboard') {
        updateSummary();
        fetchActivities();
    }
}

// 2.6 LEADERBOARD LOGIC
async function fetchLeaderboard() {
    const token = localStorage.getItem('access_token');
    try {
        const res = await fetch(`${BASE_URL}/leaderboard`, {
            headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
        });
        const json = await res.json();
        const list = document.getElementById('leaderboardList');
        
        if (json.status === 'success' && json.data.length > 0) {
            list.innerHTML = '';
            json.data.forEach((user, index) => {
                let rankIcon = user.rank;
                let bgRank = 'bg-slate-100 text-slate-600';
                
                if (user.rank === 1) {
                    rankIcon = '🥇';
                    bgRank = 'bg-yellow-100 text-yellow-800 scale-110';
                } else if (user.rank === 2) {
                    rankIcon = '🥈';
                    bgRank = 'bg-slate-200 text-slate-800';
                } else if (user.rank === 3) {
                    rankIcon = '🥉';
                    bgRank = 'bg-orange-100 text-orange-800';
                }
                
                // Determine badge color dynamically based on rank and activity count
                let badgeClass = 'bg-slate-100 text-slate-600 border-slate-200'; 
                if (user.rank <= 3 && user.total_activities > 2) {
                    badgeClass = 'bg-emerald-100 text-[#164a32] border-emerald-200'; 
                } else if (user.total_activities <= 2) {
                    badgeClass = 'bg-rose-100 text-rose-800 border-rose-200'; 
                }
                
                list.innerHTML += `
                    <tr class="hover:bg-slate-50 transition duration-150 animate-fade-in opacity-0" style="animation-delay: ${index * 75}ms">
                        <td class="px-8 py-5 text-center">
                            <span class="inline-flex items-center justify-center w-8 h-8 rounded-full font-black text-sm ${bgRank}">
                                ${rankIcon}
                            </span>
                        </td>
                        <td class="px-8 py-5 font-bold text-deep-green">${user.name}</td>
                        <td class="px-8 py-5">
                            <span class="px-3 py-1 rounded-full text-xs font-bold border shadow-sm ${badgeClass}">
                                ${user.title}
                            </span>
                        </td>
                        <td class="px-8 py-5 text-center font-bold text-slate-500">${user.total_activities} Aksi</td>
                        <td class="px-8 py-5 text-right font-black text-slate-700">
                            ${user.total_carbon} <small class="text-[10px] text-slate-400 uppercase font-bold">kg co2</small>
                        </td>
                    </tr>`;
            });
        } else {
            list.innerHTML = `<tr><td colspan="5" class="px-8 py-8 text-center text-slate-400 italic">Belum ada pejuang terdaftar. Jadilah yang pertama! 🌱</td></tr>`;
        }
    } catch (err) {
        console.error("Gagal memuat leaderboard:", err);
    }
}

// 2.7 FORECAST (RAMALAN) LOGIC
async function fetchForecast() {
    const token = localStorage.getItem('access_token');
    try {
        const res = await fetch(`${BASE_URL}/activities/summary`, {
            headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
        });
        const json = await res.json();
        
        if (json.status === 'success') {
            const data = json.data;
            const totalCarbon = data.total_carbon;
            const totalActivities = data.total_activities;
            
            if (totalActivities > 0) {
                const avgCarbon = totalCarbon / totalActivities;
                const monthlyProjection = avgCarbon * 8;
                
                const f1m = roundVal(monthlyProjection);
                const f6m = roundVal(monthlyProjection * 6);
                const f1y = roundVal(monthlyProjection * 12);
                
                document.getElementById('forecast-1m').innerText = `${f1m} kg`;
                document.getElementById('forecast-6m').innerText = `${f6m} kg`;
                document.getElementById('forecast-1y').innerText = `${f1y} kg`;
                document.getElementById('forecast-alert').innerText = "Ramalan didasarkan pada intensitas dan rata-rata emisi aktivitas tercatatmu. Pertahankan gaya hidup hijau!";
                
                let maxCat = 'other';
                let maxVal = -1;
                
                if (data.by_category && data.by_category.length > 0) {
                    data.by_category.forEach(c => {
                        if (parseFloat(c.total_carbon) > maxVal) {
                            maxVal = parseFloat(c.total_carbon);
                            maxCat = c.category;
                        }
                    });
                }
                
                let zodiacTitle = "Makhluk Halus 👻";
                let zodiacDesc = "Jejak karbonmu tak terlihat sama sekali, bersih tanpa noda bagai makhluk tak kasat mata.";
                let zodiacAdvice = "Mulai catat aktivitas hijaumu hari ini untuk melihat ramalan sesungguhnya!";
                
                if (maxCat === 'transport') {
                    zodiacTitle = "Knalpot Bocor 🚗";
                    zodiacDesc = "Ngeri-ngeri sedap! Bepergian terus nih. Mending nebeng temen biar karbonnya ditanggung bersama.";
                    zodiacAdvice = "Kurangi naik mobil pribadi, gunakan transportasi umum atau jalan kaki demi masa depan yang lebih sejuk.";
                } else if (maxCat === 'food') {
                    zodiacTitle = "Lambung Bajing 🥩";
                    zodiacDesc = "Banyak makan daging ya? Karbon kulineranmu tebal seperti dompetmu. Sapi-sapi di dunia mulai melirikmu tajam.";
                    zodiacAdvice = "Mulai coba makan sayuran seminggu sekali. Sehat di badan, hemat di bumi!";
                } else if (maxCat === 'energy') {
                    zodiacTitle = "Gardu Meleduk ⚡";
                    zodiacDesc = "AC, laptop, dan charger HP diajak lembur terus bagai karyawan startup. Ingat, mereka butuh istirahat.";
                    zodiacAdvice = "Matikan lampu saat tidak dipakai dan cabut colokan ketika baterai sudah penuh.";
                } else if (maxCat === 'waste') {
                    zodiacTitle = "Gunung TPA 🗑️";
                    zodiacDesc = "Banyak nyampah plastik sekali pakai ya? Bumi lelah menampung botol-botol kosongmu.";
                    zodiacAdvice = "Bawa tumbler sendiri ke warung kopi terdekat. Lebih hits dan ramah lingkungan!";
                } else if (maxCat === 'other') {
                    zodiacTitle = "Pahlawan Hijau Magang 🌱";
                    zodiacDesc = "Emisimu rata-rata di kategori lain-lain. Kamu sudah di jalan yang benar, tinggal konsistensi!";
                    zodiacAdvice = "Pertahankan dan terus catat aktivitas hijaumu untuk melihat evolusi zodiakmu!";
                }
                
                document.getElementById('zodiac-title').innerText = zodiacTitle;
                document.getElementById('zodiac-desc').innerText = `"${zodiacDesc}"`;
                document.getElementById('zodiac-advice').innerText = `"${zodiacAdvice}"`;
            } else {
                setForecastDefaults();
            }
        }
    } catch (err) {
        console.error("Gagal memuat ramalan:", err);
    }
}

function roundVal(val) {
    return Math.round(val * 100) / 100;
}

function setForecastDefaults() {
    document.getElementById('forecast-1m').innerText = `0 kg`;
    document.getElementById('forecast-6m').innerText = `0 kg`;
    document.getElementById('forecast-1y').innerText = `0 kg`;
    document.getElementById('forecast-alert').innerText = "Catat setidaknya satu aktivitas untuk memulai penerawangan Mbah Terra!";
    document.getElementById('zodiac-title').innerText = "Menunggu Energi...";
    document.getElementById('zodiac-desc').innerText = '"Mbah Terra butuh data aktivitas karbonmu untuk menyelaraskan frekuensi spiritual emisi karbonmu..."';
    document.getElementById('zodiac-advice').innerText = '"Jangan lupa kurangi emisi hari ini ya!"';
}

// 2.8 GREEN PROMISE CALENDAR LOGIC (1-Month Grid)
let currentYear = new Date().getFullYear();
let currentMonth = new Date().getMonth();
let userPromises = {}; 

async function fetchPromises() {
    const token = localStorage.getItem('access_token');
    try {
        const res = await fetch(`${BASE_URL}/promises`, {
            headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
        });
        const json = await res.json();
        userPromises = {};
        if (json.status === 'success' && json.data) {
            json.data.forEach(p => {
                userPromises[p.date] = p.content;
            });
        }
        renderCalendar();
    } catch (err) {
        console.error("Gagal mengambil janji hijau:", err);
    }
}

function renderCalendar() {
    const grid = document.getElementById('promiseCalendarGrid');
    const monthYearLabel = document.getElementById('calendarMonthYear');
    if (!grid || !monthYearLabel) return;
    
    grid.innerHTML = '';

    const firstDayIndex = new Date(currentYear, currentMonth, 1).getDay();
    const totalDays = new Date(currentYear, currentMonth + 1, 0).getDate();
    
    const monthNames = [
        "Januari", "Februari", "Maret", "April", "Mei", "Juni", 
        "Juli", "Agustus", "September", "Oktober", "November", "Desember"
    ];
    monthYearLabel.innerText = `${monthNames[currentMonth]} ${currentYear}`;

    // Padding cells
    for (let i = 0; i < firstDayIndex; i++) {
        grid.innerHTML += `<div class="aspect-square bg-slate-50 border border-slate-100 rounded-2xl opacity-30 select-none"></div>`;
    }

    const today = new Date();
    for (let day = 1; day <= totalDays; day++) {
        const dateStr = `${currentYear}-${String(currentMonth + 1).padStart(2, '0')}-${String(day).padStart(2, '0')}`;
        const hasPromise = !!userPromises[dateStr];
        
        let cellClass = 'bg-white hover:bg-slate-50 text-slate-700 hover:scale-105 border-nature';
        
        if (today.getFullYear() === currentYear && today.getMonth() === currentMonth && today.getDate() === day) {
            cellClass = 'bg-emerald-50/50 border-2 border-[#164a32] text-slate-800 font-bold';
        }
        
        const greenDot = hasPromise 
            ? `<span class="w-2 h-2 rounded-full bg-[#059669] absolute bottom-2 left-1/2 -translate-x-1/2 shadow-sm animate-pulse"></span>` 
            : '';
            
        grid.innerHTML += `
            <div onclick="openPromiseModal('${dateStr}')" class="relative p-3 rounded-2xl border cursor-pointer select-none aspect-square flex flex-col justify-between transition-all duration-300 ${cellClass}">
                <span class="text-xs sm:text-sm font-black">${day}</span>
                ${greenDot}
            </div>`;
    }
}

function navigateMonth(dir) {
    currentMonth += dir;
    if (currentMonth < 0) {
        currentMonth = 11;
        currentYear -= 1;
    } else if (currentMonth > 11) {
        currentMonth = 0;
        currentYear += 1;
    }
    renderCalendar();
}

function openPromiseModal(dateStr) {
    const promise = userPromises[dateStr] || '';
    
    document.getElementById('promise_date').value = dateStr;
    document.getElementById('promise_content').value = promise;
    
    const formattedDate = formatDateIndo(dateStr);
    document.getElementById('promiseModalDateLabel').innerText = `Rencana Aksi untuk ${formattedDate}`;
    
    document.getElementById('btnDeletePromise').classList.toggle('hidden', !promise);
    document.getElementById('modalPromise').classList.remove('hidden');
}

function closePromiseModal() {
    document.getElementById('modalPromise').classList.add('hidden');
}

function formatDateIndo(dateStr) {
    const parts = dateStr.split('-');
    const monthNames = [
        "Januari", "Februari", "Maret", "April", "Mei", "Juni", 
        "Juli", "Agustus", "September", "Oktober", "November", "Desember"
    ];
    return `${parseInt(parts[2])} ${monthNames[parseInt(parts[1]) - 1]} ${parts[0]}`;
}

document.getElementById('promiseForm').onsubmit = async (e) => {
    e.preventDefault();
    const token = localStorage.getItem('access_token');
    const date = document.getElementById('promise_date').value;
    const content = document.getElementById('promise_content').value;
    
    try {
        const res = await fetch(`${BASE_URL}/promises`, {
            method: 'POST',
            headers: { 
                'Content-Type': 'application/json', 
                'Authorization': `Bearer ${token}`, 
                'Accept': 'application/json' 
            },
            body: JSON.stringify({ date, content })
        });
        if (res.ok) {
            closePromiseModal();
            fetchPromises();
        } else {
            alert("Gagal menyimpan janji hijau.");
        }
    } catch (err) {
        console.error("Gagal menyimpan:", err);
    }
};

async function deletePromise() {
    if (confirm("Hapus janji hijau untuk tanggal ini?")) {
        const token = localStorage.getItem('access_token');
        const date = document.getElementById('promise_date').value;
        try {
            const res = await fetch(`${BASE_URL}/promises`, {
                method: 'POST',
                headers: { 
                    'Content-Type': 'application/json', 
                    'Authorization': `Bearer ${token}`, 
                    'Accept': 'application/json' 
                },
                body: JSON.stringify({ date, content: '' })
            });
            if (res.ok) {
                closePromiseModal();
                fetchPromises();
            } else {
                alert("Gagal menghapus janji hijau.");
            }
        } catch (err) {
            console.error("Gagal menghapus:", err);
        }
    }
}

// 3. FITUR UNIK: DAILY TIP & BADGES
async function fetchDailyTip() {
    const token = localStorage.getItem('access_token');
    try {
        const res = await fetch(`${BASE_URL}/daily-tip`, {
            headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
        });
        const json = await res.json();
        if (json.status === 'success') {
            document.getElementById('dailyTipText').innerText = json.data;
        }
    } catch (err) { console.error("Gagal memuat tips."); }
}

async function fetchBadges() {
    const token = localStorage.getItem('access_token');
    try {
        const res = await fetch(`${BASE_URL}/badges`, {
            headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
        });
        const json = await res.json();
        const badgeList = document.getElementById('badgeList');
        
        if (json.status === 'success' && json.data.length > 0) {
            badgeList.innerHTML = '';
            json.data.forEach(badge => {
                badgeList.innerHTML += `
                    <div class="group relative flex items-center justify-center bg-slate-50 border border-nature w-12 h-12 rounded-2xl hover:bg-deep-green hover:text-white transition-all shadow-sm" title="${badge.title}">
                        <span class="text-xl">${badge.icon}</span>
                        <div class="absolute bottom-14 left-1/2 -translate-x-1/2 bg-slate-800 text-white text-[10px] p-2 rounded-lg opacity-0 group-hover:opacity-100 pointer-events-none w-32 text-center z-50 transition-all shadow-xl">
                            <p class="font-bold border-b border-slate-600 mb-1">${badge.title}</p>
                            <p class="italic text-slate-300">${badge.desc}</p>
                        </div>
                    </div>`;
            });
        }
    } catch (err) { console.error("Gagal memuat badges."); }
}

// 4. DATA UTAMA (SUMMARY & CHART)
async function updateSummary() {
    const token = localStorage.getItem('access_token');
    const res = await fetch(`${BASE_URL}/activities/summary`, {
        headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
    });
    const json = await res.json();
    const data = json.data;

    document.getElementById('totalCarbon').innerHTML = `${data.total_carbon} <small class="text-sm font-medium text-slate-400 uppercase">kg co2</small>`;
    document.getElementById('totalActivities').innerText = data.total_activities;

    renderChart(data.by_category);
}

function renderChart(categories) {
    const ctx = document.getElementById('categoryChart').getContext('2d');
    const labels = categories.map(c => c.category.toUpperCase());
    const values = categories.map(c => c.total_carbon);

    if (myChart) myChart.destroy();

    myChart = new Chart(ctx, {
        type: 'doughnut',
        data: {
            labels: labels,
            datasets: [{
                data: values,
                backgroundColor: ['#164a32', '#059669', '#10b981', '#34d399', '#6ee7b7'],
                borderWidth: 0,
                hoverOffset: 20
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { position: 'bottom', labels: { usePointStyle: true, font: { size: 10, weight: 'bold' } } }
            },
            cutout: '70%'
        }
    });
}

// 5. CRUD AKTIVITAS
async function fetchActivities() {
    const token = localStorage.getItem('access_token');
    const filter = document.getElementById('filterType').value;
    const date = document.getElementById('filterDate').value;
    
    let url = `${BASE_URL}/activities?filter=${filter}`;
    if (date) url += `&date=${date}`;

    const res = await fetch(url, {
        headers: { 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
    });
    const json = await res.json();
    const table = document.getElementById('activityTable');
    table.innerHTML = '';

    json.data.forEach(act => {
        table.innerHTML += `
            <tr class="hover:bg-slate-50 transition">
                <td class="px-8 py-4 font-bold text-deep-green">${act.name}</td>
                <td class="px-8 py-4 text-center text-xs text-slate-400">${act.date}</td>
                <td class="px-8 py-4 text-center">
                    <span class="px-3 py-1 rounded-full bg-emerald-100 text-emerald-800 text-[10px] font-black uppercase tracking-tighter">${act.category}</span>
                </td>
                <td class="px-8 py-4 text-right font-black text-slate-700">${act.carbon_value} kg</td>
                <td class="px-8 py-4 text-center">
                    <div class="flex justify-center gap-2">
                        <button onclick='openEditModal(${JSON.stringify(act)})' class="p-2 text-emerald-600 hover:bg-emerald-50 rounded-lg transition">✎</button>
                        <button onclick="deleteActivity(${act.id})" class="p-2 text-rose-400 hover:bg-rose-50 rounded-lg transition">✕</button>
                    </div>
                </td>
            </tr>`;
    });
}

document.getElementById('addActivityForm').onsubmit = async (e) => {
    e.preventDefault();
    const body = {
        name: document.getElementById('act_name').value,
        category: document.getElementById('act_category').value,
        carbon_value: document.getElementById('act_carbon').value,
        date: document.getElementById('act_date').value
    };
    await sendRequest(`${BASE_URL}/activities`, 'POST', body);
};

document.getElementById('editActivityForm').onsubmit = async (e) => {
    e.preventDefault();
    const id = document.getElementById('edit_id').value;
    const body = {
        name: document.getElementById('edit_name').value,
        category: document.getElementById('edit_category').value,
        carbon_value: document.getElementById('edit_carbon').value,
        date: document.getElementById('edit_date').value
    };
    await sendRequest(`${BASE_URL}/activities/${id}`, 'PUT', body);
};

function deleteActivity(id) {
    if (confirm('Hapus aktivitas ini?')) {
        sendRequest(`${BASE_URL}/activities/${id}`, 'DELETE');
    }
}

// 6. HELPER REQUEST
async function sendRequest(url, method, body = null) {
    const token = localStorage.getItem('access_token');
    const options = {
        method,
        headers: { 'Content-Type': 'application/json', 'Authorization': `Bearer ${token}`, 'Accept': 'application/json' }
    };
    if (body) options.body = JSON.stringify(body);

    const res = await fetch(url, options);
    if (res.ok) {
        closeModal();
        closeEditModal();
        updateSummary();
        fetchActivities();
        fetchBadges(); // Refresh badges jika ada perubahan data
    } else {
        alert('Gagal memproses data.');
    }
}

// 7. UI CONTROL
function updateFilterInput() {
    const type = document.getElementById('filterType').value;
    document.getElementById('filterDate').classList.toggle('hidden', type !== 'day');
    fetchActivities();
}

function openModal() { document.getElementById('modalData').classList.remove('hidden'); document.getElementById('act_date').valueAsDate = new Date(); }
function closeModal() { document.getElementById('modalData').classList.add('hidden'); }
function closeEditModal() { document.getElementById('modalEdit').classList.add('hidden'); }

function openEditModal(item) {
    document.getElementById('modalEdit').classList.remove('hidden');
    document.getElementById('edit_id').value = item.id;
    document.getElementById('edit_name').value = item.name;
    document.getElementById('edit_category').value = item.category;
    document.getElementById('edit_carbon').value = item.carbon_value;
    document.getElementById('edit_date').value = item.date;
}