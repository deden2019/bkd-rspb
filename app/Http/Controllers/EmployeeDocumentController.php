<?php

namespace App\Http\Controllers;

use App\Models\DocumentType;
use App\Models\Employee;
use App\Models\EmployeeDocument;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class EmployeeDocumentController extends Controller
{
    public function index()
    {
        //
    }

    public function create()
    {
        //
    }

    public function store(Request $request)
    {
        $request->validate([
            'employee_id'      => 'required',
            'document_type_id' => 'required',
            'file'             => 'required|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $file = $request->file('file');

        $path = $file->store(
            'employees/' . $request->employee_id,
            'public'
        );

        EmployeeDocument::create([
            'employee_id'      => $request->employee_id,
            'document_type_id' => $request->document_type_id,
            'nomor_dokumen'    => $request->nomor_dokumen,
            'tanggal_terbit'   => $request->tanggal_terbit,
            'tanggal_berakhir' => $request->tanggal_berakhir,
            'file_path'        => $path,
        ]);

        return back()->with(
            'success',
            'Dokumen berhasil diupload'
        );
    }

    public function show(EmployeeDocument $employeeDocument)
    {
        //
    }

    public function edit(EmployeeDocument $employeeDocument)
    {
        //
    }

    public function update(Request $request, EmployeeDocument $employeeDocument)
    {
        $request->validate([
            'file'             => 'required|mimes:pdf,jpg,jpeg,png|max:5120',
            'nomor_dokumen'    => 'nullable|string|max:150',
            'tanggal_terbit'   => 'nullable|date',
            'tanggal_berakhir' => 'nullable|date',
        ]);

        $oldPath = $employeeDocument->file_path;

        $newPath = $request->file('file')->store(
            'employees/' . $employeeDocument->employee_id,
            'public'
        );

        $data = [
            'file_path' => $newPath,
        ];

        if ($request->has('nomor_dokumen')) {
            $data['nomor_dokumen'] = $request->nomor_dokumen;
        }

        if ($request->filled('tanggal_terbit')) {
            $data['tanggal_terbit'] = $request->tanggal_terbit;
        }

        if ($request->filled('tanggal_berakhir')) {
            $data['tanggal_berakhir'] = $request->tanggal_berakhir;
        }

        $employeeDocument->update($data);

        if ($oldPath && $oldPath !== $newPath && Storage::disk('public')->exists($oldPath)) {
            Storage::disk('public')->delete($oldPath);
        }

        return back()->with(
            'success',
            'File dokumen berhasil diganti'
        );
    }

    public function download(EmployeeDocument $employeeDocument)
    {
        abort_unless($employeeDocument->file_path && Storage::disk('public')->exists($employeeDocument->file_path), 404);

        $ext = pathinfo($employeeDocument->file_path, PATHINFO_EXTENSION);
        $baseName = $employeeDocument->nomor_dokumen
            ? Str::slug($employeeDocument->nomor_dokumen)
            : 'dokumen-' . $employeeDocument->id;

        $downloadName = $baseName . ($ext ? '.' . $ext : '');

        return Storage::disk('public')->download($employeeDocument->file_path, $downloadName);
    }

    public function destroy(EmployeeDocument $employeeDocument)
    {
        if ($employeeDocument->file_path) {
            Storage::disk('public')->delete(
                $employeeDocument->file_path
            );
        }

        $employeeDocument->delete();

        return back()->with(
            'success',
            'Dokumen berhasil dihapus'
        );
    }
}