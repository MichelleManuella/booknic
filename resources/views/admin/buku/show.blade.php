@extends('layouts.admin')

@section('title', 'Detail Buku')

@section('content')
    <div
        style="display: flex; justify-content: space-between; align-items: center; gap: 16px; margin-bottom: 24px; flex-wrap: wrap;">
        <div>
            <h3 style="font-family: 'Playfair Display', serif; font-size: 28px; color: #2a3d1e; margin-bottom: 6px;">
                {{ $buku->judul }}</h3>
            <p style="color: #7a8c6e; line-height: 1.7;">Detail buku dengan tampilan yang lebih besar untuk cover dan
                sinopsis.</p>
        </div>
        <div style="display: flex; gap: 10px; flex-wrap: wrap;">
            <a href="{{ route('admin.buku.index') }}"
                style="background: white; color: #2a3d1e; border: 1px solid #cdddb8; padding: 10px 14px; border-radius: 10px; text-decoration: none; font-weight: 600;">←
                Kembali</a>
            <a href="{{ route('admin.buku.edit', $buku->id) }}"
                style="background: #5B7E3C; color: white; padding: 10px 14px; border-radius: 10px; text-decoration: none; font-weight: 600;">Edit
                Buku</a>
        </div>
    </div>

    <div style="display: grid; grid-template-columns: minmax(280px, 380px) minmax(0, 1fr); gap: 24px; align-items: start;">
        <div
            style="background: white; border: 1px solid #cdddb8; border-radius: 24px; padding: 20px; box-shadow: 0 12px 30px rgba(91,126,60,0.08); position: sticky; top: 96px;">
            <div
                style="min-height: 520px; border-radius: 18px; background: linear-gradient(180deg, #edf4db 0%, #fafcf4 100%); border: 1px solid #cdddb8; padding: 18px; display: flex; align-items: center; justify-content: center;">
                @if ($coverUrl = $buku->cover_url)
                    <img src="{{ $coverUrl }}" alt="Cover {{ $buku->judul }}" loading="lazy" decoding="async"
                        style="width: 100%; height: 100%; max-height: 560px; object-fit: contain; border-radius: 12px;">
                @else
                    <div style="font-size: 96px; color: #5B7E3C;">📖</div>
                @endif
            </div>
        </div>

        <div
            style="background: white; border: 1px solid #cdddb8; border-radius: 24px; padding: 28px; box-shadow: 0 12px 30px rgba(91,126,60,0.08);">
            <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-bottom: 18px;">
                <span
                    style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 12px; border-radius: 999px; background: rgba(91,126,60,0.1); color: #5B7E3C; font-size: 13px; font-weight: 600;">{{ $buku->kategori->nama ?? 'Umum' }}</span>
                <span
                    style="display: inline-flex; align-items: center; gap: 8px; padding: 8px 12px; border-radius: 999px; background: rgba(122,140,110,0.1); color: #7a8c6e; font-size: 13px; font-weight: 600;">Stok:
                    {{ $buku->stok_tersedia }}/{{ $buku->stok }}</span>
            </div>

            <div style="display: grid; grid-template-columns: repeat(2, minmax(0, 1fr)); gap: 12px; margin-bottom: 24px;">
                <div style="background: #fafcf4; border: 1px solid #cdddb8; border-radius: 16px; padding: 14px 16px;">
                    <span
                        style="display: block; font-size: 11px; text-transform: uppercase; letter-spacing: 1.4px; color: #7a8c6e; margin-bottom: 6px;">Penulis</span>
                    <div style="font-size: 16px; color: #2a3d1e; font-weight: 600;">{{ $buku->penulis }}</div>
                </div>
                <div style="background: #fafcf4; border: 1px solid #cdddb8; border-radius: 16px; padding: 14px 16px;">
                    <span
                        style="display: block; font-size: 11px; text-transform: uppercase; letter-spacing: 1.4px; color: #7a8c6e; margin-bottom: 6px;">Penerbit</span>
                    <div style="font-size: 16px; color: #2a3d1e; font-weight: 600;">{{ $buku->penerbit ?? '-' }}</div>
                </div>
                <div style="background: #fafcf4; border: 1px solid #cdddb8; border-radius: 16px; padding: 14px 16px;">
                    <span
                        style="display: block; font-size: 11px; text-transform: uppercase; letter-spacing: 1.4px; color: #7a8c6e; margin-bottom: 6px;">Kategori</span>
                    <div style="font-size: 16px; color: #2a3d1e; font-weight: 600;">{{ $buku->kategori->nama ?? 'Umum' }}
                    </div>
                </div>
                <div style="background: #fafcf4; border: 1px solid #cdddb8; border-radius: 16px; padding: 14px 16px;">
                    <span
                        style="display: block; font-size: 11px; text-transform: uppercase; letter-spacing: 1.4px; color: #7a8c6e; margin-bottom: 6px;">Status</span>
                    <div style="font-size: 16px; color: #2a3d1e; font-weight: 600;">
                        {{ $buku->stok_tersedia > 0 ? 'Tersedia' : 'Habis' }}</div>
                </div>
            </div>

            <div style="font-family: 'Playfair Display', serif; font-size: 20px; color: #2a3d1e; margin-bottom: 10px;">
                Sinopsis</div>
            <div
                style="background: linear-gradient(180deg, #fafcf4 0%, #ffffff 100%); border: 1px solid #cdddb8; border-radius: 20px; padding: 20px; line-height: 1.9; color: #2a3d1e; white-space: pre-line;">
                {{ $buku->deskripsi ?: 'Belum ada sinopsis untuk buku ini.' }}
            </div>
        </div>
    </div>
@endsection
