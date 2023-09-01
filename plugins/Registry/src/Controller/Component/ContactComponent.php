<?php
declare(strict_types=1);

namespace Registry\Controller\Component;

use AfriCC\EPP\Frame\Command\Create\Contact as CreateContactCommand;
use App\Model\Entity\Client;
use App\Model\Table\CitiesTable;

/**
 * Contact component
 *
 * @property CitiesTable $Cities
 */
class ContactComponent extends AppComponent
{
    /**
     * Default configuration.
     *
     * @var array
     */
    protected $_defaultConfig = [];

    /**
     * Create a contact (client) in Neustar and Reseller Club.
     *
     * @param   Client  $contact  The contact details.
     *
     * @return \AfriCC\EPP\Frame\Response|\AfriCC\EPP\Frame\Response\MessageQueue|string
     */
    public function create(array $contact)
    {

        //pr('CREATE');
/*        $city = $this->Cities->get($contact->city_id, ['contain' => 'Countries']);*/

        //Create contact in Neustar.
        $frame = new CreateContactCommand();

        $frame->setId($contact['id']);
        $frame->setName($contact['name']);
        $frame->addStreet($contact['address']);
        $frame->setCity('Bogotá');
        $frame->setCountryCode('CO');
        $frame->setVoice('+57.' . $contact['phone_number']);
        $frame->setEmail($contact['contact_email']);
        $frame->setAuthInfo();

        $response = $this->eppClient->request($frame);

        if ($response->results()[0]->code() === 2302) {
            $result = [
                'neustar' => 'El contacto ya está registrado.',
            ];
        }

        //Create contact in reseller club.
      /*  $response = $this->http->post(
            '/contacts/add.json',
            [
                'auth-userid'    => $this->getConfig('reseller.auth_userid'),
                'api-key'        => $this->getConfig('reseller.api_key'),
                'name'           => $contact->full_name,
                'company'        => $contact->business ?? 'NA',
                'email'          => $contact->email,
                'address-line-1' => $contact->address,
                'city'           => 'Bogotá',
                'country'        => 'CO',
                'zipcode'        => '1111014',
                'phone-cc'       => '57',
                'phone'          => $contact->cellphone,
                'customer-id'    => 1,
                'type'           => 'Contact',
            ],
            ['type' => 'json']
        );*/

        return $contact;
    }
}
