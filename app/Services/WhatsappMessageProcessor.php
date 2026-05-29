<?php

namespace App\Services;

use App\Models\WhatsappConversation;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\Http;

class WhatsappMessageProcessor
{
    private string $grokApiKey;
    private string $grokApiUrl = 'https://api.x.ai/v1/chat/completions';

    public function __construct()
    {
        $this->grokApiKey = config('services.grok.api_key');
    }

    /**
     * Procesa un mensaje de WhatsApp y extrae datos con Grok
     */
    public function processMessage(string $phoneNumber, string $messageText, ?string $mediaType = null): array
    {
        // 1. Buscar o crear conversación
        $conversation = WhatsappConversation::where('whatsapp_number', $phoneNumber)
            ->orderByDesc('created_at')
            ->first();

        if (!$conversation) {
            $conversation = new WhatsappConversation([
                'whatsapp_number' => $phoneNumber,
                'status' => 'waiting_input',
                'stage' => 'initial',
            ]);
        }

        $conversation->addMessageToHistory('user', $messageText);
        $conversation->last_message_at = Carbon::now('America/La_Paz');

        // 2. Si es una nota de voz, transcribir (placeholder para futura integración)
        if ($mediaType === 'voice') {
            $messageText = $this->transcribeAudio($mediaType);
        }

        // 3. Enviar a Grok para extraer datos
        $extractedData = $this->extractDataWithGrok($messageText, $conversation);

        // 4. Fusionar con datos previos
        $currentData = $conversation->extracted_data ?? [];
        $conversation->extracted_data = array_merge($currentData, $extractedData);

        // 5. Determinar siguiente acción
        if ($conversation->isDataComplete()) {
            $conversation->status = 'confirming_data';
            $conversation->stage = 'validating';
            $response = $this->buildConfirmationMessage($conversation);
        } else {
            $missing = $conversation->getMissingFields();
            $response = $this->buildFieldRequestMessage($conversation, $missing);
        }

        $conversation->addMessageToHistory('bot', $response['message']);
        $conversation->save();

        return [
            'success' => true,
            'conversation_id' => $conversation->id,
            'response' => $response,
            'conversation' => $conversation,
        ];
    }

    /**
     * Confirma los datos y crea el reporte
     */
    public function confirmAndSaveReport(int $conversationId): array
    {
        $conversation = WhatsappConversation::findOrFail($conversationId);

        // Verificar que el usuario existe y es asesor
        if (!$conversation->asesor_id) {
            $asesor = User::where('telefono', $conversation->whatsapp_number)
                ->where('rol', 'Asesor')
                ->first();

            if (!$asesor) {
                return [
                    'success' => false,
                    'message' => 'No se encontró un asesor asociado a este número.',
                ];
            }

            $conversation->asesor_id = $asesor->id;
        }

        // Crear reporte diario
        $asesor = $conversation->asesor;
        $asesorEquipo = $asesor->asesorEquipo;

        $report = $asesor->dailyReports()->create([
            'equipo_id' => $asesorEquipo->equipo_id ?? null,
            'fecha' => Carbon::now('America/La_Paz')->toDateString(),
            'visitas_realizadas' => $conversation->extracted_data['visitas_realizadas'] ?? 0,
            'captaciones_letrero' => $conversation->extracted_data['captaciones_letrero'] ?? 0,
            'captaciones_exclusiva' => $conversation->extracted_data['captaciones_exclusiva'] ?? 0,
            'cierres' => $conversation->extracted_data['cierres'] ?? 0,
            'llamadas_realizadas' => $conversation->extracted_data['llamadas_realizadas'] ?? 0,
            'propiedades_sistema' => $conversation->extracted_data['propiedades_sistema'] ?? 0,
            'origen_reporte' => 'WhatsApp_Texto',
        ]);

        // Si hay números telefónicos, guardarlos en reporte_llamadas
        if (!empty($conversation->extracted_data['phone_numbers'])) {
            foreach ($conversation->extracted_data['phone_numbers'] as $number) {
                $report->llamadasDetalle()->create([
                    'numero_telefono' => $number,
                    'hora_registro' => Carbon::now('America/La_Paz'),
                ]);
            }
        }

        $conversation->status = 'completed';
        $conversation->stage = 'confirmed';
        $conversation->save();

        return [
            'success' => true,
            'report_id' => $report->id,
            'message' => '✅ Tu reporte diario ha sido guardado exitosamente. Puedes verlo en tu historial en la app.',
        ];
    }

    /**
     * Extrae datos con Grok API
     */
    private function extractDataWithGrok(string $messageText, WhatsappConversation $conversation): array
    {
        $prompt = $this->buildExtractionPrompt($messageText, $conversation);

        try {
            $response = Http::withToken($this->grokApiKey)
                ->post($this->grokApiUrl, [
                    'model' => 'grok-2',
                    'messages' => [
                        [
                            'role' => 'system',
                            'content' => 'Eres un asistente especializado en extraer datos de reportes diarios inmobiliarios. Siempre responde en formato JSON.',
                        ],
                        [
                            'role' => 'user',
                            'content' => $prompt,
                        ],
                    ],
                    'temperature' => 0.7,
                ]);

            if (!$response->successful()) {
                return [];
            }

            $data = json_decode($response->json()['choices'][0]['message']['content'], true);
            return $data ?? [];
        } catch (\Exception $e) {
            \Log::error('Grok API Error: ' . $e->getMessage());
            return [];
        }
    }

    /**
     * Construye el prompt para Grok
     */
    private function buildExtractionPrompt(string $messageText, WhatsappConversation $conversation): string
    {
        $currentData = $conversation->extracted_data ?? [];
        $currentDataStr = json_encode($currentData, JSON_PRETTY_PRINT);

        return <<<PROMPT
Extrae los siguientes datos del mensaje del usuario (en números enteros, mínimo 0):
- visitas_realizadas: número de visitas a propiedades
- captaciones_letrero: captaciones donde se colocó letrero físico
- captaciones_exclusiva: captaciones con contrato de exclusiva
- cierres: operaciones cerradas (venta, anticrético, alquiler)
- llamadas_realizadas: número total de llamadas
- phone_numbers: array de números de teléfono mencionados (ej: ["79123456", "70987654"])
- propiedades_sistema: cantidad de propiedades subidas al sistema AlphaX

Datos actuales en la conversación:
$currentDataStr

Mensaje del usuario:
"$messageText"

Responde SOLO con JSON válido. Si no encuentras un valor, omítelo del JSON.
PROMPT;
    }

    /**
     * Construye mensaje de confirmación
     */
    private function buildConfirmationMessage(WhatsappConversation $conversation): array
    {
        $data = $conversation->extracted_data;

        $summary = "📊 *Resumen de tu reporte diario:*\n\n";
        $summary .= "👁️ Visitas: " . ($data['visitas_realizadas'] ?? 0) . "\n";
        $summary .= "🏷️ Letrero: " . ($data['captaciones_letrero'] ?? 0) . "\n";
        $summary .= "📋 Exclusiva: " . ($data['captaciones_exclusiva'] ?? 0) . "\n";
        $summary .= "✅ Cierres: " . ($data['cierres'] ?? 0) . "\n";
        $summary .= "📞 Llamadas: " . ($data['llamadas_realizadas'] ?? 0) . "\n";
        $summary .= "🏠 Propiedades: " . ($data['propiedades_sistema'] ?? 0) . "\n\n";
        $summary .= "¿Es correcto? Responde *SÍ* o *NO*";

        return [
            'message' => $summary,
            'action' => 'await_confirmation',
        ];
    }

    /**
     * Construye mensaje pidiendo campos faltantes
     */
    private function buildFieldRequestMessage(WhatsappConversation $conversation, array $missing): array
    {
        $field = $missing[0];
        $label = $conversation->getFieldLabel($field);

        $message = "Falta información. 📝\n\n";
        $message .= "¿Cuántos *$label* tuviste hoy?";

        return [
            'message' => $message,
            'action' => 'await_field_input',
            'missing_field' => $field,
        ];
    }

    /**
     * Transcribe una nota de voz (placeholder)
     */
    private function transcribeAudio(string $mediaType): string
    {
        // TODO: Integrar con API de transcripción (Google Cloud Speech-to-Text, Deepgram, etc.)
        return "Nota de voz recibida - transcripción pendiente";
    }
}
