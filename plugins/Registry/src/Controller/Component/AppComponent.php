<?php
declare( strict_types=1 );

namespace Registry\Controller\Component;

use AfriCC\EPP\Client as EPPClient;
use Cake\Controller\Component;
use Cake\Core\Configure;
use Cake\Http\Client;

/**
 * App component
 *
 * Extend this class in order to get EPP client connection.
 */
class AppComponent extends Component {
    /**
     * Default configuration.
     *
     * @var array
     */
    protected $_defaultConfig = [];


    /**
     * EPP client instance.
     *
     * @var EPPClient
     */
    protected $eppClient;


    /**
     * Cake's Http client.
     *
     * @var Client
     */
    protected $http;


    /**
     * Initialization logic goes here.
     * Connect to Neustar EPP.
     *
     * @param   array  $config
     */
    public function initialize( array $config ): void {


        $this->eppClient = new EPPClient( $config['epp'] );

        //pr($this->eppClient);

        $this->http = new Client([
            'host' => $config['reseller']['url'],
            'scheme' => 'https'
        ]);

        //pr($this->http);
        $this->eppClient->connect();
    }

    /**
     * Close EPP connection before render.
     */
    public function beforeRender(): void {

        //pr('Before');
        if ($this->eppClient !== null) {
            $this->eppClient->close();
        }
    }
}


