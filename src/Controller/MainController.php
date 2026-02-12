<?php 
namespace App\Controller;

use App\Entity\{User, Feedback};
use App\Form\{RegistrationType, FeedbackType};
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\{Request, JsonResponse};
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Component\HttpFoundation\Response;

class MainController extends AbstractController {
    #[Route('/', name: 'home')]
    public function index(EntityManagerInterface $em): Response {
        $users = $em->getRepository(User::class)->findBy([], ['id' => 'DESC'], 5);
        $feedbacks = $em->getRepository(Feedback::class)->findBy([], ['id' => 'DESC'], 5);
        $regForm = $this->createForm(RegistrationType::class);
        $feedbackForm = $this->createForm(FeedbackType::class);
        return $this->render('index.html.twig', compact('regForm', 'feedbackForm', 'users', 'feedbacks'));
    }

    #[Route('/register', name: 'register', methods: ['POST'])]
    public function register(Request $request, EntityManagerInterface $em, UserPasswordHasherInterface $hasher, ValidatorInterface $validator): JsonResponse {
        $user = new User();
        $form = $this->createForm(RegistrationType::class, $user);
        $form->handleRequest($request);
        
        if (!$form->isSubmitted() || !$form->isValid()) {
            return new JsonResponse(['errors' => (string) $form->getErrors(true)], 400);
        }
        
        $plainPassword = $form->get('plainPassword')->getData();
        $user->setPassword($hasher->hashPassword($user, $plainPassword));
        $em->persist($user);
        $em->flush();
        
        return new JsonResponse(['success' => true, 'user' => ['name' => $user->getName(), 'email' => $user->getEmail(), 'phone' => $user->getPhone()]]);
    }

    #[Route('/feedback', name: 'feedback', methods: ['POST'])]
    public function feedback(Request $request, EntityManagerInterface $em): JsonResponse {
        $feedback = new Feedback();
        $form = $this->createForm(FeedbackType::class, $feedback);
        $form->handleRequest($request);
        
        if (!$form->isSubmitted() || !$form->isValid()) {
            return new JsonResponse(['errors' => (string) $form->getErrors(true)], 400);
        }
        
        if ($user = $this->getUser()) {
            $feedback->setUser($user);
            $displayName = $user->getName();
        } else {
            $displayName = $feedback->getEmail();
        }
        $feedback->setEmail($displayName);
        $em->persist($feedback);
        $em->flush();
        
        return new JsonResponse(['success' => true, 'feedback' => ['name' => $displayName, 'message' => $feedback->getMessage()]]);
    }
}
