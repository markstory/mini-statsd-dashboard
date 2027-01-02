<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Table\StatsdMetricsTable;
use Cake\Http\Exception\BadRequestException;
use Cake\I18n\DateTime;
use Cake\Validation\Validation;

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
        $start = DateTime::parse('-2 days');
        $startStr = $this->request->getQuery('start');
        if ($startStr) {
            if (!Validation::datetime($startStr) && !is_numeric($startStr)) {
                throw new BadRequestException('Invalid start parameter. Use a datetime');
            }
            if (is_numeric($startStr)) {
                $startStr = '@' . (int)$startStr;
            }
            $start = DateTime::parse($startStr);
        }
        $end = DateTime::now();
        $endStr = $this->request->getQuery('end');
        if ($endStr) {
            if (!Validation::datetime($endStr) && !is_numeric($endStr)) {
                throw new BadRequestException('Invalid end parameter. Use a datetime');
            }
            if (is_numeric($endStr)) {
                $endStr = '@' . (int)$endStr;
            }
            $end = DateTime::parse($endStr);
        }
        if ($start->greaterThanOrEquals($end)) {
            throw new BadRequestException('end must be after start');
        }

        $counters = $this->StatsdMetrics->find('timeseries', metricKind: 'c', start: $start, end: $end);
        $gauges = $this->StatsdMetrics->find('timeseries', metricKind: 'g', start: $start, end: $end);
        $timers = $this->StatsdMetrics->find('timerTimeseries', start: $start, end: $end);

        $this->set(compact('counters', 'gauges', 'timers', 'start', 'end'));
    }
}
