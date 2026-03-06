# Kortingsfunctie Instructies

## Hoe werkt de kortingsfunctie?

### Stap 1: Korting Instellen
1. Ga naar **WordPress Admin → Pricing Tables**
2. Scroll naar de sectie **Korting Instellingen**
3. Vul in:
   - **Kortingscode**: De code die klanten kunnen gebruiken (bijv. "WELKOM2024")
   - **Kortingspercentage**: Het kortingspercentage (bijv. 20 voor 20%)
4. Klik op **Instellingen Opslaan**

### Stap 2: Resultaat
Wanneer je een kortingscode en percentage hebt ingevuld:

✅ **Kortingsbanner wordt getoond** - Bovenaan de pricing table verschijnt een groene banner met:
   - Het kortingspercentage
   - De kortingscode in een gemarkeerd vak

✅ **Oude prijzen doorgestreept** - De originele prijzen worden doorgestreept weergegeven

✅ **Nieuwe prijzen prominent** - De nieuwe prijzen met korting worden groot en groen getoond

✅ **Kortingsbadge** - Een rode "-20%" badge naast elke prijs

✅ **Automatische kortingscode** - De code wordt automatisch toegevoegd aan de bestel URL

### Stap 3: Korting Uitschakelen
Om de korting uit te schakelen:
1. Ga naar **WordPress Admin → Pricing Tables**
2. Maak het veld **Kortingscode** leeg
3. Klik op **Instellingen Opslaan**

De pricing table toont nu weer normale prijzen zonder korting.

## Voorbeeld

### Met Korting Ingesteld:
```
Kortingscode: WELKOM2024
Kortingspercentage: 20
```

**Weergave:**
```
🎉 20% korting met code WELKOM2024

[Doorgestreept: €9,99]
€7,99 [-20%]
per maand
```

**Bestel URL:**
```
https://jouwdomein.com/admin?cmd=cart&action=add&pid=5&promocode=WELKOM2024
```

### Zonder Korting:
```
Kortingscode: (leeg)
```

**Weergave:**
```
€9,99
per maand
```

## Tips

💡 **Seizoensacties**: Perfect voor Black Friday, Cyber Monday, of andere promoties

💡 **Nieuwe klanten**: Gebruik codes zoals "WELKOM2024" om nieuwe klanten te verwelven

💡 **A/B Testing**: Test verschillende kortingspercentages om de optimale conversie te vinden

💡 **Urgentie**: Combineer met teksten zoals "Actie geldig tot eind van de maand!"

## Veelgestelde Vragen

**Q: Wordt de korting automatisch toegepast in HostBill?**
A: Nee, de kortingscode wordt alleen toegevoegd aan de URL. Je moet de kortingscode ook in HostBill zelf aanmaken.

**Q: Kan ik verschillende kortingen per product?**
A: Momenteel is er één globale korting voor alle producten. Voor product-specifieke kortingen moet je meerdere shortcodes met verschillende categorieën gebruiken.

**Q: Hoe bereken ik het nieuwe bedrag?**
A: De plugin berekent dit automatisch: Nieuwe prijs = Oude prijs × (1 - Percentage/100)

**Q: Worden de decimalen correct afgerond?**
A: Ja, de plugin rondt altijd af op 2 decimalen.

---

Bij vragen of problemen, neem contact op met PC Patrol support.
