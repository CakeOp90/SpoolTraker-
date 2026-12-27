<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Filament extends Model
{

  //task2:fields the form can save

  protected $fillable = ['material','colour','price','spool_weight','low_threshold'];

  public function printJobs()
  {
    return $this->hasMany(PrintJob::class);
  }

  //task 5 caluation left (spool_weight - grams_used)
  public function remaining()
  {
    return $this->spool_weight - $this->printJobs()->sum('grams_used');
  }

  //is the spoll at or below the warning threshold
  public function isLow()
  {
    return $this->remaining() <= $this->low_threshold;
  }


    use HasFactory;
}
