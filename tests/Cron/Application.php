<?php

namespace RicardoPaes\Sentry\Cron\Tests\Cron;

use RicardoPaes\Sentry\Cron\ApplicationDispatch;
use Symfony\Component\EventDispatcher\EventDispatcher;

class Application extends \Symfony\Component\Console\Application {
	use ApplicationDispatch;

	public function __construct(string $name, string $version) {
		parent::__construct($name, $version);
		$this->add(new CronCommand());
		$this->setDispatcher($this->getEvents());
	}

	protected function getEvents(): EventDispatcher {
		$dispatcher = new EventDispatcher();
		$this->addEventsCheckIn($dispatcher);
		return $dispatcher;
	}
}
