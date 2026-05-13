<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    protected $fillable = ['name','document','phone','email','address','city','state','notes'];

    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
