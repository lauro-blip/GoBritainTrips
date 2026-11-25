# Image credits

## 1. Images copied from gobritaintrips.com (at the owner's instruction)
The site was rebuilt to match the live Go Britain Trips site. At the owner's request its images, logo and package photos were **downloaded from https://gobritaintrips.com/wp-content/uploads/** and re-optimised to responsive WebP (`public/img/gbt-*.webp`). They are treated as supplied by the owner.

> **To confirm:** the original photographers/licences of these images are **not documented** on the live site and could not be verified. The live site also reuses artwork from sister brands. Before launch, confirm you hold licences for them (stock-library receipts, a designer, or AI-generated source files) and add the details here. Replace any you cannot license.

| Files (`public/img/`) | Used for | Source file on the live site |
|---|---|---|
| `logo.webp`, `logo-white.webp`, `favicon.webp` | Logo (header/footer), favicon | `2026/10/GBT-Logo(.-white).webp`, `2026/09/Britain-Trips-Favicon-1-3.webp` |
| `gbt-hero*` | Home hero (Stonehenge) | `2026/11/england.webp` |
| `gbt-dest-wales*`, `gbt-dest-england*` | Destination tiles and banners | `2026/10/wales-1-scaled.webp`, `2026/10/travel-style-1.webp` |
| `gbt-pkg-01` to `gbt-pkg-28` | Package card/page images (same order as the live listing) | `2026/11/Featured-Image-*.webp`, `untitled-design-*.webp`, `Featured-Images-Stonehenge.webp` |
| `gbt-place-*`, `gbt-map-*` | "A Closer Look At Britain" photos and highlighted maps | `2026/10/London-3`, `Bath-img2`, `the-cotswold-img1`, `lake-district-img2-scaled`, `cornwall-img1-scaled`, `York-1`; maps `london-2`, `bath-2`, `cotswolds`, `lake-district`, `cornwall`, `york` |
| `gbt-exp-*` | Experiences cards | `2026/10/Castles-Heritage-1`, `Countryside-Walks-1`, `Afternoon-Tea-1`, `Literary-Britain-1`, `Whisky-Gin-Trails-1`, `Film-TV-Locations` |
| `gbt-gal-*` | "Beyond the Postcard" gallery | `2026/10/Castles-and-Highlands`, `Charming-country-villages`, `Royal-sights-and-city-life`, `Lakes-and-mountain-views`, `Coastal-towns-and-cliffs`, `Medieval-streets-and-heritage` |
| `gbt-cta-bg*` | Final call-to-action backdrop and legal page banners | `2026/10/footer-1.webp` |
| `partners/*.png` | "Our Partners" logos: Go Italia Trips, Go Asian Tours, Go Irish Tours, Go Scottish Tours, Go Iceland Tours, Go Euro Golf, Go Rail Travel, Stagit.ie. These are other brands' logos, shown because the live site shows them. | `2026/11/*.png` |

Not copied: the live site's "Big Ben close-up" band image (could not be located), and the live "Chauffeur-roadtrip" image, which actually shows Ha Long Bay in Vietnam (another brand's template image).

## 2. Free-licence photos (Pexels)
Pexels licence: free for commercial use, attribution not required (https://www.pexels.com/license/).

| Files | Used for | Source | Photographer |
|---|---|---|---|
| `self-drive*.webp` | Self Drive tour type | https://www.pexels.com/photo/scenic-countryside-road-with-stone-walls-29405310/ | Michał Robak |
| `chauffeur*.webp` | Chauffeur Driven tour type | https://www.pexels.com/photo/scenic-winding-road-through-countryside-landscape-29405554/ | Michał Robak |
| `coach*.webp` | Coach Tours tour type | https://www.pexels.com/photo/charming-street-view-in-castle-combe-england-38779442/ | **[CONFIRM: photographer name]** |

These three exist because the live site has no self drive or coach imagery. Replace them with trip photography when available.

Images uploaded later through the admin are recorded only in the Media library: add them here too. The "Wales"/"England" quiz flags are simplified graphics drawn for this project.

## Inner-page images (`ip-*`)
About 145 photos for the city, signature-location, by-traveler and travel-style pages and the mega menus were copied from gobritaintrips.com (same status as the `gbt-*` images above: the source of each photo and its licence are not documented on the live site, so **confirm you hold the rights** before launch). They were converted by `php artisan images:import`.
