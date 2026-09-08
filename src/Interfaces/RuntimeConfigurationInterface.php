<?php

declare(strict_types=1);

namespace Lsr\Interfaces;

interface RuntimeConfigurationInterface
{
    public function isDebugMode(): bool;

}
