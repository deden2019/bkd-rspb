<?php

namespace App\Http\Controllers;

use App\Models\EmployeeDocument;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;

class MonitoringController extends Controller
{
    protected function resolveDocumentTypeColumn(): ?string
    {
        $columns = Schema::getColumnListing('document_types');
        $candidates = [
            'nama_dokumen',
            'nama_jenis',
            'nama',
            'name',
            'judul',
            'title',
            'label',
            'jenis',
            'kode',
        ];

        foreach ($candidates as $col) {
            if (in_array($col, $columns, true)) {
                return $col;
            }
        }

        foreach ($columns as $col) {
            if (!in_array($col, ['id', 'created_at', 'updated_at', 'deleted_at'], true)) {
                return $col;
            }
        }

        return null;
    }

    public function strSip(Request $request)
    {
        $today = Carbon::today();
        $warningDays = (int) $request->input('days', 60);
        $typeColumn = $this->resolveDocumentTypeColumn();

        $query = EmployeeDocument::with(['employee.unit', 'employee.position', 'documentType']);

        if ($typeColumn) {
            $query->whereHas('documentType', function ($q) use ($typeColumn) {
                $q->where($typeColumn, 'like', '%STR%')
                  ->orWhere($typeColumn, 'like', '%SIP%');
            });
        }

        if ($request->filled('search')) {
            $search = trim($request->input('search'));
            $query->where(function ($q) use ($search) {
                $q->where('nomor_dokumen', 'like', "%{$search}%")
                  ->orWhereHas('employee', function ($eq) use ($search) {
                      $eq->where('nama', 'like', "%{$search}%")
                        ->orWhere('nik', 'like', "%{$search}%")
                        ->orWhere('nomor_pegawai', 'like', "%{$search}%");
                  });
            });
        }

        if ($request->filled('jenis') && $typeColumn) {
            $jenis = trim($request->input('jenis'));
            $query->whereHas('documentType', function ($q) use ($typeColumn, $jenis) {
                $q->where($typeColumn, 'like', "%{$jenis}%");
            });
        }

        if ($request->filled('unit_id')) {
            $unitId = $request->input('unit_id');
            $query->whereHas('employee', function ($eq) use ($unitId) {
                $eq->where('unit_id', $unitId);
            });
        }

        $items = $query->orderByRaw('tanggal_berakhir IS NULL, tanggal_berakhir ASC')
            ->get()
            ->map(function ($doc) use ($today, $warningDays) {
                if (empty($doc->tanggal_berakhir)) {
                    $status = 'tanpa_tanggal';
                    $sisaHari = null;
                } else {
                    $expiredAt = Carbon::parse($doc->tanggal_berakhir)->startOfDay();
                    $sisaHari = $today->diffInDays($expiredAt, false);

                    if ($sisaHari < 0) {
                        $status = 'expired';
                    } elseif ($sisaHari <= $warningDays) {
                        $status = 'warning';
                    } else {
                        $status = 'active';
                    }
                }

                $doc->monitoring_status = $status;
                $doc->sisa_hari = $sisaHari;

                return $doc;
            });

        if ($request->filled('status')) {
            $items = $items->where('monitoring_status', $request->input('status'))->values();
        }

        $summary = [
            'expired' => $items->where('monitoring_status', 'expired')->count(),
            'warning' => $items->where('monitoring_status', 'warning')->count(),
            'active' => $items->where('monitoring_status', 'active')->count(),
            'no_expiry' => $items->where('monitoring_status', 'tanpa_tanggal')->count(),
        ];

        $units = Unit::orderBy('id')->get();

        return view('monitoring.str-sip', compact('items', 'summary', 'warningDays', 'units', 'typeColumn'));
    }
}