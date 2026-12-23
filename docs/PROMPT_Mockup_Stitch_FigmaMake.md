# Prompt Mockup — Stitch / Figma Make
**Produk:** RC3ID IT Work Hub — ruang kerja harian Staf IT RC3ID (laporan KPI/HR = tampilan turunan otomatis)
**Cara pakai:** salin satu blok prompt per layar ke Google Stitch atau Figma Make. Prompt ditulis dalam bahasa Inggris (hasil lebih akurat). Jalankan blok "Design System" terlebih dahulu pada percakapan yang sama, lalu minta layar satu per satu.

Urutan layar disusun dari yang paling sering dipakai staf: layar 1–4 adalah alat kerja harian; layar 5–8 tampilan turunan untuk atasan/HR.

---

## 0. Prompt Design System (jalankan pertama kali)

```
Design a clean internal web app called "RC3ID IT Work Hub" — the daily workspace of a
web programmer/IT staff, which also auto-generates performance reports for HR.
Design system: light theme, background #F6F8FA, surface white cards with 12px radius,
soft shadows, primary teal #0F766E, success #16A34A, warning #F59E0B, danger #DC2626,
neutral text #1F2937, secondary text #6B7280. Font: Inter. Left sidebar navigation
(240px, dark teal #0B3D39 background, white text). Top bar shows app name, quick "New
ticket" button, and date. Layout is data-dense but airy: 24px page padding, 16px grid
gaps. Status colors are always pills or dots. Charts use flat teal shades, no gradients.
The vibe is a developer tool (like Linear or GitHub Projects), not a corporate BI dashboard.
```

---

## 1. "My Day" — layar kerja harian Staf IT (layar utama)

```
Screen: "My Day" — the single screen the IT staff starts work from.
Left sidebar menu: My Day, Tickets Board, Releases & Deploy, Uptime & Alerts, Security
Queue, Backups, Documentation, IDP Progress, Reports (HR view), Settings.
Main content in a 2-column layout:
LEFT (main column) — heading "Tuesday, 22 Dec · Fitrah (Staf IT)".
1) "Active tickets" list with 4 rows: ticket ID, title (e.g. "Fix broken image on Career
portal", "Update CMS plugin"), priority pill (High/Medium/Low), due date, and status
pills (Doing / To do / Waiting approval).
2) "Release in progress" card: version v2.4, checklist steps with some checked (unit
tests passed, staging passed) and unchecked (supervisor approval, production deploy,
release notes), each step clickable.
3) "Scheduled today" strip: backup reminder badge and SSL expiry check.
RIGHT column (320px rail):
1) "Live alerts" card with an uptime warning row (red dot, "rc3id.ac.id slow response")
and an SSL expiry row (amber dot, "renew in 12 days").
2) "Security queue" mini list: one critical vulnerability, age counter "4 days open",
target ≤7 days badge.
3) "Auto work log draft" card listing today's captured activities from tickets and
releases with editable duration and a task-category select (1–9), plus a single
"Confirm day" button — emphasize this takes under 2 minutes.
```

## 2. Papan Tiket (alat kerja utama)

```
Screen: Tickets Board — a kanban board used daily by the IT staff.
Top bar: filters (system: Career RC3ID / ATS / SiGaP TB portal / internal apps;
priority; requester), a search field, and a prominent "New ticket" button.
Board columns: Backlog, To do, Doing, Waiting approval, Done. Cards inside columns
show ticket title, system tag, priority pill, requester avatar/initials, due date chip
that turns red when overdue, and a small " ageing" indicator.
Include one card opened as a side detail panel: description, activity/comments thread,
linked release version, time-spent log, category tag (task type 1–9), and buttons
"Start", "Blocked", and "Done" — closing a ticket should visibly update a small KPI
counter widget in the page corner ("on-time completion this month: 46/50").
```

## 3. Form Pelaporan Internal (untuk peneliti/SDM, tanpa akun penuh)

```
Screen: simple public/internal "Report an issue or request" form for non-IT staff.
Single centered card: fields Requester name, Email, Which system (select: Career
RC3ID website, ATS recruitment, SiGaP TB portal, internal admin app, Other), Type
(bug, content update, new feature, access request), Description textarea, optional
screenshot upload, and submit button.
Below the card show a lightweight "My past reports" list with status chips
(Received / In progress / Done) so requesters can track progress without an account.
Add a short confirmation state design: success screen with ticket number and expected
response time.
```

## 4. Alur Rilis & Deploy

```
Screen: Releases & Deploy — the release pipeline tool the programmer runs.
Left: releases table with Version, Date, Type (Feature/Fix/Update), linked ticket IDs,
and Outcome pill (Success/Rollback/Hotfix). Selecting a release opens a detail pane
showing a vertical release checklist: functional testing → staging deploy → supervisor
approval (shows approver name and timestamp) → production deploy button → release notes
link → rollback button with confirm dialog.
Right rail: "Rollback rate" tile (8%, target ≤10%) and "On-schedule releases" tile
(5 of 6), both labeled "auto-calculated from this pipeline".
Include a deploy-log timeline with timestamps and Git tag references.
```

## 5. Antrean Keamanan & Operasional Web (uptime, SSL, backup)

```
Screen: Web Operations — combined uptime, vulnerability and backup workspace.
Header tabs: Uptime & SSL, Vulnerability queue, Backup & restore.
Tab 1 content: uptime status cards per web system (rc3id.ac.id, career portal, ATS)
with response-time mini charts, current status dot, 90-day availability number, and
active alert rows; SSL expiry cards with renewal action.
Tab 2 content: vulnerability table with Finding, System, Severity pill, Date found,
auto-calculated Age in days (red highlight when a critical finding exceeds 7 days),
Status, and a "Mark fixed" action; two summary tiles: open critical findings and
average closure age.
Tab 3 content: backup schedule grid per application, last restore test result rows
(pass/fail pill, duration, notes), a "Run restore test" flow button, and an overdue
red state when a quarter lacks a recorded test.
```

## 6. Ruang IDP (milik staf, dengan gate akses)

```
Screen: IDP Progress — the staff member's own 12-month server-infrastructure learning
path workspace.
Header with owner name and progress bar "Month 5 of 12 — Stage 2 of 4".
Horizontal 4-stage stepper: Stage 1 Foundation (Months 1–3, completed, green),
Stage 2 Operations (Months 4–6, in progress, amber), Stage 3 Security (Months 7–9,
locked), Stage 4 Advanced (Months 10–12, locked). Stage cards list activities (Linux,
web server, DNS, SSL; backup/restore, uptime monitoring, logs, internship with
university IT; hardening, firewall, Docker; cloud and CI/CD automation) and required
evidence per stage.
Main area: evidence upload list with columns Evidence, Stage, File link, Submitted,
Status (Draft / Submitted / Verified by supervisor), plus an "Upload evidence" button.
Side card "Access gates": Staging full (unlocked), Production deploy & monitoring
(locked until Stage 2 verified), Full admin (locked until Stage 3 review) with note
"access expands only after verification".
```

## 7. Dashboard KPI Turunan (untuk atasan & HR, read-only)

```
Screen: Derived KPI Dashboard — clearly labeled "auto-generated from staff's daily work,
no extra data entry". Same sidebar with this item under Reports.
Header: "KPI Dashboard — December 2026", employee name, amber badge "Baseline mode:
Month 2 of 3", month selector.
Row of 4 KPI cards: Uptime (99.4% vs ≥99%), Tickets on time (92% vs ≥90%), Releases
on schedule (83% vs ≥85%), Critical vulnerability closure age (5 days vs ≤7) — each
with status dot and 3-month sparkline.
Second row of 3 cards: Rollback/hotfix rate (8% vs ≤10%), Backup restore test (last
passed date, quarterly), Documentation coverage (80%, amber) with an inline owner
action note.
Below: table of all 7 KPIs with columns KPI, Measure, Provisional target, Actual,
Trend arrow, Status pill, Owner action; red rows expose an "Add action" button.
Right rail: red flags list and incident/release timeline, all sourced from the work
tools.
```

## 8. Checklist Validasi Jabatan & Modul Laporan HR

```
Screen A: Job Analysis Validation Checklist (HR workspace).
Header "Staf IT — Programmer Web (RC3ID)" with document status badge that switches
between red "DRAFT" and green "RATIFIED". Checklist of 7 rows with checkbox, title,
PIC, due date, status pill, notes, evidence link. Items: job holder & supervisor
interview; 2–4 week work log for workload analysis; confirm who manages RC3ID
servers; set supervisor/grade/employment status; align KPIs with evaluation form
FR-HR-1.3; build IDP; ratification by HR Manager and RC3ID Head with Drive archive
link. Footer: signature block (Prepared/Reviewed/Approved + dates).

Screen B: Reports module with tabs: Monthly summary, Quarterly FR-HR-1.3 export,
12-month decision. Monthly preview shows the 7-KPI table and an "Export PDF" button.
The decision tab shows three option cards — 1) Keep role: Programmer Web + DevOps
skills, 2) Expand role to Web & Infrastructure Engineer (requires workload analysis,
grade review, contract addendum), 3) Separate System Administrator role — plus a
workload panel (hours per task category stacked bars from the work log), IDP completion
status, recommendation banner, and an "Open decision meeting" button.
```

---

## Catatan penggunaan

- **Stitch:** tempel blok 0, lalu blok layar satu per satu dalam percakapan yang sama agar gaya konsisten; minta variasi bila hasil terlalu generik.
- **Figma Make:** blok 0 bisa langsung dijadikan instruksi sistem; layar 1–8 diminta satu per satu dan sebutkan "reuse the same design system" tiap permintaan.
- Kalahkan kata "monitoring/surveillance" bila muncul di hasil: koreksi dengan "this is the staff's own daily work tool; reports are derived views".
- Untuk presentasi ke atasan, urutan cerita yang disarankan: layar 1 → 2 → 4 (alat kerja staf), lalu layar 7 → 8 (bukti tujuan jabatan terkelola otomatis).
