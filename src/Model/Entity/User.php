<?php
declare(strict_types=1);

namespace App\Model\Entity;

use Authentication\PasswordHasher\DefaultPasswordHasher;
use Cake\ORM\Entity;

/**
 * User Entity
 *
 * @property int $id
 * @property int|null $role_id
 * @property string|null $first_name
 * @property string|null $lastname
 * @property string|null $email
 * @property string|null $status
 * @property string|null $password
 * @property \Cake\I18n\FrozenTime|null $created
 * @property \Cake\I18n\FrozenTime|null $modified
 *
 * @property \App\Model\Entity\Role $role
 * @property \App\Model\Entity\ClientsLog[] $clients_logs
 * @property \App\Model\Entity\Coupon[] $coupons
 * @property \App\Model\Entity\Domain[] $domains
 * @property \App\Model\Entity\Hosting[] $hostings
 * @property \App\Model\Entity\Invoice[] $invoices
 * @property \App\Model\Entity\InvoicesLog[] $invoices_logs
 * @property \App\Model\Entity\InvoicesPay[] $invoices_pays
 * @property \App\Model\Entity\InvoicesProduct[] $invoices_products
 * @property \App\Model\Entity\Order[] $orders
 * @property \App\Model\Entity\ProductCost[] $product_cost
 */
class User extends Entity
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
        'role_id' => true,
        'first_name' => true,
        'lastname' => true,
        'email' => true,
        'status' => true,
        'password' => true,
        'created' => true,
        'modified' => true,
        'role' => true,
        'clients_logs' => true,
        'coupons' => true,
        'domains' => true,
        'hostings' => true,
        'invoices' => true,
        'invoices_logs' => true,
        'invoices_pays' => true,
        'invoices_products' => true,
        'orders' => true,
        'product_cost' => true,
    ];

    /**
     * Fields that are excluded from JSON versions of the entity.
     *
     * @var array
     */
    protected $_hidden = [
        'password',
    ];

    protected function _setPassword( $value ) {
        if ( strlen( $value ) ) {
            $hasher = new DefaultPasswordHasher();

            return $hasher->hash( $value );
        }

        return $value;
    }
}
