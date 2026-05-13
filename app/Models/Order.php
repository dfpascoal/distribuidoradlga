<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'school_id','order_date','expected_delivery_date','status','total_amount','notes'
    ];

    protected $casts = [
        'order_date'             => 'date',
        'expected_delivery_date' => 'date',
    ];

    public function school()
    {
        return $this->belongsTo(School::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    public static function statusLabel(string $status): string
    {
        return match($status) {
            'pendente'          => 'Pendente',
            'em_separacao'      => 'Em Separação',
            'saiu_para_entrega' => 'Saiu para Entrega',
            'entregue'          => 'Entregue',
            'cancelado'         => 'Cancelado',
            default             => $status,
        };
    }

    public static function statusColor(string $status): string
    {
        return match($status) {
            'pendente'          => 'warning',
            'em_separacao'      => 'info',
            'saiu_para_entrega' => 'primary',
            'entregue'          => 'success',
            'cancelado'         => 'danger',
            default             => 'secondary',
        };
    }
}
