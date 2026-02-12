<?php
namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Validator\Constraints as Assert;
use Symfony\Component\Security\Core\User\{UserInterface,PasswordAuthenticatedUserInterface};

#[ORM\Entity]
#[UniqueEntity(
    fields: ['email'],
    message: 'Пользователь с таким емейлом уже зарегистрирован.'
)]
class User implements UserInterface, PasswordAuthenticatedUserInterface {
    #[ORM\Id, ORM\GeneratedValue, ORM\Column]
    private ?int $id = null;
    
    #[ORM\Column(length: 255)]
    #[Assert\NotBlank(message: 'Поле имя не должно быть пустым.'), Assert\Length(min: 2)]
    private ?string $name = null;
    
    #[ORM\Column(length: 255, unique: true)]
    #[Assert\Email, Assert\NotBlank(message: 'Поле емейл не должно быть пустым.')]
    private ?string $email = null;
    
    #[ORM\Column(length: 20)]
    #[Assert\Regex(pattern: '/^[+]?[0-9\s\-\(\)]{10,20}$/')]
    private ?string $phone = null;
    
    #[ORM\Column(length: 255)]
    private ?string $password = null;

    public function getId(): ?int { return $this->id; }
    public function getName(): ?string { return $this->name; }
    public function setName(string $name): self { $this->name = $name; return $this; }
    public function getEmail(): ?string { return $this->email; }
    public function setEmail(string $email): self { $this->email = $email; return $this; }
    public function getPhone(): ?string { return $this->phone; }
    public function setPhone(string $phone): self { $this->phone = $phone; return $this; }
    public function getPassword(): ?string { return $this->password; }
    public function setPassword(string $password): self { $this->password = $password; return $this; }
    
    public function getRoles(): array { return ['ROLE_USER']; }
    public function getUserIdentifier(): string { return $this->email; }
    public function eraseCredentials() {}
}
