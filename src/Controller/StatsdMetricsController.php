<?php
declare(strict_types=1);

namespace App\Controller;

/**
 * StatsdMetrics Controller
 *
 * @property \App\Model\Table\StatsdMetricsTable $StatsdMetrics
 */
class StatsdMetricsController extends AppController
{
    /**
     * Index method
     *
     * @return \Cake\Http\Response|null|void Renders view
     */
    public function index()
    {
        $query = $this->StatsdMetrics->find();
        $statsdMetrics = $this->paginate($query);

        $this->set(compact('statsdMetrics'));
    }

    /**
     * View method
     *
     * @param string|null $id Statsd Metric id.
     * @return \Cake\Http\Response|null|void Renders view
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $statsdMetric = $this->StatsdMetrics->get($id, contain: []);
        $this->set(compact('statsdMetric'));
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null|void Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $statsdMetric = $this->StatsdMetrics->newEmptyEntity();
        if ($this->request->is('post')) {
            $statsdMetric = $this->StatsdMetrics->patchEntity($statsdMetric, $this->request->getData());
            if ($this->StatsdMetrics->save($statsdMetric)) {
                $this->Flash->success(__('The statsd metric has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The statsd metric could not be saved. Please, try again.'));
        }
        $this->set(compact('statsdMetric'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Statsd Metric id.
     * @return \Cake\Http\Response|null|void Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $statsdMetric = $this->StatsdMetrics->get($id, contain: []);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $statsdMetric = $this->StatsdMetrics->patchEntity($statsdMetric, $this->request->getData());
            if ($this->StatsdMetrics->save($statsdMetric)) {
                $this->Flash->success(__('The statsd metric has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The statsd metric could not be saved. Please, try again.'));
        }
        $this->set(compact('statsdMetric'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Statsd Metric id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $statsdMetric = $this->StatsdMetrics->get($id);
        if ($this->StatsdMetrics->delete($statsdMetric)) {
            $this->Flash->success(__('The statsd metric has been deleted.'));
        } else {
            $this->Flash->error(__('The statsd metric could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
