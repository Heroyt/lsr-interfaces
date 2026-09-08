<?php

declare(strict_types=1);
/**
 * @author Tomáš Vojík <xvojik00@stud.fit.vutbr.cz>, <vojik@wboy.cz>
 */

namespace Lsr\Interfaces;

interface ControllerInterface
{
    /**
     * Initialization function
     *
     * @param RequestInterface $request
     *
     * @version 1.0
     * @since   1.0
     */
    public function init(RequestInterface $request): void;

}
