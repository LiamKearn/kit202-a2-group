<?php
declare(strict_types=1);

namespace Magnesium\Application\System;

defined('INTERNAL') || die;

use Magnesium\Model\User;
use Magnesium\Repository\Data\Where\WhereBinOp;
use Magnesium\Repository\Data\Where\WhereClause;
use Magnesium\Repository\UserRepository;

class AuthenticationSystem extends AbstractApplicationSystem
{
    /**
     * @var User|null The currently signed-in user, null if there is no user signed in.
     */
    public readonly ?User $userIfSignedIn;

    public readonly string $CSRFToken;

    public function __construct(
        UserRepository $userRepository,
        SessionSystem  $sessionSystem,
    )
    {
        $this->CSRFToken = $_SESSION['csrf_token'] ?? ($_SESSION['csrf_token'] = bin2hex(random_bytes(32)));

        $email = $sessionSystem->get('email');
        if ($email === null) {
            $this->userIfSignedIn = null;
            return;
        }

        $this->userIfSignedIn = $userRepository->get(where: new WhereClause('email', WhereBinOp::EQUAL_TO, $email));
    }
}