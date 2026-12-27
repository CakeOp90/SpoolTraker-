<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PrintJob extends Model
{
    //task2:fields the form can save
    protected $fillable = ['filament_id','design_id','grams_used','print_date'];

    //task2: relationships
    public function filament()
    {
        return $this->belongsTo(Filament::class);
    }

    //task2: relationships
    public function design()
    {
        return $this->belongsTo(Design::class);
    }   

    //Task 5 cost = price one gram of filament * grams used
    public function cost()
    {
          return $this->filament->price / $this->filament->spool_weight * $this->grams_used;
    }
    use HasFactory;
}
