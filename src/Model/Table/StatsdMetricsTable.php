<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\I18n\DateTime;
use Cake\ORM\Query\SelectQuery;
use Cake\ORM\RulesChecker;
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
     */
    public function findTimeseries(
        SelectQuery $query,
        DateTime $start,
        DateTime $end,
        ?string $metricKind = null,
        ?array $metricNames = null,
    ): SelectQuery {
        if ($metricKind !== null) {
            $query = $query->where(['metric_kind' => $metricKind]);
        }
        if ($metricNames !== null) {
            $query = $query->where(['metric_name IN' => $metricNames]);
        }
        $query = $query->select([
            // Round to 5 second boundary
            'timestamp' => $query->expr("datetime(ceil(bucket_timestamp / 5) * 5, 'unixepoch')"),
            'metric_name',
            'value' => $query->func()->sum('value'),
        ])->where([
            'bucket_timestamp <=' => $start->getTimestamp(),
            'bucket_timestamp >' => $end->getTimestamp(),
        ])
        ->groupBy(['timestamp', 'metric_name']);

        return $query;
    }
}
