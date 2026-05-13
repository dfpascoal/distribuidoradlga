<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Distributor extends Model
{
    protected $fillable = ['name','document','phone','email','address','city','state','logo','notes'];
}
