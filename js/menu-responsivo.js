// Script depurado para el menú solo en escritorio

document.addEventListener('DOMContentLoaded', function() {
    // Marcar elementos con submenús para iconos en escritorio
    document.querySelectorAll('.menu > li').forEach(item => {
        const hasSubmenu = item.querySelector('.submenu');
        if (hasSubmenu) {
            item.classList.add('has-submenu');
            // Para submenús anidados
            item.querySelectorAll('.submenu > li').forEach(subItem => {
                const hasNestedSubmenu = subItem.querySelector('.submenu');
                if (hasNestedSubmenu) {
                    subItem.classList.add('has-submenu');
                }
            });
        }
    });
    // No se requiere más JS para el menú de escritorio
});
