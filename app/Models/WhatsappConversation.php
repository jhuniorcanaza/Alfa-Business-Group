<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class WhatsappConversation extends Model
{
    protected $table = 'whatsapp_conversations';

    protected $fillable = [
        'asesor_id',
        'whatsapp_number',
        'extracted_data',
        'conversation_history',
        'status',
        'stage',
        'last_message_at',
    ];

    protected $casts = [
        'extracted_data' => 'array',
        'conversation_history' => 'array',
        'last_message_at' => 'datetime',
    ];

    public function asesor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'asesor_id');
    }

    public function addMessageToHistory(string $role, string $message): void
    {
        $history = $this->conversation_history ?? [];
        $history[] = [
            'role' => $role, // 'user' o 'bot'
            'message' => $message,
            'timestamp' => Carbon::now('America/La_Paz')->toIso8601String(),
        ];
        $this->conversation_history = $history;
    }

    public function isDataComplete(): bool
    {
        $data = $this->extracted_data ?? [];
        $required = ['visitas_realizadas', 'captaciones_letrero', 'captaciones_exclusiva', 'cierres', 'llamadas_realizadas', 'propiedades_sistema'];

        foreach ($required as $field) {
            if (!isset($data[$field]) || $data[$field] === null || $data[$field] === '') {
                return false;
            }
        }

        return true;
    }

    public function getMissingFields(): array
    {
        $data = $this->extracted_data ?? [];
        $required = ['visitas_realizadas', 'captaciones_letrero', 'captaciones_exclusiva', 'cierres', 'llamadas_realizadas', 'propiedades_sistema'];
        $missing = [];

        foreach ($required as $field) {
            if (!isset($data[$field]) || $data[$field] === null || $data[$field] === '') {
                $missing[] = $field;
            }
        }

        return $missing;
    }

    public function getFieldLabel(string $field): string
    {
        $labels = [
            'visitas_realizadas' => 'Visitas Realizadas',
            'captaciones_letrero' => 'Captaciones con Letrero',
            'captaciones_exclusiva' => 'Captaciones con Exclusiva',
            'cierres' => 'Cierres Realizados',
            'llamadas_realizadas' => 'Llamadas Realizadas',
            'propiedades_sistema' => 'Propiedades en Sistema',
        ];

        return $labels[$field] ?? $field;
    }
}
