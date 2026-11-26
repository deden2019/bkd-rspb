<?php

namespace App\Http\Controllers;

use App\Models\DocumentType;
use App\Models\Employee;
use App\Models\Position;
use App\Models\Unit;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $employees = Employee::with([
            'unit',
            'position',
        ])->latest()->get();

        return view('employees.index', compact('employees'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $units = Unit::all();
        $positions = Position::all();

        return view('employees.create', compact(
            'units',
            'positions'
        ));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $data = $this->prepareEmployeePayload($request);

        Employee::create($data);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Data pegawai berhasil ditambahkan');
    }

    /**
     * Display the specified resource.
     */
    public function show(Employee $employee)
    {
        $employee->load([
            'unit',
            'position',
            'documents.documentType',
        ]);

        $documentTypes = DocumentType::orderBy('id')->get();

        return view('employees.show', compact('employee', 'documentTypes'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Employee $employee)
    {
        $units = Unit::all();
        $positions = Position::all();

        return view('employees.edit', compact(
            'employee',
            'units',
            'positions'
        ));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Employee $employee)
    {
        $data = $this->prepareEmployeePayload($request, $employee->id);

        $employee->update($data);

        return redirect()
            ->route('employees.index')
            ->with('success', 'Data pegawai berhasil diupdate');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Employee $employee)
    {
        $employee->delete();

        return redirect()
            ->route('employees.index')
            ->with('success', 'Data pegawai berhasil dihapus');
    }

    /**
     * Validasi dan siapkan data pegawai sesuai status kerja.
     */
  protected function prepareEmployeePayload(Request $request, ?int $ignoreId = null): array
{
    $validated = $request->validate([
        'nik' => [
            'required',
            'string',
            'max:50',
            Rule::unique('employees', 'nik')->ignore($ignoreId),
        ],
        'nomor_pegawai' => [
            'nullable',
            'string',
            'max:50',
            Rule::unique('employees', 'nomor_pegawai')->ignore($ignoreId),
        ],
        'nama' => ['required', 'string', 'max:255'],
        'email' => ['nullable', 'email', 'max:255'],
        'telepon' => ['nullable', 'string', 'max:30'],
        'tanggal_lahir' => ['nullable', 'date'],
        'unit_id' => ['required'],
        'position_id' => ['required'],
        'status_pegawai' => ['required', 'in:PWTT,PWT,PWT Project,Tetap,Kontrak'],
        'awal_kontrak' => ['nullable', 'date'],
        'akhir_kontrak' => ['nullable', 'date', 'after_or_equal:awal_kontrak'],
    ], [
        'nik.required' => 'NIK wajib diisi.',
        'nik.unique' => 'NIK ini sudah terdaftar pada pegawai lain.',
        'nomor_pegawai.unique' => 'Nomor pegawai ini sudah terdaftar pada pegawai lain.',
    ]);

    $status = $validated['status_pegawai'];
    if (in_array($status, ['PWT', 'PWT Project'], true)) {
        $request->validate([
            'awal_kontrak' => ['required', 'date'],
            'akhir_kontrak' => ['required', 'date', 'after_or_equal:awal_kontrak'],
        ]);
        $validated['tanggal_pensiun'] = null;
    } elseif ($status === 'PWTT') {
        $request->validate([
            'awal_kontrak' => ['required', 'date'],
            'tanggal_lahir' => ['required', 'date'],
        ]);
        $validated['akhir_kontrak'] = null;
        $validated['tanggal_pensiun'] = Carbon::parse($validated['tanggal_lahir'])
            ->addYears(56)
            ->toDateString();
    } else {
        $validated['tanggal_pensiun'] = !empty($validated['tanggal_lahir'])
            ? Carbon::parse($validated['tanggal_lahir'])->addYears(56)->toDateString()
            : null;
    }

    return $validated;
}
}