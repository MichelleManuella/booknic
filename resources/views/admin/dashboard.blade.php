@extends('layouts.admin')

@section('title', 'Dashboard Admin')

@section('content')
<!-- STATS GRID -->
<div style="display: grid; grid-template-columns: repeat(4, 1fr); gap: 16px; margin-bottom: 28px;">
    <div style="background: white; border-radius: 14px; border: 1px solid #cdddb8; padding: 22px;">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
            <div style="width: 44px; height: 44px; background: rgba(91,126,60,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px;">👥</div>
        </div>
        <div style="font-family: 'Playfair Display', serif; font-size: 30px; color: #2a3d1e; margin-bottom: 4px;">{{ number_format($totalUsers) }}</div>
        <div style="font-size: 13px; color: #7a8c6e;">Total Pengguna</div>
    </div>
    
    <div style="background: white; border-radius: 14px; border: 1px solid #cdddb8; padding: 22px;">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
            <div style="width: 44px; height: 44px; background: rgba(162,203,139,0.2); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px;">📖</div>
        </div>
        <div style="font-family: 'Playfair Display', serif; font-size: 30px; color: #2a3d1e; margin-bottom: 4px;">{{ number_format($totalBuku) }}</div>
        <div style="font-size: 13px; color: #7a8c6e;">Total Buku</div>
    </div>
    
    <div style="background: white; border-radius: 14px; border: 1px solid #cdddb8; padding: 22px;">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
            <div style="width: 44px; height: 44px; background: rgba(232,245,189,0.8); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px;">📚</div>
        </div>
        <div style="font-family: 'Playfair Display', serif; font-size: 30px; color: #2a3d1e; margin-bottom: 4px;">{{ number_format($totalSedangDipinjam) }}</div>
        <div style="font-size: 13px; color: #7a8c6e;">Sedang Dipinjam</div>
    </div>
    
    <div style="background: white; border-radius: 14px; border: 1px solid #cdddb8; padding: 22px;">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 16px;">
            <div style="width: 44px; height: 44px; background: rgba(196,69,69,0.1); border-radius: 12px; display: flex; align-items: center; justify-content: center; font-size: 20px;">💰</div>
        </div>
        <div style="font-family: 'Playfair Display', serif; font-size: 30px; color: #2a3d1e; margin-bottom: 4px;">Rp {{ number_format($totalDendaMenunggu, 0, ',', '.') }}</div>
        <div style="font-size: 13px; color: #7a8c6e;">Denda Menunggu</div>
    </div>
</div>

<!-- BOTTOM GRID (2 KOLOM) -->
<div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px;">
    
    <!-- AKTIVITAS TERBARU -->
    <div style="background: white; border-radius: 14px; border: 1px solid #cdddb8; overflow: hidden;">
        <div style="padding: 20px 22px 0; display: flex; justify-content: space-between; margin-bottom: 18px;">
            <div style="font-family: 'Playfair Display', serif; font-size: 18px; color: #2a3d1e;">Aktivitas Terbaru</div>
            <a href="#" style="font-size: 12px; color: #5B7E3C; text-decoration: none;">Lihat semua →</a>
        </div>
        <div style="padding: 0 22px 22px;">
            @forelse($aktivitas as $item)
            <div style="display: flex; align-items: center; gap: 14px; padding: 12px 0; border-bottom: 1px solid #f0f7e4;">
                <div style="width: 36px; height: 36px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-size: 16px; background: rgba(91,126,60,0.1);">
                    {{ $item->icon ?? '📝' }}
                </div>
                <div style="flex: 1;">
                    <h4 style="font-size: 14px; font-weight: 500;">{{ $item->action }}</h4>
                    <p style="font-size: 12px; color: #7a8c6e; margin-top: 2px;">{{ $item->description }}</p>
                </div>
                <div style="font-size: 11px; color: #7a8c6e;">{{ $item->created_at->diffForHumans() }}</div>
            </div>
            @empty
            <div style="text-align: center; padding: 40px; color: #999;">Belum ada aktivitas</div>
            @endforelse
        </div>
    </div>
    
    <!-- REKOMENDASI BUKU -->
    <div style="background: white; border-radius: 14px; border: 1px solid #cdddb8; overflow: hidden;">
        <div style="padding: 20px 22px 0; display: flex; justify-content: space-between; margin-bottom: 18px;">
            <div style="font-family: 'Playfair Display', serif; font-size: 18px; color: #2a3d1e;">Rekomendasi Buku</div>
            <a href="{{ route('admin.buku.index') }}" style="font-size: 12px; color: #5B7E3C; text-decoration: none;">Lihat semua →</a>
        </div>
        <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px; padding: 0 22px 22px;">
            @foreach($rekomendasiBuku as $buku)
            <a href="{{ route('admin.buku.index') }}" style="border: 1.5px solid #cdddb8; border-radius: 10px; padding: 12px; text-decoration: none; display: block;">
                <div style="font-size: 13px; font-weight: 600; color: #2a3d1e; margin-bottom: 4px;">{{ Str::limit($buku->judul, 30) }}</div>
                <div style="font-size: 11px; color: #7a8c6e;">{{ $buku->penulis }}</div>
                <span style="display: inline-block; background: #5B7E3C; color: white; font-size: 10px; padding: 2px 8px; border-radius: 12px; margin-top: 8px;">
                    @if($loop->index < 2) 🔥 Populer @else 🆕 Baru @endif
                </span>
            </a>
            @endforeach
        </div>
    </div>
</div>
@endsection