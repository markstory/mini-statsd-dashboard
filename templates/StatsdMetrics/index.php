<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<string, array<array<int, \Cake\I18n\DateTime|int>>> $counters
 * @var iterable<string, array<array<int, \Cake\I18n\DateTime|int>>> $gauges
 * @var iterable<string, array<array<int, \Cake\I18n\DateTime|int>>> $timers
 */
?>
<script src="https://cdn.canvasjs.com/canvasjs.min.js"> </script>

<div class="button-bar">
    <?= $this->Form->create(null, ['method' => 'get', 'url' => $this->request->getPath(), 'class' => 'metrics-date-form']) ?>
    <?= $this->Form->control('start', ['type' => 'datetime', 'value' => $start]) ?>
    <?= $this->Form->control('end', ['type' => 'datetime', 'value' => $end]) ?>
    <?= $this->Form->submit('Update') ?>
    <?= $this->Form->end() ?>
</div>

<div class="statsdMetrics index content">
    <h2><?= __('Counters') ?></h2>
    <div class="chart-widget-group">
        <?= $this->element('chart_widget_list', ['metrics' => $counters]) ?>
    </div>

    <h2><?= __('Gauges') ?></h2>
    <div class="chart-widget-group">
        <?= $this->element('chart_widget_list', ['metrics' => $gauges]) ?>
    </div>

    <h2><?= __('Timers') ?></h2>
    <div class="chart-widget-group">
        <?= $this->element('chart_timers_list', ['metrics' => $timers]) ?>
    </div>
</div>
