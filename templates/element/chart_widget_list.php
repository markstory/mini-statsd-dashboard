<?php
declare(strict_types=1);

use Cake\Utility\Text;

/**
 * @var iterable<string, array<array<int, \Cake\I18n\DateTime|int>>> $metrics
 */
?>
<?php if (!$metrics->count()): ?>
    <div class="chart-widget-empty">
        <p>No metrics available</p>
    </div>
<?php endif; ?>

<?php foreach ($metrics as $metric => $timeseries): ?>
    <?php
    $metricId = 'chart-' . Text::slug($metric);
    $dataPoints = array_map(function ($item) {
        return [
            'x' => $item[0]->getTimestamp() * 1000,
            'y' => $item[1],
        ];
    }, $timeseries);
    ?>
    <div class="chart-widget">
        <div id="<?= h($metricId) ?>" style="height: 300px"> </div>
        <script type="text/javascript">
        window.addEventListener('DOMContentLoaded', function () {
            var chart = new CanvasJS.Chart("<?= $metricId ?>", {
                animationEnabled: true,
                theme: "light2",
                title:{
                    text: "<?= h($metric) ?>",
                },
                legend: {
                    cursor: 'pointer',
                    verticalAlign: 'bottom',
                    horizontalAlign: 'center',
                },
                toolTip: {
                    shared: true,
                },
                zoomEnabled: true,
                rangeChanging: function (e) {
                    let {viewportMinimum, viewportMaximum} = e.axisX[0];

                    let urlParams = new URLSearchParams({
                        start: (viewportMinimum / 1000).toFixed(),
                        end: (viewportMaximum / 1000).toFixed()
                    });
                    let url = location.pathname + '?' + urlParams
                    console.log('push state change', url);

                    history.pushState(urlParams.toString(), '', url);
                },
                data: [{
                    type: "line",
                    showInLegend: true,
                    name: '<?= h($metric) ?>',
                    xValueType: 'dateTime',
                    indexLabelFontSize: 16,
                    dataPoints: <?= json_encode($dataPoints) ?>,
                }]
            });
            chart.render();
        });
        </script>
    </div>
<?php endforeach; ?>
