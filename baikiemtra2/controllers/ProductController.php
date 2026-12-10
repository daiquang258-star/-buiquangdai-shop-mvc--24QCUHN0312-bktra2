<?php
class ProductController extends Controller
{
    public function index(): void
    {
        $this->render('products/index', ['products' => Product::all()]);
    }
}
