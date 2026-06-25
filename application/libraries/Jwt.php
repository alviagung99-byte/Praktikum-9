<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Jwt {
    private $secret_key = 'praktikum9_secret_key_ganti_di_production';
    private $algorithm = 'HS256';
    private $expiration = 604800;

    public function __construct() {
        $CI =& get_instance();
        $this->secret_key = $CI->config->item('jwt_secret_key') ?: $this->secret_key;
        $this->expiration = $CI->config->item('jwt_expiration') ?: $this->expiration;
    }

    public function create($payload = array()) {
        $header = array('typ'=>'JWT','alg'=>$this->algorithm);
        $payload['iat'] = time();
        $payload['exp'] = time() + $this->expiration;
        $h = $this->base64_url_encode(json_encode($header));
        $p = $this->base64_url_encode(json_encode($payload));
        $s = $this->base64_url_encode(hash_hmac('sha256', $h.'.'.$p, $this->secret_key, true));
        return $h.'.'.$p.'.'.$s;
    }

    public function verify($token = '') {
        if (empty($token)) return false;
        $parts = explode('.', $token);
        if (count($parts) !== 3) return false;
        list($h,$p,$s) = $parts;
        $check = $this->base64_url_encode(hash_hmac('sha256', $h.'.'.$p, $this->secret_key, true));
        if (!hash_equals($check, $s)) return false;
        $payload = json_decode($this->base64_url_decode($p));
        if (!$payload || (isset($payload->exp) && $payload->exp < time())) return false;
        return $payload;
    }

    public function get_token_from_request() {
        $auth = null;
        if (function_exists('apache_request_headers')) {
            $headers = apache_request_headers();
            $auth = isset($headers['Authorization']) ? $headers['Authorization'] : (isset($headers['authorization']) ? $headers['authorization'] : null);
        }
        if (!$auth && isset($_SERVER['HTTP_AUTHORIZATION'])) $auth = $_SERVER['HTTP_AUTHORIZATION'];
        if (!$auth && isset($_SERVER['REDIRECT_HTTP_AUTHORIZATION'])) $auth = $_SERVER['REDIRECT_HTTP_AUTHORIZATION'];
        if (!$auth) return false;
        return preg_match('/Bearer\s+(.*)$/i', $auth, $m) ? trim($m[1]) : false;
    }

    private function base64_url_encode($input) { return rtrim(strtr(base64_encode($input), '+/', '-_'), '='); }
    private function base64_url_decode($input) {
        $rem = strlen($input) % 4;
        if ($rem) $input .= str_repeat('=', 4 - $rem);
        return base64_decode(strtr($input, '-_', '+/'));
    }
}
