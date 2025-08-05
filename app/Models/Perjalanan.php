<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Perjalanan extends Model
{
    use HasFactory;

    protected $table = 'perjalanan';

    protected $fillable = [
        'tanggal',
        'jam',
        'lokasi',
        'suhu',
        'user_id',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}