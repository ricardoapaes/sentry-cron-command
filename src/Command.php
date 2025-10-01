<?php

namespace RicardoPaes\Sentry\Cron;

interface Command {
	public function getHours(): int;
}
