<?php
namespace App\DataFixtures;
use App\Entity\{Category, Status, Assignee, Ticket, User};
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;
class AppFixtures extends Fixture
{
    public function __construct(private UserPasswordHasherInterface $hasher) {}
    public function load(ObjectManager $manager): void
    {
        foreach (['Incident', 'Panne', 'Evolution', 'Anomalie', 'Information'] as $name) {
            $category = new Category();
            $category->name = $name;
            $manager->persist($category);
        }
        foreach (['new' => 'Nouveau', 'open' => 'Ouvert', 'resolved' => 'Résolu', 'closed' => 'Fermé'] as $code => $name) {
            $status = new Status();
            $status->name = $name;
            $status->code = $code;
            $manager->persist($status);
            $statuses[$code] = $status;
        }
        $assignee = new Assignee();
        $assignee->name = 'Équipe technique';
        $manager->persist($assignee);
        foreach (['admin' => ['ROLE_ADMIN'], 'staff' => ['ROLE_STAFF']] as $name => $roles) {
            $user = new User();
            $user->email = $name.'@agence.test';
            $user->roles = $roles;
            $user->password = $this->hasher->hashPassword($user, 'DemoTickets2026!');
            $manager->persist($user);
        }
        foreach ($statuses as $status) {
            $ticket = new Ticket();
            $ticket->author = 'client@example.test';
            $ticket->description = 'Demande de vérification du fonctionnement du site internet.';
            $ticket->category = $category;
            $ticket->status = $status;
            $ticket->assignee = $assignee;
            $ticket->updateClosure();
            $manager->persist($ticket);
        }
        $manager->flush();
    }
}
