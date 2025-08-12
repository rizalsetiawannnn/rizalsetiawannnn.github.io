<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class User_model extends CI_Model {

    public function login($email, $password)
    {
        // Ambil user berdasarkan email
        $user = $this->db->get_where('users', ['email' => $email])->row();

        if ($user) {
            // Jika password di DB adalah hasil password_hash()
            if (password_verify($password, $user->password)) {
                return $user;
            }

            // Fallback: jika password di DB masih MD5 (akun lama)
            if (md5($password) === $user->password) {
                return $user;
            }

            // Fallback terakhir: plain text (kalau dulu belum enkripsi sama sekali)
            if ($password === $user->password) {
                return $user;
            }
        }

        return false;
    }
}
