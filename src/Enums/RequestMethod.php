<?php

declare(strict_types=1);

namespace Lsr\Enums;

/**
 * @property string $value
 * @method static RequestMethod from(string $value)
 * @method static RequestMethod|null tryFrom(string $value)
 */
enum RequestMethod: string
{
    case GET = 'GET';
    case POST = 'POST';
    case PUT = 'PUT';
    case PATCH = 'PATCH';
    case OPTIONS = 'OPTIONS';
    case CONNECT = 'CONNECT';
    case TRACE = 'TRACE';
    case UPDATE = 'UPDATE';
    case DELETE = 'DELETE';
    case HEAD  = 'HEAD';
    case CLI = 'CLI';

}
