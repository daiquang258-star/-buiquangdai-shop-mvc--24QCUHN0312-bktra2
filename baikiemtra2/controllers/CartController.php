<?php
class CartController extends Controller
{
    // Yêu cầu 3: hiển thị giỏ hàng + tổng tiền
    public function index(): void
    {
        $cart  = $_SESSION['cart'] ?? [];
        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }
        $this->render('cart/index', ['cart' => $cart, 'total' => $total]);
    }

    // Yêu cầu 2: thêm vào giỏ, trùng sản phẩm thì cộng dồn số lượng
    public function add(): void
    {
        $id  = (int) ($_POST['id'] ?? 0);
        $qty = max(1, (int) ($_POST['quantity'] ?? 1));
        $p   = Product::find($id);

        if (!$p) {
            $this->flash('danger', 'Sản phẩm không tồn tại.');
            $this->redirect('product');
        }

        $current = $_SESSION['cart'][$id]['quantity'] ?? 0;
        $newQty  = $current + $qty;

        if ($newQty > (int) $p['quantity']) {
            $this->flash('warning', "Chỉ còn {$p['quantity']} sản phẩm \"{$p['name']}\" trong kho.");
            $this->redirect('product');
        }

        $_SESSION['cart'][$id] = [
            'id'       => (int) $p['id'],
            'name'     => $p['name'],
            'price'    => (float) $p['price'],
            'quantity' => $newQty,
        ];
        $this->flash('success', "Đã thêm \"{$p['name']}\" vào giỏ hàng.");
        $this->redirect('cart');
    }

    // Yêu cầu 4: xóa một sản phẩm khỏi giỏ
    public function remove(): void
    {
        $id = (int) ($_POST['id'] ?? 0);
        unset($_SESSION['cart'][$id]);
        $this->flash('info', 'Đã xóa sản phẩm khỏi giỏ hàng.');
        $this->redirect('cart');
    }

    // Yêu cầu 5: đặt hàng -> lưu CSDL bằng PDO -> xóa giỏ -> thông báo
    public function checkout(): void
    {
        $cart = $_SESSION['cart'] ?? [];
        $name = trim($_POST['customer_name'] ?? '');

        if (empty($cart)) {
            $this->flash('warning', 'Giỏ hàng đang trống.');
            $this->redirect('cart');
        }
        if ($name === '') {
            $this->flash('danger', 'Vui lòng nhập tên khách hàng.');
            $this->redirect('cart');
        }

        $total = 0;
        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $orderId = Order::create($name, $total);
        unset($_SESSION['cart']);
        $this->flash('success', "Đặt hàng thành công! Mã đơn hàng #$orderId. Cảm ơn $name.");
        $this->redirect('product');
    }
}
