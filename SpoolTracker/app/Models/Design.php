<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Design extends Model
{
    //task2:fields the form can save
    protected $fillable = ['name','description'];

    //task2: realtiships
    public function printJobs()
    {
        return $this->hasMany(PrintJob::class);
    }


    use HasFactory;
}
