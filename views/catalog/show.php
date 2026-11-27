<?php
/** @var App\Models\Product $product */
/** @var App\Models\Category|null $category */
?>
<a class="back-link" href="/catalog">← Назад в каталог</a>

<div class="product-detail">
    <span class="pill">карточка товара</span>
    <h1><?= htmlspecialchars($product->name, ENT_QUOTES, 'UTF-8') ?></h1>

    <p class="price" style="font-size:28px;font-weight:800;margin:12px 0;">
        <?= htmlspecialchars($product->formattedPrice(), ENT_QUOTES, 'UTF-8') ?>
    </p>

    <table class="table" style="max-width:420px;margin-top:20px;">
        <tr>
            <th>ID</th>
            <td><?= (int) $product->id ?></td>
        </tr>
        <tr>
            <th>Категория</th>
            <td>
                <?php if ($category !== null): ?>
                    <?= htmlspecialchars($category->name, ENT_QUOTES, 'UTF-8') ?>
                    (id <?= (int) $category->id ?>)
                <?php else: ?>
                    #<?= (int) $product->categoryId ?>
                <?php endif; ?>
            </td>
        </tr>
        <tr>
            <th>Остаток</th>
            <td class="<?= $product->inStock() ? ($product->stock <= 3 ? 'stock-low' : 'stock-ok') : 'stock-out' ?>">
                <?= htmlspecialchars($product->stockLabel(), ENT_QUOTES, 'UTF-8') ?>
            </td>
        </tr>
    </table>

    <p style="margin-top:24px;">
        <a class="btn" href="/catalog">Вернуться к списку</a>
    </p>
</div>
