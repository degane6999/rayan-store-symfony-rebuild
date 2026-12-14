<?php

declare(strict_types=1);

namespace App\Service;

/**
 * Utilitaires de génération d'identifiants lisibles : slugs d'URL et numéros de commande.
 */
class SluggerService
{
    /**
     * Transforme un texte en slug pour les URL (ex. « Casque Sans-Fil Été » → « casque-sans-fil-ete »).
     */
    public function slugify(string $text): string
    {
        // Supprime les accents (é → e). Si iconv échoue, on garde le texte d'origine.
        $text = iconv('UTF-8', 'ASCII//TRANSLIT', $text) ?: $text;
        $text = strtolower($text);
        // Tout ce qui n'est pas une lettre ou un chiffre devient un tiret.
        $text = preg_replace('/[^a-z0-9]+/', '-', $text) ?? '';

        return trim($text, '-');
    }

    /**
     * Génère un numéro de commande unique et lisible, ex. « CMD-20261028-A1B2C3D4 ».
     *
     * La partie aléatoire vient de random_bytes(), un générateur cryptographiquement sûr.
     */
    public function generateOrderNumber(): string
    {
        return sprintf(
            'CMD-%s-%s',
            (new \DateTimeImmutable())->format('Ymd'),
            strtoupper(substr(bin2hex(random_bytes(4)), 0, 8))
        );
    }
}
