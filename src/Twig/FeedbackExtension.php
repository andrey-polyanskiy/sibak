<?php
namespace App\Twig;

use App\Repository\UserRepository;
use App\Entity\User;
use Twig\Attribute\AsTwigFunction;
use Twig\Extension\ExtensionInterface;

use Twig\TwigFilter;

#[ExtensionInterface]
class FeedbackExtension //extends AbstractExtension
{
    public function __construct(
        private UserRepository $userRepository
    ) {}
    
    public function getFilters(): array
    {
        return [
            new TwigFilter('my_order_user', [$this, 'getOrderUser']),
        ];
    }
    
    #[AsTwigFunction('my_feedback_email')]
    public function getUserByEmail(String $email): ? User
    {
        return $this->userRepository->findOneByEmail($email);
    }
}