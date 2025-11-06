<?php
namespace App\DataFixtures;

use App\Entity\Category;
use App\Entity\Status;
use App\Entity\User;
use App\Entity\Ticket;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class AppFixtures extends Fixture
{
    private UserPasswordHasherInterface $passwordHasher;

    public function __construct(UserPasswordHasherInterface $passwordHasher)
    {
        $this->passwordHasher = $passwordHasher;
    }

    public function load(ObjectManager $manager)
    {
        $names = ['Incident', 'Panne', 'Évolution', 'Anomalie', 'Information'];
        $categories = [];
        foreach ($names as $n) {
            $c = new Category();
            $c->setName($n);
            $manager->persist($c);
            $categories[] = $c;
        }

        $stNames = ['Nouveau','Ouvert','Résolu','Fermé'];
        $statuses = [];
        foreach ($stNames as $s) {
            $st = new Status();
            $st->setName($s);
            $manager->persist($st);
            $statuses[] = $st;
        }

        $admin = new User();
        $admin->setEmail('admin@example.com');
        $admin->setFullName('Admin Principal');
        $admin->setRoles(['ROLE_ADMIN']);
        $admin->setPassword($this->passwordHasher->hashPassword($admin, 'adminpass'));
        $manager->persist($admin);

        $staff = new User();
        $staff->setEmail('staff@example.com');
        $staff->setFullName('Agent Support');
        $staff->setRoles(['ROLE_STAFF']);
        $staff->setPassword($this->passwordHasher->hashPassword($staff, 'staffpass'));
        $manager->persist($staff);

        for ($i = 1; $i <= 5; $i++) {
            $t = new Ticket();
            $t->setAuthorEmail("client{$i}@example.com");
            $t->setDescription("Ceci est une description d'exemple numéro {$i} avec du texte suffisant pour passer la validation.");
            $t->setCategory($categories[array_rand($categories)]);
            $t->setStatus($statuses[0]);
            $manager->persist($t);
        }

        $manager->flush();
    }
}
