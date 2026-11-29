<?php declare(strict_types=1);

namespace STDW\Contract\Session;


/**
 * Flash-message reads on top of a session. It is intentionally separate from
 * SessionInterface and not coupled to it: an implementation may use a session
 * as its backing store, but this contract only describes the flash capability.
 */
interface FlashInterface
{
    /**
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    public function get(string $key, mixed $default = null): mixed;

    /**
     * @param string $key
     * @param mixed $value
     * @return void
     */
    public function set(string $key, mixed $value): void;

    /**
     * @return void
     */
    public function clear(): void;
}
