# WhatsApp Integration - Referencia Técnica Completa

## 🎯 Objetivo General

Permitir que asesores inmobiliarios envíen su reporte diario desde WhatsApp sin abrir la app móvil. El bot conversacional extrae los 6 indicadores automáticamente usando IA (Grok).

## 📐 Arquitectura General

```
┌─────────────────────────────────────────────────────────────┐
│ Asesor envía mensajes al número WhatsApp Business          │
└─────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────┐
│ Meta Cloud API → Webhook POST → /api/webhook/whatsapp      │
└─────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────┐
│ WhatsappWebhookController                                   │
│  - Valida el webhook                                        │
│  - Extrae phone, message, type                              │
│  - Marca como leído                                         │
└─────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────┐
│ WhatsappMessageProcessor                                    │
│  - Busca/crea WhatsappConversation                          │
│  - Envía a Grok API para extracción                         │
│  - Guarda datos en JSON                                     │
│  - Construye respuesta conversacional                       │
└─────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────┐
│ Si datos completos:                                         │
│  - Pide confirmación al usuario                             │
│ Si faltan datos:                                            │
│  - Pregunta campo por campo                                 │
└─────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────┐
│ Usuario confirma (escribe "sí", "ok", etc.)                │
└─────────────────────────────────────────────────────────────┘
                              ↓
┌─────────────────────────────────────────────────────────────┐
│ Crear ReporteDiario + ReporteLlamada en BD                 │
│ origen_reporte = 'whatsapp'                                 │
│ Aparece en historial del asesor en la app                   │
└─────────────────────────────────────────────────────────────┘
```

## 📁 Estructura de Archivos

```
Alfa-Business-Group/
├── app/
│   ├── Models/
│   │   └── WhatsappConversation.php          [NEW] Modelo de conversación
│   ├── Services/
│   │   └── WhatsappMessageProcessor.php      [NEW] Lógica principal
│   ├── Http/Controllers/
│   │   ├── WhatsappWebhookController.php     [NEW] Recibe webhooks de Meta
│   │   └── WhatsappTestController.php        [NEW] Tests locales
│   └── Jobs/
│       └── ProcessWhatsappMessage.php        [NEW] Queue job (opcional)
├── database/
│   └── migrations/
│       └── 2026_05_28_000000_create_whatsapp_conversations_table.php [NEW]
├── routes/
│   └── web.php                               [MODIFIED] +webhook routes
├── config/
│   ├── services.php                          [MODIFIED] +meta, +grok
│   └── logging.php                           [MODIFIED] +whatsapp channel
├── .env                                      [MODIFIED] +API keys
├── WHATSAPP_INTEGRATION.md                   [NEW] Guía de implementación
├── WHATSAPP_SETUP.md                         [NEW] Guía rápida
└── WHATSAPP_TECH.md                          [THIS FILE]
```

## 🔄 Flujos de Datos Detallados

### Flujo 1: Mensaje Completo

```
Input:
{
  "from": "59179123456",
  "message": "Hoy hice 5 visitas, 3 llamadas a 79123456 y 70987654, 2 letrero, 1 exclusiva, 1 cierre, 2 propiedades"
}

↓ WhatsappMessageProcessor.processMessage()

Grok API Input:
POST https://api.x.ai/v1/chat/completions
{
  "model": "grok-2",
  "messages": [{
    "role": "system",
    "content": "Eres un asistente especializado en extraer datos..."
  }, {
    "role": "user",
    "content": "Extrae: visitas_realizadas, captaciones_letrero, ..."
  }]
}

↓

Grok API Output:
{
  "visitas_realizadas": 5,
  "captaciones_letrero": 2,
  "captaciones_exclusiva": 1,
  "cierres": 1,
  "llamadas_realizadas": 3,
  "phone_numbers": ["79123456", "70987654"],
  "propiedades_sistema": 2
}

↓

WhatsappConversation.extracted_data = {...}
WhatsappConversation.status = "confirming_data"
WhatsappConversation.stage = "validating"

↓

Output Message:
"📊 Resumen de tu reporte...
¿Es correcto? Responde SÍ o NO"

↓ Meta API

Response sent to user on WhatsApp
```

### Flujo 2: Conversación Escalonada

```
Input 1: "Hice 5 visitas y 3 llamadas"

Grok extrae: {visitas_realizadas: 5, llamadas_realizadas: 3}
Missing: captaciones_letrero, captaciones_exclusiva, cierres, propiedades_sistema

Output: "¿Cuántas Captaciones con Letrero?"

↓

Input 2: "2"
Actualiza extracted_data: {captaciones_letrero: 2}
Missing: captaciones_exclusiva, cierres, propiedades_sistema

Output: "¿Cuántas Captaciones con Exclusiva?"

↓

... (continúa hasta completar)

↓

Input N: "3"
Completa todos los campos

Output: "📊 Resumen... ¿Correcto?"

↓

Input Confirmación: "Sí"

→ Guardar en BD
```

## 🤖 Integración con Grok AI

### Prompt Estructura

```
Rol: "Eres un asistente especializado en extraer datos de reportes diarios inmobiliarios"

Instrucción:
"Extrae los siguientes datos del mensaje del usuario:
- visitas_realizadas: número de visitas (entero, min 0)
- captaciones_letrero: captaciones con letrero (entero, min 0)
- captaciones_exclusiva: captaciones con exclusiva (entero, min 0)
- cierres: operaciones cerradas (entero, min 0)
- llamadas_realizadas: total de llamadas (entero, min 0)
- phone_numbers: array de números de teléfono (ej: ['79123456', '70987654'])
- propiedades_sistema: propiedades en AlphaX (entero, min 0)

Datos actuales en conversación: {...}
Mensaje: '...'"

Output: JSON válido o vacío si no encuentra datos
```

### Ejemplo de Respuesta Grok

```json
{
  "visitas_realizadas": 5,
  "captaciones_letrero": 2,
  "captaciones_exclusiva": 1,
  "cierres": 1,
  "llamadas_realizadas": 3,
  "phone_numbers": ["79123456", "70987654"],
  "propiedades_sistema": 2
}
```

## 📦 Modelo de Datos: WhatsappConversation

### Schema

```sql
CREATE TABLE whatsapp_conversations (
    id BIGINT UNSIGNED PRIMARY KEY,
    asesor_id BIGINT UNSIGNED NULL,              -- FK a usuarios
    whatsapp_number VARCHAR(20) NOT NULL,        -- 59179123456
    extracted_data JSON DEFAULT '{}',            -- Los 6 indicadores
    conversation_history JSON DEFAULT '[]',      -- [{role, message, timestamp}, ...]
    status ENUM(
        'waiting_input',      -- Esperando mensaje del usuario
        'confirming_data',    -- Pidiendo confirmación
        'completed',          -- Guardado exitosamente
        'error'               -- Error en proceso
    ) DEFAULT 'waiting_input',
    stage ENUM(
        'initial',            -- Conversación nueva
        'extracting',         -- Extrayendo datos
        'validating',         -- Validando campos
        'confirmed',          -- Usuario confirmó
        'failed'              -- Falló
    ) DEFAULT 'initial',
    last_message_at TIMESTAMP,
    created_at TIMESTAMP,
    updated_at TIMESTAMP,
    FOREIGN KEY (asesor_id) REFERENCES usuarios(id)
);
```

### Ciclo de Vida

```
INITIAL
  ↓ (recibe mensaje)
WAITING_INPUT
  ↓ (Grok extrae datos)
EXTRACTING
  ↓ (¿completo?)
  ├─ SÍ → CONFIRMING_DATA → VALIDATING → (usuario dice sí) → CONFIRMED → COMPLETED
  └─ NO → WAITING_INPUT (pide campos faltantes)
```

## 🔐 Identificación del Usuario

### Mapeo: WhatsApp → Asesor

```
Meta envía:
{
  "contacts": [{
    "wa_id": "59179123456"  // Este es el número
  }]
}

↓

SELECT asesor_id FROM usuarios WHERE telefono = '59179123456'

↓

Si existe: asocia conversation.asesor_id
Si NO existe: guardará anonimamente, esperará confirmación manual
```

### Validación

- El número debe estar en formato internacional sin '+' (ej: 59179123456)
- Se busca en la columna `usuarios.telefono`
- Si no coincide exactamente, la conversación es anónima

## 💾 Guardado a Base de Datos

### Transacción al Confirmar

```php
$processor->confirmAndSaveReport($conversationId)
  ↓
  1. Encontrar WhatsappConversation por ID
  2. Validar que asesor_id existe o buscarlo por teléfono
  3. Crear ReporteDiario:
     {
       asesor_id,
       equipo_id,                    // Del asesorEquipo
       fecha,                        // Hoy
       visitas_realizadas,
       captaciones_letrero,
       captaciones_exclusiva,
       cierres,
       llamadas_realizadas,
       propiedades_sistema,
       origen_reporte: 'whatsapp'    // IMPORTANTE
     }
  4. Si hay phone_numbers, crear ReporteLlamada por cada número:
     {
       reporte_diario_id,
       numero_telefono,
       hora_registro
     }
  5. Actualizar WhatsappConversation:
     {
       status: 'completed',
       stage: 'confirmed'
     }
  6. Retornar éxito
```

## 🚀 Despliegue

### Requirements

- Laravel 11+
- PHP 8.2+
- MySQL 8.0+
- Conexión a Internet (Meta webhook)
- Tokens válidos de Meta y Grok

### Pasos

```bash
# 1. Desplegar código
git pull origin main

# 2. Instalar dependencias (si usa queue)
composer require laravel/horizon

# 3. Ejecutar migrations
php artisan migrate

# 4. Verificar .env tiene tokens
cat .env | grep -E "(META_|GROK_)"

# 5. Reiniciar aplicación
php artisan config:cache
php artisan route:cache

# 6. Si usa queue (recomendado)
php artisan queue:work --queue=default --timeout=60
```

### Verificación Post-Despliegue

```bash
# 1. Webhook está accesible
curl https://tu-dominio.com/api/webhook/whatsapp

# 2. Meta puede verificar
curl "https://tu-dominio.com/api/webhook/whatsapp?hub_mode=subscribe&hub_verify_token=alfa_verify_token_2026&hub_challenge=test"
# Debe retornar: "test"

# 3. BD tiene tabla
mysql> DESCRIBE whatsapp_conversations;

# 4. Tokens funcionan
php artisan tinker
>>> new \App\Services\WhatsappMessageProcessor()->testGrokConnection()
```

## 🔍 Monitoreo y Logs

### Archivo de Log

```
storage/logs/whatsapp.log

Ejemplos:
[2026-05-28 14:30:00] whatsapp.INFO: Webhook received {"phone":"59179123456",...}
[2026-05-28 14:30:05] whatsapp.ERROR: Grok API Error: timeout
[2026-05-28 14:30:10] whatsapp.INFO: Message processed successfully
```

### Queries de Monitoreo

```sql
-- Conversaciones activas
SELECT * FROM whatsapp_conversations WHERE status != 'completed';

-- Tasa de conversión
SELECT 
  COUNT(*) as total,
  SUM(IF(status = 'completed', 1, 0)) as completadas,
  ROUND(100 * SUM(IF(status = 'completed', 1, 0)) / COUNT(*), 2) as tasa_conversion
FROM whatsapp_conversations;

-- Reportes por origen
SELECT origen_reporte, COUNT(*) as cantidad
FROM reportes_diarios
WHERE DATE(created_at) = CURDATE()
GROUP BY origen_reporte;

-- Promedio de pasos en conversación
SELECT AVG(JSON_LENGTH(conversation_history)) as pasos_promedio
FROM whatsapp_conversations
WHERE status = 'completed';
```

## ⚠️ Consideraciones de Seguridad

### 1. Validación de Webhook
- Siempre verificar `verify_token` con el de .env
- Implementar rate limiting (Meta limita ~100 msg/seg)
- Loguear todos los webhooks recibidos

### 2. Manejo de Datos Sensibles
- Los números telefónicos se guardan en texto plano
- Considera encriptación en producción
- GDPR: datos de EU deben cumplir retención

### 3. API Keys
- Nunca commitear .env con tokens reales
- Usar `.env.example` sin valores
- Rotar tokens periódicamente

### 4. Rate Limiting de Grok
- Máx ~100k tokens/día con API de prueba
- Para producción, aumentar límites en Grok console

## 🧪 Testing

### Unit Test Ejemplo

```php
// tests/Unit/WhatsappMessageProcessorTest.php
use App\Services\WhatsappMessageProcessor;

$processor = new WhatsappMessageProcessor();
$result = $processor->processMessage(
    '59179123456',
    'Hice 5 visitas, 3 llamadas, 2 captaciones letrero...'
);

$this->assertTrue($result['success']);
$this->assertEquals('confirming_data', $result['conversation']->status);
```

### E2E Test

```php
// Simular flujo completo sin Mock
1. Enviar mensaje
2. Verificar que creó conversación
3. Verificar que Grok extrajo datos
4. Confirmar
5. Verificar que creó ReporteDiario
```

## 🔗 Integración con Dashboard

El reporte creado desde WhatsApp aparece automáticamente en:
- `Dashboard del Asesor` → Historial
- Con `origen_reporte = 'whatsapp'` (para auditoría)
- Los números guardados en `reporte_llamadas`

```php
// En DashboardController, los reportes se filtran igual
$reports = $asesor->dailyReports()->orderByDesc('fecha')->get();
// Incluye tanto web como whatsapp
```

## 📈 Mejoras Futuras

1. **Transcripción de Voz**
   - Integrar Google Cloud Speech-to-Text
   - Procesar notas de voz automáticamente

2. **Notificaciones Push**
   - Alertar al Team Líder cuando asesor envía reporte
   - Recordatorios a las 5pm para enviar

3. **Confirmación de Foto**
   - Asesor envía foto de "comprobante"
   - Bot confirma visualmente

4. **Análisis de Sentimiento**
   - Detectar si asesor está satisfecho/molesto
   - Alertar a Team Líder si hay problemas

5. **Multi-idioma**
   - Soportar quechua, aimará
   - Traducir automáticamente

## 🆘 Troubleshooting

### Error: "No se encuentra usuario"
- Verificar que el número en usuarios.telefono coincide exactamente
- Formato debe ser: `59179123456` (sin + ni espacios)

### Error: "Grok timeout"
- Grok está lento. Implementar retry logic
- Considerar usar queue job

### Error: "Meta webhook verification failed"
- Verificar META_VERIFY_TOKEN en .env
- URL debe ser HTTPS y accesible públicamente

### Datos parciales guardados
- WhatsappConversation.extracted_data tiene JSON null
- Verificar logs de Grok en storage/logs/whatsapp.log
- Probar con mensaje más claro

## 📞 Soporte

Para debugging:
1. Revisar `storage/logs/whatsapp.log`
2. Ejecutar `/test-whatsapp-conversations` para ver estado
3. Verificar tabla `whatsapp_conversations` en BD
4. Revisar Meta Developer Dashboard → Webhooks

---

**Versión**: 1.0  
**Fecha**: 2026-05-28  
**Stack**: Laravel 11 + Grok AI + Meta Cloud API
