<?php
declare(strict_types=1);

namespace App\Model\Table;

use Cake\ORM\RulesChecker;
use Cake\ORM\Table;
use Cake\Validation\Validator;

/**
 * Clients Model
 *
 * @property \App\Model\Table\CitiesTable|\Cake\ORM\Association\BelongsTo     $Cities
 * @property \App\Model\Table\ClientsLogsTable|\Cake\ORM\Association\HasMany  $ClientsLogs
 * @property \App\Model\Table\DomainsTable|\Cake\ORM\Association\HasMany      $Domains
 * @property \App\Model\Table\EmailClientsTable|\Cake\ORM\Association\HasMany $EmailClients
 * @property \App\Model\Table\HostingsTable|\Cake\ORM\Association\HasMany     $Hostings
 * @property \App\Model\Table\InvoicesTable|\Cake\ORM\Association\HasMany     $Invoices
 * @property \App\Model\Table\OrdersTable|\Cake\ORM\Association\HasMany       $Orders
 *
 * @method \App\Model\Entity\Client get($primaryKey, $options = [])
 * @method \App\Model\Entity\Client newEntity($data = null, array $options = [])
 * @method \App\Model\Entity\Client[] newEntities(array $data, array $options = [])
 * @method \App\Model\Entity\Client|bool save(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Client saveOrFail(\Cake\Datasource\EntityInterface $entity, $options = [])
 * @method \App\Model\Entity\Client patchEntity(\Cake\Datasource\EntityInterface $entity, array $data, array $options = [])
 * @method \App\Model\Entity\Client[] patchEntities($entities, array $data, array $options = [])
 * @method \App\Model\Entity\Client findOrCreate($search, callable $callback = null, $options = [])
 *
 * @mixin \Cake\ORM\Behavior\TimestampBehavior
 */
class ClientsTable extends Table
{
    /**
     * Initialize method
     *
     * @param   array  $config  The configuration for the Table.
     *
     * @return void
     */
    public function initialize(array $config): void
    {
        parent::initialize($config);

        $this->setTable('clients');
        $this->setDisplayField('name');
        $this->setPrimaryKey('id');

        $this->addBehavior('Timestamp');

        $this->belongsTo('Cities', [
            'foreignKey' => 'city_id',
        ]);
        $this->hasMany('ClientsLogs', [
            'foreignKey' => 'client_id',
        ]);
        $this->hasMany('Domains', [
            'foreignKey' => 'client_id',
        ]);
        $this->hasMany('EmailClients', [
            'foreignKey' => 'client_id',
        ]);
        $this->hasMany('Hostings', [
            'foreignKey' => 'client_id',
        ]);
        $this->hasMany('Invoices', [
            'foreignKey' => 'client_id',
        ]);
        $this->hasMany('Orders', [
            'foreignKey' => 'client_id',
        ]);
    }

    /**
     * Default validation rules.
     *
     * @param   \Cake\Validation\Validator  $validator  Validator instance.
     *
     * @return \Cake\Validation\Validator
     */
    public function validationDefault(Validator $validator): Validator
    {
        $validator
            ->allowEmptyString('id', 'create');

        $validator
            ->scalar('name')
            ->maxLength('name', 255)
            ->requirePresence('name')
            ->notEmptyString('name');

        $validator
            ->scalar('lastname')
            ->maxLength('lastname', 255)
            ->requirePresence('lastname')
            ->notEmptyString('lastname');

        $validator
            ->scalar('business')
            ->maxLength('business', 255)
            ->requirePresence('business')
            ->notEmptyString('business');

        $validator
            ->scalar('document')
            ->maxLength('document', 100)
            ->requirePresence('document')
            ->notEmptyString('document');

        $validator
            ->integer('dv')
            ->allowEmptyString('dv');

        $validator
            ->email('email')
            ->requirePresence('email')
            ->notEmptyString('email');

        $validator
            ->email('email2')
            ->maxLength('email2', 255)
            ->allowEmptyString('email2');

        $validator
            ->scalar('address')
            ->maxLength('address', 255)
            ->requirePresence('address')
            ->notEmptyString('address');

        $validator
            ->scalar('cellphone')
            ->maxLength('cellphone', 255)
            ->notEmptyString('cellphone')
            ->requirePresence('cellphone')
            ->numeric('cellphone');

        $validator
            ->scalar('phone')
            ->maxLength('phone', 255)
            ->allowEmptyString('phone')
            ->numeric('phone');

        $validator
            ->scalar('password')
            ->maxLength('password', 255)
            ->notEmptyString('password');

        $validator
            ->scalar('status')
            ->maxLength('status', 20)
            ->allowEmptyString('status');

        $validator
            ->integer('zip')
            ->notEmptyString('zip')
            ->requirePresence('zip');

        $validator
            ->scalar('observations')
            ->allowEmptyString('observations');

        return $validator;
    }

    /**
     * Returns a rules checker object that will be used for validating
     * application integrity.
     *
     * @param   \Cake\ORM\RulesChecker  $rules  The rules object to be modified.
     *
     * @return \Cake\ORM\RulesChecker
     */
    public function buildRules(RulesChecker $rules): RulesChecker
    {
        $rules->add($rules->isUnique(['email']));
        $rules->add($rules->existsIn(['city_id'], 'Cities'));

        return $rules;
    }
}
