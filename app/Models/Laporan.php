<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use App\Models\Kategori_Laporan;

class Laporan extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'laporans';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'id_category',
        'judul',
        'isi',
    ];

    /**
     * Define the relationship to the KategoriLaporan model.
     * A Laporan (report) belongs to one KategoriLaporan (category).
     */
    public function kategoriLaporan(): BelongsTo
    {
        // The second argument 'id_category' is the foreign key on the 'laporan' table.
        return $this->belongsTo(Kategori_Laporan::class, 'id_category');
    }
}
