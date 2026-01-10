<!-- Partial: invoice form -->
<section class="border-b border-gray-200 pb-6">
    <h2 class="text-xl font-semibold text-blue-700 mb-4">1. Kop Surat</h2>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        <div>
            <label for="nama_perusahaan">Nama Perusahaan</label>
            <input type="text" id="nama_perusahaan" value="CV. BERLIAN TUNAS SEJAHTERA" class="w-full p-3 border rounded">
        </div>
        <div>
            <label for="deskripsi_usaha">Deskripsi Usaha</label>
            <input type="text" id="deskripsi_usaha" value="JASA TRANSPORAN ANGKUATAN DARAT" class="w-full p-3 border rounded">
        </div>
        <div class="md:col-span-2">
            <label for="alamat_perusahaan">Alamat</label>
            <input type="text" id="alamat_perusahaan" value="Kavling Taman Wisata Taman Flora F1 No.12 RT.001 RW.047 Babelan, Bekasi, Jawa Barat" class="w-full p-3 border rounded">
        </div>
        <div>
            <label for="telepon_perusahaan">Telepon</label>
            <input type="text" id="telepon_perusahaan" value="08192150602" class="w-full p-3 border rounded">
        </div>
        <div>
            <label for="email_perusahaan">Email</label>
            <input type="text" id="email_perusahaan" value="berliantunassejahtera@gmail.com" class="w-full p-3 border rounded">
        </div>
        <div class="md:col-span-2">
            <label for="npwp">NPWP</label>
            <input type="text" id="npwp" value="3216.0206.0272.0005" class="w-full p-3 border rounded">
        </div>
    </div>
</section>

@include('invoices._form_more')
