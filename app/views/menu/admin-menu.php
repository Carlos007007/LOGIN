<li class="nav-item">
    <a class="nav-link <?php if ($url[0] == "admin-new") {
        echo "active";
    } ?>" href="
        <?php echo APP_URL; ?>admin-new/"><i class="fas fa-plus fa-fw"></i>
        &nbsp; Nuevo usuario
    </a>
</li>

<li class="nav-item">
    <a class="nav-link <?php if ($url[0] == "admin-list") {
        echo "active";
    } ?>" href="
        <?php echo APP_URL; ?>admin-list/"><i class="fas fa-clipboard-list fa-fw"></i>
        &nbsp; Lista de usuarios
    </a>
</li>