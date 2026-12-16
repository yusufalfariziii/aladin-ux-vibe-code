# Changelog — PRD Only

## [1.2.1] — 2026-12-16
### Changed
- Updated README navigation to use the required `Changelog.md` filename.
- Clarified the frontend, PHP demo API, and MySQL demo database locations.

## [1.2.0] — 2026-12-16
### Added
- Added PHP demo API source under `backend-php/` for sample payment methods and VA scenarios.
- Added MySQL demo schema and seed data under `database/`.
- Added setup instructions and clarified hosting/integration limitations.

### Validation
- PHP syntax lint passed for all four PHP source files.
- SQL schema/seed script has not been executed against a live MySQL/MariaDB server.
- PHP endpoints have not been hosted publicly or integrated with the React frontend.

### Scope
- All payment methods and VA scenarios are simulated.
- No real bank/payment integration, customer records, or payment processing exists.

## [1.1.0] — 2026-11-29
- Improved visibility of VA available/unavailable demo entry points on the home and payment screens.

## [1.0.0] — 2026-11-25
- Initial PRD Only repository with PRD README, React/Vite frontend, wireframes, changelog, and GitHub Pages workflow.
