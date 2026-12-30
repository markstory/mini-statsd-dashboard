<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<string, array<array<int, \Cake\I18n\DateTime|int>>> $counters
 * @var iterable<string, array<array<int, \Cake\I18n\DateTime|int>>> $gauges
 * @var iterable<string, array<array<int, \Cake\I18n\DateTime|int>>> $timers
 */
?>
<script src="https://cdn.canvasjs.com/canvasjs.min.js"> </script>
<div class="statsdMetrics index content">
    <h3><?= __('Counters') ?></h3>
    <div class="chart-widget-group">
        <?= $this->element('chart_widget_list', ['metrics' => $counters]) ?>
    </div>

    <h3><?= __('Gauges') ?></h3>
    <div class="chart-widget-group">
        <?= $this->element('chart_widget_list', ['metrics' => $gauges]) ?>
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
                <?php foreach ($timers as $metric => $timeseries): ?>
                    <?php foreach ($timeseries as $record): ?>
                    <tr>
                        <td><?= h($metric) ?></td>
                        <td><?= h($record[0]) ?></td>
                        <td><?= $this->Number->format($record[1]) ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>
