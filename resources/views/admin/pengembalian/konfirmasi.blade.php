@extends('layouts.admin')

@section('title', 'Konfirmasi Pengembalian')

@section('content')
<div style="max-width: 700px; margin: 0 auto;">
    <div style="background: white; border-radius: 14px; border: 1px solid #cdddb8; padding: 24px;">
        <h3 style="margin-bottom: 20px;">📋 Konfirmasi Pengembalian</h3>
        
        <div style="background: #f5fbe8; padding: 16px; border-radius: 10px; margin-bottom: 20px;">
            <p><strong>Peminjam:</strong> {{ $peminjaman->user->name }}</p>
            <p><strong>Email:</strong> {{ $peminjaman->user->email }}</p>
            <p><strong>Buku:</strong> {{ $peminjaman->buku->judul }}</p>
            <p><strong>Jumlah:</strong> {{ $peminjaman->jumlah }}</p>
            <p><strong>Tanggal Pinjam:</strong> {{ date('d/m/Y', strtotime($peminjaman->tanggal_pinjam)) }}</p>
            <p><strong>Rencana Kembali:</strong> {{ date('d/m/Y', strtotime($peminjaman->tanggal_kembali_rencana)) }}</p>
            <p><strong>Kondisi yang dilaporkan:</strong> 
                @if($peminjaman->kondisi_buku == 'baik') ✅ Baik
                @elseif($peminjaman->kondisi_buku == 'rusak_ringan') ⚠️ Rusak Ringan
                @elseif($peminjaman->kondisi_buku == 'rusak_berat') ❌ Rusak Berat
                @elseif($peminjaman->kondisi_buku == 'hilang') 🚫 Hilang
                @endif
            </p>
            <p><strong>Keterangan:</strong> {{ $peminjaman->keterangan_pengembalian ?? '-' }}</p>
        </div>
        
        <form method="POST" action="{{ route('admin.pengembalian.proses', $peminjaman->id) }}">
            @csrf
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Status Pengembalian *</label>
                <select name="status_pengembalian" id="status_pengembalian" required style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
                    <option value="">Pilih status</option>
                    <option value="diterima">✅ Diterima (Buku dikembalikan)</option>
                    <option value="ditolak">❌ Ditolak (Ajukan ulang)</option>
                </select>
            </div>
            
            <div id="form_diterima" style="display: none;">
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Kondisi Buku (Setelah Dicek) *</label>
                    <select name="kondisi_buku" id="kondisi_buku" required style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
                        <option value="">Pilih kondisi</option>
                        <option value="baik">✅ Baik</option>
                        <option value="rusak_ringan">⚠️ Rusak Ringan</option>
                        <option value="rusak_berat">❌ Rusak Berat</option>
                        <option value="hilang">🚫 Hilang</option>
                    </select>
                </div>
                
                <div style="margin-bottom: 20px;">
                    <label style="display: block; margin-bottom: 8px; font-weight: 500;">Tanggal Kembali Aktual *</label>
                    <input type="date" name="tanggal_kembali" id="tanggal_kembali" value="{{ date('Y-m-d') }}" required style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
                </div>
                
                <div style="border-top: 2px solid #cdddb8; padding-top: 20px; margin-top: 10px;">
                    <h4 style="margin-bottom: 15px;">💰 Informasi Denda</h4>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Denda (Rp)</label>
                        <input type="number" name="denda_nominal" id="denda_nominal" value="0" style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;">
                        <small id="denda_info" style="color: #666;"></small>
                    </div>
                    
                    <div style="margin-bottom: 15px;">
                        <label style="display: block; margin-bottom: 8px; font-weight: 500;">Keterangan Denda</label>
                        <textarea name="denda_keterangan" rows="2" style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;" placeholder="Contoh: Buku rusak, Telat 5 hari, dll"></textarea>
                    </div>
                </div>
            </div>
            
            <div style="margin-bottom: 20px;">
                <label style="display: block; margin-bottom: 8px; font-weight: 500;">Catatan Admin</label>
                <textarea name="catatan" rows="3" style="width: 100%; padding: 10px; border: 1px solid #cdddb8; border-radius: 8px;" placeholder="Catatan untuk peminjam..."></textarea>
            </div>
            
            <div style="display: flex; gap: 12px;">
                <button type="submit" style="background: #5B7E3C; color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer;">Simpan Konfirmasi</button>
                <a href="{{ route('admin.pengembalian.index') }}" style="background: #6c757d; color: white; padding: 12px 24px; text-decoration: none; border-radius: 8px;">Kembali</a>
            </div>
        </form>
    </div>
</div>

<script>
    const statusSelect = document.getElementById('status_pengembalian');
    const formDiterima = document.getElementById('form_diterima');
    const dendaInput = document.getElementById('denda_nominal');
    const dendaInfo = document.getElementById('denda_info');
    const tglKembaliInput = document.getElementById('tanggal_kembali');
    const tglRencana = '{{ $peminjaman->tanggal_kembali_rencana }}';
    
    statusSelect.addEventListener('change', function() {
        if (this.value === 'diterima') {
            formDiterima.style.display = 'block';
            hitungDenda();
        } else {
            formDiterima.style.display = 'none';
        }
    });
    
    tglKembaliInput.addEventListener('change', function() {
        hitungDenda();
    });
    
    function hitungDenda() {
        const tglKembali = new Date(tglKembaliInput.value);
        const rencana = new Date(tglRencana);
        const selisihHari = Math.ceil((tglKembali - rencana) / (1000 * 60 * 60 * 24));
        
        if (selisihHari > 0) {
            const dendaOtomatis = selisihHari * 5000;
            dendaInput.value = dendaOtomatis;
            dendaInfo.innerHTML = `⚠️ Terlambat ${selisihHari} hari × Rp5.000 = Rp${dendaOtomatis.toLocaleString()}`;
        } else {
            dendaInput.value = 0;
            dendaInfo.innerHTML = '✅ Tidak terlambat';
        }
    }
</script>
@endsection