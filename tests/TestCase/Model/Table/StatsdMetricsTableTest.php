<?php
declare(strict_types=1);

namespace App\Test\TestCase\Model\Table;

use App\Model\Table\StatsdMetricsTable;
use Cake\TestSuite\TestCase;

/**
 * App\Model\Table\StatsdMetricsTable Test Case
 */
class StatsdMetricsTableTest extends TestCase
{
    /**
     * Test subject
     *
     * @var \App\Model\Table\StatsdMetricsTable
     */
    protected $StatsdMetrics;

    /**
     * Fixtures
     *
     * @var array<string>
     */
    protected array $fixtures = [
        'app.StatsdMetrics',
    ];

    /**
     * setUp method
     *
     * @return void
     */
    protected function setUp(): void
    {
        parent::setUp();
        $config = $this->getTableLocator()->exists('StatsdMetrics') ? [] : ['className' => StatsdMetricsTable::class];
        $this->StatsdMetrics = $this->getTableLocator()->get('StatsdMetrics', $config);
    }

    /**
     * tearDown method
     *
     * @return void
     */
    protected function tearDown(): void
    {
        unset($this->StatsdMetrics);

        parent::tearDown();
    }

    /**
     * Test validationDefault method
     *
     * @return void
     * @link \App\Model\Table\StatsdMetricsTable::validationDefault()
     */
    public function testValidationDefault(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }

    /**
     * Test defaultConnectionName method
     *
     * @return void
     * @link \App\Model\Table\StatsdMetricsTable::defaultConnectionName()
     */
    public function testDefaultConnectionName(): void
    {
        $this->markTestIncomplete('Not implemented yet.');
    }
}
