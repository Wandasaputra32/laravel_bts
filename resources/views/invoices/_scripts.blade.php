<script>
document.addEventListener('DOMContentLoaded', () => {
    const formPage = document.getElementById('form-page');
    const previewPage = document.getElementById('preview-page');
    const invoiceForm = document.getElementById('invoice-form');
    const addRowBtn = document.getElementById('add-row-btn');
    const deliveryTbody = document.getElementById('delivery-tbody');
    const totalAmountEl = document.getElementById('total-amount');
    const downloadBtn = document.getElementById('download-btn');
    const backBtn = document.getElementById('back-btn');
    const previewTbody = document.getElementById('preview-tbody');

    const formatCurrency = (number) => { if (isNaN(number)) number = 0; return new Intl.NumberFormat('id-ID').format(number); };
    const parseCurrency = (string) => { return parseFloat(String(string).replace(/[^0-9,-]+/g,'').replace(',', '.')) || 0; };

    const updateFormTotals = () => {
        let grandTotal = 0;
        const rows = deliveryTbody.querySelectorAll('tr');
        rows.forEach(row => { const hargaInput = row.querySelector('.row-harga'); const harga = parseCurrency(hargaInput.value) || 0; grandTotal += harga; });
        totalAmountEl.textContent = `Rp ${formatCurrency(grandTotal)}`;
    };

    const addRow = (data = {}) => {
        const newRow = document.createElement('tr');
        newRow.className = 'hover:bg-gray-50';
        newRow.innerHTML = `
            <td class="px-4 py-2"><input type="date" class="row-tanggal" value="${data.tanggal || ''}"></td>
            <td class="px-4 py-2"><input type="text" class="row-no-mobil" value="${data.no_mobil || ''}"></td>
            <td class="px-4 py-2"><input type="text" class="row-no-container" value="${data.no_container || ''}"></td>
            <td class="px-4 py-2"><input type="text" class="row-size" value="${data.size || '20'}"></td>
            <td class="px-4 py-2"><input type="text" class="row-tujuan" value="${data.tujuan || ''}"></td>
            <td class="px-4 py-2"><input type="text" class="row-harga" value="${data.harga ? formatCurrency(data.harga) : '0'}"></td>
            <td class="px-4 py-2"><input type="text" class="row-ket" value="${data.ket || ''}"></td>
            <td class="px-4 py-2 text-center"><button type="button" class="remove-row-btn">&times;</button></td>
        `;
        deliveryTbody.appendChild(newRow);
        const hargaInput = newRow.querySelector('.row-harga');
        hargaInput.addEventListener('input', (e) => { const numValue = parseCurrency(e.target.value); if (numValue > 0) e.target.value = formatCurrency(numValue); else e.target.value = ''; updateFormTotals(); });
    };

    const removeRow = (e) => { if (e.target.classList.contains('remove-row-btn')) { e.target.closest('tr').remove(); updateFormTotals(); } };

    const populatePreviewData = () => {
        try {
            document.getElementById('preview-nama-perusahaan').textContent = document.getElementById('nama_perusahaan').value;
            document.getElementById('preview-deskripsi-usaha').textContent = document.getElementById('deskripsi_usaha').value;
            document.getElementById('preview-alamat').textContent = document.getElementById('alamat_perusahaan').value;
            document.getElementById('preview-telepon').textContent = document.getElementById('telepon_perusahaan').value;
            document.getElementById('preview-email').textContent = document.getElementById('email_perusahaan').value;
            document.getElementById('preview-npwp').textContent = document.getElementById('npwp').value;
            document.getElementById('preview-invoice-nomor').textContent = document.getElementById('invoice_nomor').value;

            const tgl = new Date(document.getElementById('invoice_tanggal').value);
            const tglOptions = { day: 'numeric', month: 'numeric', year: 'numeric' };
            const tglFormatted = new Intl.DateTimeFormat('id-ID', tglOptions).format(tgl).replace(/\//g, '-');
            document.getElementById('preview-lokasi-tanggal').textContent = `${document.getElementById('invoice_lokasi').value}, ${tglFormatted}`;

            document.getElementById('preview-kepada').textContent = document.getElementById('invoice_kepada').value;
            document.getElementById('preview-metode-pembayaran').textContent = document.getElementById('metode_pembayaran').value;
            document.getElementById('preview-bank-mandiri').textContent = document.getElementById('bank_mandiri').value;
            document.getElementById('preview-bank-bca').textContent = document.getElementById('bank_bca').value;
            document.getElementById('preview-tanda-tangan').textContent = document.getElementById('tanda_tangan').value;

            previewTbody.innerHTML = '';
            const rows = deliveryTbody.querySelectorAll('tr');
            rows.forEach((row, index) => {
                const tanggal = row.querySelector('.row-tanggal').value;
                const noMobil = row.querySelector('.row-no-mobil').value;
                const noContainer = row.querySelector('.row-no-container').value;
                const size = row.querySelector('.row-size').value;
                const tujuan = row.querySelector('.row-tujuan').value;
                const harga = parseCurrency(row.querySelector('.row-harga').value) || 0;
                const ket = row.querySelector('.row-ket').value;
                let tglTabel = '';
                if (tanggal) { const tglItem = new Date(tanggal); tglTabel = new Intl.DateTimeFormat('id-ID', { day:'2-digit', month:'2-digit', year:'numeric' }).format(tglItem); }
                const previewRow = document.createElement('tr');
                previewRow.innerHTML = `
                    <td class="border border-black px-2 py-1 text-center">${index + 1}</td>
                    <td class="border border-black px-2 py-1 text-center">${tglTabel}</td>
                    <td class="border border-black px-2 py-1 text-center">${noMobil}</td>
                    <td class="border border-black px-2 py-1 text-center">${noContainer}</td>
                    <td class="border border-black px-2 py-1 text-center">${size}</td>
                    <td class="border border-black px-2 py-1 text-left">${tujuan}</td>
                    <td class="border border-black px-2 py-1 text-right">Rp ${formatCurrency(harga)}</td>
                    <td class="border border-black px-2 py-1 text-center">${ket}</td>
                `;
                previewTbody.appendChild(previewRow);
            });
        } catch (err) { console.error('Gagal mengisi data preview', err); }
    };

    const generatePreview = (e) => {
        if (e && e.preventDefault) e.preventDefault();
        populatePreviewData();
        try {
            formPage.classList.add('opacity-0','-translate-y-4');
            setTimeout(() => { formPage.classList.add('hidden'); previewPage.classList.remove('hidden'); window.scrollTo(0,0); }, 300);
        } catch (err) { console.error('Gagal menampilkan preview', err); }
    };

    const downloadPDF = () => {
        const { jsPDF } = window.jspdf;
        const captureElement = document.getElementById('invoice-preview');
        const invoiceNum = document.getElementById('invoice_nomor').value || 'faktur';
        const filename = `invoice_${invoiceNum.replace(/[\/\\?%*:|"<>]/g,'-')}.pdf`;
        const originalBtnText = downloadBtn && downloadBtn.innerHTML ? downloadBtn.innerHTML : null;
        if (downloadBtn && downloadBtn.innerHTML !== undefined) { downloadBtn.innerHTML = 'Memproses PDF...'; downloadBtn.disabled = true; }
        html2canvas(captureElement, { scale:3, useCORS:true }).then(canvas => {
            const imgData = canvas.toDataURL('image/png');
            const pdf = new jsPDF('p','mm','a4');
            const pdfWidth = pdf.internal.pageSize.getWidth(); const pdfHeight = pdf.internal.pageSize.getHeight();
            const ratio = canvas.height / canvas.width; const imgHeight = pdfWidth * ratio; let heightLeft = imgHeight; let position = 0;
            pdf.addImage(imgData,'PNG',0,position,pdfWidth,imgHeight); heightLeft -= pdfHeight;
            while (heightLeft > 0) { position = heightLeft - imgHeight; pdf.addPage(); pdf.addImage(imgData,'PNG',0,position,pdfWidth,imgHeight); heightLeft -= pdfHeight; }
            pdf.save(filename); downloadBtn.innerHTML = originalBtnText; downloadBtn.disabled = false;
        }).catch(err => { console.error('Gagal membuat PDF:', err); downloadBtn.innerHTML = originalBtnText; downloadBtn.disabled = false; });
    };

    // Wire direct generate+download button
    const generateDownloadBtn = document.getElementById('generate-download-btn');
    if (generateDownloadBtn) {
        generateDownloadBtn.addEventListener('click', async (e) => {
            e.preventDefault();
            generateDownloadBtn.disabled = true; const origText = generateDownloadBtn.innerHTML; generateDownloadBtn.innerHTML = 'Memproses...';
            try {
                populatePreviewData();
                // ensure preview is visible so html2canvas captures correct styles/layout
                formPage.classList.add('opacity-0','-translate-y-4');
                formPage.classList.add('hidden'); previewPage.classList.remove('hidden'); window.scrollTo(0,0);
                // allow time for layout
                await new Promise(r => setTimeout(r, 250));
                downloadPDF();
            } catch (err) { console.error('Gagal generate+download:', err); }
            generateDownloadBtn.disabled = false; generateDownloadBtn.innerHTML = origText;
        });
    }

    invoiceForm.addEventListener('submit', generatePreview);
    addRowBtn.addEventListener('click', () => addRow());
    deliveryTbody.addEventListener('click', removeRow);
    deliveryTbody.addEventListener('input', (e) => { if (e.target.classList.contains('row-harga')) updateFormTotals(); });
    document.getElementById('invoice_tanggal').valueAsDate = new Date();
    addRow({ tanggal: '2025-10-13', no_mobil: 'B 9834 TEH', no_container: 'SPNU 3047780', size: '20', tujuan: 'Gunung sindur', harga: 2000000 });
    addRow({ tanggal: '2025-10-13', no_mobil: 'B 9784 QZ', no_container: 'SPNU 3171408', size: '20', tujuan: 'Gunung sindur', harga: 2000000 });
    addRow({ tanggal: '2025-10-13', no_mobil: 'B 9574 TEH', no_container: 'SPNU 3131513', size: '20', tujuan: 'Gunung sindur', harga: 2000000 });
    updateFormTotals();
});
</script>
