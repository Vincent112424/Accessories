<?= $this->extend('admin/layout') ?>

<?= $this->section('title') ?>Price History<?= $this->endSection() ?>

<?= $this->section('content') ?>
<div class="container mt-5">
    <h2>Price History for <?= esc($product['name']) ?></h2>
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Old Price</th>
                <th>New Price</th>
                <th>Date Changed</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($priceHistory)) : ?>
                <?php foreach ($priceHistory as $history) : ?>
                    <tr>
                        <td><?= esc($history['old_price']) ?></td>
                        <td><?= esc($history['new_price']) ?></td>
                        <td><?= esc($history['changed_at']) ?></td>
                    </tr>
                <?php endforeach; ?>
            <?php else : ?>
                <tr>
                    <td colspan="3">No price history found for this product.</td>
                </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <a href="<?= site_url('admin/products') ?>" class="btn btn-primary">Back to Products</a>
</div>
<?= $this->endSection() ?>