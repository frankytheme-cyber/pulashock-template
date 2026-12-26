---
name: Pulashock Edizione
description: Rivista italiana di hi-fi e musica
colors:
  red: "#c21f2c"
  ink: "#19191c"
  muted: "#595960"
  rule: "#dadade"
  paper: "#ffffff"
  surface: "#f6f6f8"
typography:
  display:
    fontFamily: "Manrope, Arial, sans-serif"
    fontSize: "clamp(2rem, 3.55vw, 3.1rem)"
    fontWeight: 800
    lineHeight: 1.06
    letterSpacing: "-0.032em"
  title:
    fontFamily: "Manrope, Arial, sans-serif"
    fontSize: "1.42rem"
    fontWeight: 800
    lineHeight: 1.2
    letterSpacing: "-0.032em"
  body:
    fontFamily: "Georgia, serif"
    fontSize: "1.22rem"
    lineHeight: 1.72
  label:
    fontFamily: "Manrope, Arial, sans-serif"
    fontSize: "0.875rem"
    fontWeight: 600
rounded:
  square: "0px"
spacing:
  sm: "12px"
  md: "16px"
  lg: "24px"
components:
  search-button:
    backgroundColor: "{colors.ink}"
    textColor: "{colors.paper}"
    padding: "8px 12px"
    rounded: "{rounded.square}"
  search-button-hover:
    backgroundColor: "{colors.red}"
  search-input:
    backgroundColor: "{colors.paper}"
    textColor: "{colors.ink}"
    padding: "10px 12px"
  topics:
    textColor: "{colors.ink}"
    padding: "12px 0"
  story:
    textColor: "{colors.ink}"
    typography: "{typography.title}"
  review:
    backgroundColor: "{colors.surface}"
    padding: "clamp(18px, 3vw, 32px)"
---

# Design System: Pulashock Edizione

## Overview

**Creative North Star: "La copertina di un disco"**

Il logo originale apre la rivista su fondo bianco. Fotografia e titolo condividono la copertina e lasciano visibile il prodotto.

La pagina alterna la densità di un indice alla lettura distesa di una recensione. Filetti orizzontali separano le rubriche.

**Key Characteristics**

- Immagini a spigolo vivo
- Titoli compatti e testo con grazie
- Richiami rossi su bianco

## Colors

### Primary
Il rosso Pulashock identifica link di lettura, argomento attivo e contorno del focus (3px con distacco di 4px).

### Neutral
Inchiostro su carta bianca per i testi, grigio neutro per date e firme. Il filetto chiaro delimita le celle. Il grigio chiaro evidenzia riepiloghi e righe alternate.

## Typography

**The Reading Rule.** Usa Georgia per prosa ed estratti, Manrope per titoli, dati e comandi.

Il titolo di apertura è più serrato dei titoli in elenco. Su telefono scende a 1.9rem, le anteprime a 1.1rem e la prosa a 1.13rem con interlinea 1.65.

## Layout

La pagina occupa il 92% dello schermo fino a 1200px. La prosa resta entro 710px. In apertura la foto e il testo si dividono lo spazio in proporzione 1.16 a 1 con intervallo del 4%. Seguono le ultime uscite su tre colonne e l’archivio per argomento.

A 980px il menu si compatta. A 760px la copertina si dispone in verticale e le ultime uscite passano a una colonna con miniature al 32%. Gli archivi elencano una voce per riga con foto a destra. A 600px la foto diventa quadrata e il sommario passa sotto. A 540px la ricerca occupa una riga intera.

## Elevation & Depth

Le anteprime poggiano direttamente sulla pagina. Spazio e filetti da 2px distinguono le sezioni senza ombre.

## Shapes

Angoli retti per immagini e controlli. Le foto delle anteprime hanno rapporto 16∶10, quelle di apertura passano da 1.52 a 1.22 e infine a 16∶9.

## Components

- **Ricerca** — Campo grigio chiaro con bordo da 1px e pulsante scuro adiacente che diventa rosso al passaggio del puntatore.
- **Argomenti** — Link su più righe se necessario. La voce corrente resta sottolineata.
- **Anteprima** — Il link del titolo copre tutta la superficie. La data segue a 12px. Il pulsante di apertura e quelli di affiliazione usano il rosso pieno, testo bianco e altezza minima di 48px.
- **Recensione** — Riepilogo su grigio chiaro e tabelle con cifre tabulari e scorrimento orizzontale locale.

## Do's and Don'ts

- Do — Conserva le proporzioni del logo originale.
- Do — Sottolinea i link nel testo.
- Don’t — Evita ombre sulle anteprime.
- Don’t — Evita di sovrapporre i titoli alle foto.
