// Script para mejorar la experiencia en dispositivos móviles

document.addEventListener('DOMContentLoaded', function() {
    // Función para comprobar si un elemento está en la pantalla
    function isElementInViewport(el) {
        const rect = el.getBoundingClientRect();
        return (
            rect.top >= 0 &&
            rect.left >= 0 &&
            rect.bottom <= (window.innerHeight || document.documentElement.clientHeight) &&
            rect.right <= (window.innerWidth || document.documentElement.clientWidth)
        );
    }
    
    // Optimizar el comportamiento en táctil para submenús
    document.querySelectorAll('.has-submenu > a').forEach(link => {
        // Primera pulsación abre el menú, segunda navega en táctil
        let touchCount = 0;
        
        link.addEventListener('touchend', function(e) {
            // Solo en modo escritorio
            if (window.innerWidth > 1024) {
                touchCount++;
                
                if (touchCount === 1) {
                    e.preventDefault();
                    // Reset después de 3 segundos
                    setTimeout(() => {
                        touchCount = 0;
                    }, 3000);
                }
            }
        });
    });
    
    // Mejorar la accesibilidad a los submenús cuando se usan teclados
    document.querySelectorAll('.has-submenu').forEach(item => {
        item.addEventListener('keydown', function(e) {
            if (e.key === 'Enter' || e.key === ' ') {
                if (window.innerWidth > 1024) {
                    const link = this.querySelector('a');
                    const submenu = this.querySelector('.submenu');
                    
                    if (link && submenu) {
                        e.preventDefault();
                        submenu.style.opacity = '1';
                        submenu.style.visibility = 'visible';
                        
                        // Enfocar el primer elemento del submenú
                        const firstSubLink = submenu.querySelector('a');
                        if (firstSubLink) {
                            firstSubLink.focus();
                        }
                    }
                }
            }
        });
    });
    
    // Ajustar la dirección de apertura de los submenús si no caben en la pantalla
    function adjustSubmenuDirection() {
        if (window.innerWidth <= 1024) return; // Solo en desktop
        
        document.querySelectorAll('.submenu').forEach(submenu => {
            submenu.style.left = ''; // Reset
            submenu.style.right = '';
            
            // En hover o focus, verificar si el submenú se sale de la pantalla
            const showSubmenu = function() {
                const rect = submenu.getBoundingClientRect();
                if (rect.right > window.innerWidth) {
                    // Si es un submenú de nivel superior
                    const isTopLevel = submenu.parentElement.parentElement.classList.contains('menu');
                    
                    if (isTopLevel) {
                        submenu.style.left = 'auto';
                        submenu.style.right = '0';
                    } else {
                        // Si es un submenu anidado, abrir a la izquierda
                        submenu.style.left = 'auto';
                        submenu.style.right = '100%';
                    }
                }
            };
            
            submenu.parentElement.addEventListener('mouseenter', showSubmenu);
            submenu.parentElement.addEventListener('focusin', showSubmenu);
        });
    }
    
    // Llamar inicialmente y al redimensionar
    adjustSubmenuDirection();
    window.addEventListener('resize', adjustSubmenuDirection);
    
    // Detectar sistema operativo para ajustes específicos
    const isIOS = /iPad|iPhone|iPod/.test(navigator.userAgent) && !window.MSStream;
    const isAndroid = /Android/.test(navigator.userAgent);
    
    if (isIOS) {
        document.body.classList.add('ios-device');
    } else if (isAndroid) {
        document.body.classList.add('android-device');
    }
});
