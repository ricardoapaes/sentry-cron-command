# [sentry-cron-command] Integration between `symfony/console` and `sentry/sentry` for scheduled tasks. [![CI](https://github.com/ricardoapaes/sentry-cron-command/actions/workflows/ci.yml/badge.svg)](https://github.com/ricardoapaes/sentry-cron-command/actions/workflows/ci.yml)

## Setup

```
composer require ricardoapaes/sentry-cron-command
```

## How to use?

When creating the `Command` in `symfony/console`, implement the `RicardoPaes\Sentry\Cron\Command` interface.

In your `Application`, add the events from the `RicardoPaes\Sentry\Cron\ApplicationDispatch` trait.

You can find a working example used in the tests in the "tests/Cron" folder.