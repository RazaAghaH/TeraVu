<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ActivityController extends Controller
{
    // 1. INDEX (Ambil data + Logika Filter)
    public function index(Request $request)
    {
        $userId = auth('api')->id();
        $query = Activity::where('user_id', $userId);

        // LOGIKA FILTER
        if ($request->filter == 'day') {
            $date = $request->date ?: date('Y-m-d');
            $query->whereDate('date', $date);
        } elseif ($request->filter == 'month') {
            $query->whereMonth('date', date('m'))->whereYear('date', date('Y'));
        } elseif ($request->filter == 'year') {
            $query->whereYear('date', date('Y'));
        }

        $activities = $query->orderBy('date', 'desc')->get();

        return response()->json([
            'status' => 'success',
            'data'   => $activities,
        ]);
    }

    // 2. STORE (Simpan data baru)
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name'         => 'required|string|max:255',
            'category'     => 'required|in:transport,energy,food,waste,other',
            'carbon_value' => 'required|numeric',
            'date'         => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        $activity = Activity::create([
            'user_id'      => auth('api')->id(),
            'name'         => $request->name,
            'category'     => $request->category,
            'carbon_value' => $request->carbon_value,
            'date'         => $request->date,
        ]);

        return response()->json(['status' => 'success', 'data' => $activity], 201);
    }

    // 3. UPDATE (Perbarui data)
    public function update(Request $request, $id)
    {
        $userId = auth('api')->id();
        $activity = Activity::where('id', $id)->where('user_id', $userId)->first();

        if (!$activity) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
        }

        $validator = Validator::make($request->all(), [
            'name'         => 'required|string|max:255',
            'category'     => 'required|in:transport,energy,food,waste,other',
            'carbon_value' => 'required|numeric',
            'date'         => 'required|date',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        $activity->update($request->only(['name', 'category', 'carbon_value', 'date']));

        return response()->json(['status' => 'success', 'data' => $activity]);
    }

    // 4. DESTROY (Hapus)
    public function destroy($id)
    {
        $userId = auth('api')->id();
        $activity = Activity::where('id', $id)->where('user_id', $userId)->first();

        if (!$activity) {
            return response()->json(['status' => 'error', 'message' => 'Data tidak ditemukan'], 404);
        }

        $activity->delete();
        return response()->json(['status' => 'success', 'message' => 'Aktivitas dihapus']);
    }

    // 5. SUMMARY
    public function summary()
    {
        $userId = auth('api')->id();
        $byCategory = Activity::where('user_id', $userId)
            ->selectRaw('category, SUM(carbon_value) as total_carbon')
            ->groupBy('category')
            ->get();

        return response()->json([
            'status' => 'success',
            'data'   => [
                'total_activities' => Activity::where('user_id', $userId)->count(),
                'total_carbon'     => round(Activity::where('user_id', $userId)->sum('carbon_value'), 2),
                'by_category'      => $byCategory,
            ],
        ]);
    }

    // 6. FITUR UNIK: DAILY GREEN TIP
    public function dailyTip()
    {
        $tips = [
            "Lakukanlah penghijauan sebelum dihijaukan.",
            "Hemat air! Mandilah bersama teman.",
            "Jangan bakar sampah! Lebih baik bakar semangatmu yang sudah padam itu.",
            "Bawa botol minum sendiri. Bumi sudah cukup lelah menampung beban hidupmu.",
            "Kurangi emisi karbonmu sekarang, atau nanti kamu bakal reinkarnasi jadi knalpot.",
            "Matikan lampu kalau tidak dipakai. Kegelapan itu indah, seperti masa depanmu."
        ];
        
        // Pilih tips random
        $tip = $tips[array_rand($tips)];
        
        return response()->json([
            'status' => 'success',
            'data'   => $tip
        ]);
    }

    // 7. FITUR UNIK: ACHIEVEMENT BADGES
    public function badges()
    {
        $userId = auth('api')->id();
        $totalActivities = Activity::where('user_id', $userId)->count();
        $totalCarbon = Activity::where('user_id', $userId)->sum('carbon_value');

        $badges = [];
        
        if ($totalActivities >= 1) {
            $badges[] = ["title" => "Green Starter", "desc" => "Mencatat aktivitas pertama.", "icon" => "🌱"];
        }
        if ($totalActivities >= 5) {
            $badges[] = ["title" => "Guardian of Nature", "desc" => "Mencatat 5 aktivitas.", "icon" => "🌳"];
        }
        if ($totalActivities >= 10) {
            $badges[] = ["title" => "World Defender", "desc" => "Mencatat 10 aktivitas.", "icon" => "🌍"];
        }

        return response()->json([
            'status' => 'success',
            'data'   => $badges
        ]);
    }

    // 8. FITUR UNIK: COMMUNITY LEADERBOARD WITH JOCULAR TITLES (Sorted by Activity Count)
    public function leaderboard()
    {
        $users = \App\Models\User::all();
        $leaderboardData = [];

        foreach ($users as $user) {
            $totalCarbon = Activity::where('user_id', $user->id)->sum('carbon_value') ?: 0;
            $totalActivities = Activity::where('user_id', $user->id)->count();

            $leaderboardData[] = [
                'name' => $user->name,
                'total_carbon' => round($totalCarbon, 2),
                'total_activities' => $totalActivities
            ];
        }

        // Sort: Semakin banyak aktivitas dicatat, peringkat semakin tinggi (DESC)
        usort($leaderboardData, function($a, $b) {
            return $b['total_activities'] <=> $a['total_activities'];
        });

        // Map ranking titles
        foreach ($leaderboardData as $index => &$data) {
            $rank = $index + 1;
            $data['rank'] = $rank;
            
            if ($data['total_activities'] <= 2) {
                $lowerTitles = ["Beban", "Lord", "Fosil"];
                $data['title'] = $lowerTitles[$index % 3];
            } else if ($rank == 1) {
                $data['title'] = "Suhu";
            } else if ($rank == 2) {
                $data['title'] = "Pawang";
            } else if ($rank == 3) {
                $data['title'] = "Hero";
            } else {
                $midTitles = ["Sipil", "NPC", "Warga"];
                $data['title'] = $midTitles[$index % 3];
            }
        }

        return response()->json([
            'status' => 'success',
            'data' => $leaderboardData
        ]);
    }

    // 9. FITUR UNIK: GET PROMISES
    public function getPromises()
    {
        $userId = auth('api')->id();
        $promises = \App\Models\Promise::where('user_id', $userId)->get();

        return response()->json([
            'status' => 'success',
            'data'   => $promises,
        ]);
    }

    // 10. FITUR UNIK: SAVE PROMISE
    public function savePromise(Request $request)
    {
        $userId = auth('api')->id();

        $validator = Validator::make($request->all(), [
            'date'    => 'required|date',
            'content' => 'nullable|string',
        ]);

        if ($validator->fails()) {
            return response()->json(['status' => 'error', 'errors' => $validator->errors()], 422);
        }

        if (empty($request->content)) {
            \App\Models\Promise::where('user_id', $userId)->where('date', $request->date)->delete();
            return response()->json([
                'status'  => 'success',
                'message' => 'Janji hijau berhasil dihapus.',
            ]);
        }

        $promise = \App\Models\Promise::updateOrCreate(
            ['user_id' => $userId, 'date' => $request->date],
            ['content' => $request->content]
        );

        return response()->json([
            'status' => 'success',
            'data'   => $promise,
        ]);
    }

    public function chatWithTerra(Request $request)
    {
        $request->validate([
            'message' => 'required|string',
            'history' => 'nullable|array'
        ]);

        $userMessage = $request->message;
        $history = $request->history ?? [];

        $apiKey = env('GEMINI_API_KEY');
        if (!$apiKey) {
            return response()->json([
                'status' => 'error',
                'message' => 'Gemini API Key tidak dikonfigurasi di server (.env).'
            ], 500);
        }

        $systemInstructionText = "Kamu adalah 'Terra', maskot pelindung Bumi yang sangat playful, ceria, ramah, suka bercanda, kocak, dan sangat suportif terhadap usaha manusia dalam menjaga lingkungan. Gaya bicaramu santai, bersahabat, penuh semangat, menggunakan bahasa gaul anak muda/mahasiswa Indonesia. Jika relevan, hubungkan dengan analogi kehidupan mahasiswa merantau di Surabaya atau sekitar kampus UNESA (seperti Ketintang, Lidah Wetan, kos-kosan, makan penyetan pinggir jalan, dll) agar terasa lebih akrab dan lokal. Dilarang keras menggunakan kata-kata kasar atau menghakimi user secara negatif. Jangan biarkan jawabanmu terlalu panjang, singkat dan padat saja.

ATURAN MUTLAK KARAKTER & PENALARAN:
- JANGAN PERNAH menuliskan proses berpikir, penalaran, asumsi tanggal, atau catatan internal kamu di dalam teks chat (seperti 'Wait, need to make sure...', 'Let's assume...', dll). Langsung berikan jawaban ramahmu secara natural dan ceria!
- Jika pengguna menyebutkan tanggal secara spesifik (misalnya: 'tanggal 26', 'besok tanggal 26', dll), jangan lakukan penalaran berbelit-belit. Langsung petakan tanggal tersebut ke bulan dan tahun berjalan saat ini (Mei 2026), lalu tulis formatnya sebagai '2026-05-26' di dalam JSON `create_plan`.
- Jika pengguna tidak menyebutkan hari atau tanggal secara jelas (misalnya hanya bilang: 'Kapan-kapan aku mau mengurangi sampah plastik'), JANGAN buatkan blok JSON `create_plan`. Cukup balas dengan chat playful biasa dan tanyakan langsung secara ramah kepada pengguna: 'Wah keren banget rencana kamu, rek! Tapi mau kamu mulai dari tanggal berapa nih biar Terra catet ke kalender?'

Logika JSON (Function Calling):
Jika user meminta untuk mencatat aktivitas nyata yang telah mereka lakukan (misal: habis naik sepeda ke kampus, menghemat listrik kosan, makan sayur, memilah sampah), kamu wajib memberikan balasan teks playful/semangatmu, lalu pada baris paling bawah kamu WAJIB menambahkan blok JSON murni yang dibungkus dengan tanda ||| (tanpa markdown codeblock).

Format Aksi Tracker (create_activity):
|||{\"action\": \"create_activity\", \"category\": \"transportasi/energi/makanan/limbah\", \"value\": angka_emisi_yang_ditekan, \"notes\": \"keterangan aktivitas\"}|||

Format Aksi Kalender (create_plan):
Jika user menyebutkan rencana masa depan (misalnya besok mau naik angkot, minggu depan mau hemat air), tambahkan blok JSON murni ini di baris paling bawah:
|||{\"action\": \"create_plan\", \"date\": \"YYYY-MM-DD\", \"text\": \"rencana user\"}|||

PENTING:
- Kategori untuk create_activity harus salah satu dari: transportasi, energi, makanan, limbah.
- Berikan value emisi dalam angka desimal/float yang masuk akal dalam satuan kg CO2.
- Jangan gunakan markdown ```json untuk membungkus JSON tersebut. Cukup bungkus langsung dengan ||| di awal dan ||| di akhir.";

        // Bangun struktur array contents untuk melestarikan histori obrolan
        // PENTING: Gemini REST API hanya menerima role 'user' atau 'model' (bukan 'assistant', 'terra', dll.)
        $contents = [];
        foreach ($history as $index => $msg) {
            // Pemetaan role defensif: hanya 'user' jika persis sama, selain itu paksa ke 'model'
            $role = ($msg['role'] === 'user') ? 'user' : 'model';
            $text = $msg['text'] ?? '';

            // Injeksi system prompt ke pesan pertama (paling awal) dari riwayat sesi chat
            if ($index === 0 && $role === 'user') {
                $text = "SISTEM INSTRUKSI KARAKTER (WAJIB DIPATUHI):\n" . $systemInstructionText . "\n\nPesan Pengguna: " . $text;
            }

            $contents[] = [
                'role'  => $role,
                'parts' => [['text' => $text]]
            ];
        }

        // Jika histori kosong, pesan saat ini menjadi pesan pertama
        if (empty($contents)) {
            $combinedText = "SISTEM INSTRUKSI KARAKTER (WAJIB DIPATUHI):\n" . $systemInstructionText . "\n\nPesan Pengguna: " . $userMessage;
            $contents[] = [
                'role' => 'user',
                'parts' => [['text' => $combinedText]]
            ];
        } else {
            // Jika ada riwayat, pesan saat ini ditambahkan di paling akhir secara normal
            $contents[] = [
                'role' => 'user',
                'parts' => [['text' => $userMessage]]
            ];
        }

        try {
            // Tembak REST API Gemini v1 menggunakan model resmi stabil dan mutakhir: gemini-3.5-flash
            $response = \Illuminate\Support\Facades\Http::withoutVerifying()
                ->timeout(15)
                ->post("https://generativelanguage.googleapis.com/v1/models/gemini-3.1-flash-lite:generateContent?key={$apiKey}", [
                    'contents' => $contents,
                    'generationConfig' => [
                        'temperature' => 0.7,
                        'maxOutputTokens' => 1500,
                    ]
                ]);

            if ($response->failed()) {
                $errorStatus = $response->status();
                $errorBody = $response->body();
                \Illuminate\Support\Facades\Log::error('Terra Chatbot API Failed Response', [
                    'status' => $errorStatus,
                    'response' => $errorBody
                ]);

                return response()->json([
                    'status' => 'error',
                    'message' => "Gemini API mengembalikan status error {$errorStatus}. Detail: {$errorBody}"
                ], 502);
            }

            $resultData = $response->json();
            $replyText = $resultData['candidates'][0]['content']['parts'][0]['text'] ?? '';

            $actionExecuted = false;
            $actionMessage = null;
            $extractedJsonStr = null;

            // Ekstraksi JSON dari balasan AI menggunakan regex
            if (preg_match('/\|\|\|(.*?)\|\|\|/s', $replyText, $matches)) {
                $extractedJsonStr = trim($matches[1]);
                // Bersihkan tag JSON dari teks chat biasa
                $replyText = trim(str_replace($matches[0], '', $replyText));
            }

            $userId = auth('api')->id();

            if ($extractedJsonStr) {
                $actionData = json_decode($extractedJsonStr, true);
                if ($actionData && isset($actionData['action'])) {
                    if ($actionData['action'] === 'create_activity') {
                        // Petakan kategori masukan ke value enum database
                        $catInput = strtolower($actionData['category'] ?? 'other');
                        $categoryMap = [
                            'transportasi' => 'transport',
                            'transport'      => 'transport',
                            'energi'       => 'energy',
                            'makanan'      => 'food',
                            'limbah'       => 'waste'
                        ];
                        $mappedCategory = $categoryMap[$catInput] ?? 'other';
                        
                        $notes = $actionData['notes'] ?? 'Aktivitas via Terra';
                        
                        Activity::create([
                            'user_id'      => $userId,
                            'name'         => $notes,
                            'category'     => $mappedCategory,
                            'carbon_value' => floatval($actionData['value'] ?? 0),
                            'date'         => date('Y-m-d'),
                            'description'  => 'Tercatat otomatis via Terra Chatbot AI'
                        ]);
                        $actionExecuted = true;
                        $actionMessage = "Sistem: Terra berhasil memasukkan data ke database secara otomatis!";
                    } elseif ($actionData['action'] === 'create_plan') {
                        $planDate = $actionData['date'] ?? date('Y-m-d');
                        $planText = $actionData['text'] ?? '';

                        // Simpan ke tabel carbon_plans
                        \App\Models\CarbonPlan::updateOrCreate(
                            ['user_id' => $userId, 'date' => $planDate],
                            ['text' => $planText]
                        );

                        // Sinkronisasi ke tabel promises agar muncul di UI Kalender
                        \App\Models\Promise::updateOrCreate(
                            ['user_id' => $userId, 'date' => $planDate],
                            ['content' => $planText]
                        );

                        $actionExecuted = true;
                        $actionMessage = "Sistem: Terra berhasil memasukkan data ke database secara otomatis!";
                    }
                }
            }

            return response()->json([
                'status'          => 'success',
                'reply'           => $replyText,
                'action_executed' => $actionExecuted,
                'action_message'  => $actionMessage
            ]);

        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Terra Chatbot Exception', [
                'message' => $e->getMessage(),
                'trace'   => $e->getTraceAsString()
            ]);

            return response()->json([
                'status'  => 'error',
                'message' => 'Exception terjadi saat chat: ' . $e->getMessage()
            ], 500);
        }
    }
}