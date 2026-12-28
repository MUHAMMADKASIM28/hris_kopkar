@extends('layouts.pengurus')
@php
$titles=['karyawan'=>'Data Karyawan','absensi'=>'Monitoring Absensi','pengajuan'=>'Monitoring Pengajuan','kpi'=>'Monitoring Kinerja (KPI)','laporan'=>'Laporan HR'];
$title=$titles[$type]??'Monitoring';
$inputClass='h-10 w-full rounded-lg border border-slate-300 bg-white px-3 text-sm text-slate-700 shadow-sm focus:border-emerald-600 focus:ring-2 focus:ring-emerald-600/15';
$labelClass='mb-1.5 block text-xs font-bold text-slate-600';
$buttonClass='inline-flex h-10 items-center justify-center gap-2 rounded-lg bg-[#0b5e35] px-4 text-sm font-bold text-white shadow-sm transition-colors hover:bg-[#004424]';
@endphp
@section('title',$title.' - HRIS KOPKAR')
@section('header_title',$title)
@section('header_subtitle','Monitoring Pengurus')
@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 mb-1">
  <div><h1 class="font-['Plus_Jakarta_Sans'] text-2xl font-bold tracking-tight text-slate-900">{{$title}}</h1><p class="mt-1 text-sm text-slate-500">Informasi baca-saja untuk pengawasan Pengurus.</p></div>
  <span class="inline-flex w-fit items-center gap-1.5 rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-bold text-blue-700"><span class="material-symbols-outlined text-base">visibility</span> MODE BACA SAJA</span>
</div>

@if($type==='karyawan')
<div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
  @foreach([['Total Karyawan','total','groups','slate'],['Karyawan Aktif','aktif','person_check','emerald'],['Karyawan Nonaktif','nonaktif','person_off','amber']] as [$label,$key,$icon,$tone])
  <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"><div class="mb-3 flex items-center gap-2"><span class="material-symbols-outlined text-[20px] {{ $tone==='emerald'?'text-emerald-600':($tone==='amber'?'text-amber-600':'text-slate-500') }}">{{$icon}}</span><h3 class="text-sm font-bold text-slate-700">{{$label}}</h3></div><p class="font-['Plus_Jakarta_Sans'] text-3xl font-bold leading-none text-slate-900">{{number_format($stats[$key])}}</p></div>
  @endforeach
</div>
<form method="GET" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
 <div class="mb-3 flex items-center gap-2 border-b border-slate-100 pb-3"><span class="material-symbols-outlined text-[19px] text-[#0b5e35]">filter_alt</span><h2 class="text-sm font-bold text-slate-800">Filter Data Karyawan</h2></div>
 <div class="grid grid-cols-1 gap-3 md:grid-cols-[minmax(0,1fr)_220px_auto] md:items-end">
  <div><label class="{{$labelClass}}">Cari Karyawan</label><input name="q" value="{{request('q')}}" class="{{$inputClass}}" placeholder="Masukkan nama karyawan..."></div>
  <div><label class="{{$labelClass}}">Status Karyawan</label><select name="status" class="{{$inputClass}}"><option value="aktif" @selected(request('status','aktif')==='aktif')>Aktif</option><option value="nonaktif" @selected(request('status')==='nonaktif')>Nonaktif</option></select></div>
  <div class="flex gap-2"><button class="{{$buttonClass}} flex-1 md:flex-none"><span class="material-symbols-outlined text-lg">search</span>Terapkan</button><a href="{{route('pengurus.karyawan.index')}}" class="inline-flex h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-600 hover:bg-slate-50">Reset</a></div>
 </div>
</form>
<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm"><div class="ui-table-scroll overflow-x-auto" data-scroll-hint role="region" aria-label="Tabel monitoring. Geser secara horizontal untuk melihat semua kolom." tabindex="0"><table class="ui-data-table w-full text-sm"><thead class="bg-slate-50"><tr><th class="h-11 px-4 text-left font-semibold text-slate-600">Nama Lengkap</th><th class="h-11 px-4 text-left font-semibold text-slate-600">Jabatan</th><th class="h-11 px-4 text-left font-semibold text-slate-600">Unit Kerja</th><th class="h-11 px-4 text-left font-semibold text-slate-600">Status</th></tr></thead><tbody class="divide-y divide-slate-100">@forelse($rows as $k)<tr class="hover:bg-slate-50"><td class="p-4 font-bold text-slate-800">{{$k->nama_lengkap}}</td><td class="p-4 text-slate-600">{{$k->posisi->nama_posisi??($k->direktorat??'-')}}</td><td class="p-4 text-slate-600">{{$k->unitKerja->nama_unit??'-'}}</td><td class="p-4"><span class="inline-flex rounded-full px-2.5 py-1 text-[11px] font-bold {{$k->is_active?'bg-emerald-50 text-emerald-700':'bg-slate-100 text-slate-600'}}">{{$k->is_active?'Aktif':'Nonaktif'}}</span></td></tr>@empty<tr><td colspan="4" class="p-8 text-center text-slate-500">Tidak ada data karyawan.</td></tr>@endforelse</tbody></table></div><div class="border-t border-slate-100 p-4">{{$rows->links()}}</div></div>

@elseif($type==='absensi')
<form method="GET" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
 <div class="mb-3 flex items-center gap-2 border-b border-slate-100 pb-3"><span class="material-symbols-outlined text-[19px] text-[#0b5e35]">filter_alt</span><h2 class="text-sm font-bold text-slate-800">Filter Monitoring Absensi</h2></div>
 <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-4 xl:items-end">
  <div><label class="{{$labelClass}}">Tanggal Mulai</label><input type="date" name="start_date" value="{{$start}}" class="{{$inputClass}}"></div>
  <div><label class="{{$labelClass}}">Tanggal Akhir</label><input type="date" name="end_date" value="{{$end}}" class="{{$inputClass}}"></div>
  <div><label class="{{$labelClass}}">Nama Karyawan</label><input name="q" value="{{request('q')}}" class="{{$inputClass}}" placeholder="Cari nama..."></div>
  <div class="flex gap-2"><button class="{{$buttonClass}} flex-1"><span class="material-symbols-outlined text-lg">filter_alt</span>Filter</button><a href="{{route('pengurus.absensi.index')}}" class="inline-flex h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-600 hover:bg-slate-50">Reset</a></div>
 </div>
</form>
<div class="grid grid-cols-2 gap-3 lg:grid-cols-5">
 @foreach([['Total Karyawan','total_karyawan','groups','slate'],['Total Catatan','total','event_note','slate'],['Hadir','hadir','co_present','emerald'],['Pulang','pulang','logout','blue'],['Terlambat','terlambat','schedule','amber']] as [$label,$key,$icon,$tone])
 <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"><div class="mb-3 flex items-center gap-2"><span class="material-symbols-outlined text-[19px] {{ $tone==='emerald'?'text-emerald-600':($tone==='blue'?'text-blue-600':($tone==='amber'?'text-amber-600':'text-slate-500')) }}">{{$icon}}</span><h3 class="text-xs font-bold text-slate-600">{{$label}}</h3></div><p class="font-['Plus_Jakarta_Sans'] text-2xl font-bold leading-none text-slate-900">{{number_format($stats[$key])}}</p></div>
 @endforeach
</div>
<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm"><div class="ui-table-scroll overflow-x-auto" data-scroll-hint role="region" aria-label="Tabel monitoring. Geser secara horizontal untuk melihat semua kolom." tabindex="0"><table class="ui-data-table w-full text-sm"><thead class="bg-slate-50"><tr>@foreach(['Tanggal','Karyawan','Unit Kerja','Jam Masuk','Jam Pulang','Status'] as $h)<th class="h-11 px-4 text-left font-semibold text-slate-600">{{$h}}</th>@endforeach</tr></thead><tbody class="divide-y divide-slate-100">@forelse($rows as $a)<tr class="hover:bg-slate-50"><td class="p-4 text-slate-600">{{$a->tanggal?->format('d-m-Y')}}</td><td class="p-4 font-semibold text-slate-800">{{$a->karyawan->nama_lengkap??'-'}}</td><td class="p-4 text-slate-600">{{$a->karyawan->unitKerja->nama_unit??'-'}}</td><td class="p-4 text-slate-600">{{$a->jam_masuk??'-'}}</td><td class="p-4 text-slate-600">{{$a->jam_pulang??'-'}}</td><td class="p-4 text-slate-600">{{$a->label_masuk}}</td></tr>@empty<tr><td colspan="6" class="p-8 text-center text-slate-500">Tidak ada data absensi.</td></tr>@endforelse</tbody></table></div><div class="border-t border-slate-100 p-4">{{$rows->links()}}</div></div>
<p class="text-xs text-slate-500">Foto absensi dan koordinat GPS tidak ditampilkan pada portal Pengurus.</p>

@elseif($type==='pengajuan')
<form method="GET" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
 <div class="mb-3 flex items-center gap-2 border-b border-slate-100 pb-3"><span class="material-symbols-outlined text-[19px] text-[#0b5e35]">filter_alt</span><h2 class="text-sm font-bold text-slate-800">Filter Monitoring Pengajuan</h2></div>
 <div class="grid grid-cols-1 gap-3 sm:grid-cols-2 xl:grid-cols-5 xl:items-end">
  <div><label class="{{$labelClass}}">Tanggal Mulai</label><input type="date" name="start_date" value="{{$start}}" class="{{$inputClass}}"></div>
  <div><label class="{{$labelClass}}">Tanggal Akhir</label><input type="date" name="end_date" value="{{$end}}" class="{{$inputClass}}"></div>
  <div><label class="{{$labelClass}}">Status Pengajuan</label><select name="status" class="{{$inputClass}}"><option value="semua">Semua Status</option>@foreach(['menunggu','disetujui','ditolak'] as $s)<option value="{{$s}}" @selected(request('status')===$s)>{{ucfirst($s)}}</option>@endforeach</select></div>
  <div><label class="{{$labelClass}}">Jenis Pengajuan</label><select name="jenis" class="{{$inputClass}}"><option value="">Semua Jenis</option>@foreach(['izin','sakit','cuti'] as $j)<option value="{{$j}}" @selected(request('jenis')===$j)>{{ucfirst($j)}}</option>@endforeach</select></div>
  <div class="flex gap-2"><button class="{{$buttonClass}} flex-1"><span class="material-symbols-outlined text-lg">filter_alt</span>Filter</button><a href="{{route('pengurus.pengajuan.index')}}" class="inline-flex h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-600 hover:bg-slate-50">Reset</a></div>
 </div>
</form>
<div class="grid grid-cols-2 gap-3 sm:grid-cols-4">
 @foreach([['Total Pengajuan','total','description','slate'],['Menunggu','menunggu','pending_actions','amber'],['Disetujui','disetujui','check_circle','emerald'],['Ditolak','ditolak','cancel','red']] as [$label,$key,$icon,$tone])
 <div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"><div class="mb-3 flex items-center gap-2"><span class="material-symbols-outlined text-[19px] {{ $tone==='amber'?'text-amber-600':($tone==='emerald'?'text-emerald-600':($tone==='red'?'text-red-600':'text-slate-500')) }}">{{$icon}}</span><h3 class="text-xs font-bold text-slate-600">{{$label}}</h3></div><p class="font-['Plus_Jakarta_Sans'] text-2xl font-bold leading-none text-slate-900">{{number_format($stats[$key])}}</p></div>
 @endforeach
</div>
<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm"><div class="ui-table-scroll overflow-x-auto" data-scroll-hint role="region" aria-label="Tabel monitoring. Geser secara horizontal untuk melihat semua kolom." tabindex="0"><table class="ui-data-table w-full text-sm"><thead class="bg-slate-50"><tr>@foreach(['Karyawan','Jenis','Periode','Durasi','Status'] as $h)<th class="h-11 px-4 text-left font-semibold text-slate-600">{{$h}}</th>@endforeach</tr></thead><tbody class="divide-y divide-slate-100">@forelse($rows as $p)<tr class="hover:bg-slate-50"><td class="p-4 font-semibold text-slate-800">{{$p->karyawan->nama_lengkap??'-'}}</td><td class="p-4 text-slate-600">{{ucfirst($p->jenis)}}</td><td class="p-4 text-slate-600">{{$p->tanggal_mulai?->format('d-m-Y')}} – {{$p->tanggal_selesai?->format('d-m-Y')}}</td><td class="p-4 text-slate-600">{{$p->durasi_hari}} hari</td><td class="p-4 text-slate-600">{{ucfirst($p->status)}}</td></tr>@empty<tr><td colspan="5" class="p-8 text-center text-slate-500">Tidak ada pengajuan.</td></tr>@endforelse</tbody></table></div><div class="border-t border-slate-100 p-4">{{$rows->links()}}</div></div>
<p class="text-xs text-slate-500">Alasan, catatan HR, lampiran, dan tindakan persetujuan tidak tersedia. Persetujuan dan penolakan hanya dapat dilakukan Admin HR.</p>

@elseif($type==='kpi')
<form method="GET" class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm">
 <div class="mb-3 flex items-center gap-2 border-b border-slate-100 pb-3"><span class="material-symbols-outlined text-[19px] text-[#0b5e35]">filter_alt</span><h2 class="text-sm font-bold text-slate-800">Filter Periode KPI</h2></div>
 <div class="grid grid-cols-1 gap-3 sm:grid-cols-[minmax(220px,280px)_auto] sm:items-end"><div><label class="{{$labelClass}}">Periode Penilaian</label><input type="month" name="periode" value="{{$periode}}" class="{{$inputClass}}"></div><div class="flex gap-2"><button class="{{$buttonClass}}"><span class="material-symbols-outlined text-lg">search</span>Tampilkan</button><a href="{{route('pengurus.kpi.index')}}" class="inline-flex h-10 items-center justify-center rounded-lg border border-slate-300 bg-white px-4 text-sm font-semibold text-slate-600 hover:bg-slate-50">Reset</a></div></div>
</form>
<div class="grid grid-cols-2 gap-3 sm:grid-cols-3 xl:grid-cols-5">@foreach([['Karyawan Aktif','karyawan_aktif','groups'],['Sudah Dinilai','dinilai','task_alt'],['Final','final','verified'],['Draft','draft','edit_note'],['Belum Dinilai','belum','pending_actions']] as [$label,$key,$icon])<div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"><div class="mb-3 flex items-center gap-2"><span class="material-symbols-outlined text-[19px] text-[#0b5e35]">{{$icon}}</span><h3 class="text-xs font-bold text-slate-600">{{$label}}</h3></div><p class="font-['Plus_Jakarta_Sans'] text-2xl font-bold leading-none text-slate-900">{{number_format($stats[$key])}}</p></div>@endforeach</div>
<div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm"><div class="ui-table-scroll overflow-x-auto" data-scroll-hint role="region" aria-label="Tabel monitoring. Geser secara horizontal untuk melihat semua kolom." tabindex="0"><table class="ui-data-table w-full text-sm"><thead class="bg-slate-50"><tr>@foreach(['Karyawan','Jabatan','Skor','Status'] as $h)<th class="h-11 px-4 text-left font-semibold text-slate-600">{{$h}}</th>@endforeach</tr></thead><tbody class="divide-y divide-slate-100">@forelse($rows as $k)@php($eval=$evaluations->get($k->id))<tr class="hover:bg-slate-50"><td class="p-4 font-semibold text-slate-800">{{$k->nama_lengkap}}</td><td class="p-4 text-slate-600">{{$k->posisi->nama_posisi??'-'}}</td><td class="p-4 text-center text-slate-700">{{$eval?number_format($eval->total_score,2):'-'}}</td><td class="p-4 text-center text-slate-600">{{$eval?($eval->status==='final'?'Final':'Draft'):'Belum Dinilai'}}</td></tr>@empty<tr><td colspan="4" class="p-8 text-center">Belum ada karyawan aktif.</td></tr>@endforelse</tbody></table></div></div>
<p class="text-xs text-slate-500">Yang ditampilkan hanya ringkasan skor dan status, bukan rincian penilaian individual.</p>

@elseif($type==='laporan')
<div class="grid grid-cols-2 gap-3 lg:grid-cols-4">@foreach([['Karyawan Aktif',$totalKaryawan,'groups'],['Absensi Bulan Ini',$absensiBulanIni,'event_note'],['Evaluasi KPI Bulan Ini',$kpiBulanIni,'leaderboard'],['Kontrak Habis ≤ 30 Hari',$kontrak30Hari,'event_busy'],['Pengajuan Menunggu',$pengajuanMenunggu,'pending_actions'],['Pengajuan Disetujui',$pengajuanDisetujui,'check_circle'],['Pengajuan Ditolak',$pengajuanDitolak,'cancel']] as $item)<div class="rounded-xl border border-slate-200 bg-white p-4 shadow-sm"><div class="mb-3 flex items-center gap-2"><span class="material-symbols-outlined text-[19px] text-[#0b5e35]">{{$item[2]}}</span><h3 class="text-xs font-bold text-slate-600">{{$item[0]}}</h3></div><p class="font-['Plus_Jakarta_Sans'] text-2xl font-bold text-slate-900">{{number_format($item[1])}}</p></div>@endforeach</div>
<div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm"><h2 class="font-bold text-slate-800">Status Kepegawaian</h2><p class="mt-1 text-xs text-slate-500">Komposisi karyawan aktif berdasarkan status kerja.</p><div class="mt-4 divide-y divide-slate-100">@forelse($komposisiStatus as $s)<div class="flex items-center justify-between gap-4 py-3 text-sm"><span class="text-slate-600">{{$s->label}}</span><strong class="text-slate-900">{{$s->total}}</strong></div>@empty<p class="py-3 text-sm text-slate-500">Belum ada data.</p>@endforelse</div></div>
@endif
@endsection
