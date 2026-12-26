---
name: Otakiti Auvrey — Portfolio
description: Un portfolio professionnel lu comme les notes d’une pochette de disque.
colors:
  ink: "#080b12"
  ink-soft: "#111a27"
  ink-note: "#182130"
  gold: "#c6a45b"
  gold-light: "#dfc37f"
  ivory: "#f0ece2"
  ivory-muted: "#c8c3b8"
  line: "rgba(240, 236, 226, 0.2)"
  line-gold: "rgba(198, 164, 91, 0.55)"
typography:
  display:
    fontFamily: "Bodoni Moda, Georgia, serif"
    fontSize: "clamp(3.25rem, 7vw, 6rem)"
    fontWeight: 400
    lineHeight: 0.97
    letterSpacing: "-0.035em"
  headline:
    fontFamily: "Bodoni Moda, Georgia, serif"
    fontSize: "clamp(2.5rem, 5vw, 4.5rem)"
    fontWeight: 400
    lineHeight: 1.08
  body:
    fontFamily: "Aptos, Segoe UI, Arial, sans-serif"
    fontSize: "1rem"
    fontWeight: 400
    lineHeight: 1.65
  label:
    fontFamily: "Aptos, Segoe UI, Arial, sans-serif"
    fontSize: "0.87rem"
    fontWeight: 400
    letterSpacing: "0.01em"
rounded:
  none: "0px"
  control: "2px"
  dot: "50%"
spacing:
  space-1: "0.5rem"
  space-2: "1rem"
  space-3: "1.5rem"
  space-4: "2.5rem"
  space-5: "4rem"
  space-6: "6rem"
components:
  button-primary:
    backgroundColor: "{colors.gold}"
    textColor: "{colors.ink}"
    rounded: "{rounded.none}"
    padding: "0.8rem 1.3rem"
    height: "3.25rem"
  button-secondary:
    backgroundColor: "transparent"
    textColor: "{colors.ivory}"
    rounded: "{rounded.none}"
    padding: "0.8rem 1.3rem"
    height: "3.25rem"
  navigation-link:
    backgroundColor: "transparent"
    textColor: "{colors.ivory-muted}"
    rounded: "{rounded.none}"
    height: "3rem"
  track-link:
    backgroundColor: "transparent"
    textColor: "{colors.ivory}"
    rounded: "{rounded.none}"
    padding: "1.4rem 0.2rem"
  form-field:
    backgroundColor: "{colors.ink-note}"
    textColor: "{colors.ivory}"
    rounded: "{rounded.control}"
    padding: "0.8rem 0.9rem"
    height: "3.25rem"
  cover-art:
    backgroundColor: "{colors.ink-soft}"
    textColor: "{colors.ivory}"
    rounded: "{rounded.none}"
    padding: "clamp(0.8rem, 2vw, 1.5rem)"
---

# Design System: Otakiti Auvrey

## Overview

**Creative North Star: "Notes de pochette"**

Le portfolio se lit comme les notes glissées dans une pochette de disque : une histoire professionnelle continue, construite à partir de faits vérifiés. Le noir mat et les surfaces bleu encre portent une typographie ivoire, ponctuée de filets dorés. Bodoni Moda donne aux titres une présence éditoriale, tandis qu’une sans-serif sobre préserve la lisibilité des informations et des actions.

Les liens numérotés forment un index de pistes plutôt qu’une grille de cartes interchangeable. Le dessin de réseau évoque l’univers des objets connectés sans prétendre représenter un projet réalisé. Les visuels et informations personnelles manquants restent explicitement à compléter.

**Key Characteristics:**
- Atmosphère éditoriale, sombre et mesurée.
- Filets et accents dorés utilisés avec retenue.
- Parcours continu, numéroté et lisible au clavier comme au toucher.
- Aucun projet, visuel de réalisation ou fait biographique inventé.

## Colors

Le bleu nuit domine; l’ivoire assure la lecture et l’or mat réserve les accents aux repères, aux liens actifs et aux actions.

### Primary
- **Or mat** (`#c6a45b`): accents, filets dorés et bouton principal.
- **Or clair** (`#dfc37f`): titres sélectionnés, états actifs et focus visible.

### Neutral
- **Encre de fond** (`#080b12`): arrière-plan principal.
- **Encre douce** (`#111a27`): surface du portrait et éléments de navigation.
- **Encre de note** (`#182130`): champs et surfaces secondaires.
- **Ivoire chaud** (`#f0ece2`): titres et texte principal.
- **Ivoire assourdi** (`#c8c3b8`): texte secondaire.
- **Filet ivoire** (`rgba(240, 236, 226, 0.2)`): séparateurs discrets.
- **Filet doré** (`rgba(198, 164, 91, 0.55)`): contours de couverture et de contrôles.

## Typography

**Display Font:** Bodoni Moda (avec Georgia et une sérif générique en repli)

**Body Font:** Aptos (avec Segoe UI, Arial et une sans-serif générique en repli)

**Label/Mono Font:** la famille sans-serif du corps.

**Character:** La sérif contrastée donne aux titres un rythme de pochette éditoriale; la sans-serif reste neutre et confortable dans les paragraphes, les formulaires et la navigation.

### Hierarchy
- **Display** (400, `clamp(3.25rem, 7vw, 6rem)`, ligne `0.97`): nom dans la couverture d’accueil.
- **Headline** (400, `clamp(2.5rem, 5vw, 4.5rem)`, ligne `1.08`): titres de sections.
- **Title** (400, `clamp(1.55rem, 3vw, 2.2rem)`, ligne `1.15`): pistes et entrées de contenu.
- **Body** (400, `1rem`, ligne `1.65`, mesure maximale `72ch`): texte courant.
- **Label** (400, `0.87rem`, espacement `0.01em`): navigation et métadonnées.

## Layout

Le contenu est centré dans une largeur maximale de `1440px`, élargie à `1760px` à partir de `1920px`. À partir de `768px`, les index et sections éditoriales passent en deux colonnes; sous `768px`, ils s’empilent et la navigation devient un menu tactile. Le seuil `480px` resserre les actions et les champs en une colonne. Les espacements suivent une échelle de `0.5rem`, `1rem`, `1.5rem`, `2.5rem`, `4rem` et `6rem`, complétée par des valeurs fluides lorsque la composition le demande. Le document accepte une largeur minimale de `320px`.

## Elevation & Depth

Le système n’utilise pas d’ombres. La profondeur vient des surfaces d’encre superposées, des filets fins, du contraste ivoire/or et du motif de réseau en arrière-plan. Les interactions modifient la couleur, l’espacement ou la longueur d’un trait plutôt que de soulever les éléments.

## Shapes

Les formes restent presque carrées : les boutons et cadres n’ont pas de rayon, les champs utilisent `2px` et les repères circulaires restent réservés aux nœuds de la frise. Les bordures sont fines et servent de repères éditoriaux, jamais de conteneurs décoratifs imbriqués.

## Components

### Buttons
- **Character:** directs et tactiles, sans volume artificiel.
- **Shape:** angles carrés (`0px`), hauteur minimale `3.25rem`.
- **Primary:** fond or mat, texte encre, espacement `0.8rem 1.3rem`.
- **Hover / Focus:** l’or clair remplace l’or mat au survol; le focus visible utilise un contour de `3px` avec un décalage de `4px`.
- **Secondary:** fond transparent, texte ivoire, contour doré; la surface devient encre de note au survol.

### Cards / Containers
- **Corner Style:** angles carrés (`0px`).
- **Background:** surface encre douce.
- **Shadow Strategy:** aucune ombre; cadre doré fin et filets ivoire.
- **Internal Padding:** fluide, de `0.8rem` à `1.5rem` sur la couverture.

### Inputs / Fields
- **Style:** fond encre de note, texte ivoire, contour ivoire, rayon `2px`.
- **Focus:** le contour passe à l’or clair et conserve l’indicateur de focus global.
- **Error / Disabled:** les retours de formulaire restent textuels et explicites; ne pas simuler un envoi réussi.

### Navigation
- **Desktop:** liens sobres, repère doré sous l’entrée active ou survolée.
- **Mobile:** bouton menu et liste verticale; les liens occupent la largeur disponible.
- **Track index:** numéros en sérif, résumés lisibles, filet directionnel doré et état actif perceptible.

## Do's and Don'ts

### Do:
- **Do** preserve the midnight, ink, ivory, and restrained-gold palette.
- **Do** use Bodoni Moda for editorial titles and the sans-serif stack for reading and controls.
- **Do** keep links, focus, active states, and keyboard navigation visibly identifiable.
- **Do** label missing portfolio details as “À compléter”.

### Don't:
- **Don't** invent projects, qualifications, experience, or contact details; use only portraits supplied by Otakiti.
- **Don't** turn the track index into a generic, nested-card grid.
- **Don't** add shadows, rounded-pill controls, or decorative album artwork that conflicts with the implemented direction.
