<?php

namespace App\Http\Controllers;

use App\Services\WhatsappMessageProcessor;
use App\Models\WhatsappConversation;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsappWebhookController extends Controller
{
    private string $metaApiUrl = 'https://graph.instagram.com/v18.0';
    private string $metaAccessToken;
    private string $metaVerifyToken;

    public function __construct()
    {
        $this->metaAccessToken = config('services.meta.whatsapp_token');
        $this->metaVerifyToken = config('services.meta.verify_token', 'alfa_verify_token_2026');
    }

    /**
     * Maneja la verificación del webhook de Meta
     */
    public function verify(Request $request)
    {
        $mode = $request->query('hub_mode');
        $token = $request->query('hub_verify_token');
        $challenge = $request->query('hub_challenge');

        if ($mode === 'subscribe' && $token === $this->metaVerifyToken) {
            return response($challenge, 200);
        }

        return response('Unauthorized', 403);
    }

    /**
     * Recibe mensajes del webhook de Meta
     */
    public function receive(Request $request)
    {
        $data = $request->json()->all();

        // Log para debugging
        Log::channel('whatsapp')->info('Webhook received', $data);

        // Procesar cambios
        if ($data['object'] === 'whatsapp_business_account') {
            foreach ($data['entry'] ?? [] as $entry) {
                foreach ($entry['changes'] ?? [] as $change) {
                    if ($change['field'] === 'messages') {
                        $this->handleMessage($change['value']);
                    }
                }
            }
        }

        return response()->json(['status' => 'ok']);
    }

    /**
     * Maneja mensajes entrantes
     */
    private function handleMessage(array $messageData)
    {
        $messages = $messageData['messages'] ?? [];
        $contacts = $messageData['contacts'] ?? [];
        $metadata = $messageData['metadata'] ?? [];

        foreach ($messages as $message) {
            $phoneNumber = $contacts[0]['wa_id'] ?? null;
            $messageId = $message['id'];
            $timestamp = $message['timestamp'];
            $type = $message['type'];

            if (!$phoneNumber) {
                Log::error('No phone number in message');
                continue;
            }

            try {
                $this->processIncomingMessage($phoneNumber, $message);
                $this->markMessageAsRead($messageId);
            } catch (\Exception $e) {
                Log::error('Error processing message: ' . $e->getMessage());
                $this->sendErrorMessage($phoneNumber);
            }
        }
    }

    /**
     * Procesa el mensaje entrante
     */
    private function processIncomingMessage(string $phoneNumber, array $message)
    {
        $processor = new WhatsappMessageProcessor();
        $type = $message['type'];
        $text = '';
        $mediaType = null;

        // Extraer contenido según tipo
        if ($type === 'text') {
            $text = $message['text']['body'] ?? '';
        } elseif ($type === 'audio') {
            $mediaType = 'voice';
            $text = "Nota de voz recibida";
        } elseif ($type === 'image') {
            // Placeholder para imágenes
            $text = "Imagen recibida (no procesada)";
        } else {
            $this->sendMessage($phoneNumber, "❌ Tipo de mensaje no soportado. Por favor envía texto o nota de voz.");
            return;
        }

        // Procesar con Grok
        $result = $processor->processMessage($phoneNumber, $text, $mediaType);

        if ($result['success']) {
            $response = $result['response'];

            // Si usuario dice SI o confirmó
            if ($this->isConfirmation($text)) {
                $saveResult = $processor->confirmAndSaveReport($result['conversation_id']);
                $this->sendMessage($phoneNumber, $saveResult['message']);
            } else {
                // Enviar respuesta del bot
                $this->sendMessage($phoneNumber, $response['message']);

                // Guardar info de qué campo espera
                if ($response['action'] === 'await_field_input') {
                    $result['conversation']->stage = 'extracting';
                    $result['conversation']->save();
                }
            }
        } else {
            $this->sendErrorMessage($phoneNumber);
        }
    }

    /**
     * Verifica si es una confirmación (SÍ, si, yes, ok, etc.)
     */
    private function isConfirmation(string $text): bool
    {
        $confirmations = ['sí', 'si', 'yes', 'ok', 'okey', 'yep', 'confirmo', 'correcto', 'está bien'];
        $lower = strtolower(trim($text));

        return in_array($lower, $confirmations);
    }

    /**
     * Envía un mensaje vía Meta API
     */
    private function sendMessage(string $phoneNumber, string $message)
    {
        try {
            Http::post("{$this->metaApiUrl}/me/messages", [
                'messaging_product' => 'whatsapp',
                'to' => $phoneNumber,
                'type' => 'text',
                'text' => [
                    'preview_url' => false,
                    'body' => $message,
                ],
            ])
            ->withToken($this->metaAccessToken);
        } catch (\Exception $e) {
            Log::error('Error sending message: ' . $e->getMessage());
        }
    }

    /**
     * Marca un mensaje como leído
     */
    private function markMessageAsRead(string $messageId)
    {
        try {
            Http::post("{$this->metaApiUrl}/{$messageId}", [
                'status' => 'read',
            ])
            ->withToken($this->metaAccessToken);
        } catch (\Exception $e) {
            Log::error('Error marking message as read: ' . $e->getMessage());
        }
    }

    /**
     * Envía mensaje de error
     */
    private function sendErrorMessage(string $phoneNumber)
    {
        $this->sendMessage(
            $phoneNumber,
            "❌ Hubo un error procesando tu mensaje. Por favor intenta de nuevo."
        );
    }
}
