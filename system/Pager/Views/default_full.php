<style>
	.pagination .page-item.active .page-link {
		background-color: #6c757d !important;
		/* Warna abu-abu */
		border-color: #6c757d !important;
		color: white;
		border-radius: 0 !important;
		/* Kotak */
	}

	.pagination .page-link {
		color: #6c757d;
		/* Warna abu-abu untuk teks */
		border-radius: 0 !important;
		/* Kotak */
		border: 1px solid #6c757d;
	}

	.pagination .page-link:hover {
		background-color: #5a6268 !important;
		/* Warna abu-abu lebih gelap saat hover */
		border-color: #5a6268 !important;
		color: white;
	}
</style>

<nav aria-label="<?= lang('Pager.pageNavigation') ?>">
	<ul class="pagination justify-content-center">
		<?php if ($pager->hasPrevious()) : ?>
			<!-- Tombol First -->
			<li class="page-item">
				<a class="page-link" href="<?= $pager->getFirst() ?>" aria-label="<?= lang('Pager.first') ?>">
					<i class="fas fa-angle-double-left"></i> <?= lang('Pager.first') ?>
				</a>
			</li>
			<!-- Tombol Previous -->
			<li class="page-item">
				<a class="page-link" href="<?= $pager->getPrevious() ?>" aria-label="<?= lang('Pager.previous') ?>">
					<i class="fas fa-angle-left"></i> <?= lang('Pager.previous') ?>
				</a>
			</li>
		<?php endif ?>

		<?php foreach ($pager->links() as $link) : ?>
			<li class="page-item <?= $link['active'] ? 'active' : '' ?>">
				<a class="page-link" href="<?= $link['uri'] ?>">
					<?= $link['title'] ?>
				</a>
			</li>
		<?php endforeach ?>

		<?php if ($pager->hasNext()) : ?>
			<!-- Tombol Next -->
			<li class="page-item">
				<a class="page-link" href="<?= $pager->getNext() ?>" aria-label="<?= lang('Pager.next') ?>">
					<?= lang('Pager.next') ?> <i class="fas fa-angle-right"></i>
				</a>
			</li>
			<!-- Tombol Last -->
			<li class="page-item">
				<a class="page-link" href="<?= $pager->getLast() ?>" aria-label="<?= lang('Pager.last') ?>">
					<?= lang('Pager.last') ?> <i class="fas fa-angle-double-right"></i>
				</a>
			</li>
		<?php endif ?>
	</ul>
</nav>