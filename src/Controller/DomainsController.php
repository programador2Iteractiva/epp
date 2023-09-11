<?php
declare(strict_types=1);

namespace App\Controller;

use Admin\Controller\Component\AdminComponent;
use App\Model\Table\CountriesTable;
use Cake\Core\Configure;
use Cake\Datasource\ConnectionManager;
use Cake\Http\Client;
use Registry\Controller\Component\ContactComponent;
use Registry\Controller\Component\DomainComponent;

/**
 * Domains Controller
 *
 *
 * @method \App\Model\Entity\Domain[]|\Cake\Datasource\ResultSetInterface paginate($object = null, array $settings = [])
 * @property DomainComponent  $Domain
 * @property ContactComponent $Contact
 * @property AdminComponent   $Admin
 * @property CountriesTable $Country
 */
class DomainsController extends AppController
{
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('Admin.Admin');
        $this->loadComponent('Registry.Domain', Configure::read('registry'));
        $this->loadComponent('Whm.Account', Configure::read('whm'));
        $this->loadComponent('Registry.Contact', Configure::read('registry'));
        $this->Country = $this->getTableLocator()->get('Countries');
    }

    /**
     * Index method
     *
     * @return \Cake\Http\Response|null
     */
    public function index()
    {

        $response = ['message' => 'Response from index method OK.'];

        $this->set(compact('response'));
        $this->viewBuilder()->setOption('serialize', 'response');
    }

    /**
     * View method
     *
     * @param   string|null  $domain  The domain's name..
     *
     * @return \Cake\Http\Response|null
     */
    public function view($domain = null)
    {

        /*$domain = $this->Domains->get($id, [
            'contain' => [],
        ]);

        $this->set('domain', $domain);*/
    }


    public function check()
    {

        $response = $this->Domain->check($this->getRequest()->getQuery('name'));

        $this->setApiResponse($response);
    }

    /**
     * Add method
     *
     * @return \Cake\Http\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {

        $domain = $this->Domains->newEmptyEntity();
        if ($this->request->is('post')) {
            $this->Admin->create($this->getRequest()->getData());
            // if ($this->getRequest()->getData('token') === 'TU6NtrWknIrUORLBoL9gfrtxNf1v2ixJ6LeoOhcKD11yxCEkNv1cW2c8spJD9stu') {
            //     $availability = $this->Domain->check($this->getRequest()->getData('domain_name'));
            //     if ( ! $availability['premium'] && $availability['available']) {

            //         $isMainDomain = $this->getRequest()->getData('main_domain');
            //         if ($isMainDomain == true) {
            //             $this->Contact->create($this->getRequest()->getData());
            //             $this->Domain->create($this->getRequest()->getData());
            //             $this->Admin->create($this->getRequest()->getData());
            //         } else {
            //             $this->Contact->create($this->getRequest()->getData());
            //             $this->Domain->create($this->getRequest()->getData());
            //         }
            //         $response = ['message' => 'Dominio registrado.', 'success' => true];
            //     } else {
            //         $response = ['message' => 'El dominio ya está registrado o es inválido.', 'success' => false];
            //     }
            // } else {
            //     $response = ['message' => 'Invalid Token.', 'success' => false];
            // }

            /*            $domain = $this->Domains->patchEntity($domain, $this->getRequest()->getData());*/
            /*if ($this->Domains->save($domain)) {
                $this->Flash->success(__('The domain has been saved.'));

                return $this->redirect(['action' => 'index']);actions
            }
            $this->Flash->error(__('The domain csould not be saved. Please, try again.'));*/
        }
        $this->setApiResponse($response);
    }

    /**
     * Edit method
     *
     * @param   string|null  $id  Domain id.
     *
     * @return \Cake\Http\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $domain = $this->Domains->get($id, [
            'contain' => [],
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $domain = $this->Domains->patchEntity($domain, $this->request->getData());
            if ($this->Domains->save($domain)) {
                $this->Flash->success(__('The domain has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The domain could not be saved. Please, try again.'));
        }
        $this->set(compact('domain'));
    }

    /**
     * Delete method
     *
     * @param   string|null  $id  Domain id.
     *
     * @return \Cake\Http\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $domain = $this->Domains->get($id);
        if ($this->Domains->delete($domain)) {
            $this->Flash->success(__('The domain has been deleted.'));
        } else {
            $this->Flash->error(__('The domain could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }

    public function massUpdate()
    {
       /* ConnectionManager::setConfig('mysql', [
            'driver'   => 'Cake\Database\Driver\Mysql',
            'host'     => 'localhost',
            'username' => 'dominioy_apps',
            'password' => 'QK(*Ma3&Bx1J'
        ]);

        $connection = ConnectionManager::getConfig('mysql');

        $results = $connection->execute('SELECT * FROM')*/


      /* $this->getRequest()->allowMethod('post');

       $data = $this->getRequest()->getData();

       $file = $data['file']['tmp_name'];
       $handle = fopen($file, 'r');

       $accounts = [];

       while (($row = fgetcsv($handle, 1000, ",")) != false){
           $accounts[] = $row;
       }

       $accounts = collection($accounts);

       $accounts = $accounts->filter(function ($value) {
           return $value[8] === 'co_internet';
       })->toArray();

       $response = [];

       foreach ($accounts as $account) {
           $response[] = [$account[0] => $this->Domain->update($account)];
       }

       $domain['domain_name'] = 'bygz.com.co';

       $this->setApiResponse($response);*/

        $this->getRequest()->allowMethod('post');

        $http = new Client();

        $countries =  $http->get('https://restcountries.eu/rest/v2/all?fields=translations;alpha2Code;callingCodes')->getJson();

        foreach ($countries as $country) {
            $c = $this->Country->newEmptyEntity();

            $c->set([
                'slug' => $country['alpha2Code'],
                'name' => $country['translations']['es'],
                'calling_code' => $country['callingCodes'][0]
            ]);

            $this->Country->save($c);
        }

        $this->setApiResponse([true]);
    }

    public function setCountries() {
        $this->getRequest()->allowMethod('post');

        $http = new Client();

       $countries =  $http->get('https://restcountries.eu/rest/v2/all?fields=translations;alpha2Code;callingCodes')->getJson();

       foreach ($countries as $country) {
           $c = $this->Country->newEmptyEntity();

           $c->set([
                'slug' => $country['alpha2Code'],
               'name' => $country['translations']['es'],
               'calling_code' => $country['callingCodes'][0]
           ]);

           $this->Country->save($c);
       }

       $this->setApiResponse([true]);
    }
}
