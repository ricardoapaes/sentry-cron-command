<?php

namespace RicardoPaes\Sentry\Cron;

use Symfony\Component\Console\ConsoleEvents;
use Symfony\Component\Console\Event\ConsoleCommandEvent;
use Symfony\Component\Console\Event\ConsoleTerminateEvent;
use Symfony\Component\EventDispatcher\EventDispatcher;

trait ApplicationDispatch {
	/** @var array<string, CheckIn> */
	private static array $crons = [];
	private static ?string $lastCheckInId = null;

	public function addEventsCheckIn(EventDispatcher $dispatcher): void {
		$dispatcher->addListener(ConsoleEvents::COMMAND, function (ConsoleCommandEvent $event): void {
			$command = $event->getCommand();
			if (!$command instanceof Command) {
				return;
			}

			$cron = CheckIn::getInHours($command->getName(), $command->getHours());
			self::$crons[$command->getName()] = $cron;
		});
		$dispatcher->addListener(ConsoleEvents::TERMINATE, function (ConsoleTerminateEvent $event): void {
			$command = $event->getCommand();
			if (!$command instanceof Command) {
				return;
			}

			if (!isset(self::$crons[$command->getName()])) {
				return;
			}

			$cron = self::$crons[$command->getName()];
			self::$lastCheckInId = $cron->finish();
		});
	}

	public function getLastCheckInId(): ?string {
		return self::$lastCheckInId;
	}
}
