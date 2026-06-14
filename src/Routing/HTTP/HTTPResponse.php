<?php
declare(strict_types=1);

namespace Magnesium\Routing\HTTP;

defined('INTERNAL') || die;

final class HTTPResponse
{
    /**
     * @param HTTPResponseCode $code
     * @param string $body
     * @param array<string, string> $headers Header to value as string
     */
    public function __construct(
        public HTTPResponseCode $code,
        public string           $body = '',
        public array            $headers = [],
    )
    {
    }

    public function output(): never
    {
        header($this->code->asHeaderString());
        if (!isset($this->headers[HTTPHeader::CONTENT_TYPE->value])) {
            $this->headers[HTTPHeader::CONTENT_TYPE->value] = HTTPContentType::PLAIN->value;
        }
        foreach ($this->headers as $headerName => $headerValue) {
            header($headerName . ': ' . $headerValue);
        }
        echo $this->body;
        exit(0);
    }
}