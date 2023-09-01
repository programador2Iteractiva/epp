<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Cake\ORM\Entity;

/**
 * Client Entity
 *
 * @property int $id
 * @property string|null $name
 * @property string|null $lastname
 * @property string|null $business
 * @property string|null $document
 * @property int|null $dv
 * @property string|null $email
 * @property string|null $email2
 * @property string|null $address
 * @property string|null $cellphone
 * @property string|null $phone
 * @property int|null $city_id
 * @property string|null $password
 * @property string|null $status
 * @property int|null $zip
 * @property string|null $observations
 * @property \Cake\I18n\FrozenTime|null $created
 * @property \Cake\I18n\FrozenTime|null $modified
 *
 * @property \App\Model\Entity\City $city
 * @property \App\Model\Entity\ClientsLog[] $clients_logs
 * @property \App\Model\Entity\Domain[] $domains
 * @property \App\Model\Entity\EmailClient[] $email_clients
 * @property \App\Model\Entity\Hosting[] $hostings
 * @property \App\Model\Entity\Invoice[] $invoices
 * @property \App\Model\Entity\Order[] $orders
 */
class Client extends Entity
{
    /**
     * Fields that can be mass assigned using newEntity() or patchEntity().
     *
     * Note that when '*' is set to true, this allows all unspecified fields to
     * be mass assigned. For security purposes, it is advised to set '*' to false
     * (or remove it), and explicitly make individual fields accessible as needed.
     *
     * @var array
     */
    protected $_accessible = [
        'name' => true,
        'lastname' => true,
        'business' => true,
        'document' => true,
        'dv' => true,
        'email' => true,
        'email2' => true,
        'address' => true,
        'cellphone' => true,
        'phone' => true,
        'city_id' => true,
        'password' => true,
        'status' => true,
        'zip' => true,
        'observations' => true,
        'created' => true,
        'modified' => true,
        'city' => true,
        'clients_logs' => true,
        'domains' => true,
        'email_clients' => true,
        'hostings' => true,
        'invoices' => true,
        'orders' => true,
    ];

    /**
     * Fields that are excluded from JSON versions of the entity.
     *
     * @var array
     */
    protected $_hidden = [
        'password',
    ];

    protected function _getFullName() {
        return $this->name . ' ' . $this->lastname;
    }
}
