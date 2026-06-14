<?php
declare(strict_types=1);

namespace Magnesium\Routing\HTTP;

defined('INTERNAL') || die;

enum HTTPResponseCode: int
{
    case OK = 200;
    case FOUND = 302;
    case BAD_REQUEST = 400;
    case UNAUTHORIZED = 401;
    case FORBIDDEN = 403;
    case NOT_FOUND = 404;
    case INTERNAL_SERVER_ERROR = 500;

    public function asHeaderString(): string
    {
        $prefix = "{$_SERVER['SERVER_PROTOCOL']} $this->value ";

        return $prefix . match ($this) {
                self::OK => 'Okay',
                self::FOUND => 'Found',
                self::BAD_REQUEST => 'Bad Request',
                self::UNAUTHORIZED => 'Unauthorized',
                self::FORBIDDEN => 'Forbidden',
                self::NOT_FOUND => 'Not Found',
                self::INTERNAL_SERVER_ERROR => 'Internal Server Error',
            };
    }
}
