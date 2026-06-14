<?php
declare(strict_types=1);

namespace Magnesium\Routing\HTTP;

defined('INTERNAL') || die;

final readonly class HTTPRequest
{
    public string $rawPath;

    /** @var array<string> $pathSegments */
    public array $pathSegments;

    /** @var array<string, string> $queryParameters */
    public array $queryParameters;

    public HTTPMethod $method;

    /** @var array<string, string> $headers */
    public array $headers;

    /**
     * Could actually be parsed differently by PHP but our forms shouldn't be, (technically someone could inspect element or forge a request to change and crash us here ig.)
     * @var array<string, string>
     */
    public array $postVars;

    public function __construct()
    {
        // Parse out path
        $parsedURI = parse_url($_SERVER['REQUEST_URI']);
        assert(isset($parsedURI['path']), 'request without path?');
        // TODO: url-encoding?
        $this->rawPath = $parsedURI['path'];
        $this->pathSegments = array_map(
            rawurldecode(...),
            array_values(array_filter(
                explode('/', $parsedURI['path']),
                static fn($s) => $s !== '',
            )),
        );

        // Collect headers.
        $this->headers = getallheaders();

        // Parse out HTTP Method
        $method = HTTPMethod::tryFrom($_SERVER['REQUEST_METHOD']);
        assert(!is_null($method), "this mapping shouldn't fail unless there is some webserver/proxy/php weird config");
        $this->method = $method;

        // Parse out query parameters for use.
        /** @var array<string, string> $queryParameters */
        $queryParameters = [];
        if (isset($parsedURI['query']) && $rawParams = $parsedURI['query']) {
            parse_str($rawParams, $queryParameters);
        }
        // @phpstan-ignore-next-line cba dealing with parse_str's weirdness assume this for now.
        $this->queryParameters = $queryParameters;

        $this->postVars = $_POST;
    }
}