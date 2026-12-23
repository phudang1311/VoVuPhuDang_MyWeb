<?php $currentPage = $_GET["page"] ?? "dashboard"; ?>
<div class="list-group list-group-flush">
    <a href="index.php?page=dashboard"
       class="list-group-item list-group-item-action <?= $currentPage === 'dashboard' ? 'active' : '' ?>">
        Tổng quan
    </a>
    <a href="index.php?page=category"
       class="list-group-item list-group-item-action <?= $currentPage === 'category' ? 'active' : '' ?>">
        Quản lý danh mục
    </a>
    <a href="index.php?page=brand"
       class="list-group-item list-group-item-action <?= $currentPage === 'brand' ? 'active' : '' ?>">
        Quản lý thương hiệu
    </a>
    <a href="index.php?page=product"
       class="list-group-item list-group-item-action <?= $currentPage === 'product' ? 'active' : '' ?>">
        Quản lý sản phẩm
    </a>
    <a href="index.php?page=user"
       class="list-group-item list-group-item-action <?= $currentPage === 'user' ? 'active' : '' ?>">
        Quản lý người dùng
    </a>
</div>
