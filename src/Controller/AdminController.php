<?php

namespace App\Controller;

use App\Entity\User;
use App\Form\AdminCreateUserType;
use App\Repository\UserRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\Form\Extension\Core\Type\ChoiceType;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;
use Symfony\Component\Form\Extension\Core\Type\RepeatedType;

final class AdminController extends AbstractController
{
    public function login(): Response
    {
        return $this->render('admin/login.html.twig', []);
    }

    public function panel(): Response
    {
        return $this->render('admin/panel.html.twig', []);
    }

    public function registerUser(UserRepository $user): Response
    {
        $user = new User();
        $form = $this->createForm(AdminCreateUserType::class, $user);

        return $this->render('admin/registerUser.html.twig', ["form" => $form]);
    }
}
