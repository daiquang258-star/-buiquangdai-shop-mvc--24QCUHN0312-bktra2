<h3 class="mb-3">Giỏ hàng của bạn</h3>
<?php if (empty($cart)): ?>
    <div class="alert alert-secondary">Giỏ hàng trống. <a href="index.php?c=product">Tiếp tục mua sắm</a></div>
<?php else: ?>
<div class="table-responsive bg-white shadow-sm rounded">
<table class="table table-hover align-middle mb-0">
    <thead class="table-dark">
        <tr><th>Sản phẩm</th><th class="text-end">Đơn giá</th><th class="text-center">Số lượng</th>
            <th class="text-end">Thành tiền</th><th></th></tr>
    </thead>
    <tbody>
    <?php foreach ($cart as $item): ?>
        <tr>
            <td><?= htmlspecialchars($item['name']) ?></td>
            <td class="text-end"><?= number_format($item['price'], 0, ',', '.') ?> đ</td>
            <td class="text-center"><?= (int) $item['quantity'] ?></td>
            <td class="text-end"><?= number_format($item['price'] * $item['quantity'], 0, ',', '.') ?> đ</td>
            <td class="text-end">
                <form method="post" action="index.php?c=cart&a=remove"
                      onsubmit="return confirm('Xóa sản phẩm này khỏi giỏ?')">
                    <input type="hidden" name="id" value="<?= (int) $item['id'] ?>">
                    <button class="btn btn-outline-danger btn-sm">Xóa</button>
                </form>
            </td>
        </tr>
    <?php endforeach; ?>
    </tbody>
    <tfoot>
        <tr class="table-light">
            <th colspan="3" class="text-end">Tổng tiền:</th>
            <th class="text-end text-danger fs-5"><?= number_format($total, 0, ',', '.') ?> đ</th>
            <th></th>
        </tr>
    </tfoot>
</table>
</div>

<div class="card shadow-sm mt-4">
    <div class="card-header fw-bold">Thông tin đặt hàng</div>
    <div class="card-body">
        <form method="post" action="index.php?c=cart&a=checkout" class="row g-2">
            <div class="col-md-8">
                <input type="text" name="customer_name" class="form-control" placeholder="Tên khách hàng" required>
            </div>
            <div class="col-md-4 d-grid">
                <button class="btn btn-success">Đặt hàng</button>
            </div>
        </form>
    </div>
</div>
<?php endif; ?>
