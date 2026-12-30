<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\StatsdMetric> $counters
 * @var iterable<\App\Model\Entity\StatsdMetric> $gauges
 * @var iterable<\App\Model\Entity\StatsdMetric> $timers
 */
?>
<div class="statsdMetrics index content">
    <h3><?= __('Counters') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>metric_name</th>
                    <th>bucket_timestamp</th>
                    <th>value</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($counters as $counter): ?>
                <tr>
                    <td><?= h($counter->metric_name) ?></td>
                    <td><?= $counter->bucket_timestamp ?></td>
                    <td><?= $this->Number->format($counter->value) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <h3><?= __('Gauges') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>metric_name</th>
                    <th>bucket_timestamp</th>
                    <th>value</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($gauges as $gauge): ?>
                <tr>
                    <td><?= h($gauge->metric_name) ?></td>
                    <td><?= $gauge->bucket_timestamp ?></td>
                    <td><?= $this->Number->format($gauge->value) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <h3><?= __('Timers') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th>metric_name</th>
                    <th>bucket_timestamp</th>
                    <th>value</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($timers as $timer): ?>
                <tr>
                    <td><?= h($timer->metric_name) ?></td>
                    <td><?= $timer->bucket_timestamp ?></td>
                    <td><?= $this->Number->format($timer->value) ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
