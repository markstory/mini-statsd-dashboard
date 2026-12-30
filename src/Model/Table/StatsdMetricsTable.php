<?php
declare(strict_types=1);

namespace App\Model\Table;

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
}
