<?php

namespace App\Models;

use CodeIgniter\Model;

class ModelAuth extends Model
{
    public function Login($identifier, $rawPassword)
    {
        $cleanId = trim((string) $identifier);
        $rawPass = (string) $rawPassword;

        if ($cleanId === '' || $rawPass === '') {
            return null;
        }

        $user = $this->db->query(
            'SELECT * FROM tbl_user WHERE LOWER(TRIM(email)) = LOWER(?) OR LOWER(TRIM(nama_user)) = LOWER(?) LIMIT 1',
            [$cleanId, $cleanId]
        )->getRowArray();

        if (! $user || empty($user['password'])) {
            return null;
        }

        $stored = trim((string) $user['password']);

        if (str_starts_with($stored, '$2y$') || str_starts_with($stored, '$argon2')) {
            return password_verify($rawPass, $stored) ? $user : null;
        }

        $sha1Input = sha1($rawPass);
        if (hash_equals(strtolower($stored), strtolower($sha1Input))) {
            return $user;
        }

        if (strlen($rawPass) === 40 && ctype_xdigit($rawPass) && hash_equals(strtolower($stored), strtolower($rawPass))) {
            return $user;
        }

        return null;
    }
}