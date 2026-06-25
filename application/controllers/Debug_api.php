<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Debug API Controller
 * UNTUK DEBUG SAJA - HAPUS DI PRODUCTION!
 */
class Debug_api extends CI_Controller {
    
    public function __construct() {
        parent::__construct();
        $this->load->database();
    }
    
    /**
     * Test database connection dan check users
     * GET http://localhost/ci3_praktikum9/debug_api/check_db
     */
    public function check_db() {
        header('Content-Type: application/json');
        
        try {
            // Check connection
            $this->db->query("SELECT 1");
            
            // Get users
            $users = $this->db->select('id, Nama, Email, Role, Status')
                              ->from('users')
                              ->get()
                              ->result();
            
            echo json_encode([
                'status' => true,
                'message' => 'Database OK',
                'total_users' => count($users),
                'users' => $users
            ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
            
        } catch (Exception $e) {
            http_response_code(500);
            echo json_encode([
                'status' => false,
                'message' => 'Database Error: ' . $e->getMessage()
            ]);
        }
    }
    
    /**
     * Test login dengan detail error
     * POST http://localhost/ci3_praktikum9/debug_api/test_login
     * Body: {"email":"admin@example.com","password":"123456"}
     */
    public function test_login() {
        header('Content-Type: application/json');
        
        $input = json_decode(file_get_contents('php://input'), true);
        
        if (!$input) {
            $input = $_POST;
        }
        
        $email = $input['email'] ?? null;
        $password = $input['password'] ?? null;
        
        $debug = [
            'input_email' => $email,
            'input_password_length' => strlen($password ?? ''),
        ];
        
        // Find user
        $user = $this->db->get_where('users', ['Email' => $email])->row();
        
        if (!$user) {
            echo json_encode([
                'status' => false,
                'message' => 'User NOT FOUND in database',
                'debug' => $debug,
                'hint' => 'Check if email exists in database'
            ], JSON_PRETTY_PRINT);
            return;
        }
        
        $debug['user_found'] = true;
        $debug['user_id'] = $user->id;
        $debug['user_name'] = $user->Nama;
        $debug['password_hash_length'] = strlen($user->Password);
        $debug['password_hash_prefix'] = substr($user->Password, 0, 10) . '...';
        
        // Verify password
        $password_valid = password_verify($password, $user->Password);
        
        $debug['password_verify'] = $password_valid;
        
        if (!$password_valid) {
            // Try plain text (jika password belum di-hash)
            if ($password === $user->Password) {
                $debug['plain_text_match'] = true;
                $debug['message'] = 'Password match (plain text) - should be hashed!';
            } else {
                $debug['plain_text_match'] = false;
                $debug['message'] = 'Password NOT MATCH';
            }
        }
        
        echo json_encode([
            'status' => $password_valid,
            'message' => $password_valid ? 'Login would SUCCESS' : 'Login would FAIL',
            'debug' => $debug
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    }
    
    /**
     * Test password hash
     * POST http://localhost/ci3_praktikum9/debug_api/test_hash
     * Body: {"password":"123456"}
     */
    public function test_hash() {
        header('Content-Type: application/json');
        
        $input = json_decode(file_get_contents('php://input'), true);
        $password = $input['password'] ?? '123456';
        
        $hash = password_hash($password, PASSWORD_BCRYPT);
        
        echo json_encode([
            'password' => $password,
            'hash' => $hash,
            'verify' => password_verify($password, $hash),
            'correct_hash_for_123456' => '$2y$10$92IXUNpkjO0rOQ5byMi.Ye4oKoEa3Ro9llC/.og/at2.uheWG/igi'
        ], JSON_PRETTY_PRINT);
    }
}
