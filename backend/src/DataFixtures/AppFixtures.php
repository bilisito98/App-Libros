<?php

namespace App\DataFixtures;

use App\Entity\Book;
use App\Entity\Review;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // libros y reseñas (3 libros + 6 reseñas)
        $book1 = (new Book())
            ->setTitle('El Arte de Programar')
            ->setAuthor('Donald Knuth')
            ->setPublishedYear(1968);

        $book2 = (new Book())
            ->setTitle('Clean Code')
            ->setAuthor('Robert C. Martin')
            ->setPublishedYear(2008);

        $book3 = (new Book())
            ->setTitle('Refactoring')
            ->setAuthor('Martin Fowler')
            ->setPublishedYear(1999);

        $manager->persist($book1);
        $manager->persist($book2);
        $manager->persist($book3);

        $reviews = [
            [$book1, 5, 'Una obra fundamental para programadores.'],
            [$book1, 4, 'Muy técnico, pero imprescindible.'],
            [$book2, 5, 'Excelente guía de buenas prácticas.'],
            [$book2, 3, 'Algunos ejemplos están desactualizados.'],
            [$book3, 4, 'Muy útil para mejorar código existente.'],
            [$book3, 5, 'Un clásico indispensable.'],
        ];

        foreach ($reviews as [$book, $rating, $comment]) {
            $review = (new Review())
                ->setBook($book)
                ->setRating($rating)
                ->setComment($comment);
            $manager->persist($review);
        }

        $manager->flush();
    }
}
