<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Warehouse;
use App\Form\UserLoginType;
use App\Repository\UserRepository;
use App\Repository\WarehouseRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
use Symfony\Component\Form\Extension\Core\Type\PasswordType;

final class UserController extends AbstractController
{
    public function login(EntityManagerInterface $entityManager, UserPasswordHasherInterface $passwordHasher): Response
    {
        $user = new User();
        $form = $this->createForm(UserLoginType::class, $user);
        // $user = new User();
        // $user->setUsername('Szpinak');
        // $user->setRoles(['ADMIN', "USER"]);

        // // 2. Hashujemy hasło (To jest ten wymagany "adapter"!)
        // $hashedPassword = $passwordHasher->hashPassword($user, 'haslo123');
        // $user->setPassword($hashedPassword);

        // // 3. Tworzymy magazyn
        // $warehouse = new Warehouse();
        // $warehouse->setName('Wodzisław Eko Okna');

        // // 4. Łączymy ich (Doctrine sam ogarnie tabelę pośrednią ManyToMany)
        // $user->addWarehouse($warehouse);

        // // 5. Persistujemy oba obiekty
        // $entityManager->persist($user);
        // $entityManager->persist($warehouse);

        // // 6. Jeden flush na koniec – zapisuje wszystko: Usera, Warehouse i relację
        // $entityManager->flush();

        return $this->render('user/login.html.twig', ['message' => 'Użytkownik i magazyn stworzeni, relacja nawiązana!', 'form' => $form,]);
    }

    public function panel(): Response
    {
        return $this->render('user/panel.html.twig', []);
    }
}
