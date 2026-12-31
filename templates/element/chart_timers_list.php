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
    <?php foreach ($aggregates as $aggregateName => $timeseries) : ?>
        <?php
        $metricId = 'chart-' . Text::slug($metric) . '-' . Text::slug($aggregateName);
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
                        text: "<?= h($aggregateName) ?>",
                    },
                    data: [{
                        type: "line",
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
    </div>
<?php endforeach; ?>
