
<li class="kt-menu__item kt-menu__item--submenu <?= strstr($getViewInput, 'cursos/') ? 'kt-menu__item--open kt-menu__item--here' : ''; ?>">
    <a href="dashboard.php?wc=cursos/home" class="kt-menu__link">
        <i class="kt-menu__link-icon flaticon2-analytics-2"></i><span class="kt-menu__link-text">Meus Cursos</span>
    </a>
</li>

<?php
if (APP_SIMULATED):
    if (SIMULATED_ENABLE_SIMULATEDS): ?>
<!--        <li class="kt-menu__item kt-menu__item--submenu --><?//= strstr($getViewInput, 'simulados/') ? 'kt-menu__item--open kt-menu__item--here' : ''; ?><!--">-->
<!--            <a href="dashboard.php?wc=simulados/home" class="kt-menu__link">-->
<!--                <i class="kt-menu__link-icon flaticon2-files-and-folders"></i><span class="kt-menu__link-text">Meus Simulados</span>-->
<!--            </a>-->
<!--        </li>-->
    <?php endif;
    
    if (SIMULATED_ENABLE_BASE): ?>
<!--        <li class="kt-menu__item kt-menu__item--submenu --><?//= strstr($getViewInput, 'base/') ? 'kt-menu__item--open kt-menu__item--here' : ''; ?><!--">-->
<!--            <a href="dashboard.php?wc=base/home" class="kt-menu__link">-->
<!--                <i class="kt-menu__link-icon flaticon2-list-2"></i><span class="kt-menu__link-text">--><?//= SIMULATED_QUESBASE_NAME ?><!--</span>-->
<!--            </a>-->
<!--        </li>-->
    <?php endif; 
endif; ?>

<!-- <li class="kt-menu__item kt-menu__item--submenu <?= strstr($getViewInput, 'pedidos/') ? 'kt-menu__item--open kt-menu__item--here' : ''; ?>">
    <a href="dashboard.php?wc=pedidos/home" class="kt-menu__link">
        <i class="kt-menu__link-icon flaticon2-shopping-cart-1"></i><span class="kt-menu__link-text">Meus Pedidos</span>
    </a>
</li> -->

<li class="kt-menu__item kt-menu__item--submenu <?= strstr($getViewInput, 'user/') ? 'kt-menu__item--open kt-menu__item--here' : ''; ?>">
    <a href="dashboard.php?wc=user/profile" class="kt-menu__link">
        <i class="kt-menu__link-icon flaticon2-user-1"></i><span class="kt-menu__link-text">Meu Perfil</span>
    </a>
</li>

<li class="kt-menu__item kt-menu__item--submenu">
    <a href="<?= BASE ?>" target='_blank' class="kt-menu__link">
        <i class="kt-menu__link-icon flaticon2-analytics-2"></i><span class="kt-menu__link-text">Visitar Site</span>
    </a>
</li>