<?php

namespace App\Controller;

use App\Cart\CartHandler;
use App\Form\AddToCartFormType;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProductController extends AbstractController
{
    #[Route('/product/{id}', name: 'app_product_details')]
    public function details(int $id, ProductRepository $productRepository, Request $request, CartHandler $cartHandler): Response
    {
        $product = $productRepository->find($id);

        if (!$product) {
            throw $this->createNotFoundException('Produit introuvable.');
        }

        $form = $this->createForm(AddToCartFormType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $quantity = $form->get('quantity')->getData();
            $cartHandler->add($product->getId(), $quantity);

            return $this->redirectToRoute('app_cart');
        }

        return $this->render('product/product_details.html.twig', [
            'product' => $product,
            'form'    => $form,
        ]);
    }
}
