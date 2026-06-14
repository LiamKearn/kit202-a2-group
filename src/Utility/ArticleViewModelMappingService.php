<?php

declare(strict_types=1);

namespace Magnesium\Utility;

defined('INTERNAL') || die;

use DateTimeInterface;
use Magnesium\Application\System\AbstractApplicationSystem;
use Magnesium\Model\Article;
use Magnesium\Model\Data\ArticleDisplayType;
use Magnesium\Model\Review;
use Magnesium\Model\Tag;
use Magnesium\Repository\Data\Where\WhereBinOp;
use Magnesium\Repository\Data\Where\WhereClause;
use Magnesium\Repository\ReviewRepository;
use Magnesium\Repository\TagRepository;
use Magnesium\Repository\UserRepository;
use Magnesium\ViewModel\Partial\ArticleViewModel;
use Magnesium\ViewModel\Partial\ReviewViewModel;
use Magnesium\ViewModel\Partial\TagViewModel;

class ArticleViewModelMappingService extends AbstractApplicationSystem
{
    public function __construct(
        private readonly TagRepository    $tagRepository,
        private readonly UserRepository   $userRepository,
        private readonly ReviewRepository $reviewRepository,
    )
    {
    }

    /**
     * @param array<Article> $articles
     * @return array<ArticleViewModel>
     */
    public function mapArticles(array $articles, ArticleDisplayType $type, bool $shouldRenderReviews, string $defaultAuthorName = 'Unknown Author'): array
    {
        return array_map(
            function (Article $article) use ($type, $defaultAuthorName, $shouldRenderReviews) {
                $reviewViewModels = array_map(
                    static fn(Review $review) => new ReviewViewModel(
                        rating: $review->rating,
                        reviewText: $review->text,
                        createdDatetime: $review->created->format(DateTimeInterface::ATOM),
                        createdRendered: $review->created->format('j F Y \a\t g:ia'),
                        authorName: $review->author()->display_name,
                    ),
                    $this->reviewRepository->getAll(where: new WhereClause('article_id', WhereBinOp::EQUAL_TO, $article->id)),
                );

                return new ArticleViewModel(
                    articleType: $type,
                    headline: $article->headline,
                    subhead: $article->subhead,
                    publicationDatetime: $article->publication->format(DateTimeInterface::ATOM),
                    publicationRendered: $article->publication->format('j F Y \a\t g:ia'),
                    shouldRenderEdited: $article->publication != $article->edited,
                    editedDatetime: $article->edited->format(DateTimeInterface::ATOM),
                    editedRendered: $article->edited->format('j F Y \a\t g:ia'),
                    authorNamesCSV: implode(', ', array_column(($this->userRepository->authorsForArticle($article) ?? [['display_name' => $defaultAuthorName]]), 'display_name')),
                    content: $article->content,
                    tagViewModels: array_map(
                        static fn(Tag $tag) => new TagViewModel(
                            name: $tag->name,
                        ),
                        $this->tagRepository->tagsForArticle($article),
                    ),
                    shouldRenderReviews: $shouldRenderReviews && count($reviewViewModels) > 0,
                    reviewViewModels: $reviewViewModels,
                );
            },
            $articles,
        );
    }
}
