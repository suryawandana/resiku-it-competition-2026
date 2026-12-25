# DESIGN.md — UI/UX Design System & Visual Guidelines (Editorial Warm SaaS)

> **Reference Aesthetic:** Inspired by warm, tactile, high-craft editorial SaaS dashboards (warm alabaster canvas, forest green sidebar, soft butter-yellow hero & icon tiles, deep forest-green CTAs, generous whitespace).
> **Strict Anti-AI-Slop Mandate:** NO purple/cyan gradients, NO neon dark mode, NO glassmorphism, NO generic sparkle icons everywhere, and NO cluttered rainbow KPI boxes.

---

## 1. Design Philosophy: "Warm Architectural Atelier meets Modern SaaS"

Our users are **Pengguna Bank Sampah** and **Admin Bank Sampah**. The interface must feel like a calm, trustworthy, high-craft design studio—not a generic AI prototype.

**Core Visual Principles:**

1. **Warm Canvas + Crisp White Floating Surfaces:** Use a warm alabaster/cream page background (`oklch(98.6% 0.031 120.757)`) so pure white (`#FFFFFF`) cards and the floating left sidebar naturally stand out with subtle 1px warm borders and whisper-soft shadows.
2. **Restrained Editorial Palette:** Limit primary interaction color to **Deep Forest Green (`oklch(37.8% 0.077 168.94)`)** paired with **Soft Butter Yellow (`oklch(97.3% 0.071 103.193)`)** for hero banners and icon containers.
3. **Calm, Action-Oriented Bento Cards:** Follow the reference card anatomy—clear top label, `40px` butter-yellow rounded icon tile, concise status headline, muted 2-line helper text, and a full-width clean outline button pinned to the bottom.
4. **Breathing Room & Typographic Clarity:** Generous padding (`p-6`), airy grid gaps (`gap-5` / `gap-6`), and strict `tabular-nums` alignment for all Rupiah amounts, points.

---

## 2. Color System & CSS Variables (Light Mode Default)

Configure these exact tokens in `src/app/globals.css` so all **Shadcn UI** components inherit the palette automatically:

| Semantic Role               | Hex       | Tailwind / CSS Token      | Usage                                                                                 |
| :-------------------------- | :-------- | :------------------------ | :------------------------------------------------------------------------------------ |
| **Page Canvas**             | `oklch(98.6% 0.031 120.757)` | `--background`            | Main warm cream/alabaster app background                                              |
| **Card & Sidebar Surface**  | `#FFFFFF` | `--card` / `--surface`    | Floating sidebar, bento cards, modals, tables                                         |
| **Muted / Active Nav Pill** | `oklch(98.7% 0.022 95.277)` | `--muted` / `--secondary` | Active sidebar item pill, table headers, subtle tags                                  |
| **Primary Brand Action**    | `oklch(50.8% 0.118 165.612)` | `--primary`               | Primary pill CTA buttons (`+ Proyek Baru`), outline button text, active links         |
| **Primary Hover**           | `oklch(44.8% 0.119 151.328)` | `--primary-hover`         | Hover state for primary forest-green buttons                                          |
| **Hero & Icon Accent**      | `oklch(97.3% 0.071 103.193)` | `--accent-warm`           | Welcome hero banner background               |
| **Primary Text**            | `oklch(14.8% 0.004 228.8)` | `--foreground`            | Headings, greetings, card titles, primary numbers                                     |
| **Muted Text**              | `oklch(39.4% 0.023 107.4)` | `--muted-foreground`      | Descriptions, timestamps, secondary labels                                            |
| **Hairline Border**         | `oklch(98.6% 0.031 120.757)` | `--border`                | Card outlines, floating sidebar border, dividers                                      |
| **Input / Button Border**   | `oklch(98.2% 0.018 155.826)` | `--input`                 | Secondary outline buttons, form inputs                                                |
| **Success**                 | `oklch(72.3% 0.219 149.579)` | `--success`               | Approved HITL gates, Paid terms, Under-budget badge                                   |
| **Warning / HITL Pause**    | `oklch(85.2% 0.199 91.936)` | `--warning`               | Waiting Approval badges, Change Order pending                                         |
| **Danger / Over-Budget**    | `oklch(45.5% 0.188 13.697)` | `--destructive`           | Over-budget delta, Rejected Change Order, Error alerts                                |

---

## 3. Typography

- **Headings & UI Font:** `Montserrat` (Weights: `400`, `500`, `600`, `700`) — clean geometric warmth matching the reference greeting (`Welcome Raka,`) and card titles.
- **Body Fallback:** `Inter` (`14px` base, `leading-relaxed`).

**Type Scale:**

- Page Greeting / H1: `text-[28px] font-semibold tracking-tight text-[#161614]`
- Card Stat Number: `text-[36px] font-medium tracking-tight tabular-nums text-[#161614]`
- Section Heading / H2: `text-[20px] font-semibold tracking-tight text-[#161614]`
- Card Label (Top): `text-[14px] font-semibold text-[#161614]`
- Card Status Title: `text-[16px] font-medium text-[#161614]`
- Helper / Body: `text-[13.5px] leading-relaxed text-[#6B6963]`

---
