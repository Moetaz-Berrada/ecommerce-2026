<?php

namespace App\Controller;

use App\Cart\CartHandler;
use App\Repository\ProductRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class CartController extends AbstractController
{
    #[Route('/cart', name: 'app_cart')]
    public function index(CartHandler $cartHandler, ProductRepository $productRepository): Response
    {
        $cartItems = $cartHandler->getItems();
        $items     = [];
        $total     = 0;

        foreach ($cartItems as $productId => $quantity) {
            $product = $productRepository->find($productId);
            if ($product) {
                $subtotal = $product->getPrice() * $quantity;
                $total   += $subtotal;
                $items[]  = [
                    'productId'    => $product->getId(),
                    'productName'  => $product->getName(),
                    'productPrice' => $product->getPrice(),
                    'quantity'     => $quantity,
                    'subtotal'     => $subtotal,
                ];
            }
        }

        return $this->render('cart/cart.html.twig', [
            'items' => $items,
            'total' => $total,
        ]);
    }

    #[Route('/cart/remove/{productId}', name: 'app_cart_remove', methods: ['POST'])]
    public function remove(int $productId, CartHandler $cartHandler): Response
    {
        if ($this->isCsrfTokenValid('remove_cart_' . $productId, $this->container->get('request_stack')->getCurrentRequest()->request->get('_token'))) {
            $cartHandler->remove($productId);
        }

        return $this->redirectToRoute('app_cart');
    }

    #[Route('/cart/clear', name: 'app_cart_clear', methods: ['POST'])]
    public function clear(CartHandler $cartHandler): Response
    {
        if ($this->isCsrfTokenValid('clear_cart', $this->container->get('request_stack')->getCurrentRequest()->request->get('_token'))) {
            $cartHandler->clear();
        }

        return $this->redirectToRoute('app_cart');
    }
}
