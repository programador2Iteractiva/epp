<?php
declare(strict_types=1);

namespace Registry\EPP\Extension\Neustar\Domain;

use AfriCC\EPP\Frame\Command\Check\Domain as CheckDomainCommand;
use AfriCC\EPP\ObjectSpec;

/**
 * Class Check
 * @package Registry\EPP\Extension\Neustar\Domain
 *
 * Custom command adapted to Neustar EPP.
 */
class Check extends CheckDomainCommand {
    /**
     * Add a node to request domains price.
     */
    public function requestPrice() : void {
        $this->setObjectSpecXmlns('urn:ar:params:xml:ns:price-1.1');

        $this->set( '//epp:epp/epp:command/epp:extension/check:check[0]', '' );
    }

    /**
     * Add a node to request domains availability.
     */
    public function requestAvailability() : void {
        $this->setObjectSpecXmlns('urn:ar:params:xml:ns:exAvail-1.0');

        $this->set( '//epp:epp/epp:command/epp:extension/check:check[1]', '' );
    }

    /**
     * Set the object spec in global object
     *
     * @param   string  $namespace_uri
     * @param   string  $extension
     */
    private function setObjectSpecXmlns( string $namespace_uri, string $extension = 'check'): void {
        ObjectSpec::$specs[ $extension ]['xmlns'] = $namespace_uri;
    }
}
