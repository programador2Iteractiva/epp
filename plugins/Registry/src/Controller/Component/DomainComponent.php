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
            $frame->requestPrice();
            $frame->requestAvailability();


//pr($frame);
            $response = $this->eppClient->request($frame)->data()['chkData'];
//echo $response;
//pr($response);

            return [
                'name'      => $domain,
                'premium'   => $response[0]['cd']['@name']['premium'] === '1',
                'available' => isset($response[1]['cd']['state']) && $response[1]['cd']['state'] === 'available'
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
    
            $frame = new CreateDomainCommand();
    
            $frame->setDomain($domain['domain_name']);
            $frame->setPeriod('1y');
            $frame->addHostObj('ns3.dominioya.com.co');
            $frame->addHostObj('ns4.dominioya.com.co');
            $frame->setRegistrant($domain['id']);
            $frame->setAdminContact($domain['id']);
            $frame->setTechContact($domain['id']);
            $frame->setBillingContact($domain['id']);
            $frame->setAuthInfo();
    
            $response = $this->eppClient->request($frame);
            $data = $response;
    
            return [
                'success' => true,
                'message' => 'Dominio creado exitosamente.',
                'data' => $data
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
