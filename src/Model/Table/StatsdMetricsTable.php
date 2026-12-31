<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\I18n\DateTime;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\ResultSet;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * StatsdMetrics Model
 *
 * @method \App\Model\Entity\StatsdMetric newEmptyEntity()
 * @method \App\Model\Entity\StatsdMetric newEntity(array $data, array $options = [])
 * @method array<\App\Model\Entity\StatsdMetric> newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\StatsdMetric get(mixed $primaryKey, array|string $finder = 'all', \Psr\SimpleCache\CacheInterface|string|null $cache = null, \Closure|string|null $cacheKey = null, mixed ...$args)
 * @method \App\Model\Entity\StatsdMetric findOrCreate($search, ?callable $callback = null, array $options = [])
 * @method \App\Model\Entity\StatsdMetric patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method array<\App\Model\Entity\StatsdMetric> patchEntities(iterable $entities, array $data, array $options = [])
 * @method \App\Model\Entity\StatsdMetric|false save(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method \App\Model\Entity\StatsdMetric saveOrFail(\Cake\Datasource\EntityInterface $entity, array $options = [])
 * @method iterable<\App\Model\Entity\StatsdMetric>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\StatsdMetric>|false saveMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\StatsdMetric>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\StatsdMetric> saveManyOrFail(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\StatsdMetric>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\StatsdMetric>|false deleteMany(iterable $entities, array $options = [])
 * @method iterable<\App\Model\Entity\StatsdMetric>|\Cake\Datasource\ResultSetInterface<\App\Model\Entity\StatsdMetric> deleteManyOrFail(iterable $entities, array $options = [])
 */
class StatsdMetricsTable extends Table
{
    /**
     * Initialize method
     *
     * @param array<string, mixed> $config The configuration for the Table.
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('statsd_metrics');
        $this->setDisplayField(['bucket_timestamp', 'metric_name', 'metric_kind']);
        $this->setPrimaryKey(['bucket_timestamp', 'metric_name', 'metric_kind']);
    }

    /**
     * Default validation rules.
     *
     * @param \Cake\Validation\Validator $validator Validator instance.
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->numeric('value')
            ->requirePresence('value', 'create')
            ->notEmptyString('value');

        return $validator;
    }

    /**
     * Returns the database connection name to use by default.
     *
     * @return string
     */
    public static function defaultConnectionName(): string
    {
        return 'metrics';
    }

    /**
     * Find timeseries results based on a time range and other options.
     *
     * Returns a query with result formatters applied that transform
     * the results to be keyed by metric name, with a list of timeseries data.
     *
     * ```php
     * $data = ['metric_name' => [ [$timestamp, $value], ...], ...];
     * ```
     */
    public function findTimeseries(
        SelectQuery $query,
        DateTime $start,
        DateTime $end,
        ?string $metricKind = null,
        ?array $metricNames = null,
        int $dataPoints = 500,
    ): SelectQuery {
        if ($metricKind !== null) {
            $query = $query->where(['metric_kind' => $metricKind]);
        }
        if ($metricNames !== null) {
            $query = $query->where(['metric_name IN' => $metricNames]);
        }
        // We show $dataPoints number of records at most.
        // Figure out a bucket width that gives close to that many points.
        $windowSeconds = (int)$end->diff($start)->s;
        $windowWidth = (int)max($windowSeconds / $dataPoints, 1);

        // string interpolation as doing this with expressions is obnoxious.
        $windowExpression = "datetime(ceil(bucket_timestamp / {$windowWidth}) * {$windowWidth}, 'unixepoch')";

        $query = $query->select([
            'timestamp' => $query->expr($windowExpression),
            'metric_name',
            'value' => $query->func()->sum('value'),
        ])->where([
            'bucket_timestamp <=' => $start->getTimestamp(),
            'bucket_timestamp >' => $end->getTimestamp(),
        ])
        ->orderBy(['timestamp' => 'desc', 'metric_name' => 'asc'])
        ->groupBy(['timestamp', 'metric_name']);

        $query->getSelectTypeMap()->addDefaults(['timestamp' => 'datetime']);

        $query = $query->formatResults(function (ResultSet $results) {
            // Group by metric name, and transform the timeseries data into simple lists.
            return $results->groupBy(function ($row) {
                return $row['metric_name'];
            })->map(function ($values) {
                $out = [];
                foreach ($values as $item) {
                    $out[] = [$item->timestamp, $item->value];
                }

                return $out;
            });
        });

        return $query;
    }

    /**
     * Find timeseries results for timers based on a time range and other options.
     *
     * Returns a query with result formatters applied that transform
     * the results to be keyed by metric name, with a list of timeseries data.
     *
     * Unlike `find(timeseries)` which uses avg(), this finder uses max()
     * on the derived aggregates, as avg on an already derived quantile
     * gives inaccurate values.
     *
     * ```php
     * $data = [
     *  '$metric_name' => [
     *   '$aggregate' => [$timestamp, $value],
     *   ...
     *  ],
     *  ...
     * ];
     * ```
     *
     * The $aggregates are each of the derived metric for the prefix.
     */
    public function findTimerTimeseries(
        SelectQuery $query,
        DateTime $start,
        DateTime $end,
        ?array $metricNames = null,
        int $dataPoints = 500,
    ): SelectQuery {
        if ($metricNames !== null) {
            $conditions = [];
            foreach ($metricNames as $name) {
                $conditions[] = ['metric_name LIKE' => "{$name}.%"];
            }
            $query = $query->where(['OR' => $conditions]);
        }
        // We show $dataPoints number of records at most.
        // Figure out a bucket width that gives close to that many points.
        $windowSeconds = (int)$end->diff($start)->s;
        $windowWidth = (int)max($windowSeconds / $dataPoints, 1);

        // string interpolation as doing this with expressions is obnoxious.
        $windowExpression = "datetime(ceil(bucket_timestamp / {$windowWidth}) * {$windowWidth}, 'unixepoch')";

        $query = $query->select([
            'timestamp' => $query->expr($windowExpression),
            'metric_name',
            'value' => $query->func()->max('value'),
        ])->where([
            'metric_kind' => 'ms',
            'bucket_timestamp <=' => $start->getTimestamp(),
            'bucket_timestamp >' => $end->getTimestamp(),
        ])
        ->orderBy(['timestamp' => 'desc', 'metric_name' => 'asc'])
        ->groupBy(['timestamp', 'metric_name']);

        $query->getSelectTypeMap()->addDefaults(['timestamp' => 'datetime']);

        $query = $query->formatResults(function (ResultSet $results) {
            // Group by metric name, and group each aggregate timeseries data into simple lists.
            return $results->groupBy(function ($row) {
                return substr($row['metric_name'], 0, strrpos($row['metric_name'], '.'));
            })->map(function ($values) {
                $out = [];
                foreach ($values as $item) {
                    $suffix = substr($item['metric_name'], strrpos($item['metric_name'], '.') + 1);
                    $out[$suffix][] = [$item->timestamp, $item->value];
                }

                return $out;
            });
        });

        return $query;
    }
}
