@extends('layouts.app')

@section('title','Generator Faktur PDF')

@push('head')
    <style>
        @media print { #controls, #form-page { display: none !important; } #preview-page { display:block !important; margin:0; box-shadow:none; border:none; } body{margin:0;padding:0} }
        #invoice-preview { width:210mm; min-height:297mm; box-sizing:border-box; font-family: 'Times New Roman', Times, serif; color:#000 }
    </style>
@endpush

@section('content')
    <div id="form-page" class="min-h-screen p-4 sm:p-8 transition-all duration-300">
        <div class="max-w-5xl mx-auto bg-white p-6 sm:p-10 rounded-2xl shadow-xl">
            <h1 class="text-3xl font-bold text-gray-800 mb-2">Generator Faktur PDF</h1>
            <p class="text-gray-600 mb-8">Isi data di bawah untuk membuat faktur PDF secara otomatis.</p>
            <form id="invoice-form" class="space-y-8">
                @include('invoices._form')
            </form>
        </div>
    </div>

    <div id="preview-page" class="hidden min-h-screen p-4 sm:p-8 transition-all duration-300">
        <div id="controls" class="max-w-[210mm] mx-auto mb-6 flex flex-col sm:flex-row justify-between gap-4">
            <button id="back-btn" class="w-full sm:w-auto px-6 py-3 bg-gray-600 text-white rounded-lg">&larr; Kembali ke Form</button>
            <button id="download-btn" class="w-full sm:w-auto px-6 py-3 bg-red-600 text-white rounded-lg">&#x2B07; Download PDF</button>
        </div>
        <div id="invoice-preview" class="bg-white p-16 shadow-2xl mx-auto border border-gray-200 text-black">
            @include('invoices._preview')
        </div>
    </div>
@endsection

@push('scripts')
    @include('invoices._scripts')
@endpush
