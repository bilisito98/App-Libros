<?php
namespace App\Controller\Api;

use App\Repository\BookRepository;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;

class BookController extends AbstractController
{
    #[Route('/api/books', name: 'api_books_list', methods: ['GET'])]
    public function list(BookRepository $repo): JsonResponse
    {
        $rows = $repo->findAllWithAverageRating();

        $data = array_map(function($r){
            $r['average_rating'] = $r['average_rating'] !== null ? round((float)$r['average_rating'], 2) : null;
            unset($r['id']);
            return $r;
        }, $rows);

        return $this->json($data);
    }
}
