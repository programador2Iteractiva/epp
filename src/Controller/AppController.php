<?php
declare(strict_types=1);

/**
 * CakePHP(tm) : Rapid Development Framework (https://cakephp.org)
 * Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 *
 * Licensed under The MIT License
 * For full copyright and license information, please see the LICENSE.txt
 * Redistributions of files must retain the above copyright notice.
 *
 * @copyright Copyright (c) Cake Software Foundation, Inc. (https://cakefoundation.org)
 * @link      https://cakephp.org CakePHP(tm) Project
 * @since     0.2.9
 * @license   https://opensource.org/licenses/mit-license.php MIT License
 */

namespace App\Controller;

use Cake\Controller\Controller;
use Cake\Core\Configure;
use Cake\Datasource\EntityInterface;
use Cake\Event\EventInterface;

/**
 * Application Controller
 *
 * Add your application-wide methods in the class below, your controllers
 * will inherit them.
 *
 * @link     https://book.cakephp.org/3.0/en/controllers.html#the-app-controller
 * @property \Authentication\Controller\Component\AuthenticationComponent $Authentication
 */
class AppController extends Controller
{
    /**
     * Default response for REST API.
     *
     * @var array
     */
    private $apiResponse;

    /**
     * Message to show in API.
     *
     * @var string
     */
    private $message;

    /**
     * Validation errors to show in API.
     *
     * @var array
     */
    private $errors;


    /**
     * Redirect to? Needed in order to keep the app hybrid. (REST and Webapp)
     * @var array
     */
    private $redirect;



    /**
     * Initialization hook method.
     *
     * Use this method to add common initialization code like loading components.
     *
     * e.g. `$this->loadComponent('Security');`
     *
     * @return void
     * @throws \Exception
     */
    public function initialize(): void
    {
        parent::initialize();

        $this->loadComponent('RequestHandler');


    }

    /**
     * @param   EventInterface  $event
     *
     * @return \Cake\Http\Response|void|null
     */
    public function beforeFilter(EventInterface $event)
    {
        parent::beforeFilter($event);

        //Used in beforeMarshal global event.
        Configure::write('is_rest', $this->isRest());
    }

    /**
     * Before render view logic.
     *
     * @param   \Cake\Event\EventInterface  $event  Event interface.
     *
     * @return void
     */
    public function beforeRender(EventInterface $event)
    {
        parent::beforeRender($event);

        $this->viewBuilder()->disableAutoLayout();
        $this->RequestHandler->renderAs($this, 'json');

        $api_response = $this->buildResponse();

        $this->set(compact('api_response'));
        $this->viewBuilder()->setOption('serialize', 'api_response');
    }

    /**
     * Check if the API is requested.
     *
     * @return bool true if the request contains the required header.
     */
    protected function isRest(): bool
    {
        return isset($this->getRequest()->getHeader('content-type')[0]) && $this->getRequest()->getHeader('content-type')[0] === 'application/json';
    }

    /**
     * Build the response body.
     *
     * @return array
     */
    protected function buildResponse(): array
    {
        return array_merge(
            ['code' => $this->getResponse()->getStatusCode()],
            $this->getMessage() ? ['message' => $this->getMessage()] : [],
            $this->getErrors() ? ['errors' => $this->getErrors()] : [],
            $this->getApiResponse() ? ['result' => $this->getApiResponse()] : []
        );
    }

    /**
     * @return array
     */
    public function getApiResponse(): ?array
    {
        return $this->apiResponse;
    }

    /**
     * @param   array  $apiResponse  The result array.
     *
     * @return void
     */
    public function setApiResponse(array $apiResponse): void
    {
        $this->apiResponse = $apiResponse;
    }

    /**
     * @return string
     */
    public function getMessage(): ?string
    {
        return $this->message;
    }

    /**
     * @param   string  $message  The result message.
     *
     * @return void
     */
    public function setMessage(string $message): void
    {
        $this->message = $message;
    }

    /**
     * @return array
     */
    public function getErrors(): ?array
    {
        return $this->errors;
    }

    /**
     * @param   array  $errors  The result errors.
     *
     * @return void
     */
    public function setErrors(array $errors): void
    {
        $this->errors = $errors;
    }

    /**
     * @return array
     */
    public function getRedirect(): ?array
    {
        return $this->redirect;
    }

    /**
     * @param   array|null  $redirect
     */
    public function setRedirect(?array $redirect): void
    {
        $this->redirect = $redirect;
    }

}
