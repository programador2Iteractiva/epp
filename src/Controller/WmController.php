<?php
declare(strict_types=1);

namespace App\Controller;

use Admin\Controller\Component\AdminComponent;

/**
 * Wm Controller
 *
 *
 * @method \App\Model\Entity\Wm[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 * @property AdminComponent $Admin
 */
class WmController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();
        $this->loadComponent('Admin.Admin');
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null
     */
    public function index()
    {
        //$this->Admin->create($this->getRequest()->getQueryParams());
        if ($this->Admin->create($this->getRequest()->getQueryParams())) {
            $response = ['message' => 'Cuenta registrada.', 'success' => true];
        } else {
            $response = ['message' => 'La cuenta ya esta registrada o es invalida.', 'success' => false];
        }

        $this->set(compact('response'));
        $this->viewBuilder()->setOption('serialize', 'response');

        /*$wm = $this->paginate($this->Wm);

        $this->set(compact('wm'));*/
    }

    /**
     * View method
     *
     * @param string|null $id Wm id.
     * @return \Cake\Http\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $wm = $this->Wm->get($id, [
            'contain' => [],
        ]);

        $this->set('wm', $wm);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $wm = $this->Wm->newEmptyEntity();
        if ($this->request->is('post')) {
            $wm = $this->Wm->patchEntity($wm, $this->request->getData());
            if ($this->Wm->save($wm)) {
                $this->Flash->success(__('The wm has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The wm could not be saved. Please, try again.'));
        }
        $this->set(compact('wm'));
    }

    /**
     * Edit method
     *
     * @param string|null $id Wm id.
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $wm = $this->Wm->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $wm = $this->Wm->patchEntity($wm, $this->request->getData());
            if ($this->Wm->save($wm)) {
                $this->Flash->success(__('The wm has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The wm could not be saved. Please, try again.'));
        }
        $this->set(compact('wm'));
    }

    /**
     * Delete method
     *
     * @param string|null $id Wm id.
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $wm = $this->Wm->get($id);
        if ($this->Wm->delete($wm)) {
            $this->Flash->success(__('The wm has been deleted.'));
        } else {
            $this->Flash->error(__('The wm could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
