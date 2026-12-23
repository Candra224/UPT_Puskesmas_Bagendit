<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Setting extends Model
{
    protected $primaryKey = 'key';
    protected $keyType = 'string';
    public $incrementing = false;
    protected $fillable = ['key', 'value'];

    public const FIELDS = [
        'visi' => 'Visi', 'misi' => 'Misi (satu per baris)', 'moto' => 'Moto',
        'jam_pelayanan' => 'Jam pelayanan', 'alamat' => 'Alamat',
        'telepon' => 'Telepon', 'email' => 'Email',
    ];
}
