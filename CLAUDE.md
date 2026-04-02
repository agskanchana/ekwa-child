# Ekwa Child Theme — AI Design System

## Overview

This is a WordPress Full Site Editing (FSE) child theme based on the **Ekwa** parent theme. AI (Claude Code) uses this file plus the contents of the `instructions/` folder to design and build the complete theme: header, footer, front page, inner pages, patterns, and theme.json configuration.

---

## Prompt to Give the AI

After placing your screenshots, images, videos, and mockup HTML into the `instructions/` folder, open Claude Code in the **child theme directory** and use this prompt:

### Basic Prompt (no mockup HTML):
```
Read the CLAUDE.md file in this directory. This is a WordPress FSE child theme.

I've added:
- Design inspiration screenshots in instructions/screenshots/
- Client images in instructions/images/ (organized in subfolders)
- Client videos in instructions/videos/

Practice name: [YOUR PRACTICE NAME]
Specialty: [dental / cosmetic / ophthalmology / dermatology / etc.]
Website URL: [YOUR LOCAL DEV URL e.g. http://ekwa-fse.test]

Please:
1. First, go to Appearance > Media Importer and import all images and videos
2. Read the media manifest at wp-content/uploads/ekwa-media-manifest.json
3. Analyze the screenshots for design inspiration
4. Ask me about fonts, colors, and any preferences before starting
5. Then build the complete theme: theme.json, header, footer, front-page and all needed patterns
```

### With Mockup HTML:
```
Read the CLAUDE.md file in this directory. This is a WordPress FSE child theme.

I've added:
- Client images in instructions/images/ (organized in subfolders)
- Client videos in instructions/videos/
- HTML mockup in instructions/mockup-html/ (generated using the parent theme's mockup-instructions.md)

Practice name: [YOUR PRACTICE NAME]
Specialty: [dental / cosmetic / ophthalmology / dermatology / etc.]
Website URL: [YOUR LOCAL DEV URL e.g. http://ekwa-fse.test]

Please:
1. First, go to Appearance > Media Importer and import all images and videos
2. Read the media manifest at wp-content/uploads/ekwa-media-manifest.json
3. Open and analyze the mockup HTML files — these use the exact same HTML patterns as our WordPress blocks
4. Convert the mockup to WordPress block markup: theme.json, header, footer, front-page and all needed patterns
5. Map mockup images to imported media using the manifest (match by filename)

The mockup HTML uses ekwa block CSS classes (ekwa-section, ekwa-flex, ekwa-grid, ekwa-btn, etc.) that map 1:1 to our custom blocks. Convert each HTML element to its corresponding WordPress block.
```

### With Brand Guide:
```
Read the CLAUDE.md file in this directory. This is a WordPress FSE child theme.

I've added:
- Brand guidelines in instructions/brand-guide/
- Client images in instructions/images/ (organized in subfolders)
- Client videos in instructions/videos/

Practice name: [YOUR PRACTICE NAME]
Specialty: [dental / cosmetic / ophthalmology / dermatology / etc.]
Website URL: [YOUR LOCAL DEV URL e.g. http://ekwa-fse.test]

Please:
1. First, read the brand guide for fonts, colors, and brand rules
2. Go to Appearance > Media Importer and import all images and videos
3. Read the media manifest at wp-content/uploads/ekwa-media-manifest.json
4. Download the brand fonts into assets/fonts/ and configure theme.json
5. Analyze the screenshots for design inspiration
6. Then build the complete theme: theme.json, header, footer, front-page and all needed patterns
```

### Adding Extra Context (append to any prompt above):
```
Additional notes:
- [We have 2 locations: Redlands and San Bernardino]
- [The hero section should feature the doctor prominently]
- [Use a warm, welcoming color palette — not clinical]
- [We want a sticky header with a top info bar]
- [Services to highlight: Implants, Cosmetic Dentistry, Invisalign, Emergency]
- [Include a testimonials section on the front page]
- [The footer should have a dark background with a map]
```

---

## Quick Start Workflow

1. **Read this file completely** before making any changes
2. **Check `instructions/` folder** for screenshots, images, videos, mockups, and brand guide
3. **Import media**: Run the media importer or manually import images/videos from `instructions/images/` and `instructions/videos/` into the WordPress media gallery
4. **Read the media manifest** at `wp-content/uploads/ekwa-media-manifest.json` for attachment IDs
5. **Ask the user** for fonts and colors if no brand guide is provided
6. **Download fonts** to `assets/fonts/`, update `theme.json`
7. **Build templates** in order: theme.json → header.html → footer.html → front-page.html → patterns
8. **Analyze screenshots** in `instructions/screenshots/` for design inspiration
9. **Convert mockups** if HTML mockups exist in `instructions/mockup-html/`, convert each HTML element to its corresponding WordPress block using the mapping rules below

## Instructions Folder Structure

```
instructions/
├── screenshots/       # Screenshots of other websites for design inspiration
│                      # AI should analyze these to understand the desired style,
│                      # layout patterns, color usage, and overall aesthetic
├── images/            # Client images (hero shots, team photos, office, services)
│                      # These MUST be imported into WP media gallery before use
├── videos/            # Client videos (intro, testimonials, procedures)
│                      # These MUST be imported into WP media gallery before use
├── mockup-html/       # OPTIONAL: HTML mockup files with their assets
│   ├── front-page.html   # If provided, front-page block markup output must match this design
│   ├── inner-page.html   # If provided, page.html block markup output must match this design
│   ├── css/               # Mockup stylesheets (for visual reference only)
│   ├── js/                # Mockup scripts (for visual reference only)
│   └── images/            # Mockup images (DO NOT import these — they are design reference only)
│                          # NOTE: The actual code MUST be WordPress block markup, not raw HTML.
│                          # The mockup + its CSS/JS/images are ONLY a visual reference.
│                          # Open the HTML files in a browser to see the target design,
│                          # then replicate that look using WordPress block markup.
└── brand-guide/       # OPTIONAL: Brand guidelines (logo, fonts, colors)
                       # If not provided, ASK the user for font and color preferences
```

## Font & Color Setup

### If brand guide IS provided:
- Read the brand guide in `instructions/brand-guide/`
- Download the specified fonts as .woff2 files into `assets/fonts/`
- Update `theme.json` fontFamilies to register them
- Set the color palette in `theme.json` based on brand colors

### If brand guide is NOT provided:
- **ASK the user**: "What fonts would you like? (heading font + body font)"
- **ASK the user**: "What are your brand colors? (primary, accent, background)"
- Download chosen Google Fonts as .woff2 into `assets/fonts/`
- Update `theme.json` accordingly

### Font Registration in theme.json
```json
{
  "settings": {
    "typography": {
      "fontFamilies": [
        {
          "fontFamily": "\"Custom Font\", sans-serif",
          "name": "Custom Font",
          "slug": "heading",
          "fontFace": [
            {
              "fontFamily": "Custom Font",
              "fontWeight": "700",
              "fontStyle": "normal",
              "src": ["file:./assets/fonts/custom-font-bold.woff2"]
            }
          ]
        }
      ]
    }
  }
}
```

## Media Import Workflow

### Importing Images & Videos
1. Place images in `instructions/images/` and videos in `instructions/videos/`
   - Organize in subfolders: `images/hero/`, `images/services/`, `images/team/`, etc.
   - Folder names become categories in the manifest
2. Go to **Appearance > Media Importer** and click **"Import All (Images + Videos)"**
   - Duplicates are auto-skipped (SHA-256 hash check)
   - To add more files later, just drop them in the folders and click import again
3. After import, read `wp-content/uploads/ekwa-media-manifest.json` for the attachment IDs and URLs
4. Use these attachment IDs when building patterns and templates
5. If images were uploaded manually through Media Library, click **"Scan All Media Library"** to include them in the manifest

### Referencing Media in Block Markup
- **Image block**: `<!-- wp:image {"id":42,"sizeSlug":"large"} -->`
- **Cover block**: `<!-- wp:cover {"url":"https://...","id":42,"dimRatio":60} -->`
- **Group with background**: Use the `background.backgroundImage` style attribute with the image URL and ID
- Always use the attachment ID so WordPress can manage the relationship

---

## Theme Architecture

### Template Hierarchy

All templates follow this structure:
```
<!-- wp:template-part {"slug":"mobile-header","area":"header"} /-->
<!-- wp:template-part {"slug":"header","area":"header"} /-->

[page-specific content]

<!-- wp:template-part {"slug":"footer","area":"footer"} /-->
<!-- wp:template-part {"slug":"mobile-footer","area":"uncategorized"} /-->
```

### Responsive Headers
- **Desktop header** (`parts/header.html`): Visible at >= 1200px, hidden below
- **Mobile header** (`parts/mobile-header.html`): Visible at < 1200px, hidden above — **ALREADY BUILT, DO NOT MODIFY**
- CSS class `ekwa-desktop-header` is injected via PHP on the desktop header
- CSS class `ekwa-mobile-header` is injected via PHP on the mobile header

### Responsive Footers
- **Desktop footer** (`parts/footer.html`): Always visible
- **Mobile footer** (`parts/mobile-footer.html`): Floating dock, visible < 1200px — **ALREADY BUILT, DO NOT MODIFY**

---

## Template Files to Build

### Templates to Create
1. `front-page.html` — Homepage with pattern sections
2. `parts/header.html` — Desktop header
3. `parts/footer.html` — Desktop footer
4. Pattern files in `patterns/` — One per page section

**Note:** page.html, index.html, single.html, archive.html, 404.html, search.html will use common styles built separately later. Do NOT create these yet.

### front-page.html
Structure:
```
<!-- wp:template-part {"slug":"mobile-header","area":"header"} /-->
<!-- wp:template-part {"slug":"header","area":"header"} /-->

<!-- wp:group {"tagName":"main","layout":{"type":"default"}} -->
<main class="wp-block-group">
    <!-- wp:pattern {"slug":"ekwa/hero"} /-->
    <!-- wp:pattern {"slug":"ekwa/services"} /-->
    <!-- wp:pattern {"slug":"ekwa/cta"} /-->
    [additional patterns as needed]
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","area":"footer"} /-->
<!-- wp:template-part {"slug":"mobile-footer","area":"uncategorized"} /-->
```

All templates follow the same wrapper structure:
```
mobile-header → header → [content] → footer → mobile-footer
```

---

## Header Requirements (parts/header.html)

Unless told otherwise, the desktop header MUST include:

| Element | Block to Use | Notes |
|---------|-------------|-------|
| Logo | `<!-- wp:site-logo -->` | Core block |
| Address / Directions | `<!-- wp:ekwa/address -->` or `<!-- wp:ekwa/address-dropdown -->` | Use dropdown for multi-location |
| Phone Numbers | `<!-- wp:ekwa/phone -->` or `<!-- wp:ekwa/phone-dropdown -->` | Use dropdown for multi-location / multi-type |
| Navigation Menu | `<!-- wp:navigation {"ref":ID} -->` | Core block, needs ref ID from WP |
| CTA Button | `<!-- wp:ekwa/button -->` | "Request an Appointment" or "Contact Us" |
| Search | `<!-- wp:ekwa/search -->` | Custom search icon with overlay |
| Inline text | `<!-- wp:ekwa/text -->` | For labels, badges (e.g. "Family Owned Since 1987") |

### Header Layout Pattern
Typically a multi-row header:
- **Top bar**: Use `ekwa/section` (tagName: "div") → `ekwa/container` → `ekwa/flex` (space-between) with address, phone, social icons
- **Main bar**: Use `ekwa/section` (tagName: "div") → `ekwa/container` → `ekwa/flex` (space-between) with logo, navigation, CTA button, search icon
- Use `ekwa/flex` for all horizontal arrangements — NOT `core/group` with flex layout

---

## Footer Requirements (parts/footer.html)

Unless told otherwise, the desktop footer MUST include:

| Element | Block to Use |
|---------|-------------|
| Footer layout | `ekwa/section` → `ekwa/container` → `ekwa/grid` for columns |
| Footer Menu | `<!-- wp:navigation -->` with pages: Accessibility, Privacy Policy, Sitemap |
| Business Name + Copyright | `<!-- wp:ekwa/copyright -->` |
| Address + Directions | `<!-- wp:ekwa/address -->` |
| Phone Numbers | `<!-- wp:ekwa/phone -->` |
| Powered By Link | Paragraph |
| Scroll Up Button | `<!-- wp:ekwa/scroll-top -->` |
| Google Map | `<!-- wp:ekwa/map -->` |
| Working Hours | `<!-- wp:ekwa/hours -->` |

Use `ekwa/grid` for footer column layout, `ekwa/flex` for horizontal groupings within columns.

---

## Custom Block Reference

### ekwa/phone — Phone Number
```
<!-- wp:ekwa/phone /-->
```
**Attributes:**
| Attribute | Type | Default | Description |
|-----------|------|---------|-------------|
| type | string | "new" | "new" or "existing" patient line |
| location | number | 1 | 1-based location index |
| prefix | string | "" | Label before number (auto if empty) |
| showIcon | boolean | true | Show phone icon |
| iconClass | string | "fa-solid fa-phone" | FontAwesome class |
| countryCode | string | "" | Override country code (e.g. "44") |

**Variations:**
```
<!-- wp:ekwa/phone {"type":"existing"} /-->
<!-- wp:ekwa/phone {"type":"existing","location":2} /-->
<!-- wp:ekwa/phone {"prefix":"Call us"} /-->
<!-- wp:ekwa/phone {"showIcon":false} /-->
<!-- wp:ekwa/phone {"countryCode":"44"} /-->
<!-- wp:ekwa/phone {"iconClass":"fa-solid fa-home"} /-->
```

**HTML Output:**
```html
<span class="ekwa-phone-number">
  <a href="tel:+10719608699" class="ekwa-phone-number__link" aria-label="Call 0719608699">
    <i class="ekwa-phone-number__icon fa-solid fa-phone" aria-hidden="true"></i>
    <span class="ekwa-phone-number__text">
      <span class="ekwa-phone-number__prefix">New Patients: </span>
      <span class="ekwa-phone-number__number">0719608699</span>
    </span>
  </a>
</span>
```

---

### ekwa/phone-dropdown — Phone Dropdown (Multi-Location)
```
<!-- wp:ekwa/phone-dropdown /-->
```
**Attributes:**
| Attribute | Type | Default | Description |
|-----------|------|---------|-------------|
| label | string | "Call Us" | Button label |
| iconClass | string | "fa-solid fa-phone" | FontAwesome class |
| showIcon | boolean | true | Show icon |

Shows all locations with new/existing patient numbers in a dropdown. Auto-detects from theme settings. Supports ad tracking (adsense number override).

---

### ekwa/address — Address / Directions Link
```
<!-- wp:ekwa/address /-->
```
**Attributes:**
| Attribute | Type | Default | Description |
|-----------|------|---------|-------------|
| location | number | 1 | 1-based location index |
| mode | string | "full" | "icon", "text", "address", "full" |
| label | string | "" | Custom label (for mode="text") |
| showIcon | boolean | true | Show map pin icon |
| iconClass | string | "fa-solid fa-location-dot" | FontAwesome class |
| newTab | boolean | true | Open in new tab |

**Variations:**
```
<!-- wp:ekwa/address {"showIcon":false} /-->
<!-- wp:ekwa/address {"iconClass":"fa-solid fa-map"} /-->
<!-- wp:ekwa/address {"location":2} /-->
<!-- wp:ekwa/address {"mode":"address"} /-->
<!-- wp:ekwa/address {"mode":"text"} /-->
```

**HTML Output:**
```html
<a href="https://maps.google.com/..." class="ekwa-address ekwa-address--full"
   aria-label="Get directions to 1510 Barton Rd, Redlands, CA 92373"
   target="_blank" rel="noreferrer nofollow">
  <i class="ekwa-address__icon fa-solid fa-location-dot" aria-hidden="true" style="margin-right:0.4em;"></i>
  <span class="ekwa-address__text">1510 Barton Rd, Redlands, CA 92373</span>
</a>
```

---

### ekwa/address-dropdown — Address Dropdown (Multi-Location)
```
<!-- wp:ekwa/address-dropdown /-->
```
**Attributes:**
| Attribute | Type | Default | Description |
|-----------|------|---------|-------------|
| label | string | "Directions" | Button label |
| iconClass | string | "fa-solid fa-location-dot" | FontAwesome class |
| showIcon | boolean | true | Show icon |

Shows all locations with addresses and direction links in a dropdown. Smart positioning (flips when near edge).

---

### ekwa/search — Search Icon with Overlay
```
<!-- wp:ekwa/search /-->
```
**Attributes:**
| Attribute | Type | Default | Description |
|-----------|------|---------|-------------|
| iconSize | number | 20 | Icon size in px |
| iconColor | string | "" | Icon color hex |
| buttonBg | string | "" | Trigger background |
| searchBtnBg | string | "" | Submit button background |
| searchBtnColor | string | "" | Submit button text color |
| placeholder | string | "Type to search..." | Input placeholder |
| buttonLabel | string | "Search" | Submit button label |

Only one search popup is created per page (shared across all instances).

---

### ekwa/hours — Working Hours
```
<!-- wp:ekwa/hours /-->
```
**Attributes:**
| Attribute | Type | Default | Description |
|-----------|------|---------|-------------|
| location | number | 1 | 1-based location index |
| group | string | "none" | "none", "consecutive", "all" |
| showClosed | boolean | true | Show closed days |
| shortDays | boolean | false | Use short day names |
| showNotes | boolean | true | Show extra notes |
| closedLabel | string | "Closed" | Label for closed days |

**Variations:**
```
<!-- wp:ekwa/hours {"location":2} /-->
<!-- wp:ekwa/hours {"group":"consecutive","showClosed":false,"shortDays":true} /-->
<!-- wp:ekwa/hours {"group":"all"} /-->
```

**HTML Output:**
```html
<div class="ekwa-working-hours">
  <div class="ekwa-working-hours__list">
    <div class="ekwa-working-hours__row">
      <span class="ekwa-working-hours__day">Mon - Fri</span>
      <span class="ekwa-working-hours__time">9:00 AM - 5:00 PM</span>
    </div>
  </div>
</div>
```

---

### ekwa/copyright — Copyright Statement
```
<!-- wp:ekwa/copyright /-->
```
Auto-renders: `(c) [year] [Practice Name]. All rights reserved.`

---

### ekwa/social — Social Media Icons
```
<!-- wp:ekwa/social /-->
```
**Attributes:**
| Attribute | Type | Default | Description |
|-----------|------|---------|-------------|
| showShare | boolean | true | Show share button |
| iconSize | number | 0 | Icon size (0 = default) |
| iconColor | string | "" | Global icon color |
| iconColors | object | {} | Per-icon color overrides (index to hex) |
| shareIconColor | string | "" | Share button color |

**Variations:**
```
<!-- wp:ekwa/social {"showShare":false,"iconSize":28,"iconColor":"#764141"} /-->
<!-- wp:ekwa/social {"showShare":false,"iconSize":28,"iconColors":{"0":"#3f6ffe","1":"#e31e1e"}} /-->
```

---

### ekwa/map — Google Map
```
<!-- wp:ekwa/map {"embedCode":"<iframe src=\"...\"></iframe>","height":400} /-->
```
**Attributes:**
| Attribute | Type | Default | Description |
|-----------|------|---------|-------------|
| embedCode | string | "" | Google Maps embed iframe HTML |
| height | number | 350 | Map height in px |
| fullWidth | boolean | true | Full width |
| grayscale | boolean | false | Grayscale filter |

---

### ekwa/scroll-top — Scroll to Top Button
```
<!-- wp:ekwa/scroll-top /-->
```
**Attributes:**
| Attribute | Type | Default | Description |
|-----------|------|---------|-------------|
| iconSize | number | 20 | Arrow icon size |
| buttonSize | number | 48 | Button size |
| iconColor | string | "#ffffff" | Icon color |
| buttonBg | string | "#0073aa" | Button background |
| borderRadius | number | 8 | Border radius |
| offsetBottom | number | 30 | Bottom offset px |
| offsetRight | number | 30 | Right offset px |
| scrollThreshold | number | 300 | Scroll distance before showing |

---

### ekwa/icon — FontAwesome Icon
```
<!-- wp:ekwa/icon {"iconClass":"fa-brands fa-github"} /-->
```
**Attributes:**
| Attribute | Type | Default | Description |
|-----------|------|---------|-------------|
| iconClass | string | "fa-solid fa-star" | FontAwesome class |
| size | number | 24 | Size in px |
| color | string | "" | Color hex |

**Inline icon in paragraphs/lists:**
```
<!-- wp:paragraph -->
<p><i class="fa-solid fa-phone" aria-hidden="true"> </i>General Dentistry</p>
<!-- /wp:paragraph -->

<!-- wp:list -->
<ul class="wp-block-list">
  <!-- wp:list-item -->
  <li><i class="fa-solid fa-check" aria-hidden="true"> </i>List item</li>
  <!-- /wp:list-item -->
</ul>
<!-- /wp:list -->
```

---

### ekwa/inner-banner — Inner Page Banner
```
<!-- wp:ekwa/inner-banner {"align":"full"} /-->
```
**Attributes:**
| Attribute | Type | Default | Description |
|-----------|------|---------|-------------|
| overlayOpacity | number | 50 | Overlay opacity % |
| minHeight | number | 200 | Min height px |
| showBreadcrumbs | boolean | true | Show breadcrumbs |

Smart title logic:
- If menu name = page title: shows `<h1>` in banner
- If menu name != page title: shows menu name (non-h tag) in banner

---

### ekwa/page-title — Conditional Page Title
```
<!-- wp:ekwa/page-title /-->
```
Only renders `<h1>` with page title when menu name differs from page title. If they match, outputs nothing (banner already has the h1).

---

### ekwa/conditional — Conditional Visibility Block
```
<!-- wp:ekwa/conditional {"deviceType":"mobile"} -->
  <!-- inner blocks only shown on mobile -->
<!-- /wp:ekwa/conditional -->
```
**Attributes:**
| Attribute | Type | Default | Description |
|-----------|------|---------|-------------|
| deviceType | string | "" | "mobile", "desktop", or "" (all) |
| userState | string | "" | "logged-in", "logged-out", or "" |
| pageType | string | "" | "front-page", "page", "single", "archive", or "" |
| scheduleStart | string | "" | Start date/time |
| scheduleEnd | string | "" | End date/time |

Use this to wrap blocks that should only appear on certain devices or page types.

---

## Mockup HTML → WordPress Block Conversion

The mockup HTML uses `ekwa-*` CSS classes that map 1:1 to custom WordPress blocks. Convert each element by matching the CSS class to the corresponding block.

### Conversion Map

| Mockup CSS Class / HTML | WordPress Block | Notes |
|------------------------|----------------|-------|
| `.ekwa-section` / `<section>` | `<!-- wp:ekwa/section -->` | tagName, bg image, overlay, containerWidth |
| `.ekwa-container` | `<!-- wp:ekwa/container -->` | maxWidth attribute |
| `.ekwa-flex` | `<!-- wp:ekwa/flex -->` | direction, justifyContent, alignItems, wrap |
| `.ekwa-grid` | `<!-- wp:ekwa/grid -->` | columns, tabletColumns, mobileColumns |
| `.ekwa-btn` / `<a class="ekwa-btn">` | `<!-- wp:ekwa/button -->` | text, url, variant, size, iconClass |
| `.ekwa-button-group` | `<!-- wp:ekwa/button-group -->` | justifyContent, direction |
| `.ekwa-text` / `<span>` | `<!-- wp:ekwa/text -->` | tagName, text |
| `.ekwa-card-link` / `<a>` wrapper | `<!-- wp:ekwa/card-link -->` | url, InnerBlocks |
| `.ekwa-icon` / `<i class="fa-*">` | `<!-- wp:ekwa/icon -->` | iconClass, size, color |
| `.ekwa-phone-number` | `<!-- wp:ekwa/phone -->` | type, location, prefix, iconClass |
| `.ekwa-phone-dd` | `<!-- wp:ekwa/phone-dropdown -->` | label, iconClass |
| `.ekwa-address` | `<!-- wp:ekwa/address -->` | location, mode, iconClass |
| `.ekwa-addr-dd` | `<!-- wp:ekwa/address-dropdown -->` | label, iconClass |
| `.ekwa-working-hours` | `<!-- wp:ekwa/hours -->` | location, group, shortDays |
| `.ekwa-copyright` | `<!-- wp:ekwa/copyright -->` | no attributes |
| `.ekwa-social-icons` | `<!-- wp:ekwa/social -->` | iconSize, iconColor |
| `.ekwa-map-wrapper` | `<!-- wp:ekwa/map -->` | embedCode, height |
| `.ekwa-search-block` | `<!-- wp:ekwa/search -->` | iconSize, iconColor |
| `<h1>`–`<h6>` | `<!-- wp:heading -->` | level, textAlign, fontSize, textColor |
| `<p>` | `<!-- wp:paragraph -->` | align, textColor, fontSize |
| `<figure><img>` / `.wp-block-image` | `<!-- wp:image -->` | id, sizeSlug |
| `<ul>`, `<ol>` | `<!-- wp:list -->` | standard |
| `<hr>` | `<!-- wp:separator -->` | standard |

### Image Mapping from Manifest

After importing images via Media Importer, read `wp-content/uploads/ekwa-media-manifest.json`. Match mockup image filenames to manifest entries to get attachment IDs and URLs.

```
Mockup:  <img src="images/hero/doctor-portrait.jpg" ...>
Manifest: { "filename": "doctor-portrait.jpg", "id": 42, "url": "http://site.test/wp-content/uploads/2026/04/doctor-portrait.jpg" }
Block:   <!-- wp:image {"id":42,"sizeSlug":"full"} -->
         <figure class="wp-block-image size-full"><img src="http://site.test/wp-content/uploads/2026/04/doctor-portrait.jpg" alt="Dr. Smith" class="wp-image-42"/></figure>
         <!-- /wp:image -->
```

For background images in `ekwa/section`:
```
Mockup:  style="background-image: url(images/hero/hero-bg.jpg)"
Manifest: { "filename": "hero-bg.jpg", "id": 15, "url": "http://site.test/wp-content/uploads/2026/04/hero-bg.jpg" }
Block:   <!-- wp:ekwa/section {"bgImageUrl":"http://site.test/wp-content/uploads/2026/04/hero-bg.jpg","bgImageId":15,...} -->
```

### Style Attribute → Block Attribute Mapping

Inline styles in the mockup map to block `style` attributes using WordPress's preset syntax:

| Mockup CSS | Block Attribute |
|------------|----------------|
| `padding: var(--wp--preset--spacing--lg)` | `"style":{"spacing":{"padding":{"top":"var:preset|spacing|lg",...}}}` |
| `background-color: var(--wp--preset--color--primary)` | `"backgroundColor":"primary"` |
| `color: var(--wp--preset--color--white)` | `"textColor":"white"` |
| `font-size: var(--wp--preset--font-size--lg)` | `"fontSize":"lg"` |
| `border-radius: 6px` | `"style":{"border":{"radius":"6px"}}` |
| `box-shadow: var(--wp--preset--shadow--md)` | `"shadow":"var:preset|shadow|md"` |
| `min-height: 85vh` | `"style":{"dimensions":{"minHeight":"85vh"}}` |
| `gap: var(--wp--preset--spacing--lg)` | `"style":{"spacing":{"blockGap":"var:preset|spacing|lg"}}` |
| `margin-top: var(--wp--preset--spacing--lg)` | `"style":{"spacing":{"margin":{"top":"var:preset|spacing|lg"}}}` |
| `text-align: center` | `"textAlign":"center"` (headings) or `"align":"center"` (paragraphs) |

### Example: Converting a Mockup Section to Blocks

**Mockup HTML:**
```html
<section class="ekwa-section" style="background-image: url(images/hero.jpg); background-size: cover; min-height: 85vh;">
  <div class="ekwa-section__overlay" style="background: #1a1a2e; opacity: 0.8;"></div>
  <div class="ekwa-section__container" style="max-width: 900px; padding: 128px 16px; text-align: center;">
    <h1 style="color: #fff; font-size: var(--wp--preset--font-size--hero);">Welcome</h1>
    <p style="color: #e8ecf4; font-size: var(--wp--preset--font-size--md);">Subtext here.</p>
    <div class="ekwa-button-group" style="display: flex; justify-content: center; gap: 16px; margin-top: 32px;">
      <a class="ekwa-btn ekwa-btn--filled ekwa-btn--lg" href="/book/" style="background-color: #1a6ef5; color: #fff; border-radius: 6px;">Book Now</a>
      <a class="ekwa-btn ekwa-btn--outline ekwa-btn--lg" href="/services/" style="color: #fff; border-radius: 6px;">Services</a>
    </div>
  </div>
</section>
```

**Converted to WordPress blocks:**
```html
<!-- wp:ekwa/section {"bgImageUrl":"http://site.test/wp-content/uploads/2026/04/hero.jpg","bgImageId":15,"bgSize":"cover","overlayColor":"#1a1a2e","overlayOpacity":80,"style":{"dimensions":{"minHeight":"85vh"}}} -->
  <!-- wp:ekwa/container {"maxWidth":"900px","style":{"spacing":{"padding":{"top":"var:preset|spacing|2-xl","bottom":"var:preset|spacing|2-xl","left":"var:preset|spacing|md","right":"var:preset|spacing|md"}}}} -->
    <!-- wp:heading {"textAlign":"center","level":1,"textColor":"white","fontSize":"hero"} -->
    <h1 class="wp-block-heading has-text-align-center has-white-color has-text-color has-hero-font-size">Welcome</h1>
    <!-- /wp:heading -->
    <!-- wp:paragraph {"align":"center","textColor":"surface","fontSize":"md"} -->
    <p class="has-text-align-center has-surface-color has-text-color has-md-font-size">Subtext here.</p>
    <!-- /wp:paragraph -->
    <!-- wp:ekwa/button-group {"justifyContent":"center","style":{"spacing":{"blockGap":"var:preset|spacing|md","margin":{"top":"var:preset|spacing|lg"}}}} -->
      <!-- wp:ekwa/button {"text":"Book Now","url":"/book/","variant":"filled","size":"lg","backgroundColor":"primary","textColor":"white","style":{"border":{"radius":"6px"}}} /-->
      <!-- wp:ekwa/button {"text":"Services","url":"/services/","variant":"outline","size":"lg","textColor":"white","style":{"border":{"radius":"6px"}}} /-->
    <!-- /wp:ekwa/button-group -->
  <!-- /wp:ekwa/container -->
<!-- /wp:ekwa/section -->
```

### Blocks NOT to Use (Replaced by Custom Blocks)

| DO NOT use | Use instead |
|-----------|-------------|
| `core/group` (for layout) | `ekwa/section`, `ekwa/container`, `ekwa/flex` |
| `core/columns` + `core/column` | `ekwa/grid` |
| `core/buttons` + `core/button` | `ekwa/button-group` + `ekwa/button` |
| `core/cover` | `ekwa/section` (with bgImageUrl + overlayColor) |

### Core Blocks Still Used

| Block | Usage |
|-------|-------|
| `core/heading` | `<h1>`–`<h6>` |
| `core/paragraph` | `<p>` |
| `core/image` | `<img>` / `<figure>` |
| `core/list` | `<ul>`, `<ol>` |
| `core/separator` | `<hr>` |
| `core/spacer` | Vertical spacing |
| `core/navigation` | Menu (needs ref ID) |
| `core/site-logo` | Logo |
| `core/site-title` | Site name |
| `core/embed` | Video/iframe embeds |
| `core/template-part` | FSE infrastructure |
| `core/query` + sub-blocks | Blog/archive loops |

### Navigation Setup

The `ref` attribute must be the ID of an existing `wp_navigation` post.

**IMPORTANT — No pages exist initially.** To set up navigation:
1. Create a `wp_navigation` post with custom links using WP-CLI:
   ```bash
   wp post create --post_type=wp_navigation --post_title="Primary Menu" --post_status=publish --post_content='<!-- wp:navigation-link {"label":"Home","url":"/","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"About Us","url":"/about-us/","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-submenu {"label":"Services","url":"/services/","kind":"custom"} --><!-- wp:navigation-link {"label":"Cosmetic Dentistry","url":"/cosmetic-dentistry/","kind":"custom"} /--><!-- /wp:navigation-submenu --><!-- wp:navigation-link {"label":"Contact Us","url":"/contact-us/","kind":"custom","isTopLevelLink":true} /-->'
   ```
2. Note the returned post ID
3. Use that ID as the `ref` value in the navigation block
4. Also assign the same menu to "Primary Menu" and "Mobile Menu" locations

### Core Block Markup

```
<!-- wp:site-logo {"width":157,"shouldSyncIcon":false} /-->
<!-- wp:navigation {"ref":4,"style":{"spacing":{"blockGap":"var:preset|spacing|lg"}},"fontSize":"base"} /-->
<!-- wp:image {"id":42,"sizeSlug":"full","linkDestination":"none"} -->
<figure class="wp-block-image size-full"><img src="URL" alt="Alt text" class="wp-image-42"/></figure>
<!-- /wp:image -->
<!-- wp:heading {"level":2,"textColor":"foreground","fontSize":"2-xl"} -->
<h2 class="wp-block-heading has-foreground-color has-text-color has-2-xl-font-size">Text</h2>
<!-- /wp:heading -->
<!-- wp:paragraph {"textColor":"foreground-light","fontSize":"base"} -->
<p class="has-foreground-light-color has-text-color has-base-font-size">Text</p>
<!-- /wp:paragraph -->
<!-- wp:spacer {"height":"var:preset|spacing|lg"} -->
<div style="height:var(--wp--preset--spacing--lg)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->
<!-- wp:separator -->
<hr class="wp-block-separator has-alpha-channel-opacity"/>
<!-- /wp:separator -->
```

---

## Design Guidelines for Medical Websites

This theme targets **medical practices** (dental, cosmetic, ophthalmology, dermatology, etc.). The design must convey:

- **Trust & professionalism** — Clean layouts, ample whitespace, calm color palettes
- **Accessibility** — High contrast text, large tap targets, readable font sizes
- **Patient-focused** — Clear CTAs ("Request Appointment", "Call Now"), easy-to-find contact info
- **Modern but not trendy** — Timeless design that won't look dated in 2 years
- **Mobile-first mindset** — Most patients browse on phones

### Typical front-page sections for a medical site:
1. **Hero** — Large banner with tagline, CTA button, possibly a background image of the practice
2. **Services overview** — Grid/cards showing key services with icons or images
3. **About/Doctor intro** — Brief intro with doctor photo, credentials, "Meet the Doctor" CTA
4. **Testimonials** — Patient reviews (can be a simple quote carousel or static quotes)
5. **Insurance/Patient info** — Accepted insurances, new patient info
6. **CTA banner** — Full-width call-to-action ("Schedule Your Visit Today")
7. **Location/Map** — Google map embed with address and hours
8. **Blog preview** — Latest 3 posts from the blog

The AI should decide which patterns to create based on the screenshots and mockups provided in `instructions/`. The parent theme's patterns (ekwa/hero, ekwa/services, ekwa/cta) are reference only — create fresh patterns for the child theme.

---

## Pattern Files

Patterns live in `patterns/` directory as PHP files:

```php
<?php
/**
 * Title: Hero
 * Slug: ekwa/hero
 * Categories: ekwa-patterns
 */
?>
<!-- block markup here -->
```

Patterns are referenced in templates via:
```
<!-- wp:pattern {"slug":"ekwa/hero"} /-->
```

---

## Theme.json Key Sections

The child theme's `theme.json` can override:
- `settings.color.palette` — Brand colors
- `settings.typography.fontFamilies` — Custom fonts
- `settings.typography.fontSizes` — Font size scale
- `settings.spacing.spacingSizes` — Spacing scale
- `settings.layout.contentSize` — Content width
- `settings.layout.wideSize` — Wide width
- `styles.elements` — Global element styles (links, headings, buttons)
- `styles.blocks` — Per-block style overrides

---

## Important Rules

1. **DO NOT modify** `parts/mobile-header.html` or `parts/mobile-footer.html` — they are pre-built
2. **DO NOT use raw HTML** — all layouts must use WordPress block markup
3. **NEVER use the Custom HTML block** (`<!-- wp:html -->`) — this is strictly forbidden
4. **Always use attachment IDs** when referencing images (not just URLs)
5. **Use theme.json CSS variables** for colors and spacing (e.g., `var:preset|color|primary`, `var:preset|spacing|lg`)
6. **Font Awesome 6.5.1** is available globally — use `<i class="fa-solid fa-xxx">` anywhere
7. **The navigation block needs a `ref` ID** — create the wp_navigation post first, then use its ID
8. **Patterns are preferred** over putting everything directly in template files — keeps templates clean
9. **Only create front-page.html, header.html, footer.html, and patterns** — other templates will be built later
10. **Parent theme patterns are reference only** — create fresh patterns in the child theme's `patterns/` directory
11. **No pages exist initially** — use custom links in navigation until pages are created
12. **Use custom layout blocks NOT core layout blocks** — `ekwa/section` NOT `core/group`, `ekwa/grid` NOT `core/columns`, `ekwa/button` NOT `core/button`, `ekwa/flex` NOT `core/group` with flex. See "Mockup HTML → WordPress Block Conversion" section
13. **Convert mockups by CSS class** — mockup `class="ekwa-section"` → `ekwa/section` block, `class="ekwa-flex"` → `ekwa/flex` block, `class="ekwa-btn"` → `ekwa/button` block, etc. The classes are the exact classes WordPress outputs
14. **Map images via manifest** — match mockup image filenames to entries in `wp-content/uploads/ekwa-media-manifest.json` to get attachment IDs and URLs
15. **Data blocks (phone, address, hours, etc.) are dynamic** — their HTML in the mockup is for visual reference. In WordPress, just use the block with attributes (e.g. `<!-- wp:ekwa/phone {"type":"new"} /-->`). The PHP render callback generates the matching HTML from theme settings
16. **Clear cached database templates after rebuilding** — WordPress saves template/pattern overrides in the database (`wp_template` and `wp_template_part` post types). These database versions take priority over file-based templates. After creating or rebuilding templates/patterns, you MUST delete any stale database copies so WordPress uses the fresh file-based versions. Run:
    ```bash
    wp post list --post_type=wp_template --post_status=any --fields=ID,post_name --format=table
    wp post list --post_type=wp_template_part --post_status=any --fields=ID,post_name --format=table
    ```
    Then delete any that belong to this theme:
    ```bash
    wp post delete <ID> --force
    ```
    **Symptoms of stale database templates:** patterns showing as "pattern placeholder" blocks, old content appearing even though files were updated, template changes not taking effect on the frontend or in the Site Editor.
17. **After every template/pattern file change, flush database copies** — even a single file edit can be overridden by a database version. Always check and clear after making changes.

---

## Troubleshooting: "Pattern Placeholder" Issue

If patterns render as empty placeholder blocks instead of showing their content:

1. **Check for database-cached templates** — this is the #1 cause:
   ```bash
   wp post list --post_type=wp_template --post_status=any --format=table
   wp post list --post_type=wp_template_part --post_status=any --format=table
   ```
   Delete any entries that override your file-based templates:
   ```bash
   wp post delete <ID> --force
   ```

2. **Verify pattern slug consistency** — the slug in the pattern file header (`Slug: ekwa/pattern-name`) must exactly match the slug referenced in template files (`<!-- wp:pattern {"slug":"ekwa/pattern-name"} /-->`). WordPress uses forward slashes (`ekwa/hero`), not hyphens (`ekwa-hero`).

3. **Verify pattern category is registered** — `ekwa-patterns` category must be registered in `functions.php` via `register_block_pattern_category()`. The parent theme already does this.

4. **Check pattern file PHP header** — every pattern file must start with the PHP comment block:
   ```php
   <?php
   /**
    * Title: Pattern Name
    * Slug: ekwa/pattern-name
    * Categories: ekwa-patterns
    */
   ?>
   ```

5. **Clear WordPress cache** — flush object cache and transients:
   ```bash
   wp cache flush
   wp transient delete --all
   ```

---

## Mockup HTML Guidelines

Mockups are generated using the parent theme's `mockup-instructions.md` file. They use the **exact same HTML patterns and CSS classes** as the WordPress block output, making conversion 1:1.

### Key Rules
1. **One `<section class="ekwa-section">` = one pattern** — each front-page section in the mockup becomes one pattern file
2. **The mockup uses `ekwa-*` CSS classes** — these are the actual WordPress block output classes. Convert by class name match (see conversion map above)
3. **Data blocks (phone, address, hours, social, copyright, map, search) use exact WordPress output HTML** — in the mockup they show real data for visual reference. In WordPress, just place the block with the right attributes — PHP renders the same HTML from theme settings
4. **Images in the mockup must be imported first** — use Media Importer, then read the manifest to get attachment IDs. Match by filename
5. **CSS variables in the mockup (`--wp--preset--*`) are the same variables WordPress uses** — map them directly to block attributes using `var:preset|*` syntax

### Conversion Workflow
1. Read the mockup HTML file
2. Read `wp-content/uploads/ekwa-media-manifest.json` for image IDs
3. Identify each `<section class="ekwa-section">` as a pattern boundary
4. Convert each element by matching its CSS class to the block conversion map
5. Replace mockup image `src` with manifest URLs and add `id` attributes
6. Data blocks (`.ekwa-phone-number`, `.ekwa-address`, `.ekwa-working-hours`, etc.) → replace the entire HTML with the corresponding `<!-- wp:ekwa/phone -->`, `<!-- wp:ekwa/address -->`, `<!-- wp:ekwa/hours -->` block tag with appropriate attributes
7. Write each section as a pattern file, then reference from templates

### File Organization
```
instructions/mockup-html/
├── index.html           # Full homepage mockup (header + sections + footer)
├── css/
│   └── style.css        # Styles (includes all ekwa block CSS + custom styles)
├── js/
│   └── script.js        # Optional mockup-specific interactions
└── images/
    └── *.jpg             # Actual images (will be imported via Media Importer)
```
