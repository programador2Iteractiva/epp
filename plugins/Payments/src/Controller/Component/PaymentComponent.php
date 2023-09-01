<?php
declare( strict_types=1 );

namespace Payments\Controller\Component;

use Cake\Controller\Component;
use Cake\Controller\ComponentRegistry;
use Cake\Core\Configure;
use Cake\Http\Client;
use Cake\Utility\Security;
use SlevomatCodingStandard\Sniffs\TypeHints\TypeHintDeclarationSniff;

/**
 * Payment component
 */
class PaymentComponent extends Component {
    /**
     * Default configuration.
     *
     * @var array
     */
    protected $_defaultConfig = [];


    /**
     * The HTTP client for doing requests.
     *
     * @var Client
     */
    protected $client;

    /**
     * Initial config for the component.
     *
     * @param   array  $config
     */
    public function initialize( array $config ): void {
        $this->client = new Client();
    }


    /**
     * Get payment link from remote REST API.
     *
     * @param   array  $data
     *
     * @return string
     */
    public function getLink( array $data ) {
        $data = [
            'id_tienda'                               => $this->getConfig( 'unique_id' ),
            'clave'                                   => $this->getConfig( 'password' ),
            'codigo_servicio_principal'               => $this->getConfig( 'service_code' ),
            'total_con_iva'                           => $data['amount'],
            'valor_iva'                               => $data['tax_value'],
            'id_pago'                                 => Security::randomString(10),
            'descripcion_pago'                        => 'Lorem ipsum dolor sit amet.',
            'email'                                   => $data['email'],
            'id_cliente'                              => $data['document_number'],
            'tipo_id'                                 => 0,
            'nombre_cliente'                          => $data['name'],
            'apellido_cliente'                        => $data['last_name'],
            'telefono_cliente'                        => $data['phone_number'],
            'info_opcional1'                          => '2',
            'info_opcional2'                          => '2',
            'info_opcional3'                          => '2',
            'lista_codigos_servicio_multicredito'     => 'NULL',
            'lista_nit_codigos_servicio_multicredito' => 'NULL',
            'lista_valores_con_iva'                   => 'NULL',
            'total_codigos_servicio'                  => '0',
        ];

        $response = $this->client->post(
            $this->getConfig( 'url' ),
            json_encode( $data ),
            [ 'type' => 'json' ]
        );

        return $this->getConfig( 'payment_link' ) . trim( $response->getStringBody(), '"' );
    }
}
