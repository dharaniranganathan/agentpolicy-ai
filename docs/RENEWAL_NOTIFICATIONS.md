# Policy renewal reminders

AgentPolicy AI creates in-app and email reminders for agency users when an active policy is approaching renewal.

## Reminder windows

- 30 days before renewal
- 7 days before renewal
- 1 day before renewal

A reminder is generated once per policy, renewal date, reminder window, and recipient. The scheduler can safely run repeatedly without creating duplicate reminders.

## Local setup

After pulling the branch, run:

```bash
php artisan migrate
php artisan agentpolicy:send-renewal-reminders
```

The command creates reminders for policies matching the reminder windows on the day it runs. To test it, create an active policy whose renewal date is 30, 7, or 1 day from the current date, then run the command.

For local development, keep Laravel's scheduler running in a second terminal:

```bash
php artisan schedule:work
```

In production, configure the host scheduler to run `php artisan schedule:run` every minute. The reminder task itself runs daily at 08:00 using the application's configured timezone.

## Scope and delivery channels

This release adds **in-app notifications for users belonging to the policy's agency**. It does not send SMS, WhatsApp, email, or messages directly to customers. Those channels require configured providers, consent handling, delivery logs, and opt-out controls before activation.
