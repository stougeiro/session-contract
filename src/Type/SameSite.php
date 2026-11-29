<?php declare(strict_types=1);

namespace STDW\Contract\Session\Type;


/**
 * The SameSite policy of the session cookie. Values are the cookie attribute
 * keywords themselves, so an implementation can emit them without translation.
 */
enum SameSite: string
{
    case Lax = 'Lax';
    case None = 'None';
    case Strict = 'Strict';
}
