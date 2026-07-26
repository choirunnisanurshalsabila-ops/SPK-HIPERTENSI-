<?php if ($pager->getPageCount() > 1): ?>
<nav aria-label="Page navigation">
    <ul class="pagination justify-content-center">

        <!-- Tombol Prev -->
        <?php if ($pager->hasPreviousPage()): ?>
            <li class="page-item">
                <a class="page-link rounded-pill px-3" href="<?= $pager->getPreviousPage() ?>" aria-label="Previous">
                    &laquo; Prev
                </a>
            </li>
        <?php else: ?>
            <li class="page-item disabled">
                <span class="page-link rounded-pill px-3">&laquo; Prev</span>
            </li>
        <?php endif; ?>

        <!-- Nomor Halaman -->
        <?php foreach ($pager->links() as $link): ?>
            <li class="page-item <?= $link['active'] ? 'active' : '' ?>">
                <a class="page-link rounded-pill mx-1 px-3 <?= $link['active'] ? 'text-white bg-primary border-primary' : '' ?>"
                   href="<?= $link['uri'] ?>">
                    <?= $link['title'] ?>
                </a>
            </li>
        <?php endforeach; ?>

        <!-- Tombol Next -->
        <?php if ($pager->hasNextPage()): ?>
            <li class="page-item">
                <a class="page-link rounded-pill px-3" href="<?= $pager->getNextPage() ?>" aria-label="Next">
                    Next &raquo;
                </a>
            </li>
        <?php else: ?>
            <li class="page-item disabled">
                <span class="page-link rounded-pill px-3">Next &raquo;</span>
            </li>
        <?php endif; ?>
    </ul>
</nav>
<?php endif; ?>
