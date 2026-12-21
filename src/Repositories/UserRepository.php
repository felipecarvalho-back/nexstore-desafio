<?php

declare(strict_types=1);

namespace Src\Repositories;

use Src\Core\Database;
use PDO;

class UserRepository
{
    public function findByEmail(string $email): ?array
    {
        $db = Database::getConnection();

        $sql = 'SELECT * FROM users WHERE email = :email LIMIT 1';
        $stmt = $db->prepare($sql);
        $stmt->execute(['email' => $email]);

        $user = $stmt->fetch(PDO::FETCH_ASSOC);
        unset($user['email']);
        return $user !== false ? $user : null;
    }
}