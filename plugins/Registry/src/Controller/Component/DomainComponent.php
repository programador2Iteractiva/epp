<?php
declare(strict_types=1);

namespace Registry\Controller\Component;

use AfriCC\EPP\Frame\Command\Create\Domain as CreateDomainCommand;
use Registry\EPP\Extension\Neustar\Domain\Check as CheckDomainCommand;
use AfriCC\EPP\Frame\Command\Update\Domain as UpdateDomainCommand;

/**
 * Domain component
 */
class DomainComponent extends AppComponent
{
    /**
     * Default configuration.
     *
     * @var array
     */
    protected $_defaultConfig = [];


    /**
     * Check one or more domains availability.
     *
     * @param   string  $domain  The domain to check.
     *
     * @return array
     * @throws \Exception
     */
    public function check(string $domain): array
    {
        // If tld is .co, check with Neustar.

        //pr('CHECK');
        if (preg_match('/.co$/', $domain)) {
            $frame = new CheckDomainCommand();

            $frame->addDomain($domain);
            //$frame->requestPrice();
            //$frame->requestAvailability();

            $response = $this->eppClient->request($frame)->data()['chkData'];

            return [
                'name'      => $response['cd']['name']['_'],,
                'premium'   => $response[0]['cd']['@name']['premium'] === '1',
                'available' => $response['cd']['name']['@avail'] === '1'
            ];
        }

        return ['error' => 'Ingrese un dominio .co válido'];
        /*
                //Check the domain with ResellerClub otherwise.
                $response = $this->http->get('/domains/available.json',
                    [
                        'auth-userid' => $this->getConfig('reseller.auth_userid'),
                        'api-key' => $this->getConfig('reseller.api_key'),
                        'domain-name' => ['loca', 'cicolas'],
                        'tlds' => ['com']
                    ],
                    ['type' => 'json']
                );

                return json_decode($response->getStringBody(), true);*/
    }

    public function create(array $domain): array
    {    
        try {
    
            // =================================================================
            // PASO 1: Crear Dominio (SIN NAMESERVERS)
            // (Basado en xml_domain_create_no_ns)
            // =================================================================
            $frameCreate = new CreateDomainCommand();
    
            $frameCreate->setDomain($domain['domain_name']);
            $frameCreate->setPeriod('1y');
            $frameCreate->setRegistrant($domain['id']); // Asumiendo que $domain['id'] es el Contact ID
            $frameCreate->setAdminContact($domain['id']);
            $frameCreate->setTechContact($domain['id']);
            $frameCreate->setBillingContact($domain['id']);
            $frameCreate->setAuthInfo(); // La biblioteca genera la contraseña
    
            // IMPORTANTE: NO añadir 'addHostObj' aquí
            
            $responseCreate = $this->eppClient->request($frameCreate);
            // (Opcional: verificar si $responseCreate fue exitoso antes de continuar)


            // =================================================================
            // PASO 2: Crear Hosts Subordinados
            // (Basado en xml_host_create_1 y xml_host_create_2)
            // (Asumiendo que los datos del host vienen en el array $domain)
            // =================================================================
            
            // Host 1
            $frameHost1 = new CreateHostCommand();
            $frameHost1->setHost($domain['host1_name']); // ej: 'ns1.example-fast-123.co'
            $frameHost1->addIpAddress($domain['host1_ip_a'], 'v4'); // ej: '192.0.2.10'
            if (!empty($domain['host1_ip_b'])) {
                $frameHost1->addIpAddress($domain['host1_ip_b'], 'v4');
            }
            $this->eppClient->request($frameHost1); // Enviar request

            // Host 2
            $frameHost2 = new CreateHostCommand();
            $frameHost2->setHost($domain['host2_name']); // ej: 'ns2.example-fast-123.co'
            $frameHost2->addIpAddress($domain['host2_ip_a'], 'v4'); // ej: '192.0.2.12'
            if (!empty($domain['host2_ip_b'])) {
                $frameHost2->addIpAddress($domain['host2_ip_b'], 'v4');
            }
            $this->eppClient->request($frameHost2); // Enviar request
            

            // =================================================================
            // PASO 3: Actualizar Dominio (Añadir los Hosts creados)
            // (Basado en xml_domain_update_add_ns)
            // =================================================================
            
            $frameUpdate = new UpdateDomainCommand();
            $frameUpdate->setDomain($domain['domain_name']);
            
            // Añadir los hosts creados en el paso 2
            $frameUpdate->addHostObj($domain['host1_name']);
            $frameUpdate->addHostObj($domain['host2_name']);
            
            $responseUpdate = $this->eppClient->request($frameUpdate);
            
            // La respuesta final es la del Paso 3
            return [
                'success' => true,
                'message' => 'Dominio creado y actualizado exitosamente.',
                'data' => $responseUpdate // O $responseCreate, según lo que prefieras devolver
            ];
    
        } catch (\InvalidArgumentException $e) {
            return [
                'success' => false,
                'message' => 'Error de validación: ' . $e->getMessage()
            ];
    
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Excepción: ' . $e->getMessage()
            ];
        }
    }
    

    public function update(array $domain)
    {
        try {
            $frame = new UpdateDomainCommand();

            $frame->setDomain($domain[0]);
            $frame->addHostObj('ns2.dominioya.com.co');
            $frame->addHostObj('ns3.dominioya.com.co');
            $frame->addHostObj('ns2.interactiva.net.co', true);
            $frame->addHostObj('ns3.interactiva.net.co', true);

            $response = $this->eppClient->request($frame);
        } catch (\Exception $e) {
            return $e->getMessage();
        }

        return $response->message();
    }
}
