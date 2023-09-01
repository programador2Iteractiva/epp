<?php
declare(strict_types=1);

namespace Registry\Controller\Component;

use App\Model\Entity\Client;
use Cake\Utility\Security;

/**
 * Customer component
 */
class CustomerComponent extends AppComponent
{
    /**
     * Default configuration.
     *
     * @var array
     */
    protected $_defaultConfig = [];

    /**
     *
     */
    public function create(Client $customer)
    {
        $this->http->post(
            '/customers/v2/signup.xml',
            [
                'auth-userid'    => $this->getConfig('reseller.auth_userid'),
                'api-key'        => $this->getConfig('reseller.api_key'),
                'username'       => $customer->email,
                'passwd'         => Security::randomString(10),
                'name'           => $customer->full_name,
                'company'        => $customer->business,
                'address-line-1' => $customer->address,
                'city'           => 'Bogotá',
                'state'          => 'Not Applicable',
                'country'        => 'CO',
                'zipcode'        => $customer->zip,
                'phone-cc'       => '57',
                'phone'          => $customer->cellphone,
                'lang-pref'      => 'ES'
            ],
            ['type' => 'json']
        );
    }
}
