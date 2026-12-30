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
        $end = $start->subDays(1);

        // TODO create a finder of this
        $counters = $this->StatsdMetrics->find();
        $counters = $counters->select([
            // Round to 5 second boundary
            'timestamp' => $counters->expr("datetime(ceil(bucket_timestamp / 5) * 5, 'unixepoch')"),
            'metric_name',
            'value' => $counters->func()->sum('value'),
        ])->where([
            'metric_kind' => 'c',
            'bucket_timestamp >=' => $start->getTimestamp(),
            'bucket_timestamp <' => $end->getTimestamp(),
        ])
        ->groupBy(['timestamp', 'metric_name'])
        ->all();

        $gauges = $this->StatsdMetrics->find();

        $timers = $this->StatsdMetrics->find();

        $this->set(compact('counters', 'gauges', 'timers'));
    }
}
