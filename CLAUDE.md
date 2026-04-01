# Ekwa Child Theme — AI Design System

## Overview

This is a WordPress Full Site Editing (FSE) child theme based on the **Ekwa** parent theme. AI (Claude Code) uses this file plus the contents of the `instructions/` folder to design and build the complete theme: header, footer, front page, inner pages, patterns, and theme.json configuration.

## Quick Start Workflow

1. **Read this file completely** before making any changes
2. **Check `instructions/` folder** for screenshots, images, videos, mockups, and brand guide
3. **Import media**: Run the media importer or manually import images/videos from `instructions/images/` and `instructions/videos/` into the WordPress media gallery
4. **Read the media manifest** at `wp-content/uploads/ekwa-media-manifest.json` for attachment IDs
5. **Ask the user** for fonts and colors if no brand guide is provided
6. **Download fonts** to `assets/fonts/`, update `theme.json`
7. **Build templates** in order: theme.json → header.html → footer.html → front-page.html → page.html → others
8. **Analyze screenshots** in `instructions/screenshots/` for design inspiration
9. **Match mockups** if HTML mockups exist in `instructions/mockup-html/`, the block markup output should visually match those designs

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
├── mockup-html/       # OPTIONAL: HTML mockup files
│   ├── front-page.html   # If provided, front-page block markup output must match this design
│   └── inner-page.html   # If provided, page.html block markup output must match this design
│                          # NOTE: The actual code MUST be WordPress block markup, not raw HTML
│                          # The mockup is only a visual reference for how the output should look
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
1. Images in `instructions/images/` and videos in `instructions/videos/` must be imported into the WordPress media gallery
2. Use the Media Importer admin page (Appearance > Media Importer) to upload them as a ZIP, OR import them programmatically
3. After import, read `wp-content/uploads/ekwa-media-manifest.json` for the attachment IDs and URLs
4. Use these attachment IDs when building patterns and templates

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

### Templates to Create (ALL required)
1. `front-page.html` — Homepage with pattern sections
2. `page.html` — Inner pages with banner + conditional title
3. `index.html` — Blog listing
4. `single.html` — Single blog post
5. `archive.html` — Category/tag archives
6. `404.html` — Not found page
7. `search.html` — Search results page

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

### page.html
Structure:
```
<!-- wp:template-part {"slug":"mobile-header","area":"header"} /-->
<!-- wp:template-part {"slug":"header","area":"header"} /-->

<!-- wp:ekwa/inner-banner {"align":"full"} /-->

<!-- wp:group {"tagName":"main","layout":{"type":"default"}} -->
<main class="wp-block-group">
    <!-- wp:group {"style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}},"layout":{"type":"constrained"}} -->
    <div class="wp-block-group" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
        <!-- wp:ekwa/page-title /-->
        <!-- wp:post-content {"layout":{"type":"constrained"}} /-->
    </div>
    <!-- /wp:group -->
</main>
<!-- /wp:group -->

<!-- wp:template-part {"slug":"footer","area":"footer"} /-->
<!-- wp:template-part {"slug":"mobile-footer","area":"uncategorized"} /-->
```

### index.html (Blog Listing)
Design a clean, professional blog listing suitable for medical/dental websites. Use post cards in a grid layout with featured images, titles, excerpts, dates. Should feel trustworthy and clinical yet modern.

### single.html (Single Post)
Single blog post with featured image, metadata (date, author, categories), post content, post navigation, and comments section. Clean readable typography.

### archive.html (Category/Tag Archives)
Archive listing with archive title/description header, post grid, and pagination.

### 404.html (Not Found)
Friendly error page with large 404 heading, helpful message, search bar, and back-to-home button.

### search.html (Search Results)
Search results page showing the search query, matching posts in a list/grid, and pagination. Include a search form at the top for refining the query.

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
| CTA Button | `<!-- wp:buttons -->` | "Request an Appointment" or "Contact Us" |
| Search | `<!-- wp:ekwa/search -->` | Custom search icon with overlay |

### Header Layout Pattern
Typically a multi-row header:
- **Top bar**: Address, phone, social icons (smaller, secondary)
- **Main bar**: Logo, navigation, CTA button, search icon
- Use `<!-- wp:group -->` with flex layout to arrange elements

---

## Footer Requirements (parts/footer.html)

Unless told otherwise, the desktop footer MUST include:

| Element | Block to Use |
|---------|-------------|
| Footer Menu | `<!-- wp:navigation -->` with pages: Accessibility, Privacy Policy, Sitemap |
| Business Name + Copyright | `<!-- wp:ekwa/copyright -->` |
| Address + Directions | `<!-- wp:ekwa/address -->` |
| Phone Numbers | `<!-- wp:ekwa/phone -->` |
| Powered By Link | Paragraph or custom HTML |
| Scroll Up Button | `<!-- wp:ekwa/scroll-top -->` |
| Google Map | `<!-- wp:ekwa/map -->` |
| Working Hours | `<!-- wp:ekwa/hours -->` |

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

## Core Block Reference

### Site Logo
```
<!-- wp:site-logo {"width":157,"shouldSyncIcon":false} /-->
```

### Navigation
```
<!-- wp:navigation {"ref":4,"style":{"spacing":{"blockGap":"var:preset|spacing|lg"}},"fontSize":"base","layout":{"type":"flex","justifyContent":"right"}} /-->
```
The `ref` attribute must be the ID of an existing `wp_navigation` post.

**IMPORTANT — No pages exist initially.** To set up navigation:
1. Create a `wp_navigation` post with custom links using WP-CLI or the REST API:
   ```bash
   wp post create --post_type=wp_navigation --post_title="Primary Menu" --post_status=publish --post_content='<!-- wp:navigation-link {"label":"Home","url":"/","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-link {"label":"About Us","url":"/about-us/","kind":"custom","isTopLevelLink":true} /--><!-- wp:navigation-submenu {"label":"Services","url":"/services/","kind":"custom"} --><!-- wp:navigation-link {"label":"Cosmetic Dentistry","url":"/cosmetic-dentistry/","kind":"custom"} /--><!-- wp:navigation-link {"label":"Restorative Dentistry","url":"/restorative-dentistry/","kind":"custom"} /--><!-- wp:navigation-link {"label":"General Dentistry","url":"/general-dentistry/","kind":"custom"} /--><!-- /wp:navigation-submenu --><!-- wp:navigation-link {"label":"Contact Us","url":"/contact-us/","kind":"custom","isTopLevelLink":true} /-->'
   ```
2. Note the returned post ID
3. Use that ID as the `ref` value in the navigation block
4. Also assign the same menu to "Primary Menu" and "Mobile Menu" locations in Appearance > Menus for the inner-banner block's menu-name lookup to work

Suggested starter menu structure:
- Home
- About Us (submenu: Meet the Doctor, About Our Practice)
- Services (submenu: based on the practice specialty)
- Patient Info
- Contact Us

Full core block reference: https://developer.wordpress.org/block-editor/reference-guides/core-blocks/

### Button
```
<!-- wp:buttons -->
<div class="wp-block-buttons">
  <!-- wp:button -->
  <div class="wp-block-button">
    <a class="wp-block-button__link wp-element-button">Request an Appointment</a>
  </div>
  <!-- /wp:button -->
</div>
<!-- /wp:buttons -->
```

### Group
```
<!-- wp:group {"layout":{"type":"default"}} -->
<div class="wp-block-group"></div>
<!-- /wp:group -->
```

**With flex layout:**
```
<!-- wp:group {"layout":{"type":"flex","justifyContent":"space-between"}} -->
<div class="wp-block-group"></div>
<!-- /wp:group -->
```

**With background image:**
```
<!-- wp:group {"style":{"background":{"backgroundImage":{"url":"URL","id":ID,"source":"file","title":"filename"},"backgroundSize":"cover"}},"layout":{"type":"default"}} -->
<div class="wp-block-group"></div>
<!-- /wp:group -->
```

### Columns
```
<!-- wp:columns -->
<div class="wp-block-columns">
  <!-- wp:column -->
  <div class="wp-block-column"></div>
  <!-- /wp:column -->
  <!-- wp:column -->
  <div class="wp-block-column"></div>
  <!-- /wp:column -->
</div>
<!-- /wp:columns -->
```

### Cover Block
```
<!-- wp:cover {"url":"IMAGE_URL","id":ATTACHMENT_ID,"dimRatio":50} -->
<div class="wp-block-cover">
  <span class="wp-block-cover__background has-background-dim"></span>
  <img class="wp-block-cover__image-background wp-image-ID" src="URL" alt=""/>
  <div class="wp-block-cover__inner-container">
    <!-- inner blocks here -->
  </div>
</div>
<!-- /wp:cover -->
```

### Image
```
<!-- wp:image {"id":42,"sizeSlug":"large","linkDestination":"none"} -->
<figure class="wp-block-image size-large">
  <img src="URL" alt="Alt text" class="wp-image-42"/>
</figure>
<!-- /wp:image -->
```

### Heading
```
<!-- wp:heading {"level":2} -->
<h2 class="wp-block-heading">Heading Text</h2>
<!-- /wp:heading -->
```

### Paragraph
```
<!-- wp:paragraph -->
<p>Text content</p>
<!-- /wp:paragraph -->
```

### Spacer
```
<!-- wp:spacer {"height":"var:preset|spacing|lg"} -->
<div style="height:var(--wp--preset--spacing--lg)" aria-hidden="true" class="wp-block-spacer"></div>
<!-- /wp:spacer -->
```

### Separator
```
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
3. **Always use attachment IDs** when referencing images (not just URLs)
4. **Use theme.json CSS variables** for colors and spacing (e.g., `var:preset|color|primary`, `var:preset|spacing|lg`)
5. **Test responsiveness** — the parent theme uses fluid typography with `clamp()`
6. **Font Awesome 6.5.1** is available globally — use `<i class="fa-solid fa-xxx">` anywhere
7. **The navigation block needs a `ref` ID** — create the wp_navigation post first, then use its ID
8. **Patterns are preferred** over putting everything directly in template files — keeps templates clean
9. **Create ALL templates** — front-page.html, page.html, index.html, single.html, archive.html, 404.html, search.html
10. **Parent theme patterns are reference only** — create fresh patterns in the child theme's `patterns/` directory
11. **No pages exist initially** — use custom links in navigation until pages are created
12. **Medical website aesthetic** — design must be clean, professional, trustworthy, and patient-focused
13. **Contact page** — skip for now, will be done later
14. **Analyze screenshots** — if screenshots exist in `instructions/screenshots/`, use them as design inspiration (layout, color usage, spacing, typography feel)
15. **Match mockups** — if HTML mockups exist in `instructions/mockup-html/`, the rendered output of your block markup should visually match the mockup design. The code itself must be block markup, not raw HTML
