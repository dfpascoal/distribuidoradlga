<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class School extends Model
{
    protected $fillable = ['name','document','responsible_name','phone','email','address','city','state','notes'];

    public function orders()
    {
        return $this->hasMany(Order::class);
    }
}
