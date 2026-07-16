<div class="bg-white rounded-xl shadow-sm border border-gray-100 overflow-hidden">
    <div class="p-4 bg-gray-50 border-b flex justify-between items-center">
        <h4 class="font-bold text-gray-700">Riwayat Aktivitas</h4>
        <button onclick="openModal()" class="text-sm bg-green-600 text-white px-3 py-1.5 rounded-md hover:bg-green-700 font-semibold transition">+ Tambah Data</button>
    </div>
    <div class="overflow-x-auto max-h-[400px] overflow-y-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-xs text-gray-400 uppercase sticky top-0">
                <tr>
                    <th class="px-4 py-3">Aktivitas</th>
                    <th class="px-4 py-3 text-center">Kategori</th>
                    <th class="px-4 py-3 text-right">CO₂ (kg)</th>
                </tr>
            </thead>
            <tbody id="activityTable" class="divide-y divide-gray-100 text-gray-600">
                </tbody>
        </table>
    </div>
</div>