<?php

declare(strict_types=1);

namespace App;

use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

/**
 * Noyau de l'application Symfony.
 *
 * C'est le point d'entrée appelé par public/index.php : il charge les bundles,
 * la configuration (config/) et les routes. Le MicroKernelTrait fournit tout le
 * comportement par défaut, il n'y a donc rien à ajouter ici.
 */
class Kernel extends BaseKernel
{
    use MicroKernelTrait;
}
