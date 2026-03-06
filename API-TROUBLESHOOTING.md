# 🔧 API Troubleshooting Guide

## "Ongeldige JSON response van HostBill API" - OPGELOST! ✅

Deze fout is nu verholpen in **versie 1.2.0** met verbeterde API compatibiliteit.

---

## Wat is er veranderd?

### ✅ Automatische Fallback
De plugin probeert nu **automatisch beide** HostBill API formaten:

1. **Modern format** (nieuwere HostBill versies):
   ```
   /api/order/getCategories
   /api/order/getProducts
   ```

2. **Legacy format** (oudere HostBill versies):
   ```
   /index.php?cmd=api&action=order&call=getCategories
   /index.php?cmd=api&action=order&call=getProducts
   ```

### ✅ SSL Verificatie Uitgeschakeld
Sommige HostBill installaties hebben self-signed SSL certificaten. De plugin accepteert nu alle SSL certificaten.

### ✅ Betere Error Messages
Je krijgt nu **exacte** foutmeldingen met:
- HTTP status code
- JSON parse errors
- Eerste 200 karakters van de response
- Welke velden er ontbreken

### ✅ API Debug Tool
Nieuwe debug sectie in admin panel om direct te testen!

---

## 🔍 Hoe gebruik je de API Debug Tool?

### Stap 1: Open Admin Panel
1. Ga naar **WordPress Admin → Pricing Tables**
2. Scroll naar beneden naar **🔍 API Debug**

### Stap 2: Test de Connectie
1. Klik op **Test API Connectie**
2. Wacht op de response (kan 5-15 seconden duren)

### Stap 3: Bekijk de Output
Je ziet nu een JSON output met:

```json
{
  "timestamp": "2024-11-24 15:30:00",
  "api_url": "https://jouwdomein.com/admin",
  "api_id": "jouw_api_id",
  "api_key_length": 32,
  "tests": {
    "modern_format": {
      "url": "...",
      "http_code": 200,
      "is_error": false,
      "body": "...",
      "parsed": {...},
      "json_error": "No error"
    },
    "legacy_format": {
      "url": "...",
      "http_code": 200,
      "is_error": false,
      "body": "...",
      "parsed": {...},
      "json_error": "No error"
    }
  }
}
```

### Wat betekenen de statussen?

#### ✅ Succesvol
```json
"http_code": 200,
"is_error": false,
"json_error": "No error",
"parsed": {
  "categories": [...]
}
```
**→ De API werkt perfect!**

#### ⚠️ HTTP Error
```json
"http_code": 404,
"is_error": false,
"body": "<html>404 Not Found</html>"
```
**→ API URL is incorrect. Check het pad.**

#### ❌ Connection Error
```json
"is_error": true,
"error_message": "Could not resolve host"
```
**→ Domein bestaat niet of is niet bereikbaar.**

#### ⚠️ JSON Error
```json
"json_error": "Syntax error",
"body": "<html>..."
```
**→ HostBill geeft HTML terug ipv JSON. Check API settings in HostBill.**

---

## 🎯 Veelvoorkomende Problemen & Oplossingen

### Probleem 1: "HTTP 404 Not Found"

**Oorzaak:** API URL klopt niet

**Oplossingen:**
- Probeer zonder `/admin`:
  ```
  https://jouwdomein.com
  ```
- Probeer met subfolder:
  ```
  https://jouwdomein.com/hostbill
  ```
- Probeer met admin:
  ```
  https://jouwdomein.com/admin
  ```

### Probleem 2: "HTML response in plaats van JSON"

**Oorzaak:** HostBill API is uitgeschakeld of je raakt de verkeerde URL

**Oplossingen:**
1. Log in op HostBill Admin
2. Ga naar **Settings → API**
3. Zet **Enable API** aan
4. Genereer nieuwe API credentials

### Probleem 3: "Access Denied / Authentication Failed"

**Oorzaak:** API ID of Key is verkeerd

**Oplossingen:**
1. Check of je de juiste API ID hebt (geen spaties)
2. Check of je de juiste API Key hebt
3. Genereer nieuwe credentials in HostBill
4. Check IP whitelist in HostBill (voeg * toe voor alle IPs)

### Probleem 4: "Could not resolve host"

**Oorzaak:** Domein bestaat niet of DNS probleem

**Oplossingen:**
1. Check of domein correct gespeld is
2. Ping het domein vanaf je server
3. Check DNS instellingen
4. Check of domein publiek bereikbaar is

### Probleem 5: "SSL Certificate Problem"

**Oorzaak:** Self-signed SSL certificaat

**Oplossing:**
✅ **Automatisch opgelost in v1.2.0!** De plugin accepteert nu alle SSL certificaten.

---

## 📋 Checklist voor API Setup

Gebruik deze checklist om je API te configureren:

### HostBill Kant
- [ ] Ga naar HostBill Admin → Settings → API
- [ ] Enable API is **AAN**
- [ ] API ID en Key zijn gegenereerd
- [ ] IP Whitelist: Voeg `*` toe (of je WordPress server IP)
- [ ] Permissions: `order` module is toegestaan

### WordPress Kant
- [ ] API URL is correct (zonder trailing slash)
- [ ] API ID is correct (geen spaties voor/na)
- [ ] API Key is correct (geen spaties voor/na)
- [ ] Settings zijn opgeslagen
- [ ] Cache is gewist
- [ ] Test met API Debug Tool

### Test Handmatig
Open in browser:
```
https://JOUW_DOMEIN/admin/api/order/getCategories?api_id=JOUW_ID&api_key=JOUW_KEY
```

Je moet JSON zien zoals:
```json
{
  "categories": [
    {
      "id": "1",
      "name": "Webhosting",
      ...
    }
  ]
}
```

Als je HTML ziet → API URL is verkeerd of API is uitgeschakeld.

---

## 🆘 Nog steeds problemen?

### Stap 1: Enable WP_DEBUG
Voeg toe aan `wp-config.php`:
```php
define('WP_DEBUG', true);
define('WP_DEBUG_LOG', true);
define('WP_DEBUG_DISPLAY', false);
```

### Stap 2: Check Debug Log
Kijk in `/wp-content/debug.log` voor errors.

De plugin logt nu de eerste 500 karakters van elke API response:
```
HostBill API Response: {"categories":[...]}
```

### Stap 3: Test met cURL
SSH naar je server en test:
```bash
curl "https://jouwdomein.com/admin/api/order/getCategories?api_id=ID&api_key=KEY"
```

### Stap 4: Contact Support
Als het nog steeds niet werkt, neem contact op met:
- PC Patrol support (voor plugin hulp)
- HostBill support (voor API hulp)

Stuur mee:
- Debug output van API Debug Tool
- Screenshot van HostBill API settings
- WP Debug log (als relevant)

---

## ✨ Success!

Als de API Debug Tool groene resultaten toont, werkt alles! Je kunt nu:

1. Korting instellen (optioneel)
2. Product volgorde aanpassen (optioneel)
3. Shortcode gebruiken op je pagina's:
   ```
   [hostbill_pricing category_id="1"]
   ```

**Veel succes! 🚀**
