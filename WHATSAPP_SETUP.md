# WhatsApp Integration - Guía Rápida de Inicio

## ⚡ Pasos Inmediatos

### 1. Ejecutar Migraciones
```bash
php artisan migrate
```

### 2. Verificar Archivos Creados
- ✅ `database/migrations/2026_05_28_000000_create_whatsapp_conversations_table.php`
- ✅ `app/Models/WhatsappConversation.php`
- ✅ `app/Services/WhatsappMessageProcessor.php`
- ✅ `app/Http/Controllers/WhatsappWebhookController.php`
- ✅ `app/Http/Controllers/WhatsappTestController.php`
- ✅ `.env` (tokens configurados)
- ✅ `routes/web.php` (rutas agregadas)

### 3. Pruebas Locales (sin Meta)

En desarrollo, prueba así:

```bash
# Test 1: Mensaje simple
curl "http://localhost:8000/test-whatsapp?phone=59179123456&message=Hoy%20hice%205%20visitas,%203%20llamadas,%202%20captaciones%20letrero,%201%20exclusiva,%201%20cierre,%202%20propiedades"

# Test 2: Ver conversaciones
curl "http://localhost:8000/test-whatsapp-conversations"

# Test 3: Confirmar reporte
curl "http://localhost:8000/test-whatsapp-confirm?conversation_id=1"
```

### 4. Configurar en Meta (Producción)

Cuando despliegues a producción:

1. **Meta Developer Dashboard** → Tu App → Configuración de WhatsApp
2. En **Webhook** sección:
   - Callback URL: `https://tu-dominio.com/api/webhook/whatsapp`
   - Verify Token: `alfa_verify_token_2026`
3. Subscribe a campos: `messages`
4. Prueba webhooks con Meta

### 5. Crear Tabla en BD Manual (si las migraciones fallan)

```sql
CREATE TABLE whatsapp_conversations (
    id BIGINT UNSIGNED PRIMARY KEY AUTO_INCREMENT,
    asesor_id BIGINT UNSIGNED NULL,
    whatsapp_number VARCHAR(20) NOT NULL,
    extracted_data JSON DEFAULT '{}',
    conversation_history JSON DEFAULT '[]',
    status ENUM('waiting_input', 'confirming_data', 'completed', 'error') DEFAULT 'waiting_input',
    stage ENUM('initial', 'extracting', 'validating', 'confirmed', 'failed') DEFAULT 'initial',
    last_message_at TIMESTAMP NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    FOREIGN KEY (asesor_id) REFERENCES usuarios(id) ON DELETE SET NULL,
    INDEX(whatsapp_number)
);
```

## 🧪 Flujo de Prueba Completo

### Escenario: Usuario envía reporte completo

```bash
# 1. Usuario envía mensaje
curl "http://localhost:8000/test-whatsapp?phone=59179123456&message=Visité%205%20propiedades,%20hice%203%20llamadas%20(79123456,%2070987654),%202%20captaciones%20letrero,%201%20exclusiva,%201%20cierre,%203%20propiedades%20sistema"

# Respuesta esperada:
{
  "success": true,
  "response": {
    "message": "📊 Resumen...",
    "action": "await_confirmation"
  },
  "extracted_data": {
    "visitas_realizadas": 5,
    "captaciones_letrero": 2,
    "captaciones_exclusiva": 1,
    "cierres": 1,
    "llamadas_realizadas": 3,
    "propiedades_sistema": 3,
    "phone_numbers": ["79123456", "70987654"]
  }
}

# 2. Usuario confirma (envía "sí")
curl "http://localhost:8000/test-whatsapp-confirm?conversation_id=1"

# Respuesta:
{
  "success": true,
  "report_id": 42,
  "message": "✅ Tu reporte diario ha sido guardado exitosamente..."
}

# 3. Verificar en BD
SELECT * FROM reportes_diarios WHERE id = 42;
SELECT * FROM reporte_llamadas WHERE reporte_diario_id = 42;
```

## 🔍 Debugging

### Ver el último mensaje procesado
```bash
curl "http://localhost:8000/test-whatsapp-conversations" | jq '.[-1]'
```

### Ver logs en tiempo real
```bash
tail -f storage/logs/whatsapp.log
```

### Limpiar conversaciones de prueba
```sql
DELETE FROM whatsapp_conversations WHERE whatsapp_number = '59179123456';
```

## 🚀 Checklist de Implementación

- [ ] `php artisan migrate`
- [ ] Verificar que `.env` tiene los tokens de Meta y Grok
- [ ] Probar localmente con `/test-whatsapp`
- [ ] Desplegar a servidor público (debe tener acceso a Internet)
- [ ] Configurar webhook en Meta Developer Dashboard
- [ ] Probar webhook con Meta Cloud API
- [ ] Crear usuario de prueba (asesor) con número de teléfono válido
- [ ] Enviar mensaje desde WhatsApp real
- [ ] Verificar que reporte se crea en BD con `origen_reporte = 'whatsapp'`
- [ ] Verificar que aparece en historial del asesor en la app

## ⚙️ Variables de Entorno Necesarias

Verificar que existan en `.env`:
```
META_WHATSAPP_TOKEN=EAAVw...
META_VERIFY_TOKEN=alfa_verify_token_2026
GROK_API_KEY=xai-Dbh59...
```

## 🆘 Solución de Problemas

### "Error connecting to Meta API"
- Verificar que `META_WHATSAPP_TOKEN` es válido
- Verificar conexión a Internet

### "Grok API error"
- Verificar que `GROK_API_KEY` es válido
- Verificar en `storage/logs/whatsapp.log` el error exacto

### "Webhook verification failed"
- Verificar que `META_VERIFY_TOKEN` coincide en `.env` y Meta Dashboard
- Verificar que URL es accesible públicamente

### "No phone number found"
- Meta no está enviando `wa_id` correctamente
- Verificar estructura del webhook en `storage/logs/whatsapp.log`

## 📱 Formato de Mensajes Esperados

El sistema reconoce mensajes en estos formatos:

```
"Hoy hice 5 visitas, 3 llamadas, 2 captaciones letrero, 1 exclusiva, 1 cierre, 2 propiedades"

"5 visitas, 3 llamadas a 79123456 y 70987654, 2 letrero, 1 exclusiva, 0 cierres, 2 sistema"

"Visitas: 5, Llamadas: 3, Captaciones letrero: 2, Exclusiva: 1, Cierres: 1, Propiedades: 2"

"Visité 5, llamé 3 veces (79123456, 70987654), 2 letreros, 1 exclusiva, 1 venta, 2 en sistema"
```

Grok es flexible y entiende variaciones del español boliviano.

## 📊 Monitoreo Post-Despliegue

Después de desplegar, ejecuta diariamente:

```bash
# Ver conversaciones del día
mysql alfa_pre_crm -e "SELECT * FROM whatsapp_conversations WHERE DATE(created_at) = CURDATE();"

# Ver reportes creados desde WhatsApp
mysql alfa_pre_crm -e "SELECT COUNT(*) as reportes_whatsapp FROM reportes_diarios WHERE origen_reporte = 'whatsapp' AND DATE(created_at) = CURDATE();"

# Ver errores
tail -50 storage/logs/whatsapp.log | grep "Error"
```
