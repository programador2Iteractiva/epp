<?php
declare(strict_types=1);

namespace App\Controller;

use App\Model\Table\ClientsTable;
use Cake\Core\Configure;
use phpDocumentor\Reflection\Types\This;
use Registry\Controller\Component\ContactComponent;

/**
 * Contacts Controller
 *
 *
 * @method \App\Model\Entity\Clients[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 * @property ContactComponent $Contact
 * @property ClientsTable     $Clients
 */
class ContactsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();

        $this->Clients = $this->getTableLocator()->get('Clients');
        $this->loadComponent('Registry.Contact', Configure::read('registry'));
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null
     */
    public function index()
    {
        $contacts = $this->paginate($this->Contacts);

        $this->set(compact('contacts'));
    }

    /**
     * View method
     *
     * @param   string|null  $id  Contact id.
     *
     * @return \Cake\Http\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $contact = $this->Contacts->get($id, [
            'contain' => [],
        ]);

        $this->set('contact', $contact);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $client = $this->Clients->newEmptyEntity();
        if ($this->getRequest()->is('post')) {
            $client = $this->Clients->patchEntity($client, $this->getRequest()->getData());

            if ($this->Clients->save($client)) {
                $this->Contact->create($client);
            }
        }

        $this->set(compact('client'));


        /*$contact = $this->Contacts->newEmptyEntity();
        if ($this->request->is('post')) {
            $contact = $this->Contacts->patchEntity($contact, $this->request->getData());
            if ($this->Contacts->save($contact)) {
                $this->Flash->success(__('The contact has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The contact could not be saved. Please, try again.'));
        }
        $this->set(compact('contact'));*/
    }

    /**
     * Edit method
     *
     * @param   string|null  $id  Contact id.
     *
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $contact = $this->Contacts->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $contact = $this->Contacts->patchEntity($contact, $this->request->getData());
            if ($this->Contacts->save($contact)) {
                $this->Flash->success(__('The contact has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The contact could not be saved. Please, try again.'));
        }
        $this->set(compact('contact'));
    }

    /**
     * Delete method
     *
     * @param   string|null  $id  Contact id.
     *
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $contact = $this->Contacts->get($id);
        if ($this->Contacts->delete($contact)) {
            $this->Flash->success(__('The contact has been deleted.'));
        } else {
            $this->Flash->error(__('The contact could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
