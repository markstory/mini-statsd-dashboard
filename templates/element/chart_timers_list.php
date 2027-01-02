<?php
declare(strict_types=1);

use Cake\Utility\Text;

/**
     * @var iterable<string, array<string, array<string, array<int, \Cake\I18n\DateTime|int>>>> $metrics
 */
?>
<?php if (!$metrics->count()): ?>
    <div class="chart-widget-empty">
        <p>No metrics available</p>
    </div>
<?php endif; ?>

<?php foreach ($metrics as $metric => $aggregates) : ?>
    <div class="widget-timer-group">
        <h3><?= h($metric) ?></h3>

    <?php
    $widgetSeries = [
        'timeseries' => ['max', 'upper_95', 'median', 'mean', 'min'],
        'count' => ['count'],
    ];
    $skipSeries = ['stddev'];

    // Remove the skipped metrics and then find any ungrouped metrics
    $remaining = array_diff(array_keys($aggregates), $skipSeries);
    foreach ($widgetSeries as $name => $aggs) :
        $remaining = array_diff($remaining, $aggs);
    endforeach;
    if ($remaining) {
        $widgetSeries['other'] = $remaining;
    }

    $widgets = [];
    foreach ($widgetSeries as $widgetName => $batch) :
        $metricId = 'chart-' . Text::slug($metric) . '-' . Text::slug($widgetName);
        $widget = [
            'name' => $widgetName,
            'id' => $metricId,
            'data' => [],
        ];
        foreach ($batch as $aggregateName) :
            $visited[] = $aggregateName;
            $timeseries = $aggregates[$aggregateName] ?? [];
            $dataPoints = array_map(function ($item) {
                return [
                    'x' => $item[0]->getTimestamp() * 1000,
                    'y' => $item[1],
                ];
            }, $timeseries);

            $widget['data'][] = [
                'type' => 'line',
                'name' => $aggregateName,
                'showInLegend' => true,
                'xValueType' => 'dateTime',
                'indexLabelFontSize' => 16,
                'dataPoints' => $dataPoints,
            ];
        endforeach;
        $widgets[] = $widget;
    endforeach;
    ?>
    <?php foreach ($widgets as $widget) : ?>
        <div class="chart-widget">
            <div id="<?= h($widget['id']) ?>" style="height: 300px"> </div>
            <script type="text/javascript">
            window.addEventListener('DOMContentLoaded', function () {
                var chart = new CanvasJS.Chart("<?= $widget['id'] ?>", {
                    animationEnabled: true,
                    theme: "light2",
                    toolTip: {
                        shared: true,
                    },
                    title:{
                        text: "<?= h($widget['name']) ?>",
                    },
                    legend: {
                        cursor: 'pointer',
                        verticalAlign: 'bottom',
                        horizontalAlign: 'center',
                    },
                    data: <?= json_encode($widget['data']) ?>
                });
                chart.render();
            });
            </script>
        </div>
    <?php endforeach; ?>
    </div>
<?php endforeach; ?>
