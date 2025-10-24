<?php
declare(strict_types=1);

namespace Admin\Controller\Component;

use Cake\Controller\Component;
use Cake\Controller\ComponentRegistry;

/**
 * Admin component
 */
class AdminComponent extends Component
{
   protected $_defaultConfig = [];

    private $token = 'RFATXO8L8RM7Q7TJW4QWHEI0PUNXYC9Y';
    private $version = '1';
    private $serverWHC = 'https://184.107.132.135:2087';
    private $serverCpanel = 'https://184.107.132.135:2083';

    /**
     * Realiza una conexión CURL autenticada al servidor WHM
     */
    private function connect(string $url): array
    {
        $curl = curl_init($url);

        curl_setopt_array($curl, [
            CURLOPT_SSL_VERIFYHOST => 0,
            CURLOPT_SSL_VERIFYPEER => 0,
            CURLOPT_RETURNTRANSFER => 1,
            CURLOPT_HTTPHEADER => [
                "Authorization: whm root:{$this->token}"
            ],
        ]);

        $response = curl_exec($curl);
        $httpStatus = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        if ($httpStatus !== 200 || $response === false) {
            throw new \RuntimeException("Error de conexión WHM: HTTP $httpStatus");
        }

        return json_decode($response, true);
    }

    /**
     * Crea una cuenta de hosting en WHM
     */
    public function create(array $data): bool
    {
        try {
    
            $query = "{$this->serverWHC}/json-api/createacct?api.version={$this->version}" .
                "&username={$data['user_name']}" .
                "&domain={$data['domain']}" .
                "&password=" . rawurlencode($data['password']) .
                "&cpmod=jupiter" .
                "&pkgname={$data['package']}" .
                "&contactemail={$data['contact_email']}";
    
            $result = $this->connect($query);
    
            if (empty($result)) {
                throw new \RuntimeException("Sin respuesta del servidor WHC.");
            }
    
            if (!empty($result['metadata']) && $result['metadata']['result'] == 0) {
                throw new \RuntimeException("Error WHC: " . ($result['metadata'] ?? 'Sin motivo proporcionado'));
            }
    
            return true;
    
        } catch (\Throwable $e) {
            return false;
        }
    }
    
    public function parkDomainForUser(array $data): bool
    {
        $url = "{$this->serverWHC}/json-api/create_parked_domain_for_user?api.version={$this->version}" .
            "&domain=" . $data['alias'] .
            "&username=" . $data['user_name'] .
            "&web_vhost_domain=" . $data['domain_name'];

        $result = $this->connect($url);

        return !empty($result['status']) && $result['status'] == 1;
    }

}
