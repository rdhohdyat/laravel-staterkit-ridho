@extends('layouts.app')

@section('page_title', 'Demo Komponen')

@section('content')
<div x-data="{
    showToast(type, message) {
        window.dispatchEvent(new CustomEvent('notify', { detail: { type, message } }));
    }
}">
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
    
    <x-modal id="demo" title="Konfirmasi Tindakan">
        <p style="font-size: 14px; color: var(--muted); line-height: 1.6;">Apakah Anda yakin ingin melakukan tindakan ini? Operasi ini tidak dapat dibatalkan dengan mudah.</p>
        <x-slot name="footer">
            <button @click="$dispatch('close-modal-demo')" class="btn btn-secondary">Batal</button>
            <button @click="showToast('success', 'Tindakan berhasil dikonfirmasi!'); $dispatch('close-modal-demo')" class="btn btn-primary">Konfirmasi</button>
        </x-slot>
    </x-modal>
    
    <x-modal id="large" title="Laporan Detil" size="lg">
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 16px;">
            <div style="padding: 16px; background: #f9fafb; border-radius: 12px; border: 1px solid var(--border);">
                <div style="font-weight: 700; font-size: 13px; margin-bottom: 6px;">Pertumbuhan Pendapatan</div>
                <div style="font-size: 20px; font-weight: 800; color: #16a34a;">+24.5%</div>
            </div>
            <div style="padding: 16px; background: #f9fafb; border-radius: 12px; border: 1px solid var(--border);">
                <div style="font-weight: 700; font-size: 13px; margin-bottom: 6px;">Pelanggan Baru</div>
                <div style="font-size: 20px; font-weight: 800; color: #2563eb;">1,240</div>
            </div>
        </div>
        <p style="font-size: 14px; color: var(--muted); line-height: 1.6; margin-top: 16px;">
            Laporan menunjukkan tren kenaikan yang kuat baik dalam pendapatan maupun metrik akuisisi pelanggan untuk kuartal ini.
        </p>
    </x-modal>

    <!-- Modal Alerts Section -->
    <div class="card" style="padding: 22px; margin-bottom: 20px;">
        <div style="font-size: 15px; font-weight: 700; margin-bottom: 16px;">Modal Alert (Gaya Pop-up)</div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button @click="$dispatch('open-alert-success')" class="btn btn-success">Alert Berhasil</button>
            <button @click="$dispatch('open-alert-error')" class="btn btn-danger">Alert Gagal</button>
            <button @click="$dispatch('open-alert-warning')" class="btn btn-warning">Alert Peringatan</button>
            <button @click="$dispatch('open-alert-confirm')" class="btn btn-primary">Konfirmasi Hapus</button>
        </div>
    </div>

    <!-- Toasts Section -->
    <div class="card" style="padding: 22px; margin-bottom: 20px;">
        <div style="font-size: 15px; font-weight: 700; margin-bottom: 16px;">Toast (Kanan-Atas)</div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <button @click="showToast('info', 'Lihat fitur terbaru kami!')" class="btn btn-secondary">Toast Info</button>
            <button @click="showToast('success', 'Perubahan berhasil disimpan!')" class="btn btn-success">Toast Berhasil</button>
            <button @click="showToast('warning', 'Sesi Anda akan segera habis!')" class="btn btn-warning">Toast Peringatan</button>
            <button @click="showToast('error', 'Gagal memuat data!')" class="btn btn-danger">Toast Gagal</button>
        </div>
    </div>

    <x-toast type="info" />
    <x-toast type="success" />
    <x-toast type="warning" />
    <x-toast type="error" />

    <x-modal-alert id="success" type="success" title="Berhasil!">
        Proyek Anda telah berhasil dideploy ke produksi.
    </x-modal-alert>

    <x-modal-alert id="error" type="error" title="Oops! Ada yang salah">
        Kami mengalami kesalahan saat memproses permintaan Anda. Silakan periksa koneksi internet Anda dan coba lagi.
    </x-modal-alert>

    <x-modal-alert id="warning" type="warning" title="Informasi Tidak Lengkap">
        Beberapa kolom masih kosong. Silakan lengkapi sebelum melanjutkan ke langkah berikutnya.
    </x-modal-alert>

    <x-modal-alert id="confirm" type="error" title="Hapus Pengguna?">
        <p>Anda akan menghapus <strong>John Doe</strong>. Tindakan ini bersifat permanen dan tidak dapat dibatalkan.</p>
        <x-slot name="actions">
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 10px; width: 100%;">
                <button @click="$dispatch('close-alert-confirm')" class="btn btn-secondary" style="justify-content: center;">Tidak, simpan saja</button>
                <button @click="showToast('success', 'Pengguna berhasil dihapus.'); $dispatch('close-alert-confirm')" class="btn btn-danger" style="justify-content: center;">Ya, hapus</button>
            </div>
        </x-slot>
    </x-modal-alert>
</div>
@endsection
