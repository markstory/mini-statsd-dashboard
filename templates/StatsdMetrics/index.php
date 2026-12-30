<?php
/**
 * @var \App\View\AppView $this
 * @var iterable<\App\Model\Entity\StatsdMetric> $statsdMetrics
 */
?>
<div class="statsdMetrics index content">
    <?= $this->Html->link(__('New Statsd Metric'), ['action' => 'add'], ['class' => 'button float-right']) ?>
    <h3><?= __('Statsd Metrics') ?></h3>
    <div class="table-responsive">
        <table>
            <thead>
                <tr>
                    <th><?= $this->Paginator->sort('bucket_timestamp') ?></th>
                    <th><?= $this->Paginator->sort('value') ?></th>
                    <th class="actions"><?= __('Actions') ?></th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($statsdMetrics as $statsdMetric): ?>
                <tr>
                    <td><?= $this->Number->format($statsdMetric->bucket_timestamp) ?></td>
                    <td><?= $this->Number->format($statsdMetric->value) ?></td>
                    <td class="actions">
                        <?= $this->Html->link(__('View'), ['action' => 'view', $statsdMetric->bucket_timestamp]) ?>
                        <?= $this->Html->link(__('Edit'), ['action' => 'edit', $statsdMetric->bucket_timestamp]) ?>
                        <?= $this->Form->postLink(
                            __('Delete'),
                            ['action' => 'delete', $statsdMetric->bucket_timestamp],
                            [
                                'method' => 'delete',
                                'confirm' => __('Are you sure you want to delete # {0}?', $statsdMetric->bucket_timestamp),
                            ]
                        ) ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    <div class="paginator">
        <ul class="pagination">
            <?= $this->Paginator->first('<< ' . __('first')) ?>
            <?= $this->Paginator->prev('< ' . __('previous')) ?>
            <?= $this->Paginator->numbers() ?>
            <?= $this->Paginator->next(__('next') . ' >') ?>
            <?= $this->Paginator->last(__('last') . ' >>') ?>
        </ul>
        <p><?= $this->Paginator->counter(__('Page {{page}} of {{pages}}, showing {{current}} record(s) out of {{count}} total')) ?></p>
    </div>
</div>