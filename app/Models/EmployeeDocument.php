<?php

namespace App\Models;
use App\Models\Employee;
use App\Models\DocumentType;
use Illuminate\Database\Eloquent\Model;

class EmployeeDocument extends Model
{
    //
    protected $fillable = [
    'employee_id',
    'document_type_id',
    'nomor_dokumen',
    'tanggal_terbit',
    'tanggal_berakhir',
    'file_path',
    'original_name',
    'uploaded_by'
];

public function employee()
{
    return $this->belongsTo(Employee::class);
}

public function documentType()
{
    return $this->belongsTo(DocumentType::class);
}
}
