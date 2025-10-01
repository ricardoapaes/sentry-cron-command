<?php

namespace RicardoPaes\Sentry\Cron\Tests\Cron;

use RicardoPaes\Sentry\Cron\Command as SentryCronCommand;
use Symfony\Component\Console\Command\Command;
use Symfony\Component\Console\Input\InputInterface;
use Symfony\Component\Console\Output\OutputInterface;

class CronCommand extends Command implements SentryCronCommand {
	public function __construct() {
		parent::__construct('cron');
	}

	public function getHours(): int {
		return 1;
	}

	protected function configure() {
		$this->setDescription('Simula um comando que será executado periodicamente.');
	}

	protected function execute(InputInterface $input, OutputInterface $output): int {
		$output->write('OK');
		return 0;
	}
}
