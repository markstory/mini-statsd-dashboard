<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Table\StatsdMetricsTable;
use Cake\Core\Configure;
use Cake\Http\Exception\BadRequestException;
use Cake\I18n\DateTime;
use Cake\Validation\Validation;
use DateTimeZone;

/**
 * StatsdMetrics Controller
 *
 * @property \App\Model\Table\StatsdMetricsTable $StatsdMetrics
 */
class StatsdMetricsController extends AppController
{
    public StatsdMetricsTable $StatsdMetrics;

    public function initialize(): void
    {
        parent::initialize();
        $this->StatsdMetrics = $this->fetchTable('StatsdMetrics');
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $end = $this->parseDateParam('end', DateTime::now());

        $start = $end->modify(Configure::read('Metrics.defaultWindow'));
        $start = $this->parseDateParam('start', $start);

        if ($start->greaterThanOrEquals($end)) {
            throw new BadRequestException('end must be after start');
        }

        $counters = $this->StatsdMetrics->find('timeseries', metricKind: 'c', start: $start, end: $end);
        $gauges = $this->StatsdMetrics->find('timeseries', metricKind: 'g', start: $start, end: $end);
        $timers = $this->StatsdMetrics->find('timerTimeseries', start: $start, end: $end);

        $tz = new DateTimeZone(Configure::read('Metrics.displayTimezone'));
        $start = $start->setTimezone($tz);
        $end = $end->setTimezone($tz);

        $this->set(compact('counters', 'gauges', 'timers', 'start', 'end'));
    }

    /**
     * Extract a datetime out of a query string parameter or use a default.
     */
    protected function parseDateParam(string $name, DateTime $default): DateTime
    {
        $value = $default;
        $strVal = $this->request->getQuery($name);
        $timezone = new DateTimeZone(Configure::read('Metrics.displayTimezone'));
        if ($strVal) {
            if (!Validation::datetime($strVal) && !is_numeric($strVal)) {
                throw new BadRequestException("Invalid {$name} parameter. Use a datetime");
            }
            if (is_numeric($strVal)) {
                $strVal = '@' . (int)$strVal;
            }

            return DateTime::parse($strVal, $timezone);
        }

        return $value->setTimezone($timezone);
    }
}
