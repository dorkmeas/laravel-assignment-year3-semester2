# Architecture — CampusDesk

## Stack

- Laravel 13 (Blade + Vite + Tailwind CSS 4)
- MySQL via Eloquent
- Enums: `UserRole`, `TicketStatus`, `AttachmentType`
- Services: `TicketWorkflowService`, `TicketNumberService`, `AttachmentService`, `ReportService`, `ActivityLogService`
- Policies: `TicketPolicy`
- Middleware: `EnsureRole`, `SetLocale`

## Layers

1. **HTTP** — Controllers under `Student`, `Staff`, `Admin`, `SuperAdmin`, `Auth`
2. **Domain** — Models + Enums + Services (workflow transitions, numbering, attachments)
3. **Authorization** — Policies + `role:` middleware
4. **Presentation** — Shared `layouts/app` + role sidebars + language switcher

## Ticket workflow

Centralized in `TicketWorkflowService`. Invalid transitions throw; every change writes `ticket_status_histories`.

## Localization

- Default locale: `km`
- Files: `lang/km/*`, `lang/en/*`
- User preference column: `users.preferred_language`
- Middleware `SetLocale` applies session or user preference

## File ownership (team)

| Area | Owner |
|------|--------|
| Migrations, models, services, auth, middleware | Member 1 |
| Student controllers/views | Member 2 |
| Staff controllers/views | Member 3 |
| Layouts, components, shared CSS | Member 4 |
| Super Admin, reports | Member 5 |
