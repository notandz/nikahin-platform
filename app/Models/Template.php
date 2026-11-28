<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Template extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'slug',
        'category',
        'thumbnail_url',
        'demo_url',
        'design_data',
        'meta_data',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'meta_data' => 'array',
            'is_active' => 'boolean',
        ];
    }

    protected static function booted(): void
    {
        static::creating(function (Template $template) {
            if (empty($template->slug)) {
                $template->slug = Str::slug($template->name);
            }
            if (empty($template->design_data)) {
                // Skema JSON default komponen GrapesJS
                $template->design_data = json_encode([
                    'pages' => [
                        [
                            'component' => [
                                'type' => 'wrapper',
                                'components' => [
                                    [
                                        'type' => 'text',
                                        'content' => 'The Wedding of Romeo & Juliet',
                                    ]
                                ]
                            ]
                        ]
                    ],
                    'styles' => []
                ]);
            }
        });
    }

    public function orders(): HasMany
    {
        return $this->hasMany(Order::class);
    }
}
