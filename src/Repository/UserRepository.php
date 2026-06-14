<?php
declare(strict_types=1);

namespace Magnesium\Repository;

defined('INTERNAL') || die;

use Magnesium\Model\AbstractModel;
use Magnesium\Model\Article;
use Magnesium\Model\Data\UserRole;
use Magnesium\Model\User;
use PDO;

/**
 * @extends AbstractRepository<User>
 */
final class UserRepository extends AbstractRepository
{
    public static function modelClass(): string
    {
        return User::class;
    }

    public static function tableName(): string
    {
        return 'User';
    }

    protected function mapToModel(array $fetchResult): AbstractModel
    {
        $fetchResult['userRole'] = UserRole::from($fetchResult['role']);
        unset($fetchResult['role']);

        return parent::mapToModel($fetchResult);
    }

    public function insertUser(User $user): bool
    {
        $tableName = self::tableName();
        $stmt = $this->db->connection->prepare(<<<SQL
INSERT INTO {$tableName}
    (email, password_hash, display_name, role)
VALUES
    (:email, :password_hash, :display_name, :role)
SQL,
        );

        $stmt->execute([
            'email' => $user->email,
            'password_hash' => $user->password_hash,
            'display_name' => $user->display_name,
            'role' => $user->userRole->value,
        ]);

        // TODO: Actually check an error code lol.
        return $stmt->rowCount() === 1;
    }

    /**
     * @param Article $article
     * @return ?array<User> Null if the article has no author (this can only happen if the original is since deleted).
     */
    public function authorsForArticle(Article $article): ?array
    {
        $tableName = self::tableName();
        $stmt = $this->db->connection->prepare(<<<SQL
SELECT
    u.*
FROM
    $tableName u
    JOIN ArticleUser au ON u.id = au.user_id
WHERE
    au.article_id = :article_id
SQL,
        );

        $stmt->setFetchMode(PDO::FETCH_ASSOC);
        $stmt->execute([
            'article_id' => $article->id,
        ]);

        if ($stmt->rowCount() === 0) {
            return null;
        }

        return array_map(self::mapToModel(...), $stmt->fetchAll());
    }
}