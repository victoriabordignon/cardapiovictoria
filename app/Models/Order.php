<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'restaurant_id',
        'status',
        'notes',
        'subtotal',
        'payment_method',
        'payment_status',
    ];

    protected function casts(): array
    {
        return ['subtotal' => 'decimal:2'];
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function restaurant(): BelongsTo
    {
        return $this->belongsTo(User::class, 'restaurant_id');
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            'pending' => 'Recebido',
            'preparing' => 'Em preparo',
            'ready' => 'Pronto',
            'completed' => 'Concluído',
            'cancelled' => 'Cancelado',
            default => 'Status desconhecido',
        };
    }

    public function paymentMethodLabel(): ?string
    {
        return match ($this->payment_method) {
            'pix' => 'Pix combinado com o restaurante',
            'card' => 'Cartão presencial',
            'cash' => 'Dinheiro na entrega ou retirada',
            default => null,
        };
    }

    public function paymentStatusLabel(): string
    {
        return match ($this->payment_status) {
            'pending' => 'Aguardando confirmação',
            'paid' => 'Pago',
            default => 'Não confirmado',
        };
    }
}
