<?php
declare(strict_types=1);

namespace Magnesium\Model;

defined('INTERNAL') || die;

use Magnesium\Model\Data\UserRole;

final readonly class User extends AbstractModel
{
    public function __construct(
        public int      $id,
        public string   $email,
        public string   $password_hash,
        public string   $display_name,
        public UserRole $userRole,
    )
    {
    }

    public function password_verify(string $password): bool
    {
        return password_verify($password, $this->password_hash);
    }
}