<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id',
        'order_number',
        'order_date',
        'total_amount',
        'status'
    ];

    public const STATUS_PENDING = 'in_attesa';
    public const STATUS_PROCESSING = 'in_lavorazione';
    public const STATUS_COMPLETED = 'completato';
    public const STATUS_CANCELLED = 'annullato';

    public const POSSIBLE_STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_PROCESSING,
        self::STATUS_COMPLETED,
        self::STATUS_CANCELLED
    ];

    public const CHANGEABLE_STATUSES = [
        self::STATUS_PENDING,
        self::STATUS_PROCESSING
    ];

    public function client(): BelongsTo
    {
        return $this->belongsTo(Client::class)->withTrashed();
    }

    //Verifica se lo stato può essere aggiornato.
    public function canUpdateStatus(string $newStatus): bool
    {
        // Se l'ordine ha stato non modificabile ritorna false
        if (!in_array($this->status, self::CHANGEABLE_STATUSES)) {
            return false;
        }

        $validTransitions = [
            self::STATUS_PENDING => [self::STATUS_PROCESSING, self::STATUS_CANCELLED],
            self::STATUS_PROCESSING => [self::STATUS_COMPLETED, self::STATUS_CANCELLED],
        ];

        return in_array($newStatus, $validTransitions[$this->status] ?? []);
    }
}
