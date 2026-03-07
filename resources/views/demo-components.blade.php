@extends('layouts.app')

@section('page_title', 'Demo Komponen')

@section('content')
<div class="anim">
    <div style="margin-bottom: 24px;">
        <h1 style="font-size: 22px; font-weight: 800; letter-spacing: -0.03em;">Demo Komponen</h1>
        <p style="color: var(--muted); font-size: 14px; margin-top: 4px;">Menguji komponen Blade yang telah disempurnakan dan dapat digunakan kembali.</p>
    </div>

    <!-- Modals Section -->
    <div class="card" style="padding: 22px; margin-bottom: 20px;">
        <div style="font-size: 15px; font-weight: 700; margin-bottom: 16px;">Modal Standar (Z-index Tinggi)</div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button @click="$dispatch('open-modal-demo')" class="btn btn-primary">Buka Modal Standar</button>
            <button @click="$dispatch('open-modal-large')" class="btn btn-secondary">Buka Modal Besar</button>
        </div>
    </div>
</div>
<x-modal id="demo" title="Konfirmasi Tindakan">
    <p style="font-size: 14px; color: var(--muted); line-height: 1.6;">Apakah Anda yakin ingin melakukan tindakan ini? Operasi ini tidak dapat dibatalkan dengan mudah.</p>
    <x-slot name="footer">
        <button @click="$dispatch('close-modal-demo')" class="btn btn-secondary">Batal</button>
        <button @click="showToast('success', 'Tindakan berhasil dikonfirmasi!'); $dispatch('close-modal-demo')" class="btn btn-primary">Konfirmasi</button>
    </x-slot>
</x-modal>
<x-modal id="large" title="Laporan Detil" size="lg">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
        <div style="padding: 16px; background: var(--bg); border-radius: 12px; border: 1px solid var(--border);">
            <div style="font-weight: 700; font-size: 13px; margin-bottom: 6px;">Pertumbuhan Pendapatan</div>
            <div style="font-size: 20px; font-weight: 800; color: #16a34a;">+24.5%</div>
        </div>
        <div style="padding: 16px; background: var(--bg); border-radius: 12px; border: 1px solid var(--border);">
            <div style="font-weight: 700; font-size: 13px; margin-bottom: 6px;">Pelanggan Baru</div>
            <div style="font-size: 20px; font-weight: 800; color: #2563eb;">1,240</div>
        </div>
    </div>
    <p style="font-size: 14px; color: var(--muted); line-height: 1.6; margin-top: 16px;">
        Laporan menunjukkan tren kenaikan yang kuat baik dalam pendapatan maupun metrik akuisisi pelanggan untuk kuartal ini.
    </p>
</x-modal>
@endsection
