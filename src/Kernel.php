<?php

namespace App;

use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

/**
 * The Symfony host's kernel: it reads config/ and nothing else. The application itself
 * (src/Controller, templates/, translations/) names no framework class.
 */
class Kernel extends BaseKernel
{
    use MicroKernelTrait;
}
