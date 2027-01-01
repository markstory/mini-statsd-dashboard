<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Table\StatsdMetricsTable;
use Cake\I18n\DateTime;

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
        $start = DateTime::now();
        // $end = $start->subHours(1);
        $end = $start->subDays(2);

        $counters = $this->StatsdMetrics->find('timeseries', metricKind: 'c', start: $start, end: $end);

        $gauges = $this->StatsdMetrics->find('timeseries', metricKind: 'g', start: $start, end: $end);

        $timers = $this->StatsdMetrics->find('timerTimeseries', start: $start, end: $end);

        $this->set(compact('counters', 'gauges', 'timers', 'start', 'end'));
    }
}
