# SODA & COOKIES

Purpose Through Creative Distraction. WordPress theme for [sodaandcookies.com](https://sodaandcookies.com).

## What's in here

| Folder | What it is |
|---|---|
| `wp-theme/` | The live WordPress theme (v3). Upload this. |
| `html/`, `src/` | Old static mockup and SCSS from v1/v2. Not used by the theme. Safe to archive. |

## Theme layout (`wp-theme/`)

```
style.css            Theme header only
theme.json           Colors, fonts, spacing for the block editor
functions.php        Setup, assets, cleanup
inc/seo.php          Meta description, Open Graph, JSON-LD (turns itself off if an SEO plugin is active)
inc/template-tags.php  Helpers: images, hero, gallery, menus
header.php           One header. get_header( 'light' ) gives the white-bar version
footer.php           Footer + lightbox
search.php           Blog search results (same grid and pagination as the blog)
parts/               Booking band, blog card, FAQ, empty state
patterns/            Block patterns: Event recap, Portfolio collection, Behind the shot
assets/css/main.css  All styles, no framework
assets/js/main.js    All scripts (~4 KB): menu, lightbox, before/after slider
assets/fonts/        Self-hosted DM Sans, Mulish, Playfair Display
assets/img/          Theme images (WebP)
```

Page templates keep their old file names (`home.php`, `blog.php`, `portfolio.php`, `about.php`, `contact.php`, `booking-session.php`, `presets.php`), so existing pages keep their template assignment.

## Posting

**Blog post:** set a featured image, write a few lines, add a **Gallery** block, publish. The gallery is pulled out and shown full width as a masonry grid with a lightbox. Fill in each photo's alt text in the Media Library; the theme uses it.

**Portfolio collection:** same as a post, under Portfolio. Text above the gallery shows as a short intro. Drag collections into order with the Order field (Page Attributes).

**Patterns:** in the editor, click + → Patterns → Soda & Cookies.

**Menus (optional):** Appearance → Menus has three locations: header left, header right, footer. If a location is empty, the theme shows the current default links.

**Sessions FAQ:** custom fields `faq1-question` / `faq1-answer` up to `faq12`. Empty pairs are skipped.

## Deploy

```
cd wp-theme/.. && zip -r wp-theme.zip wp-theme -x '*.DS_Store'
```

WordPress admin → Appearance → Themes → Add New → Upload Theme → choose `wp-theme.zip` → **Replace active with uploaded**.
