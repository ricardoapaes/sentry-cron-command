<?php

namespace RicardoPaes\Sentry\Cron;

use Exception;
use Sentry\CheckInStatus;
use Sentry\MonitorConfig;
use Sentry\MonitorSchedule;
use Sentry\MonitorScheduleUnit;

use function Sentry\captureCheckIn;

class CheckIn {
	private MonitorConfig $monitorConfig;
	private string $slug;
	private ?string $checkIn;

	public function __construct(string $slug, MonitorSchedule $monitorSchedule) {
		$this->slug = $slug;
		$this->monitorConfig = new MonitorConfig(
			$monitorSchedule,
		);

		$this->start();
	}

	private function start(): void {
		$this->checkIn = captureCheckIn(
			$this->slug,
			CheckInStatus::inProgress(),
			null,
			$this->monitorConfig,
		);

		if ($this->checkIn === null) {
			throw new Exception('Não foi possível registrar o check-in.');
		}
	}

	public function finish(): ?string {
		return captureCheckIn(
			$this->slug,
			CheckInStatus::ok(),
			null,
			$this->monitorConfig,
			$this->checkIn,
		);
	}

	public static function getInHours(string $slug, int $hours): self {
		return new self($slug, MonitorSchedule::interval($hours, MonitorScheduleUnit::hour()));
	}
}
