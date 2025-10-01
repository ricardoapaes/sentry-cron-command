<?php

namespace RicardoPaes\Sentry\Cron\Tests;

use PHPUnit\Framework\TestCase;
use RicardoPaes\Sentry\Cron\CheckIn;
use RicardoPaes\Sentry\Cron\Tests\Cron\Application;
use Symfony\Component\Console\Input\StringInput;
use Symfony\Component\Console\Output\OutputInterface;
use Symfony\Component\Console\Output\StreamOutput;

use function Sentry\init;

class CronTest extends TestCase {
	public function testCheckIn(): void {
		init([
			'dsn' => getenv('SENTRY_DSN'),
		]);
		$cron = CheckIn::getInHours('cron-test', 10);
		$this->assertNotNull($cron->finish());
	}

	public function testCron(): void {
		$application = new Application('app', '1.0.0');

		$this->assertNull($application->getLastCheckInId());

		$result = $this->executeCommand($application, 'cron');
		$this->assertSame('OK', $result, $result);

		$this->assertNotNull($application->getLastCheckInId());
	}

	private function executeCommand(Application $application, string ...$params) {
		$stream = fopen('php://temp', 'w+');

		$output = new StreamOutput($stream);
		$output->setVerbosity(OutputInterface::VERBOSITY_DEBUG);

		$application->doRun(new StringInput(implode(' ', $params)), $output);

		$result = stream_get_contents($stream, -1, 0);
		fclose($stream);

		return $result;
	}
}
