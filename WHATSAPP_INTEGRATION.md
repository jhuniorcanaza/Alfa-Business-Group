# WhatsApp Integration - Guía de Implementación

## 📋 Resumen

Se ha implementado una integración completa de WhatsApp que permite a los asesores enviar sus reportes diarios directamente desde WhatsApp sin abrir la app. El bot usa **Grok AI** para extraer los 6 indicadores del mensaje del usuario de forma conversacional.

## 🏗️ Arquitectura

```
WhatsApp (Meta Cloud API)
    ↓ (Webhook)
WhatsappWebhookController
    ↓
WhatsappMessageProcessor (Grok AI)
    ↓
WhatsappConversation (Estado)
    ↓
ReporteDiario + ReporteLlamada (BD)
```

## 🔧 Componentes Creados

### 1. **Migration: `whatsapp_conversations` Table**
- Almacena el estado de cada conversación
- Tracking de datos extraidos
- Historial de mensajes
- Estado de validación

### 2. **Model: `WhatsappConversation`**
- Gestiona el ciclo de vida de la conversación
- Métodos helper: `isDataComplete()`, `getMissingFields()`
- Almacena datos en JSON para flexibilidad

### 3. **Service: `WhatsappMessageProcessor`**
- Procesa mensajes entrantes
- Integración con **Grok API** para extracción de datos
- Construcción de respuestas conversacionales
- Confirmación y guardado a BD

### 4. **Controller: `WhatsappWebhookController`**
- Verifica webhook de Meta (handshake)
- Recibe mensajes desde Meta Cloud API
- Marca mensajes como leídos
- Envía respuestas de vuelta

### 5. **Rutas API**
```
GET  /api/webhook/whatsapp  → verificación Meta
POST /api/webhook/whatsapp  → recibe mensajes
```

## 📦 Instalación

### Paso 1: Ejecutar Migraciones
```bash
php artisan migrate
```

Esto crea la tabla `whatsapp_conversations`.

### Paso 2: Variables de Entorno (.env)
Ya están configuradas:
```env
META_WHATSAPP_TOKEN=EAAVw...
META_VERIFY_TOKEN=alfa_verify_token_2026
GROK_API_KEY=xai-Dbh59...
```

### Paso 3: Configurar Webhook en Meta

En Meta Developer Dashboard:
1. Ve a **App Settings** → **WhatsApp**
2. En **Webhook**, configura:
   - **Callback URL**: `https://tu-dominio.com/api/webhook/whatsapp`
   - **Verify Token**: `alfa_verify_token_2026`
3. En **Webhook Fields**, selecciona:
   - `messages`
   - `message_status`
   - `message_template_status_update`

## 🔄 Flujo Conversacional

### Ejemplo 1: Mensaje de Texto
```
Usuario:  "Hoy visité 5 propiedades, hice 3 captaciones con letrero, 2 con exclusiva, 
           cerré 1 venta, hice 8 llamadas a los números 79123456 y 70987654, 
           y subí 2 propiedades a AlphaX"

Bot:      "📊 *Resumen de tu reporte diario:*
           👁️ Visitas: 5
           🏷️ Letrero: 2
           📋 Exclusiva: 2
           ✅ Cierres: 1
           📞 Llamadas: 8
           🏠 Propiedades: 2
           
           ¿Es correcto? Responde *SÍ* o *NO*"

Usuario:  "Sí"

Bot:      "✅ Tu reporte diario ha sido guardado exitosamente. 
           Puedes verlo en tu historial en la app."
```

### Ejemplo 2: Conversación Escalonada
```
Usuario:  "Hice 5 visitas y 3 llamadas"

Bot:      "Falta información. 📝
           ¿Cuántas *Captaciones con Letrero* tuviste hoy?"

Usuario:  "2"

Bot:      "¿Cuántas *Captaciones con Exclusiva*?"

Usuario:  "1"

Bot:      "¿Cuántos *Cierres Realizados*?"

Usuario:  "0"

Bot:      "¿Cuántas *Propiedades en Sistema*?"

Usuario:  "3"

Bot:      "📊 *Resumen de tu reporte diario:*
           ... (muestra resumen)
           ¿Es correcto?"
```

## 🤖 Cómo Funciona Grok AI

El servicio `WhatsappMessageProcessor` envía el mensaje al **Grok API** con un prompt especializado:

```
Extrae los siguientes datos del mensaje del usuario (en números enteros, mínimo 0):
- visitas_realizadas
- captaciones_letrero
- captaciones_exclusiva
- cierres
- llamadas_realizadas
- phone_numbers (array)
- propiedades_sistema
```

**Grok** analiza el texto en español y devuelve JSON con los datos extraidos.

## 📱 Identificación de Usuario

El sistema identifica al asesor por su número de teléfono:
1. Meta envía el número de WhatsApp (`wa_id`)
2. Se busca un User con ese `telefono`
3. Si no existe, se crea una conversación anónima esperando confirmación manual

## 💾 Guardado a Base de Datos

Cuando el usuario confirma (escribe "Sí", "ok", etc.):
1. Se crea un `ReporteDiario` con los 6 indicadores
2. Se asocia `origen_reporte = 'whatsapp'`
3. Se crean registros en `ReporteLlamada` con los números telefónicos
4. El reporte aparece inmediatamente en el historial del asesor en la app

## 🧪 Testing Local

### Test 1: Verificar Webhook
```bash
curl -X GET "http://localhost:8000/api/webhook/whatsapp?hub_mode=subscribe&hub_verify_token=alfa_verify_token_2026&hub_challenge=test_challenge_123"

# Debe retornar: test_challenge_123
```

### Test 2: Simular Mensaje de Meta
```bash
curl -X POST http://localhost:8000/api/webhook/whatsapp \
  -H "Content-Type: application/json" \
  -d '{
    "object": "whatsapp_business_account",
    "entry": [{
      "changes": [{
        "field": "messages",
        "value": {
          "messages": [{
            "id": "msg_123",
            "type": "text",
            "timestamp": "1234567890",
            "text": {
              "body": "Hoy hice 5 visitas, 3 llamadas, 2 captaciones con letrero, 1 con exclusiva, 0 cierres, 2 propiedades"
            }
          }],
          "contacts": [{
            "wa_id": "59179123456"
          }],
          "metadata": {}
        }
      }]
    }]
  }'
```

## 🔍 Debugging

### Ver logs de WhatsApp
```bash
tail -f storage/logs/whatsapp.log
```

### Ver conversaciones en BD
```sql
SELECT * FROM whatsapp_conversations 
WHERE created_at >= DATE_SUB(NOW(), INTERVAL 1 HOUR);
```

### Revisar datos extraidos
```sql
SELECT whatsapp_number, extracted_data, status FROM whatsapp_conversations 
ORDER BY created_at DESC LIMIT 5;
```

## ⚠️ Consideraciones Importantes

1. **Transcripción de Voz**: El código está listo pero la transcripción de notas de voz requiere integración con una API de transcripción (Google Cloud Speech, Deepgram, etc.)

2. **Rate Limiting**: Meta limita a ~1000 mensajes/día. Para producción, considera queue jobs async.

3. **Error Handling**: Los errores se loguean en `storage/logs/whatsapp.log`

4. **Privacidad**: Los números telefónicos se almacenan en la BD. Asegúrate de cumplir GDPR/regulaciones locales.

5. **Dominio Público**: Asegúrate que tu servidor sea accesible desde Internet (no localhost) para que Meta pueda enviar webhooks.

## 🚀 Próximos Pasos

1. **Ejecutar migraciones** en tu servidor
2. **Configurar webhook** en Meta Developer Dashboard
3. **Probar** con un número de WhatsApp real
4. **Monitorear** logs y conversaciones
5. **Integrar transcripción de voz** (opcional)
6. **Agregar notificaciones push** cuando se reciba un reporte

## 📊 Métricas y Monitoreo

Considera agregar:
- Total de mensajes procesados
- Tasa de conversión (mensajes → reportes guardados)
- Tiempo promedio de conversación
- Errores en extracción de datos

Ejemplo de query:
```sql
SELECT 
  DATE(created_at) as fecha,
  COUNT(*) as total_conversaciones,
  SUM(IF(status = 'completed', 1, 0)) as reportes_completados,
  AVG(CHAR_LENGTH(JSON_EXTRACT(conversation_history, '$'))) as promedio_mensajes
FROM whatsapp_conversations
GROUP BY DATE(created_at);
```
