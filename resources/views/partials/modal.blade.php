<div id="modalData" class="fixed inset-0 bg-black/50 hidden flex items-center justify-center p-4 z-50">
    <div class="bg-white rounded-xl shadow-2xl w-full max-w-md p-6">
        <div class="flex justify-between items-center mb-6 text-gray-800 border-b pb-3">
            <h3 class="text-xl font-bold">Tambah Aktivitas Baru</h3>
            <button onclick="closeModal()" class="text-3xl leading-none text-gray-400 hover:text-red-500">&times;</button>
        </div>
        <form id="addActivityForm" class="space-y-4">
            <div>
                <label class="block text-sm font-bold text-gray-600">Nama Aktivitas</label>
                <input type="text" id="act_name" class="w-full mt-1 p-3 border rounded-lg focus:ring-2 focus:ring-green-500 outline-none" required>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-sm font-bold text-gray-600">Kategori</label>
                    <select id="act_category" class="w-full mt-1 p-3 border rounded-lg focus:ring-2 focus:ring-green-500 outline-none">
                        <option value="transport">Transportasi</option>
                        <option value="energy">Energi</option>
                        <option value="food">Makanan</option>
                        <option value="waste">Limbah</option>
                        <option value="other">Lainnya</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-bold text-gray-600">Nilai CO₂ (kg)</label>
                    <input type="number" step="0.01" id="act_carbon" class="w-full mt-1 p-3 border rounded-lg focus:ring-2 focus:ring-green-500 outline-none" required>
                </div>
            </div>
            <div>
                <label class="block text-sm font-bold text-gray-600">Tanggal</label>
                <input type="date" id="act_date" class="w-full mt-1 p-3 border rounded-lg focus:ring-2 focus:ring-green-500 outline-none" required>
            </div>
            <button type="submit" class="w-full bg-green-600 text-white p-4 rounded-lg font-bold hover:bg-green-700 mt-4">Simpan Sekarang</button>
        </form>
    </div>
</div>