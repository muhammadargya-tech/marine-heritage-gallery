# Product

<!-- impeccable:product-schema 1 -->

## Platform

web

## Users

- **Primary — the public:** individuals, families, schools, and groups who explore Marine Heritage Gallery's maritime collection and reserve a visit (confirmed: "public dan pegawai"; `messages.form.visit.description`).
- **Primary — gallery staff / pegawai:** the authenticated administrator who curates the public collection and reviews/confirms incoming reservations (confirmed: "public dan pegawai"; admin approval required).
- **Secondary — institutions and community groups:** organizations booking the single meeting room for official or academic activities (`messages.form.room.subheading`).

## Product Purpose

The public web presence and reservation desk for **Marine Heritage Gallery**, a real Indonesian maritime heritage museum at Jl. Medan Merdeka 16, Jakarta Pusat. It lets the public discover curated maritime collections and submit a gallery-visit or meeting-room request, receiving a unique tracking code; staff keep the catalog accurate and verify requests before confirmation.

Success means a visitor can find relevant collection items and complete a reservation with a clear code and status, while staff can curate the collection and confirm bookings without schedule conflicts.

## Positioning

A single museum's bilingual, staff-curated catalog paired with two structured request flows: gallery visits and a single meeting room whose schedule prevents overlapping bookings. Every request is recorded with a unique code and stays `pending` until staff verification, so the institution — not an automated calendar — is the source of confirmation.

## Operating Context

- Gallery hours published on the site: `Senin–Kamis · 08.00–18.00`; meeting-room availability `09.00–17.00` (start `09.00–16.30`, end by `17.00`).
- Published contact details: `info@marineheritage.id`, `+62 21 1234 5678`; virtual tour at `https://g.co/arts/YkBkZiz1gKJnZRXB9`.
- Visitors use desktop and mobile web; staff work through the admin panel behind email/password login.
- Content is bilingual Indonesian (`id`, default) and English (`en`), switchable with session + persistent cookie.
- Room-bookings check for overlapping `pending`/`confirmed` bookings inside a database transaction.

## Capabilities and Constraints

- **Public:** landing page with up to 3 featured collections; collection index with category filter (`artifact`, `navigation`, `numismatics`, `other`); collection detail; visit-reservation form (name, email, phone, visit date ≥ today, time, group size 1–200, notes); meeting-room form (name, email, phone, institution, date, start/end time, participants 1–50, purpose); ID/EN switch.
- **Tracking codes:** `MHG-KUN-YYYYMMDD-XXXXX` (visits), `MHG-RPT-YYYYMMDD-XXXXX` (room bookings).
- **Admin:** throttled email/password login; CRUD for collections with image upload (JPG/PNG/WebP, max 2 MB), `is_featured` (max 3), `is_active`, `sort_order`; credentials from `.env` `ADMIN_*`.
- **Technical:** Laravel 13 / PHP 8.3+, Blade, Tailwind CSS v4 via Vite, SQLite locally, session-based locale.
- **Open decisions:**
  - Admin UI to review/confirm or reject visit reservations and room bookings is a **required capability** but is not yet implemented; only `pending` persistence exists.
  - No public visitor accounts; the public header's "Masuk" link currently points to a `#masuk` anchor rather than `/admin/login`.
  - Navigation items "Tentang Kami", "Pameran", the search button, and footer "Syarat & Ketentuan" / "Kebijakan Privasi" have no routes or content yet.
  - No email notification on submission or confirmation (`MAIL_MAILER=log` locally).

## Brand Commitments

- Official name **Marine Heritage Gallery**; Indonesian tagline: "Melestarikan dan merayakan warisan maritim Indonesia untuk generasi masa kini dan mendatang."
- Logo asset: `public/images/watermarked_img_13837284486874836778.webp`; additional gallery imagery in `public/images/`.
- Indonesian-first, English-second bilingual parity; existing copy in `lang/id/messages.php` and `lang/en/messages.php` is confirmed institutional content.
- Real institution: published address, hours, contact details, and virtual-tour link are factual and must be preserved unchanged.

## Evidence on Hand

- Working Laravel application: `routes/web.php`, `app/Http/Controllers/`, `app/Models/`, `database/migrations/`, `database/seeders/`.
- Bilingual copy files: `lang/id/messages.php`, `lang/en/messages.php`.
- Views: `resources/views/welcome.blade.php`, `layouts/public.blade.php`, `layouts/reservasi.blade.php`, `koleksi/*`, `reservasi/*`, `admin/*`.
- Local images: `public/images/logo1.webp`, `watermarked_img_*.webp`, `images (2).png`; seeded collection items currently use Unsplash URLs (placeholder photography, not verified artifact records).
- Absent: user research, analytics, testimonials, formal brand guidelines. Do not fabricate them.

## Product Principles

1. **Bilingual parity** — Indonesian and English carry equal weight; no surface should leave one language behind.
2. **Institutional truthfulness** — preserve the gallery's real identity, location, hours, contacts, and collection copy; treat seed photography as placeholder, not documented artifacts.
3. **Public self-service, staff verification** — visitors complete a request end-to-end and receive a tracking code; staff remain the source of confirmation.
4. **Fair, collision-free room access** — the single meeting room must never accept overlapping bookings.
5. **Staff-controlled catalog** — only authenticated staff change what is public, with featured items capped at three.
