<h3 class="mb-3">Danh sách sản phẩm</h3>
<div class="row g-3">
<?php foreach ($products as $p): ?>
    <div class="col-md-6 col-lg-3">
        <div class="card h-100 shadow-sm">
            <div class="card-body d-flex flex-column">
                <h5 class="card-title"><?= htmlspecialchars($p['name']) ?></h5>
                <p class="text-danger fw-bold mb-1"><?= number_format($p['price'], 0, ',', '.') ?> đ</p>
                <p class="text-muted small">Còn lại: <?= (int) $p['quantity'] ?></p>
                <form method="post" action="index.php?c=cart&a=add" class="mt-auto d-flex gap-2">
                    <input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
                    <input type="number" name="quantity" value="1" min="1" max="<?= (int) $p['quantity'] ?>"
                           class="form-control form-control-sm" style="width:70px">
                    <button class="btn btn-primary btn-sm flex-grow-1" <?= $p['quantity'] < 1 ? 'disabled' : '' ?>>
                        Thêm vào giỏ
                    </button>
                </form>
            </div>
        </div>
    </div>
<?php endforeach; ?>
</div>
