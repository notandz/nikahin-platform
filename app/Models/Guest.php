<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Guest extends Model
{
    use HasFactory;

    protected $fillable = [
        'invitation_id',
        'name',
        'phone',
        'category',
        'is_sent',
        'sent_at',
    ];

    protected function casts(): array
    {
        return [
            'is_sent' => 'boolean',
            'sent_at' => 'datetime',
        ];
    }

    public function invitation(): BelongsTo
    {
        return $this->belongsTo(Invitation::class);
    }

    /**
     * Menghasilkan tautan personal undangan untuk tamu ini.
     */
    public function getPersonalInvitationUrlAttribute(): string
    {
        return url('/u/' . $this->invitation->slug . '?to=' . urlencode($this->name));
    }

    /**
     * Menghasilkan URL langsung ke WhatsApp Web / App.
     */
    public function getWhatsAppShareUrl(string $templateMessage = ''): string
    {
        $link = $this->personal_invitation_url;
        $title = $this->invitation->title ?: 'Pernikahan Kami';

        if (empty($templateMessage)) {
            $message = "Kepada Yth. Bpk/Ibu/Saudara/i *{$this->name}*,\n\n"
                     . "Tanpa mengurangi rasa hormat, perkenankan kami mengundang Anda untuk hadir dan memberikan doa restu pada acara pernikahan kami:\n"
                     . "*{$title}*\n\n"
                     . "Detail acara dan konfirmasi kehadiran dapat dilihat melalui tautan undangan online berikut:\n"
                     . "{$link}\n\n"
                     . "Merupakan suatu kehormatan dan kebahagiaan bagi kami apabila Anda berkenan hadir.\n"
                     . "Terima kasih.";
        } else {
            $message = str_replace(
                ['{{nama_tamu}}', '{{link_undangan}}', '{{judul_undangan}}'],
                [$this->name, $link, $title],
                $templateMessage
            );
        }

        $phone = preg_replace('/[^0-9]/', '', $this->phone ?? '');
        if (!empty($phone)) {
            if (str_starts_with($phone, '0')) {
                $phone = '62' . substr($phone, 1);
            }
            return 'https://api.whatsapp.com/send?phone=' . $phone . '&text=' . urlencode($message);
        }

        return 'https://api.whatsapp.com/send?text=' . urlencode($message);
    }
}
