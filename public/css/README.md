# ApnaNest CSS Guide (Developer Reference)

This project serves plain CSS directly from `public/css/` (cache-busted automatically with `filemtime()`).  
**No build step is required** when editing files in `public/css/`.

---

## 1. Where to Edit (Ownership Map)

| Need to change... | Edit ONLY this file |
|---|---|
| **Global brand colors, footer, HIW, Sitemap, Blog index, Map Search** | `apnanest-design-system.css` |
| **Base resets, typography & shared helpers** | `base.css`, `fonts.css` |
| **Global containers (`1600px`) & `.resp-*` utilities** | `responsive.css` |
| **Desktop & mobile navbar** | `navbar.css`, `navbar-responsive.css` |
| **Mobile app shell & bottom nav** | `mobile-app.css` |
| **Homepage legacy/base sections** | `home.css` |
| **Rent / Sell listing page (`/rooms`) + mobile cards** | `rooms.css` |
| **Property detail page (`/rooms/{slug}`), Commute & Related** | `room-show.css` |
| **Blog article detail (`/blog/{slug}`)** | `blog-show.css` |
| **Auth pages (`/login`, `/register`) & Login modal** | `auth.css`, `auth-modal-reference.css` |
| **User account pages** | `account-*.css` |
| **Owner / Broker dashboard** | `owner-dashboard.css`, `owner-rooms.css`, `owner-sidebar.css`, `owner-theme.css` |
| **Admin panel** | `admin.css`, `admin-list.css`, `admin-form.css`, `admin-settings.css`, `admin-misc.css`, `admin-shared.css`, `status-toggle.css` |

---

## 2. CSS Load Order (`layouts/base.blade.php`)

1. Theme CSS variables from Admin Settings (`Setting::themeCssVariables()`)
2. `base.css` → `responsive.css` → `navbar.css` → `navbar-responsive.css`
3. Vendor CSS (`all.min.css`, `toastr.min.css`)
4. Page/module CSS via `@stack('styles')` (`rooms.css`, `room-show.css`, `blog-show.css`, `admin.css`, etc.)
5. `apnanest-design-system.css` *(global luxury theme layer — loaded last)*

---

## 3. Official Breakpoints (Use for ALL new CSS)

```css
@media (max-width: 380px) { /* Ultra-small phone */ }
@media (max-width: 639px) { /* Mobile */ }
@media (max-width: 767px) { /* Portrait tablet / large phone */ }
@media (max-width: 1023px) { /* Tablet & mobile shell (matches 1024px desktop nav) */ }
@media (min-width: 1024px) and (max-width: 1240px) { /* Small desktop */ }
@media (min-width: 1241px) and (max-width: 1599px) { /* Standard laptop (1366px) */ }
@media (min-width: 1600px) { /* Large monitors (1920px, 2K, 4K) */ }
```

---

## 4. Global Theme Tokens (Managed from Admin → Settings → Appearance)

- `--dark-primary` (`#14181F` — Deep Charcoal)
- `--accent-gold` (`#C8A45D` — Champagne Gold)
- `--bg-primary` (`#FAF9F6` — Warm Alabaster)
- `--border-subtle` (`#E6E2D8`)
- `--text-primary` (`#14181F`), `--text-secondary` (`#5A626E`), `--text-on-dark` (`#FAF9F6`)

Use these CSS variables instead of hardcoding hex colors.

---

## 5. Golden Rules for Future Developers

1. **One change → one file.** Never copy a rule into both a module CSS file and `apnanest-design-system.css`.
2. **Avoid new inline `style=""` and `<style>` blocks** in Blade files (except dynamic PHP values, emails, invoices, or print brochures).
3. **Do NOT delete `resources/css/app.css` or `resources/css/mobile-app.css`.** They are active entries in `public/build/manifest.json` (`@vite`).
4. **Hard-refresh (`Ctrl + F5`)** after CSS edits; cache-busting query strings (`?v=filemtime(...)`) update automatically.
