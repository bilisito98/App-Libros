<?php
namespace App\Controller\Api;

use App\Entity\Review;
use App\Repository\BookRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Validator\Validator\ValidatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class ReviewController extends AbstractController
{
    #[Route('/api/reviews', name: 'api_reviews_create', methods: ['POST'])]
    public function create(
        Request $request,
        EntityManagerInterface $em,
        BookRepository $bookRepo,
        ValidatorInterface $validator
    ): JsonResponse {
        $data = json_decode($request->getContent(), true);
        if(!$data) return $this->json(['error'=>'Invalid JSON'], 400);

        $book = $bookRepo->find($data['book_id'] ?? 0);
        if(!$book) return $this->json(['errors'=>['book_id'=>'Book not found']], 400);

        $review = new Review();
        $review->setBook($book);
        $review->setRating((int)($data['rating'] ?? 0));
        $review->setComment($data['comment'] ?? '');

        $errors = $validator->validate($review);
        if(count($errors) > 0){
            $out = [];
            foreach($errors as $e) $out[$e->getPropertyPath()] = $e->getMessage();
            return $this->json(['errors'=>$out], 400);
        }

        $em->persist($review);
        $em->flush();

        return $this->json([
            'id' => $review->getId(),
            'created_at' => $review->getCreatedAt()->format(DATE_ATOM)
        ], 201);
    }
}
