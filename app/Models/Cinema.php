<?php

namespace App\Models;

//use Illuminate\Database\Eloquent\Factories\HasFactory;//
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
class Cinema extends Model
{
    //use HasFactory;//
    //menambahkan softdelete
    use SoftDeletes;

    //mendaftarkan detail data (column)agar data data trsbt bisa di isi
    protected $fillable = ['name', 'location'];

    //mendefinisikan relasi, karena ke schedulenya itu man jadi jamak(s)
    public function schedules() {
        //hasMany() : one to many
        //hasOne() : one to one
        return $this->hasMany(schedule::class);
    }
}
