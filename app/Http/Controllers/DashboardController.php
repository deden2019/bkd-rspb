<?php

namespace App\Http\Controllers;

use App\Models\Employee;
use App\Models\EmployeeDocument;
use Carbon\Carbon;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $totalPegawai = Employee::count();

        $totalDokumen = 0;
        $strAkanHabis = 0;
        $sipAkanHabis = 0;

        if (class_exists(EmployeeDocument::class)) {
            $docModel = EmployeeDocument::class;
            $table = (new $docModel)->getTable();
            $totalDokumen = $docModel::count();

            $expiryCol = collect(['berlaku_sampai', 'tanggal_berakhir', 'expired_at'])
                ->first(fn ($col) => Schema::hasColumn($table, $col));

            if ($expiryCol) {
                $today = Carbon::today();
                $threshold = Carbon::today()->addDays(30);

                $expiringDocs = $docModel::query()
                    ->whereNotNull($expiryCol)
                    ->whereBetween($expiryCol, [$today, $threshold]);

                $typeCol = collect(['jenis_dokumen', 'kategori', 'tipe', 'type'])
                    ->first(fn ($col) => Schema::hasColumn($table, $col));

                if ($typeCol) {
                    $strAkanHabis = (clone $expiringDocs)
                        ->where($typeCol, 'like', '%STR%')
                        ->count();

                    $sipAkanHabis = (clone $expiringDocs)
                        ->where($typeCol, 'like', '%SIP%')
                        ->count();
                } elseif (method_exists($docModel, 'documentType')) {
                    $strAkanHabis = (clone $expiringDocs)
                        ->whereHas('documentType', fn ($q) => $q->where('nama_dokumen', 'like', '%STR%'))
                        ->count();

                    $sipAkanHabis = (clone $expiringDocs)
                        ->whereHas('documentType', fn ($q) => $q->where('nama_dokumen', 'like', '%SIP%'))
                        ->count();
                }
            }
        }

        $employeesUrl = Route::has('employees.index') ? route('employees.index') : url('/employees');
        $documentsUrl = Route::has('documents.index')
            ? route('documents.index')
            : (Route::has('employee-documents.index') ? route('employee-documents.index') : '#');
        $monitoringUrl = Route::has('monitoring.index')
            ? route('monitoring.index')
            : (Route::has('str-sip.index') ? route('str-sip.index') : '#');
        $reportsUrl = Route::has('reports.index')
            ? route('reports.index')
            : (Route::has('laporan.index') ? route('laporan.index') : '#');

        return view('dashboard', [
            'totalPegawai' => $totalPegawai,
            'totalDokumen' => $totalDokumen,
            'strAkanHabis' => $strAkanHabis,
            'sipAkanHabis' => $sipAkanHabis,
            'employeesUrl' => $employeesUrl,
            'documentsUrl' => $documentsUrl,
            'monitoringUrl' => $monitoringUrl,
            'reportsUrl' => $reportsUrl,
        ]);
    }
}