<?php

namespace App\Http\Controllers;

use App\Models\WhatsappConversation;
use App\Services\WhatsappMessageProcessor;
use Illuminate\Http\Request;

/**
 * Controlador de test para simular mensajes de WhatsApp sin Meta
 * Uso: http://localhost:8000/test-whatsapp?phone=59179123456&message=Hice%205%20visitas
 */
class WhatsappTestController extends Controller
{
    public function testMessage(Request $request)
    {
        $phone = $request->query('phone', '59179123456');
        $message = $request->query('message', 'Hoy hice 5 visitas, 3 llamadas, 2 captaciones con letrero, 1 con exclusiva, 0 cierres, 2 propiedades');

        $processor = new WhatsappMessageProcessor();
        $result = $processor->processMessage($phone, $message);

        return response()->json([
            'success' => $result['success'],
            'response' => $result['response'],
            'conversation_id' => $result['conversation_id'],
            'extracted_data' => $result['conversation']->extracted_data,
            'status' => $result['conversation']->status,
        ]);
    }

    public function testConfirm(Request $request)
    {
        $conversationId = $request->query('conversation_id');

        $processor = new WhatsappMessageProcessor();
        $result = $processor->confirmAndSaveReport((int)$conversationId);

        return response()->json($result);
    }

    public function getConversations()
    {
        $conversations = WhatsappConversation::orderByDesc('created_at')
            ->limit(10)
            ->get()
            ->map(function ($conv) {
                return [
                    'id' => $conv->id,
                    'phone' => $conv->whatsapp_number,
                    'status' => $conv->status,
                    'stage' => $conv->stage,
                    'extracted_data' => $conv->extracted_data,
                    'history_count' => count($conv->conversation_history ?? []),
                    'created_at' => $conv->created_at,
                ];
            });

        return response()->json($conversations);
    }
}
