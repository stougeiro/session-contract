<?php declare(strict_types=1);

namespace STDW\Contract\Session;

use STDW\Contract\Session\Type\SameSite;


interface SessionConfigInterface
{
    /**
     * @return string
     */
    public function handler(): string;

    /**
     * @return string
     */
    public function name(): string;

    /**
     * @return string
     */
    public function storage(): string;

    /**
     * @return int
     */
    public function cookieLifetime(): int;

    /**
     * @return SameSite
     */
    public function cookieSameSite(): SameSite;

    /**
     * @return int
     */
    public function gcMaxLifetime(): int;

    /**
     * @return int
     */
    public function gcProbability(): int;

    /**
     * @return int
     */
    public function gcDivisor(): int;

    /**
     * Interval, in seconds, for the automatic session-id regeneration policy.
     * It does not expose a capability; SessionInterface::regenerate() is the
     * explicit trigger.
     *
     * @return int
     */
    public function guardRegeneration(): int;

    /**
     * @return array<string, mixed>
     */
    public function extra(): array;
}
