# AgentPolicy AI

A mobile-friendly insurance agent CRM for individual agents and agencies.

## Product goals
- Manage customers, policies, insurers, premium schedules and renewals.
- Track follow-ups and reminders.
- Provide English and Tamil user interfaces.
- Add AI-assisted workflows with explicit user review.
- Support responsive mobile and desktop use.

## Development environment
This repository is configured for GitHub Codespaces. Open the repository, choose **Code → Codespaces → Create codespace on main**, and wait for the environment to build.

The initial environment provides PHP, Composer, Node.js and SQLite tooling. The Laravel application will be added in the next implementation stage.

## Architecture principles
- Laravel with clear separation of controllers, application services, domain logic and persistence.
- SOLID principles and validation at application boundaries.
- Database indexes and pagination for performance.
- Tests for critical business workflows.
- Never commit secrets; use environment variables and local secret storage.

## Project status
Development environment bootstrap in progress.
