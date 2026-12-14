<?php

declare(strict_types=1);

namespace App\Entity;

use App\Repository\UserRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\PasswordAuthenticatedUserInterface;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * Compte utilisateur (table « user »).
 *
 * Implémente les interfaces de sécurité de Symfony : l'email sert d'identifiant
 * de connexion et le mot de passe est stocké haché (jamais en clair).
 */
#[ORM\Entity(repositoryClass: UserRepository::class)]
#[ORM\Table(name: '`user`')]
#[ORM\UniqueConstraint(name: 'uniq_user_email', columns: ['email'])]
class User implements UserInterface, PasswordAuthenticatedUserInterface
{
    // Rôles : client (par défaut), vendeur (gère le catalogue), administrateur.
    public const ROLE_USER = 'ROLE_USER';
    public const ROLE_SELLER = 'ROLE_SELLER';
    public const ROLE_ADMIN = 'ROLE_ADMIN';

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    /**
     * Adresse email, normalisée en minuscules ; unique (voir UniqueConstraint).
     */
    #[ORM\Column(length: 180)]
    private string $email;

    /** @var list<string> */
    #[ORM\Column]
    private array $roles = [];

    /**
     * Mot de passe haché par le PasswordHasher de Symfony.
     */
    #[ORM\Column]
    private string $password;

    #[ORM\Column(length: 100)]
    private string $firstName;

    #[ORM\Column(length: 100)]
    private string $lastName;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $createdAt;

    /**
     * Vrai si le compte a été supprimé et ses données personnelles effacées (RGPD).
     */
    #[ORM\Column(type: Types::BOOLEAN)]
    private bool $anonymized = false;

    public function __construct(string $email, string $firstName, string $lastName)
    {
        $this->email = strtolower(trim($email));
        $this->firstName = $firstName;
        $this->lastName = $lastName;
        $this->createdAt = new \DateTimeImmutable();
        $this->roles = [self::ROLE_USER];
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getEmail(): string
    {
        return $this->email;
    }

    /**
     * Identifiant utilisé par Symfony Security pour retrouver l'utilisateur : son email.
     */
    public function getUserIdentifier(): string
    {
        if ('' === $this->email) {
            throw new \LogicException('User has no identifier (empty email).');
        }

        return $this->email;
    }

    /**
     * Rôles de l'utilisateur ; ROLE_USER est toujours ajouté pour garantir l'accès de base.
     *
     * @return list<string>
     */
    public function getRoles(): array
    {
        $roles = $this->roles;
        $roles[] = self::ROLE_USER;

        return array_values(array_unique($roles));
    }

    /** @param list<string> $roles */
    public function setRoles(array $roles): static
    {
        $this->roles = $roles;

        return $this;
    }

    public function getPassword(): string
    {
        return $this->password;
    }

    /**
     * Attend un mot de passe DÉJÀ haché, jamais le mot de passe en clair.
     */
    public function setPassword(string $hashedPassword): static
    {
        $this->password = $hashedPassword;

        return $this;
    }

    /**
     * Aucune donnée sensible temporaire (ex. mot de passe en clair) n'est conservée sur l'objet : rien à effacer.
     */
    public function eraseCredentials(): void
    {
    }

    public function getFirstName(): string
    {
        return $this->firstName;
    }

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function getFullName(): string
    {
        return trim($this->firstName.' '.$this->lastName);
    }

    public function getCreatedAt(): \DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function isAnonymized(): bool
    {
        return $this->anonymized;
    }

    /**
     * RGPD: irreversibly scrub personal data while keeping the row (and its
     * relation to past Orders) for accounting-law retention requirements.
     */
    public function anonymize(): void
    {
        $this->email = sprintf('deleted-user-%d@anonymized.invalid', $this->id ?? random_int(100000, 999999));
        $this->firstName = 'Utilisateur';
        $this->lastName = 'Supprimé';
        $this->password = bin2hex(random_bytes(32));
        $this->anonymized = true;
    }
}
