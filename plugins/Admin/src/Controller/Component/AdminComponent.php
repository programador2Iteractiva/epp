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
    /**
     * Default configuration.
     *
     * @var array
     *
     */
    protected $_defaultConfig = [];



    private $token = '798EEEVU70D2FE79YI9EJMUVWOJBVHGL';
    private $version = '1';
    private $server = 'https://174.142.60.54:2087';
    private $headers = 'Autorization: whm root:';
    // private $user_name = 'prueb1020';
    // private $domain = 'pruebaPruebaprueba.co';
    // private $password = '123456789';
    // private $package = 'H2GB';
    // private $contact_email = 'programador2@interactiva.net.co';


    /*private $username = 'ejemplouser';*/
    /*private $domain = 'midominio.com.co';
    private $contactemail = 'micorreo@gmail.com';*/

    public function connect($url)
    {
        $curl = curl_init();
        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST, 0);
        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER, 0);
        curl_setopt($curl, CURLOPT_RETURNTRANSFER, 1);

        $header[0] = "Authorization: whm root:" . $this->token . "";
        curl_setopt($curl, CURLOPT_HTTPHEADER, $header);
        curl_setopt($curl, CURLOPT_URL, $url);
        $return = curl_exec($curl);

        $http_status = curl_getinfo($curl, CURLINFO_HTTP_CODE);
        if ($http_status != 200) {
            echo "[!] Error: " . $http_status . " returned\n";
           /*return $this->Flash->alerts(__d('administrator', 'Verifica con el 		Administrador. Ha ocurrido un error.'), [
                'params' => ['type' => 'danger']
            ]);*/
        }

        curl_close($curl);
        return json_decode($return,true);
        //return json_encode($return['result']);

    }

    /** REGISTRAR DOMINIO **/

    public function create( $data ) {

        /*$data['domain'] = $this->getRequest()->getData()['domain'];
        $data['user_name'] = $this->getRequest()->getData()['user_name'];
        $data['password'] = $this->getRequest()->getData()['password'];
        $data['contact_email'] = $this->getRequest()->getData()['contact_email'];*/

        //URL ANTERIOR
        // $url = "".$this->server."/cpsess".$this->token."/json-api/createacct?api.version=".$this->version."&username=".$data['user_name']."&domain=".$data['domain']."&password=".rawurlencode($data['password'])."&cpmod=paper_lantern&pkgname=". $data['package'] ."&contactemail=".$data['contact_email']."";

        // $header[0] = $this->headers . $this->token . "";
        // $url = "".$this->server. $this->headers . $this->token . ""."/json-api/createacct?api.version=".$this->version."&username=".$data['user_name']."&domain=".$data['domain']."&password=".rawurlencode($data['password'])."&cpmod=jupiter&pkgname=". $data['package'] ."&contactemail=".$data['contact_email']."";

        
        //URL PRUEBA
        // $url = "".$this->server."/cpsess".$this->token."/json-api/createacct?api.version=".$this->version."&username=".$this->user_name."&domain=".$this->domain."&password=".$this->password."&cpmod=paper_lantern&pkgname=".$this->package."&contactemail=".$this->contact_email."";

        $user = "root";

        $token = "798EEEVU70D2FE79YI9EJMUVWOJBVHGL";

        $query = "https://174.142.60.54:2087/json-api/createacct?api.version=".$this->version."&username=".$data['user_name']."&domain=".$data['domain']."&password=".rawurlencode($data['password'])."&cpmod=paper_lantern&pkgname=". $data['package'] ."&contactemail=".$data['contact_email']."";

        $curl = curl_init();

        curl_setopt($curl, CURLOPT_SSL_VERIFYHOST,0);

        curl_setopt($curl, CURLOPT_SSL_VERIFYPEER,0);

        curl_setopt($curl, CURLOPT_RETURNTRANSFER,1);

        $header[0] = "Authorization: whm $user:$token";

        curl_setopt($curl,CURLOPT_HTTPHEADER,$header);

        curl_setopt($curl, CURLOPT_URL, $query);

        $url = curl_exec($curl);

        var_dump($url);

        $return = $this->connect($url);

        /*if($return["result"] != 1) {
            return false;
        }else {
            return true;
        }*/

        if ($return['metadata']['result'] != 0) {
            return true;
        }else {
            return false;
        }
        //var_dump($return);

    }
}
