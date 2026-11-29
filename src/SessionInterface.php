<?php declare(strict_types=1);

namespace STDW\Contract\Session;


interface SessionInterface
{
    /**
     * @return void
     */
    public function start(): void;

    /**
     * @return string
     */
    public function id(): string;

    /**
     * Regenerates the session identifier, keeping the session data. This is
     * the explicit trigger; SessionConfigInterface::guardRegeneration() only
     * sets the interval for automatic regeneration.
     *
     * @return void
     */
    public function regenerate(): void;

    /**
     * @param string $key
     * @return bool
     */
    public function has(string $key): bool;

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
     * @param string $key
     * @return void
     */
    public function remove(string $key): void;

    /**
     * @return void
     */
    public function clear(): void;

    /**
     * @return void
     */
    public function destroy(): void;
}
