// Scripts para el Catálogo de los Recursos Hidráulicos

document.addEventListener('DOMContentLoaded', function() {
    // Detectar tipo de dispositivo
    const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
    const isTablet = /iPad|Android(?=.*\bMobile\b)(?=.*\bSafari\b)/i.test(navigator.userAgent);
    
    if (isMobile) {
        document.body.classList.add('is-mobile-device');
    } else if (isTablet) {
        document.body.classList.add('is-tablet-device');
    } else {
        document.body.classList.add('is-desktop-device');
    }
    
    // Función para manejar responsive
    function handleResponsive() {
        const isMobile = window.innerWidth <= 768;
        
        // Actualizar el estado del cuerpo basado en el tamaño actual
        if (isMobile) {
            document.body.classList.add('is-mobile-device');
            document.body.classList.remove('is-desktop-device');
        } else {
            document.body.classList.remove('is-mobile-device');
            document.body.classList.add('is-desktop-device');
        }
        
        // Manejo de submenús
        const menuItems = document.querySelectorAll('.menu > li');
        
        menuItems.forEach(item => {
            const hasSubmenu = item.querySelector('.submenu');
            const link = item.querySelector('a');
            
            // Limpiar eventos antiguos
            if (link) {
                const newLink = link.cloneNode(true);
                link.parentNode.replaceChild(newLink, link);
                
                // Agregar eventos según el modo (móvil o escritorio)
                if (isMobile && hasSubmenu) {
                    newLink.addEventListener('click', function(e) {
                        e.preventDefault();
                        const submenu = this.nextElementSibling;
                        
                        // Alternar la clase active en el enlace
                        this.classList.toggle('active');
                        
                        // Cerrar otros submenús del mismo nivel
                        const parentUl = this.closest('ul');
                        parentUl.querySelectorAll(':scope > li > a').forEach(otherLink => {
                            if (otherLink !== this) {
                                otherLink.classList.remove('active');
                            }
                        });
                        parentUl.querySelectorAll(':scope > li > .submenu').forEach(otherSubmenu => {
                            if (otherSubmenu !== submenu) {
                                otherSubmenu.classList.remove('active');
                            }
                        });
                        
                        // Alternar el submenu actual
                        submenu.classList.toggle('active');
                    });
                }
            }
        });
    }
    
    // Ejecutar al cargar y cuando cambie el tamaño de la ventana
    handleResponsive();
    
    // Agregar evento de redimensión con debounce para mejor rendimiento
    let resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(handleResponsive, 250);
    });
    
    // Manejar clics en enlaces sin submenús
    document.querySelectorAll('.menu a').forEach(link => {
        if (!link.nextElementSibling || !link.nextElementSibling.classList.contains('submenu')) {
            link.addEventListener('click', function() {
                if (window.innerWidth <= 768) {
                    // Cerrar menú móvil si está abierto
                    const menu = document.querySelector('.menu');
                    if (menu && menu.classList.contains('active')) {
                        menu.classList.remove('active');
                    }
                }
            });
        }
    });
});

// Botón volver arriba
window.addEventListener('scroll', function() {
    const backToTop = document.getElementById('back-to-top');
    if (backToTop) {
        if (window.pageYOffset > 300) {
            backToTop.classList.add('visible');
        } else {
            backToTop.classList.remove('visible');
        }
    }
});

if (document.getElementById('back-to-top')) {
    document.getElementById('back-to-top').addEventListener('click', function(e) {
        e.preventDefault();
        window.scrollTo({top: 0, behavior: 'smooth'});
    });
}

// Evitar que el iframe se rompa en dispositivos móviles
window.addEventListener('load', function() {
    const mapIframes = document.querySelectorAll('iframe');
    
    // Ajustar altura de los iframes para mantener proporciones
    function adjustIframes() {
        mapIframes.forEach(iframe => {
            const container = iframe.parentElement;
            if (container && container.classList.contains('mapa')) {
                const containerWidth = container.clientWidth;
                const aspectRatio = 9/16; // Proporción estándar, ajusta según necesites
                const height = containerWidth * aspectRatio;
                iframe.style.height = `${height}px`;
            }
        });
    }
    
    // Ajustar al cargar
    adjustIframes();
    
    // Ajustar al redimensionar
    let resizeTimeout;
    window.addEventListener('resize', function() {
        clearTimeout(resizeTimeout);
        resizeTimeout = setTimeout(adjustIframes, 250);
    });
    
    // Detectar cambios de orientación en móviles para ajustar layout
    window.addEventListener('orientationchange', function() {
        // Esperar un momento para que el navegador actualice el layout
        setTimeout(function() {
            adjustIframes();
            handleResponsive();
        }, 200);
    });
});

// Mejorar la accesibilidad general
document.addEventListener('DOMContentLoaded', function() {
    // Añadir roles ARIA a elementos principales
    if (document.querySelector('header')) {
        document.querySelector('header').setAttribute('role', 'banner');
    }
    
    if (document.querySelector('nav')) {
        document.querySelector('nav').setAttribute('role', 'navigation');
    }
    
    if (document.querySelector('main')) {
        document.querySelector('main').setAttribute('role', 'main');
    }
    
    if (document.querySelector('footer')) {
        document.querySelector('footer').setAttribute('role', 'contentinfo');
    }
    
    // Mejorar accesibilidad del menú
    const menu = document.querySelector('.menu');
    if (menu) {
        menu.id = 'main-menu';
        menu.setAttribute('role', 'menu');
    }
});
