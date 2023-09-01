<?php
declare(strict_types=1);

namespace Whm\Controller\Component;

use Cake\Controller\Component;
use Cake\Controller\ComponentRegistry;
use Cake\Http\Client;

/**
 * Account component
 */
class AccountComponent extends Component
{
    /**
     * Default configuration.
     *
     * @var array
     */
    protected $_defaultConfig = [];

    /**
     * HTTP Client
     *
     * @var Client
     */
    private $http;

    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->http = new Client([
            'host'    => $this->getConfig('url') . ':' .
                         $this->getConfig('port') . '/' .
                         $this->getConfig('token') . '/' .
                         $this->getConfig('output_format'),
            'scheme'  => $this->getConfig('scheme'),
            'headers' => ['Authorization' => $this->getConfig('token_prefix') . $this->getConfig('token')]
        ]);

    }

    public function createAccount(array $data)
    {
        $response = $this->http->get('/createacct',
            [
                'api.version' => $this->getConfig('version'),
                'username'    => $data['user_name'],
                'domain'      => $data['domain'],
                'password'    => $data['password'],
                'cpmod'       => 'paper_lantern',
                'pkgname'     => 'co_internet',
                'contactemail' => $data['contact_email']
            ]
        )->getJson();

        return $response;
    }
}
