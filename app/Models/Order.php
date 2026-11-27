<?php

namespace App\Models;

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'customer_id',
        'template_id',
        'package_id',
        'customer_name',
        'customer_whatsapp',
        'total_amount',
        'payment_status',
        'payment_verified_at',
        'payment_verified_by',
        'order_status',
        'notes',
    ];

    protected $attributes = [
        'payment_status' => 'unpaid',
        'order_status' => 'pending_payment',
    ];

    protected function casts(): array
    {
        return [
            'total_amount' => 'decimal:2',
            'payment_status' => PaymentStatus::class,
            'order_status' => OrderStatus::class,
            'payment_verified_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Order $order) {
            if (empty($order->order_number)) {
                $order->order_number = 'ORD-' . date('Ym') . '-' . strtoupper(Str::random(6));
            }
        });
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'customer_id');
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(Template::class);
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'payment_verified_by');
    }

    public function material(): HasOne
    {
        return $this->hasOne(OrderMaterial::class);
    }

    public function invitation(): HasOne
    {
        return $this->hasOne(Invitation::class);
    }

    /**
     * Konfirmasi pembayaran manual oleh admin.
     */
    public function verifyPayment(User $verifier): bool
    {
        $this->update([
            'payment_status' => PaymentStatus::Paid,
            'payment_verified_at' => now(),
            'payment_verified_by' => $verifier->id,
            'order_status' => OrderStatus::Paid,
        ]);

        return true;
    }

    /**
     * Gandakan master template menjadi salinan kerja undangan pesanan.
     * Logika ini memastikan master template TIDAK PERNAH terpengaruh.
     */
    public function createWorkingCopyInvitation(): Invitation
    {
        if ($this->invitation()->exists()) {
            return $this->invitation;
        }

        $template = $this->template;
        $slugBase = Str::slug($this->customer_name ?: 'undangan');
        $slug = $slugBase . '-' . strtolower(Str::random(5));

        $invitation = $this->invitation()->create([
            'customer_id' => $this->customer_id,
            'slug' => $slug,
            'title' => 'Undangan ' . $this->customer_name,
            'design_data' => $template->design_data ?: json_encode(['pages' => []]),
            'is_active' => true,
        ]);

        // Perbarui status pengerjaan pesanan
        if ($this->order_status === OrderStatus::Paid || $this->order_status === OrderStatus::PendingPayment) {
            $this->update(['order_status' => OrderStatus::InProgress]);
        }

        return $invitation;
    }
}
