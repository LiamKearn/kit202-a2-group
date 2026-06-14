<?php
declare(strict_types=1);

namespace Magnesium\Controller;

defined('INTERNAL') || die;

use Magnesium\Application\System\ConfigurationSystem;
use Magnesium\Application\System\TemplateRendererSystem;
use Magnesium\Model\Data\ArticleDisplayType;
use Magnesium\Repository\ArticleRepository;
use Magnesium\Repository\Data\LimitOffset;
use Magnesium\Routing\HTTP\HTTPContentType;
use Magnesium\Routing\HTTP\HTTPHeader;
use Magnesium\Routing\HTTP\HTTPRequest;
use Magnesium\Routing\HTTP\HTTPResponse;
use Magnesium\Routing\HTTP\HTTPResponseCode;
use Magnesium\Routing\Route;
use Magnesium\Utility\ArticleViewModelMappingService;
use Magnesium\Utility\PageViewModelProvider;
use Magnesium\ViewModel\Data\IncludeType;
use Magnesium\ViewModel\Page\PastStoriesViewModel;
use Magnesium\ViewModel\Partial\ArticleListViewModel;

class PastStoriesController extends AbstractController
{
    public function __construct(
        private readonly ArticleRepository              $articleRepository,
        private readonly TemplateRendererSystem         $templateRendererService,
        private readonly ConfigurationSystem            $configurationSystem,
        private readonly ArticleViewModelMappingService $articleViewModelMappingService,
        private readonly PageViewModelProvider          $pageViewModelProvider,
    )
    {
    }

    public function handle(HTTPRequest $request, Route $matchedRoute): HTTPResponse
    {
        $vm = $this->pageViewModelProvider->forRouteWithChild(
            route: $matchedRoute,
            primaryChild: new PastStoriesViewModel(
                articleListViewModel: new ArticleListViewModel(
                    currentFilteredTag: $request->queryParameters['article_tag'] ?? null,
                    articleViewModels: $this->articleViewModelMappingService->mapArticles(
                        articles: $this->articleRepository->getByPublishedDate(
                            limitOffset: new LimitOffset(
                                offset: $this->configurationSystem->frontPageArticleCount,
                            ),
                            tag: $request->queryParameters['article_tag'] ?? null,
                        ),
                        type: ArticleDisplayType::COLLAPSE,
                        shouldRenderReviews: true,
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