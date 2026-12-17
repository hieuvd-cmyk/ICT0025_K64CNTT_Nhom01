# TaskFlow Security Upgrade v3

## Changes
- Enforced per-user ownership filters for tasks, projects, labels, and reminders. Admin role no longer bypasses ownership checks.
- Added idle and absolute session expiration (30 minutes idle / 12 hours absolute).
- Added `auth_version` session revocation when passwords or roles change, or when an account is deleted/disabled.
- Added additional browser security headers and stopped trusting client-provided `X-Forwarded-Proto` when deciding whether cookies are Secure.
- Added login input size bounds.
- Added migration for existing databases and schema update for fresh installs.
- Updated setup script to invalidate existing sessions when an account is promoted to Admin.

## Not yet launch-ready
Email verification, secure password-reset flow, MFA for Admin, dependency scanning, external penetration testing, backup/restore drills, rate-limited registration, and production monitoring remain required before public launch.
