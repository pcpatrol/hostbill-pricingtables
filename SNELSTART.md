# 🚀 Snelstart Gids - HostBill Pricing Tables v1.1.0

## ⚡ Nieuwe Features in v1.1.0

### 1. 💰 Kortingssysteem
- Toon kortingspercentages met doorgestreepte oude prijzen
- Groene kortingsbanner bovenaan de pricing table
- Rode kortingsbadge naast elke prijs
- Kortingscode wordt automatisch toegevoegd aan bestel URL

### 2. 🔢 Product Volgorde Aanpassing
- Drag & drop interface in admin panel
- Bepaal zelf in welke volgorde producten worden getoond
- Per categorie in te stellen
- Direct effect op de frontend

### 3. 🎨 Design Updates
- Dark mode support verwijderd (veroorzaakte conflicten)
- Verbeterde animaties voor kortingselementen
- Pulse animatie op kortingsbadge
- Betere responsive weergave van kortingen

---

## 📦 Installatie

1. Upload `hostbill-pricing-tables-v1.1.0.zip` via WordPress Admin → Plugins → Add New
2. Activeer de plugin
3. Ga naar **Pricing Tables** in admin menu

---

## ⚙️ Configuratie

### Basis Setup (Verplicht)

1. **API Instellingen**
   ```
   API URL: https://jouwdomein.com/admin
   API ID: [uit HostBill]
   API Key: [uit HostBill]
   ```

2. Test de connectie - je ziet een groen succesbericht

### Korting Instellen (Optioneel)

1. **Korting Instellingen**
   ```
   Kortingscode: WELKOM2024
   Kortingspercentage: 20
   ```

2. Sla op en bekijk het resultaat op je pagina

**Resultaat:**
- 🎉 Groene banner: "20% korting met code WELKOM2024"
- 💶 Oude prijs doorgestreept
- 💚 Nieuwe prijs groen met -20% badge
- 🔗 URL krijgt: `&promocode=WELKOM2024`

### Product Volgorde (Optioneel)

1. **Product Volgorde**
   - Selecteer een categorie
   - Sleep producten in gewenste volgorde
   - Sla instellingen op

2. Producten worden nu in deze volgorde getoond

---

## 🎯 Gebruik

### Basis Shortcode
```
[hostbill_pricing category_id="1"]
```

### Met Populair Product
```
[hostbill_pricing category_id="1" popular="5"]
```

### Met 4 Kolommen
```
[hostbill_pricing category_id="1" columns="4"]
```

### Alle Opties
```
[hostbill_pricing 
    category_id="1" 
    popular="5" 
    columns="3" 
    style="modern"
    currency="€"
]
```

---

## 💡 Tips & Tricks

### Korting Maximaal Benutten

**✅ DO:**
- Gebruik herkenbare codes: WELKOM2024, BLACKFRIDAY, ZOMER20
- Gebruik ronde percentages: 10%, 20%, 25%, 50%
- Test verschillende percentages (A/B testing)
- Maak de code ook aan in HostBill zelf

**❌ DON'T:**
- Gebruik geen te lange codes (max 15 karakters)
- Geen spaties in kortingscode
- Niet permanent 90% korting (verliest geloofwaardigheid)

### Product Volgorde Strategieën

**Aanbevolen volgorde (3 kolommen):**
1. **Budget optie** (links)
2. **Populair pakket** (midden) ← Markeer als populair
3. **Premium optie** (rechts)

**Voor 4 kolommen:**
1. Starter
2. Basic
3. Pro (populair)
4. Business

### Conversie Optimalisatie

**Combineer deze elementen:**
- ✅ Populair badge op best verkopende pakket
- ✅ Korting voor nieuwe klanten (15-25%)
- ✅ Duidelijke kortingsbanner
- ✅ Logische productvolgorde (goedkoop → duur)

---

## 🔧 Troubleshooting

### Kortingen werken niet in HostBill
**Oplossing:** De plugin voegt alleen de code toe aan de URL. Maak de kortingscode ook aan in HostBill onder Promotions.

### Producten in verkeerde volgorde
**Oplossing:** 
1. Ga naar Pricing Tables → Product Volgorde
2. Selecteer de juiste categorie
3. Sleep producten in gewenste volgorde
4. Sla op en wis browser cache

### Korting wordt niet getoond
**Controle checklist:**
- [ ] Kortingscode is ingevuld (niet leeg)
- [ ] Kortingspercentage is ingevuld (> 0)
- [ ] Instellingen zijn opgeslagen
- [ ] Browser cache gewist
- [ ] WordPress cache gewist (als cache plugin actief is)

### API connectie mislukt
**Oplossing:**
1. Check API URL (zonder trailing slash)
2. Verifieer API ID en Key in HostBill
3. Controleer of HostBill API is ingeschakeld
4. Test API URL in browser

---

## 📊 Voorbeeld Scenario

### Black Friday Actie

**Setup:**
```
Kortingscode: BLACKFRIDAY2024
Kortingspercentage: 30
```

**Shortcode:**
```
[hostbill_pricing category_id="1" popular="3" columns="3"]
```

**Resultaat:**
```
🎉 30% korting met code BLACKFRIDAY2024

€9,99  [doorgestreept]
€6,99  [-30%]
per maand
```

**Marketing:**
- Banner op homepage met code
- Email met kortingscode
- Social media posts
- Urgentie: "Geldig t/m 30 november!"

---

## 📁 Bestanden Overzicht

```
hostbill-pricing-tables/
├── README.md                          # Volledige documentatie
├── KORTING-INSTRUCTIES.md            # Gedetailleerde korting handleiding
├── SNELSTART.md                      # Deze handleiding
├── demo.html                          # Live voorbeeld
├── hostbill-pricing-tables.php       # Hoofd plugin bestand
├── includes/
│   ├── class-hbpt-api.php           # API communicatie
│   ├── class-hbpt-admin.php         # Admin interface
│   └── class-hbpt-shortcode.php     # Frontend rendering
└── assets/
    ├── css/
    │   ├── pricing-tables.css       # Frontend styling
    │   └── admin.css                # Admin styling
    └── js/
        └── pricing-tables.js        # Frontend JavaScript
```

---

## 🆘 Support

**Voor hulp:**
- Check README.md voor uitgebreide documentatie
- Lees KORTING-INSTRUCTIES.md voor kortingshulp
- Open demo.html in browser voor live voorbeeld
- Neem contact op met PC Patrol support

---

## ✨ Changelog

**v1.1.0 (Nieuw)**
- Kortingssysteem met doorgestreepte prijzen
- Product volgorde aanpassing
- Kortingscode in bestel URL
- Verbeterde admin interface
- Dark mode verwijderd

**v1.0.0**
- Initiële release

---

**Veel succes met je pricing tables! 🚀**

Made with ❤️ by PC Patrol
