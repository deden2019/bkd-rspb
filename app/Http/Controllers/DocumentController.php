<?php

namespace App\Http\Controllers;

use App\Models\DocumentType;
use App\Models\EmployeeDocument;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\View\View;

class DocumentController extends Controller
{
    public function index(Request $request): View
    {
        $query = EmployeeDocument::query();
        $table = (new EmployeeDocument())->getTable();

        $withRelations = ['employee.unit', 'documentType'];
        $validRelations = array_filter($withRelations, fn ($rel) => method_exists(EmployeeDocument::class, explode('.', $rel)[0]));
        if (!empty($validRelations)) {
            $query->with($validRelations);
        }

        $expiryCol = collect(['berlaku_sampai', 'tanggal_berakhir', 'expired_at'])
            ->first(fn ($col) => Schema::hasColumn($table, $col));

        $typeIdCol = Schema::hasColumn($table, 'document_type_id') ? 'document_type_id' : null;
        $docNumberCol = collect(['nomor_dokumen', 'no_dokumen', 'nomor'])
            ->first(fn ($col) => Schema::hasColumn($table, $col));

        if ($request->filled('search')) {
            $search = trim($request->string('search'));
            $query->where(function ($q) use ($search, $docNumberCol) {
                if ($docNumberCol) {
                    $q->where($docNumberCol, 'like', "%{$search}%");
                }
                if (method_exists(EmployeeDocument::class, 'employee')) {
                    $q->orWhereHas('employee', function ($emp) use ($search) {
                        $emp->where('nama', 'like', "%{$search}%")
                            ->orWhere('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('nip', 'like', "%{$search}%");
                    });
                }
            });
        }

        if ($request->filled('document_type_id') && $typeIdCol) {
            $query->where($typeIdCol, $request->integer('document_type_id'));
        }

        if ($request->filled('unit_id') && method_exists(EmployeeDocument::class, 'employee')) {
            $unitId = $request->integer('unit_id');
            $query->whereHas('employee', function ($emp) use ($unitId) {
                $emp->where('unit_id', $unitId);
            });
        }

        if ($request->filled('status') && $expiryCol) {
            $today = Carbon::today();
            $threshold = Carbon::today()->addDays(30);
            $status = $request->string('status');

            if ($status === 'expired') {
                $query->whereNotNull($expiryCol)->whereDate($expiryCol, '<', $today);
            } elseif ($status === 'expiring') {
                $query->whereNotNull($expiryCol)->whereBetween($expiryCol, [$today, $threshold]);
            } elseif ($status === 'active') {
                $query->where(function ($q) use ($expiryCol, $threshold) {
                    $q->whereNull($expiryCol)->orWhereDate($expiryCol, '>', $threshold);
                });
            }
        }

        $documents = $query->latest()->paginate(15)->withQueryString();

        $totalDocs = EmployeeDocument::count();
        $expiringDocs = 0;
        $expiredDocs = 0;

        if ($expiryCol) {
            $today = Carbon::today();
            $threshold = Carbon::today()->addDays(30);
            $expiringDocs = EmployeeDocument::whereNotNull($expiryCol)->whereBetween($expiryCol, [$today, $threshold])->count();
            $expiredDocs = EmployeeDocument::whereNotNull($expiryCol)->whereDate($expiryCol, '<', $today)->count();
        }

        $documentTypes = class_exists(DocumentType::class) ? DocumentType::orderBy('nama_dokumen')->get() : collect();
        $units = class_exists(Unit::class) ? Unit::orderBy('nama_unit')->get() : collect();

        return view('documents.index', [
            'documents' => $documents,
            'documentTypes' => $documentTypes,
            'units' => $units,
            'expiryCol' => $expiryCol,
            'docNumberCol' => $docNumberCol,
            'totalDocs' => $totalDocs,
            'expiringDocs' => $expiringDocs,
            'expiredDocs' => $expiredDocs,
        ]);
    }
}