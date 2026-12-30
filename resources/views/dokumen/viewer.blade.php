<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="robots" content="noindex, nofollow">
    <title>{{ $document->jenis_dokumen }} · HRIS Kopkar</title>
    <style>
        * { box-sizing: border-box; }
        html, body { margin: 0; min-height: 100%; font-family: Inter, ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", sans-serif; color: #172b22; background: #edf2ef; }
        .topbar { position: sticky; top: 0; z-index: 5; display: flex; align-items: center; justify-content: space-between; gap: 16px; min-height: 72px; padding: 12px clamp(16px, 3vw, 36px); border-bottom: 1px solid #dce7df; background: rgba(255,255,255,.96); box-shadow: 0 4px 18px rgba(15, 23, 42, .045); }
        .brand { display: flex; min-width: 0; align-items: center; gap: 12px; }
        .brand-mark { display: grid; width: 42px; height: 42px; flex: 0 0 auto; place-items: center; border-radius: 13px; background: #e7f4eb; color: #0b5e35; font-size: 20px; font-weight: 800; }
        .eyebrow { margin: 0 0 3px; color: #718078; font-size: 10px; font-weight: 800; letter-spacing: .12em; text-transform: uppercase; }
        h1 { overflow: hidden; margin: 0; color: #123b29; font-size: 16px; font-weight: 750; text-overflow: ellipsis; white-space: nowrap; }
        .filename { overflow: hidden; max-width: min(52vw, 560px); margin: 4px 0 0; color: #738078; font-size: 11px; text-overflow: ellipsis; white-space: nowrap; }
        .actions { display: flex; flex: 0 0 auto; align-items: center; gap: 8px; }
        .btn { display: inline-flex; min-height: 40px; align-items: center; justify-content: center; gap: 7px; padding: 0 13px; border: 1px solid #d9e4dd; border-radius: 11px; background: #fff; color: #365244; font-size: 12px; font-weight: 700; text-decoration: none; white-space: nowrap; }
        .btn-primary { border-color: #0b5e35; background: #0b5e35; color: #fff; }
        .workspace { display: grid; grid-template-columns: minmax(220px, 280px) minmax(0, 1fr); gap: 18px; width: min(1500px, 100%); min-height: calc(100vh - 72px); margin: 0 auto; padding: 22px clamp(14px, 2.5vw, 32px) 28px; }
        .details { align-self: start; overflow: hidden; border: 1px solid #dfe8e2; border-radius: 16px; background: #fff; box-shadow: 0 4px 16px rgba(15, 23, 42, .035); }
        .details-head { padding: 18px; border-bottom: 1px solid #edf1ee; }
        .details-head p { margin: 0; color: #7a8980; font-size: 11px; font-weight: 700; letter-spacing: .08em; text-transform: uppercase; }
        .details-head h2 { margin: 7px 0 0; color: #173e2c; font-size: 16px; }
        .meta { display: grid; gap: 15px; padding: 18px; }
        .meta-label { display: block; margin-bottom: 4px; color: #849188; font-size: 10px; font-weight: 750; letter-spacing: .07em; text-transform: uppercase; }
        .meta-value { overflow-wrap: anywhere; color: #33483c; font-size: 12px; font-weight: 600; line-height: 1.5; }
        .viewer { display: flex; min-width: 0; min-height: calc(100vh - 116px); flex-direction: column; overflow: hidden; border: 1px solid #dce5df; border-radius: 16px; background: #dfe6e1; box-shadow: 0 8px 26px rgba(15, 23, 42, .07); }
        .viewer-bar { display: flex; min-height: 48px; align-items: center; justify-content: space-between; gap: 12px; padding: 0 16px; border-bottom: 1px solid #d5dfd8; background: #f9fbfa; color: #5d6f64; font-size: 11px; font-weight: 700; }
        .viewer-frame { display: block; width: 100%; min-height: calc(100vh - 166px); flex: 1; border: 0; background: #cbd5cf; }
        @media (max-width: 760px) {
            .topbar { min-height: 64px; padding: 10px 12px; }
            .brand-mark { width: 36px; height: 36px; border-radius: 11px; font-size: 17px; }
            h1 { font-size: 14px; }
            .eyebrow { font-size: 9px; }
            .filename { max-width: 44vw; font-size: 10px; }
            .btn { width: auto; min-height: 40px; padding: 0 11px; font-size: 11px; }
            .btn span { font-size: 16px; }
            .workspace { display: flex; min-height: calc(100vh - 64px); flex-direction: column; gap: 12px; padding: 12px; }
            .details { display: none; }
            .viewer { min-height: calc(100vh - 88px); border-radius: 12px; }
            .viewer-bar { min-height: 40px; padding: 0 12px; }
            .viewer-frame { min-height: calc(100vh - 128px); }
        }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="brand">
            <div class="brand-mark">H</div>
            <div style="min-width:0">
                <p class="eyebrow">HRIS Kopkar · Dokumen Privat</p>
                <h1>{{ $document->jenis_dokumen }}</h1>
                <p class="filename">{{ $document->file_name }}</p>
            </div>
        </div>
        <nav class="actions" aria-label="Aksi dokumen">
            <a class="btn" href="{{ $previewUrl }}" target="_blank" rel="noopener" title="Buka PDF langsung di tab baru"><span aria-hidden="true">↗</span>Buka PDF</a>
            <a class="btn btn-primary" href="{{ $downloadUrl }}"><span aria-hidden="true">↓</span>Unduh</a>
        </nav>
    </header>
    <main class="workspace">
        <aside class="details">
            <div class="details-head"><p>Informasi dokumen</p><h2>{{ $document->jenis_dokumen }}</h2></div>
            <div class="meta">
                <div><span class="meta-label">Nama file</span><div class="meta-value">{{ $document->file_name }}</div></div>
                <div><span class="meta-label">Kategori</span><div class="meta-value">{{ $document->kategori }}</div></div>
                <div><span class="meta-label">Status</span><div class="meta-value">{{ $document->status }}</div></div>
                @if($document->nomor_dokumen)<div><span class="meta-label">Nomor dokumen</span><div class="meta-value">{{ $document->nomor_dokumen }}</div></div>@endif
                @if($document->tanggal_dokumen)<div><span class="meta-label">Tanggal dokumen</span><div class="meta-value">{{ $document->tanggal_dokumen->format('d/m/Y') }}</div></div>@endif
                <div><span class="meta-label">Diunggah</span><div class="meta-value">{{ $document->created_at?->format('d/m/Y H:i') ?? '—' }}</div></div>
                @if($document->keterangan)<div><span class="meta-label">Keterangan</span><div class="meta-value">{{ $document->keterangan }}</div></div>@endif
            </div>
        </aside>
        <section class="viewer" aria-label="Pratinjau PDF">
            <div class="viewer-bar"><span>Pratinjau dokumen</span><span>PDF · Privat</span></div>
            <iframe class="viewer-frame" src="{{ $previewUrl }}#toolbar=1&navpanes=1&view=FitH" title="Pratinjau {{ $document->jenis_dokumen }}"></iframe>
        </section>
    </main>
</body>
</html>
