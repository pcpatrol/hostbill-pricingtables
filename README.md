# HostBill Pricing Tables

Moderne, conversie-geoptimaliseerde WordPress plugin voor het weergeven van HostBill producten in prachtige pricing tables. Volledig responsive, Elementor-ready en geïnspireerd op de beste hosting providers zoals Combell.

## ✨ Features

- 🎨 **Moderne Design** - Strakke, professionele pricing tables met smooth animaties
- 🔄 **HostBill API Integratie** - Automatisch producten ophalen via de HostBill API
- 💰 **Kortingen Systeem** - Toon kortingspercentages met doorgestreepte oude prijzen
- 🔢 **Product Volgorde** - Bepaal zelf de volgorde waarin producten worden weergegeven
- 📱 **Volledig Responsive** - Perfect op desktop, tablet en mobile
- 🚀 **Conversie Optimalisatie** - Populair badge, trust badges, hover effects
- 🎯 **Elementor Compatible** - Werkt perfect met Elementor page builder
- ⚡ **Performance** - API responses worden gecached voor snelle laadtijden
- 🎨 **Meerdere Stijlen** - Modern of minimal design variant
- 💎 **Flexibele Layouts** - 2, 3 of 4 kolommen layout
- 🔒 **Veilig** - API credentials worden veilig opgeslagen

## 📦 Installatie

### Via WordPress Admin

1. Download de plugin als ZIP bestand
2. Ga naar WordPress Admin → Plugins → Add New
3. Klik op "Upload Plugin"
4. Selecteer het ZIP bestand en klik "Install Now"
5. Activeer de plugin

### Handmatig

1. Upload de `hostbill-pricing-tables` map naar `/wp-content/plugins/`
2. Activeer de plugin via het 'Plugins' menu in WordPress

## ⚙️ Configuratie

### 1. API Instellingen

1. Ga naar WordPress Admin → **Pricing Tables**
2. Vul de volgende gegevens in:
   - **API URL**: Je HostBill installatie URL (bijv. `https://jouwdomein.com/admin`)
   - **API ID**: Je HostBill API ID
   - **API Key**: Je HostBill API Key

3. Klik op "Instellingen Opslaan"

### 2. API Credentials Verkrijgen

1. Log in op je HostBill admin panel
2. Ga naar **Settings → API**
3. Genereer een nieuwe API key
4. Kopieer de API ID en API Key

### 3. Korting Instellen (Optioneel)

1. Ga naar **Pricing Tables** in WordPress Admin
2. Scroll naar **Korting Instellingen**
3. Vul in:
   - **Kortingscode**: Bijvoorbeeld "WELKOM2024" (laat leeg voor geen korting)
   - **Kortingspercentage**: Bijvoorbeeld "20" voor 20% korting
4. Sla de instellingen op

**Let op:** De kortingscode wordt alleen gebruikt voor visuele weergave. De oude prijs wordt doorgestreept getoond met de nieuwe prijs ernaast. De code wordt automatisch toegevoegd aan de bestelknop URL.

### 4. Product Volgorde Aanpassen (Optioneel)

1. Ga naar **Pricing Tables** in WordPress Admin
2. Scroll naar **Product Volgorde**
3. Selecteer een categorie uit de dropdown
4. Sleep de producten in de gewenste volgorde
5. Sla de instellingen op

De producten worden nu in deze volgorde getoond in de pricing table.

## 🎯 Gebruik

### Basis Shortcode

```
[hostbill_pricing category_id="1"]
```

### Met Populair Product

```
[hostbill_pricing category_id="1" popular="5"]
```

### Met Custom Kolommen

```
[hostbill_pricing category_id="1" columns="4"]
```

### Met Minimal Style

```
[hostbill_pricing category_id="1" style="minimal"]
```

### Alle Parameters

```
[hostbill_pricing 
    category_id="1" 
    popular="5" 
    columns="3" 
    style="modern"
    currency="€"
]
```

## 📋 Shortcode Parameters

| Parameter | Type | Default | Beschrijving |
|-----------|------|---------|--------------|
| `category_id` | int | *verplicht* | ID van de productcategorie uit HostBill |
| `popular` | int | - | Product ID dat als "populair" wordt gemarkeerd |
| `columns` | int | 3 | Aantal kolommen (2, 3, of 4) |
| `style` | string | modern | Design variant (modern of minimal) |
| `currency` | string | € | Valuta symbool |

## 🎨 Styling Aanpassen

### Custom CSS Toevoegen

Je kunt de standaard styling overschrijven door custom CSS toe te voegen in je theme:

```css
/* Verander primary color */
.hbpt-button-popular {
    background: linear-gradient(135deg, #your-color 0%, #your-color-dark 100%);
}

/* Verander border radius */
.hbpt-pricing-card {
    border-radius: 24px;
}

/* Verander font */
.hbpt-pricing-table {
    font-family: 'Your Font', sans-serif;
}
```

### CSS Classes

De plugin gebruikt een BEM-achtige naming convention:

- `.hbpt-pricing-table` - Container
- `.hbpt-pricing-card` - Individuele pricing card
- `.hbpt-popular` - Populair product modifier
- `.hbpt-button` - Call-to-action button
- `.hbpt-button-popular` - Populaire product button

## 🔧 Elementor Integratie

1. Voeg een **Shortcode** widget toe aan je Elementor pagina
2. Plak de shortcode in het shortcode veld
3. De styling past zich automatisch aan aan Elementor

## 🚀 Conversie Tips

### 1. Gebruik Populair Badge

Markeer je best verkopende of meest geadviseerde pakket:

```
[hostbill_pricing category_id="1" popular="5"]
```

### 2. Kies het Juiste Aantal Kolommen

- **2 kolommen**: Voor eenvoudige keuze (starter vs pro)
- **3 kolommen**: Ideaal voor most popular pattern
- **4 kolommen**: Voor complete productlijn

### 3. Trust Badges

De plugin toont automatisch trust badges onderaan:
- 30 dagen geld-terug garantie
- 99.9% uptime garantie
- Gratis SSL certificaat

Deze kun je aanpassen in `class-hbpt-shortcode.php`

## 📊 Analytics Tracking

De plugin tracked automatisch clicks op pricing buttons via:

- Google Analytics (gtag)
- Google Tag Manager (dataLayer)

Event data:
- Event Category: "Pricing Table"
- Event Label: Product naam
- Value: 1 voor populair, 0 voor normaal

## 🔄 Cache Management

### Automatische Caching

API responses worden automatisch gecached voor 1 uur om:
- Laadtijden te verbeteren
- API calls te verminderen
- Kosten te besparen

### Cache Handmatig Wissen

1. Ga naar **Pricing Tables** in WordPress Admin
2. Scroll naar "Cache Beheer"
3. Klik op "Cache Wissen"

Cache wordt ook gewist bij:
- Wijzigen API credentials
- Plugin deactivatie

## 🐛 Troubleshooting

### "API connectie mislukt: Ongeldige JSON response"

Dit is de meest voorkomende fout. Hier zijn de oplossingen:

#### Stap 1: Check je API URL format

HostBill heeft verschillende URL formaten. Probeer **zonder** trailing slash:

**❌ FOUT:**
```
https://jouwdomein.com/admin/
```

**✅ GOED:**
```
https://jouwdomein.com/admin
```

Of probeer de volledige path:
```
https://jouwdomein.com/hostbill
https://jouwdomein.com
```

#### Stap 2: Gebruik de API Debug Tool

1. Ga naar **Pricing Tables** in WordPress Admin
2. Scroll naar **🔍 API Debug**
3. Klik op **Test API Connectie**
4. Bekijk de response output

De debug tool test automatisch beide HostBill API formaten:
- Modern: `/api/order/getCategories`
- Legacy: `/index.php?cmd=api&action=order&call=getCategories`

#### Stap 3: Check HostBill API instellingen

1. Log in op HostBill Admin
2. Ga naar **Settings → API**
3. Controleer:
   - [ ] API is **enabled**
   - [ ] Je API ID en Key zijn correct
   - [ ] IP whitelist (als ingesteld) bevat je server IP
   - [ ] API permissions zijn correct ingesteld

#### Stap 4: SSL Verificatie

De plugin heeft nu `sslverify` op `false` staan om SSL certificaat problemen te voorkomen. Als je dit om security redenen wilt aanpassen, pas dan `/includes/class-hbpt-api.php` aan.

#### Stap 5: Test handmatig

Open deze URL in je browser (vervang met jouw gegevens):
```
https://jouwdomein.com/admin/api/order/getCategories?api_id=JOUW_ID&api_key=JOUW_KEY
```

Je zou JSON response moeten zien. Als je HTML ziet, is de URL incorrect.

### "Geen producten gevonden"

1. Controleer of de category_id bestaat in HostBill
2. Controleer of er producten in de categorie zitten
3. Controleer of producten **visible** zijn in HostBill
4. Wis de cache via Admin → Pricing Tables → Cache Wissen

### Styling problemen

1. Clear browser cache (Ctrl+F5)
2. Clear WordPress cache (als je een cache plugin gebruikt)
3. Controleer of er CSS conflicts zijn met je theme
4. Check browser console voor JavaScript errors (F12)

### Products niet zichtbaar

1. Controleer of producten "visible" zijn in HostBill
2. Controleer of pricing is ingesteld
3. Check WordPress debug.log voor errors
4. Gebruik WP_DEBUG mode om errors te zien

### Product volgorde werkt niet

1. Check of JavaScript wordt geladen (F12 → Console)
2. Controleer of jQuery UI Sortable wordt geladen
3. Clear cache na het aanpassen van volgorde
4. Controleer of product_order setting correct is opgeslagen

## 📁 Bestandsstructuur

```
hostbill-pricing-tables/
├── assets/
│   ├── css/
│   │   ├── pricing-tables.css
│   │   └── admin.css
│   └── js/
│       └── pricing-tables.js
├── includes/
│   ├── class-hbpt-api.php
│   ├── class-hbpt-admin.php
│   └── class-hbpt-shortcode.php
├── hostbill-pricing-tables.php
└── README.md
```

## 🔐 Security

- API credentials worden veilig opgeslagen in WordPress database
- Alle input wordt gesanitized
- Output wordt ge-escaped
- Nonce verification voor admin actions
- Capability checks voor admin functies

## 🆕 Toekomstige Features

- [ ] Billing cycle toggle (maand/jaar)
- [ ] Product vergelijking tabel
- [ ] Custom product features via admin
- [ ] Meerdere currency support
- [ ] A/B testing integratie
- [ ] Custom color schemes
- [ ] Product filters
- [ ] Featured products slider

## 📝 Changelog

### Version 1.2.0
- 🔧 **Verbeterde API Compatibiliteit**: Ondersteunt nu zowel moderne als legacy HostBill API formaten
- 🔍 **API Debug Tool**: Nieuwe debug sectie in admin om API connectie te testen
- 🛡️ **SSL Verificatie**: SSL verificatie uitgeschakeld voor betere compatibiliteit
- 📊 **Betere Error Messages**: Gedetailleerde foutmeldingen met exacte API response
- ✅ **Meerdere URL Formaten**: Probeert automatisch verschillende API URL formaten
- 🐛 **Bug Fixes**: Opgelost: "Ongeldige JSON response" errors

### Version 1.1.0
- ✅ Kortingssysteem toegevoegd met doorgestreepte oude prijzen
- ✅ Product volgorde aanpassing via drag & drop interface
- ✅ Kortingscode wordt automatisch toegevoegd aan bestelknop
- ✅ Kortingsbanner bovenaan pricing table
- ✅ Verbeterde admin interface met duidelijke secties
- ⚠️ Dark mode support verwijderd

### Version 1.0.0
- Initiële release
- HostBill API integratie
- Modern en minimal design
- Responsive design
- Elementor compatibility
- Cache systeem
- Admin settings pagina
- Analytics tracking

## 👨‍💻 Support

Voor support en vragen, neem contact op met PC Patrol.

## 📄 License

Deze plugin is ontwikkeld door PC Patrol voor exclusief gebruik.

---

**Gemaakt met ❤️ door PC Patrol**
