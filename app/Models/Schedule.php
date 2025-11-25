<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Schedule extends Model
{
    use HasFactory;
    use SoftDeletes;

    protected $fillable = ['cinema_id', 'movie_id', 'hours', 'price'];

    //array : [], json : {}/"[]"
    //di migration support json, biar isi data jsonnya menggunakan formnat array, tambahkan :
        protected function casts(): array
        {
            return [
                'hours' => 'array'
            ];
        }
    //karena cinema posisi one jadi tunggal
    public function cinema() {
        // karena schedule ada di posisi dua ,gunakan belongsTo untuk menyambungkan
        return $this->belongsTo(Cinema::class);
    }

    public function movie() {
        return $this->belongsTo(Movie::class);
    }
    
    public function tickets()
    {
        return $this->hasMany(Ticket::class);
    }
}
