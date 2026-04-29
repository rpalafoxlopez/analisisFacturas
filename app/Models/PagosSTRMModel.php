<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
//use MongoDB\Laravel\Eloquent\Model;

class PagosSTRMModel extends Model
{
    protected $table      = 'strm_files';
    protected $primaryKey = '_id';
    //protected $connection = 'mongodb';

    protected $fillable = [
        'archivo',
        'cadena',
        'expediente',
        'monto',
        'importe',
        'nombre',
        'folio',
        'poliza',
        'id_empleado',
        'codigo_int',
        'tipo_periodo',
        'nss',
        'fecha',
        'concepto',
    ];

    public function __construct(array $attributes = [])
    {
        parent::__construct($attributes);
    }
}
