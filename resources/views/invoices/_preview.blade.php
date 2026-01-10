<!-- Preview partial migrated from generator_invoice.html -->
<header class="flex justify-center items-center pb-4 border-b-4 border-black">
    <div class="text-center">
        <h1 id="preview-nama-perusahaan" class="text-xl font-bold uppercase"></h1>
        <p id="preview-deskripsi-usaha" class="text-lg"></p>
        <p id="preview-alamat" class="text-xs"></p>
        <p class="text-xs">Telp: <span id="preview-telepon"></span> | Email: <span id="preview-email"></span></p>
    </div>
</header>

<h2 class="text-center text-xl font-bold underline my-6">FRAKTUR PENJUALAN (INVOICE)</h2>

<section class="mt-8 flex justify-between items-start text-sm">
    <div class="w-1/2">
        <table class="w-full">
            <tbody>
                <tr>
                    <td class="font-medium pr-2 py-1 align-top">Kepada Yth.</td>
                    <td class="align-top">:</td>
                    <td class="pl-2 py-1 font-medium" id="preview-kepada"></td>
                </tr>
                <tr>
                    <td class="font-medium pr-2 py-1 align-top">No. Invoice</td>
                    <td class="align-top">:</td>
                    <td class="pl-2 py-1" id="preview-invoice-nomor"></td>
                </tr>
            </tbody>
        </table>
    </div>
    <div class="text-right text-sm w-1/2">
        <span id="preview-lokasi-tanggal"></span>
    </div>
</section>

<section class="mt-6">
    <table class="w-full text-xs border-collapse border border-black">
        <thead class="bg-gray-100">
            <tr>
                <th class="border border-black px-2 py-2 text-center w-[30px]">No.</th>
                <th class="border border-black px-2 py-2 text-center">Tanggal</th>
                <th class="border border-black px-2 py-2 text-center">No. Mobil</th>
                <th class="border border-black px-2 py-2 text-center">No. Container</th>
                <th class="border border-black px-2 py-2 text-center">Size</th>
                <th class="border border-black px-2 py-2 text-center">Tujuan</th>
                <th class="border border-black px-2 py-2 text-center">Harga</th>
                <th class="border border-black px-2 py-2 text-center w-[80px]">Ket</th>
            </tr>
        </thead>
        <tbody id="preview-tbody"></tbody>
    </table>
</section>

<div class="mt-8 text-sm">
    <div class="w-full">
        <p><span class="font-medium">No.NPWP:</span> <span id="preview-npwp"></span></p>
        <p><span class="font-medium">Pembayaran:</span> <span id="preview-metode-pembayaran"></span></p>
        <p><span class="font-medium">No. Rekening:</span> <span id="preview-bank-mandiri"></span> (MANDIRI) / <span id="preview-bank-bca"></span> (BCA)</p>
    </div>
</div>

<div class="mt-8 flex justify-end text-sm">
    <div class="text-center">
        <p class="mb-2">Tertanda</p>
        <div class="h-32"></div>
        <p class="font-medium">(<span id="preview-tanda-tangan"></span>)</p>
    </div>
</div>
