<?php
declare(strict_types=1);

namespace Magnesium\Repository;

defined('INTERNAL') || die;

use DateTimeImmutable;
use Magnesium\Model\AbstractModel;
use Magnesium\Model\Review;

/**
 * @extends ArticleRepository<Review>
 */
final class ReviewRepository extends AbstractRepository
{
    public static function modelClass(): string
    {
        return Review::class;
    }

    public static function tableName(): string
    {
        return 'Review';
    }

    /** @noinspection PhpUnhandledExceptionInspection */
    protected function mapToModel(array $fetchResult): AbstractModel
    {
        $fetchResult['created'] = new DateTimeImmutable($fetchResult['created']);

        return parent::mapToModel($fetchResult);
    }
}