<!-- rest of form: info faktur, pembayaran, table, generate button -->
<section class="border-b border-gray-200 pb-6 mt-6">
    <h2 class="text-xl font-semibold text-blue-700 mb-4">2. Informasi Faktur</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div>
            <label for="invoice_nomor">Nomor Faktur</label>
            <input type="text" id="invoice_nomor" value="294" class="w-full p-3 border rounded">
        </div>
        <div>
            <label for="invoice_tanggal">Tanggal Faktur</label>
            <input type="date" id="invoice_tanggal" class="w-full p-3 border rounded">
        </div>
        <div>
            <label for="invoice_lokasi">Lokasi</label>
            <input type="text" id="invoice_lokasi" value="Bekasi" class="w-full p-3 border rounded">
        </div>
        <div>
            <label for="invoice_kepada">Kepada Yth.</label>
            <input type="text" id="invoice_kepada" value="GATEWAY" class="w-full p-3 border rounded">
        </div>
    </div>
</section>

<section class="border-b border-gray-200 pb-6 mt-6">
    <h2 class="text-xl font-semibold text-blue-700 mb-4">3. Informasi Pembayaran & Tanda Tangan</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div>
            <label for="metode_pembayaran">Metode Pembayaran</label>
            <input type="text" id="metode_pembayaran" value="KASMONI" class="w-full p-3 border rounded">
        </div>
        <div>
            <label for="bank_mandiri">Bank Mandiri</label>
            <input type="text" id="bank_mandiri" value="1250013342993" class="w-full p-3 border rounded">
        </div>
        <div>
            <label for="bank_bca">Bank BCA</label>
            <input type="text" id="bank_bca" value="5210735471" class="w-full p-3 border rounded">
        </div>
        <div>
            <label for="tanda_tangan">Nama Tanda Tangan</label>
            <input type="text" id="tanda_tangan" value="Mega" class="w-full p-3 border rounded">
        </div>
    </div>
</section>

<section class="mt-6">
    <h2 class="text-xl font-semibold text-blue-700 mb-4">4. Detail Pengiriman</h2>
    <div class="overflow-x-auto rounded-lg border border-gray-200">
        <table class="w-full min-w-[900px] text-sm text-left text-gray-700">
            <thead class="bg-gray-100 text-xs text-gray-700 uppercase">
                <tr>
                    <th class="px-4 py-3">Tanggal</th>
                    <th class="px-4 py-3">No. Mobil</th>
                    <th class="px-4 py-3">No. Container</th>
                    <th class="px-4 py-3">Size</th>
                    <th class="px-4 py-3">Tujuan</th>
                    <th class="px-4 py-3">Harga (Rp)</th>
                    <th class="px-4 py-3">Ket</th>
                    <th class="px-4 py-3">Aksi</th>
                </tr>
            </thead>
            <tbody id="delivery-tbody" class="bg-white divide-y divide-gray-200"> </tbody>
            <tfoot class="bg-gray-50 font-semibold">
                <tr>
                    <td colspan="5" class="px-4 py-3 text-right">TOTAL</td>
                    <td class="px-4 py-3"><span id="total-amount">Rp 0</span></td>
                    <td colspan="2"></td>
                </tr>
            </tfoot>
        </table>
    </div>
    <button type="button" id="add-row-btn" class="mt-4 px-5 py-2 bg-green-600 text-white rounded">[+] Tambah Baris</button>
</section>

<div class="pt-6 text-right space-x-2">
    <button type="submit" id="generate-btn" class="px-8 py-3 bg-blue-600 text-white rounded">Generate Preview</button>
    <button type="button" id="generate-download-btn" class="px-8 py-3 bg-indigo-600 text-white rounded">Generate & Download PDF</button>
</div>
