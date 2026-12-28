<?php
namespace App\Http\Controllers\Pengurus;

use App\Http\Controllers\Controller;
use App\Models\Absensi;
use App\Models\Karyawan;
use App\Models\KpiEvaluation;
use App\Models\Pengajuan;
use Illuminate\Http\Request;

class MonitoringController extends Controller
{
    private function page(string $type, $rows = null, array $extra = [])
    {
        return view('pengurus.monitoring.index', array_merge(['type' => $type, 'rows' => $rows], $extra));
    }

    public function karyawan(Request $request)
    {
        $f = $request->validate(['q' => 'nullable|string|max:100', 'status' => 'nullable|in:aktif,nonaktif']);
        $q = Karyawan::with(['unitKerja:id,nama_unit', 'posisi:id,nama_posisi']);
        if (($f['status'] ?? 'aktif') === 'aktif') $q->where('is_active', true);
        elseif (($f['status'] ?? null) === 'nonaktif') $q->where('is_active', false);
        if (!empty($f['q'])) $q->where('nama_lengkap', 'like', '%'.$f['q'].'%');
        $stats = [
            'aktif' => Karyawan::where('is_active', true)->count(),
            'nonaktif' => Karyawan::where('is_active', false)->count(),
            'total' => Karyawan::count(),
        ];
        return $this->page('karyawan', $q->orderBy('nama_lengkap')->paginate(20)->withQueryString(), compact('stats'));
    }

    public function absensi(Request $request)
    {
        $f = $request->validate(['start_date'=>'nullable|date_format:Y-m-d','end_date'=>'nullable|date_format:Y-m-d|after_or_equal:start_date','q'=>'nullable|string|max:100']);
        $start = $f['start_date'] ?? now()->startOfMonth()->toDateString();
        $end = $f['end_date'] ?? now()->toDateString();
        $q = Absensi::with(['karyawan:id,nama_lengkap,unit_kerja_id','karyawan.unitKerja:id,nama_unit'])
            ->whereBetween('tanggal',[$start,$end]);
        if (!empty($f['q'])) $q->whereHas('karyawan',fn($x)=>$x->where('nama_lengkap','like','%'.$f['q'].'%'));
        $stats=[
            'total_karyawan'=>Karyawan::where('is_active',true)->count(),
            'total'=>(clone $q)->count(),
            'hadir'=>(clone $q)->whereNotNull('jam_masuk')->distinct('karyawan_id')->count('karyawan_id'),
            'terlambat'=>(clone $q)->where('status_masuk','telat')->count(),
            'pulang'=>(clone $q)->whereNotNull('jam_pulang')->count(),
        ];
        return $this->page('absensi',$q->orderByDesc('tanggal')->orderByDesc('jam_masuk')->paginate(20)->withQueryString(),compact('start','end','stats'));
    }

    public function pengajuan(Request $request)
    {
        $f=$request->validate(['start_date'=>'nullable|date_format:Y-m-d','end_date'=>'nullable|date_format:Y-m-d|after_or_equal:start_date','status'=>'nullable|in:menunggu,disetujui,ditolak,semua','jenis'=>'nullable|in:izin,sakit,cuti']);
        $start=$f['start_date']??now()->startOfMonth()->toDateString(); $end=$f['end_date']??now()->toDateString();
        $q=Pengajuan::with('karyawan:id,nama_lengkap')->where('tanggal_mulai','<=',$end)->where('tanggal_selesai','>=',$start);
        if(!empty($f['status'])&&$f['status']!=='semua')$q->where('status',$f['status']);
        if(!empty($f['jenis']))$q->where('jenis',$f['jenis']);
        $stats=[
            'total'=>(clone $q)->count(),
            'menunggu'=>(clone $q)->where('status','menunggu')->count(),
            'disetujui'=>(clone $q)->where('status','disetujui')->count(),
            'ditolak'=>(clone $q)->where('status','ditolak')->count(),
        ];
        return $this->page('pengajuan',$q->orderByDesc('created_at')->paginate(20)->withQueryString(),compact('start','end','stats'));
    }

    public function kpi(Request $request)
    {
        $f=$request->validate(['periode'=>'nullable|date_format:Y-m']); $periode=$f['periode']??now()->format('Y-m');
        $rows=Karyawan::with('posisi:id,nama_posisi')->where('is_active',true)->orderBy('nama_lengkap')->get();
        $evaluations=KpiEvaluation::where('periode',$periode)->get()->keyBy('karyawan_id');
        $stats=[
            'karyawan_aktif'=>$rows->count(),
            'dinilai'=>$evaluations->count(),
            'final'=>$evaluations->where('status','final')->count(),
            'draft'=>$evaluations->where('status','!=','final')->count(),
            'belum'=>max(0,$rows->count()-$evaluations->count()),
        ];
        return $this->page('kpi',$rows,compact('periode','evaluations','stats'));
    }

    public function laporan()
    {
        $status=Karyawan::where('is_active',true)->selectRaw("COALESCE(status_karyawan,'Tidak disebutkan') as label, COUNT(*) as total")->groupBy('status_karyawan')->orderBy('status_karyawan')->get();
        $pengajuan=Pengajuan::selectRaw('status,COUNT(*) as total')->groupBy('status')->pluck('total','status');
        return $this->page('laporan',null,[
            'totalKaryawan'=>Karyawan::where('is_active',true)->count(),
            'absensiBulanIni'=>Absensi::whereBetween('tanggal',[now()->startOfMonth()->toDateString(),now()->toDateString()])->count(),
            'kpiBulanIni'=>KpiEvaluation::where('periode',now()->format('Y-m'))->count(),
            'kontrak30Hari'=>Karyawan::where('is_active',true)->whereIn('status_karyawan',['PKWT','OS'])->whereBetween('tmt_habis_kontrak',[now()->toDateString(),now()->addDays(30)->toDateString()])->count(),
            'pengajuanMenunggu'=>(int)$pengajuan->get('menunggu',0),'pengajuanDisetujui'=>(int)$pengajuan->get('disetujui',0),'pengajuanDitolak'=>(int)$pengajuan->get('ditolak',0),'komposisiStatus'=>$status,
        ]);
    }
}
