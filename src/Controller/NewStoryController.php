<?php
declare(strict_types=1);

namespace Magnesium\Controller;

defined('INTERNAL') || die;

use Magnesium\Application\System\AuthenticationSystem;
use Magnesium\Application\System\ConfigurationSystem;
use Magnesium\Application\System\TemplateRendererSystem;
use Magnesium\Repository\ArticleRepository;
use Magnesium\Repository\TagRepository;
use Magnesium\Routing\HTTP\HTTPContentType;
use Magnesium\Routing\HTTP\HTTPHeader;
use Magnesium\Routing\HTTP\HTTPRequest;
use Magnesium\Routing\HTTP\HTTPResponse;
use Magnesium\Routing\HTTP\HTTPResponseCode;
use Magnesium\Routing\Route;
use Magnesium\Utility\PageViewModelProvider;
use Magnesium\ViewModel\Data\IncludeType;
use Magnesium\ViewModel\Field\AutocompleteFieldViewModel;
use Magnesium\ViewModel\Field\HTMLEditorFieldViewModel;
use Magnesium\ViewModel\Page\NewStoryViewModel;

class NewStoryController extends AbstractController
{
    public function __construct(
        private readonly ConfigurationSystem    $configurationSystem,
        private readonly AuthenticationSystem   $authenticationSystem,
        private readonly TemplateRendererSystem $templateRendererService,
        private readonly ArticleRepository      $articleRepository,
        private readonly TagRepository          $tagRepository,
        private readonly PageViewModelProvider  $pageViewModelProvider,
    )
    {
    }

    public function handle(HTTPRequest $request, Route $matchedRoute): HTTPResponse
    {
        $vm = $this->pageViewModelProvider->forRouteWithChild(
            route: $matchedRoute,
            primaryChild: new NewStoryViewModel(
                CSRFToken: $this->authenticationSystem->CSRFToken,
                newStorySubmissionEndpoint: $this->configurationSystem->rel('/new.php'),
                tagSelectionAutocompleteField: new AutocompleteFieldViewModel(
                    itemNoun: 'Tag',
                    formElementLabel: 'Tags:',
                    formElementName: 'tags',
                    existingItems: array_column($this->tagRepository->getAll(), 'name'),
                ),
                contentHTMLField: new HTMLEditorFieldViewModel(
                    formElementLabel: 'Content:',
                    formElementName: 'content',
                ),
            ),
        );

        $vm->includesViewModel->addIncludePath('/resources/js/fields/html-editor-field.js', IncludeType::JAVASCRIPT);
        $vm->includesViewModel->addIncludePath('/resources/js/fields/autocomplete-field.js', IncludeType::JAVASCRIPT);
        $vm->includesViewModel->addIncludePath('/resources/js/form-validation.js', IncludeType::JAVASCRIPT);
        $vm->includesViewModel->addIncludePath('/resources/js/form_handlers/new-story.js', IncludeType::JAVASCRIPT);

        $rendered = $this->templateRendererService->renderViewModelsTemplate($vm);

        return new HTTPResponse(
            HTTPResponseCode::OK,
            $rendered,
            headers: [
                HTTPHeader::CONTENT_TYPE->value => HTTPContentType::HTML_UTF8->value,
            ],
        );
    }

    public function post(HTTPRequest $request): HTTPResponse
    {
        if (!isset($request->headers['X-Requested-With']) || $request->headers['X-Requested-With'] !== 'XMLHttpRequest') {
            return new HTTPResponse(HTTPResponseCode::FORBIDDEN);
        }

        if (!isset($request->postVars['csrf-token']) || !hash_equals($request->postVars['csrf-token'], $this->authenticationSystem->CSRFToken)) {
            return new HTTPResponse(HTTPResponseCode::FORBIDDEN);
        }

        $headline = $request->postVars['headline'] ?? null;
        if ($headline === null) {
            return new HTTPResponse(HTTPResponseCode::BAD_REQUEST, 'Headline is required');
        }

        $subhead = $request->postVars['subhead'] ?? null;
        if ($subhead === null) {
            return new HTTPResponse(HTTPResponseCode::BAD_REQUEST, 'Subhead is required');
        }

        $tags = $request->postVars['tags'] ?? null;
        if ($tags === null) {
            return new HTTPResponse(HTTPResponseCode::BAD_REQUEST, 'Tags is required');
        }

        // TODO: Tags properly
        $content = $request->postVars['content'] ?? null;
        if ($content === null) {
            return new HTTPResponse(HTTPResponseCode::BAD_REQUEST, 'Content is required');
        }

        $result = $this->articleRepository->insertArticle(
            headline: $headline,
            subhead: $subhead,
            content: $content,
            tags: explode(',', $tags),
            user: $this->authenticationSystem->userIfSignedIn,
        );

        if (!$result) {
            return new HTTPResponse(HTTPResponseCode::INTERNAL_SERVER_ERROR);
        }

        return new HTTPResponse(HTTPResponseCode::FOUND, headers: [HTTPHeader::LOCATION->value => '/']);
    }
}