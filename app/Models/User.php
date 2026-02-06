<?php
namespace Hexa\App\Models;

use Hexa\Core\Model;

class User extends Model
{
    protected $table = 'users';

    public function create($data)
    {
        // Hash password sebelum simpan!
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

        $sql = "INSERT INTO {$this->table} (name, email, password) VALUES (:name, :email, :password)";
        return $this->query($sql, $data);
    }

    public function findByEmail($email)
    {
        return $this->query("SELECT * FROM {$this->table} WHERE email = :email", ['email' => $email])->fetch();
    }
}