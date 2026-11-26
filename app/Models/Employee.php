<?php

namespace App\Models;

use App\Models\EmployeeDocument;

use Illuminate\Database\Eloquent\Model;

class Employee extends Model
{
    //
    protected $fillable = [
    'nik',
    'nama',
    'tempat_lahir',
    'tanggal_lahir',
    'jenis_kelamin',
    'email',
    'telepon',
    'unit_id',
    'position_id',
    'status_pegawai',
    'tanggal_masuk',
    'foto',
];

public function unit()
{
    return $this->belongsTo(Unit::class);
}

public function position()
{
    return $this->belongsTo(Position::class);
}
public function documents()
{
    return $this->hasMany(
        EmployeeDocument::class
    );
}
}
