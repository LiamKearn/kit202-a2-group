<?php
declare(strict_types=1);

namespace Magnesium\Controller;

defined('INTERNAL') || die;

use Magnesium\Application\System\TemplateRendererSystem;
use Magnesium\Model\Data\ArticleDisplayType;
use Magnesium\Model\Data\ArticleType;
use Magnesium\Repository\ArticleRepository;
use Magnesium\Repository\Data\Ordering;
use Magnesium\Repository\Data\SortDirection;
use Magnesium\Repository\Data\Where\WhereBinOp;
use Magnesium\Repository\Data\Where\WhereClause;
use Magnesium\Routing\HTTP\HTTPContentType;
use Magnesium\Routing\HTTP\HTTPHeader;
use Magnesium\Routing\HTTP\HTTPRequest;
use Magnesium\Routing\HTTP\HTTPResponse;
use Magnesium\Routing\HTTP\HTTPResponseCode;
use Magnesium\Routing\Route;
use Magnesium\Utility\ArticleViewModelMappingService;
use Magnesium\Utility\PageViewModelProvider;
use Magnesium\ViewModel\Data\IncludeType;
use Magnesium\ViewModel\Page\AboutUsViewModel;
use Magnesium\ViewModel\Partial\ArticleListViewModel;

class AboutUsController extends AbstractController
{
    public function __construct(
        private readonly TemplateRendererSystem         $templateRendererService,
        private readonly ArticleRepository              $articleRepository,
        private readonly ArticleViewModelMappingService $articleViewModelMappingService,
        private readonly PageViewModelProvider          $pageViewModelProvider,
    )
    {
    }

    public function handle(HTTPRequest $request, Route $matchedRoute): HTTPResponse
    {
        $vm = $this->pageViewModelProvider->forRouteWithChild(
            route: $matchedRoute,
            primaryChild: new AboutUsViewModel(
                articleListViewModel: new ArticleListViewModel(
                    currentFilteredTag: null,
                    articleViewModels: $this->articleViewModelMappingService->mapArticles(
                        articles: $this->articleRepository->getAll(
                            where: new WhereClause('type', WhereBinOp::EQUAL_TO, ArticleType::DEVLOG->value),
                            orderBy: new Ordering(
                                field: 'publication',
                                sortDirection: SortDirection::DESCENDING,
                            ),
                        ),
                        type: ArticleDisplayType::OPEN,
                        shouldRenderReviews: false,
                        defaultAuthorName: 'Unknown Developer',
                    ),
                ),
            ),
        );

        $vm->includesViewModel->addIncludePath('/resources/js/render-article-content.js', IncludeType::JAVASCRIPT);

        $rendered = $this->templateRendererService->renderViewModelsTemplate($vm);

        return new HTTPResponse(
            HTTPResponseCode::OK,
            $rendered,
            headers: [
                HTTPHeader::CONTENT_TYPE->value => HTTPContentType::HTML_UTF8->value,
            ],
        );
    }
}