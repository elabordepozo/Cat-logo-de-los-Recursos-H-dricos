// Optimización de imágenes

// Lazy loading para imágenes
document.addEventListener('DOMContentLoaded', function() {
    // Función para cargar imágenes cuando sean visibles
    function lazyLoadImages() {
        const lazyImages = document.querySelectorAll('img[data-src]');
        
        if ('IntersectionObserver' in window) {
            const imageObserver = new IntersectionObserver(function(entries, observer) {
                entries.forEach(function(entry) {
                    if (entry.isIntersecting) {
                        const img = entry.target;
                        img.src = img.dataset.src;
                        
                        if (img.dataset.srcset) {
                            img.srcset = img.dataset.srcset;
                        }
                        
                        img.classList.add('loaded');
                        imageObserver.unobserve(img);
                    }
                });
            });
            
            lazyImages.forEach(function(img) {
                imageObserver.observe(img);
                img.classList.add('lazy-image');
            });
        } else {
            // Fallback para navegadores que no soportan IntersectionObserver
            lazyImages.forEach(function(img) {
                img.src = img.dataset.src;
                if (img.dataset.srcset) {
                    img.srcset = img.dataset.srcset;
                }
                img.classList.remove('lazy-image');
            });
        }
    }
    
    // Iniciar lazy loading
    setTimeout(lazyLoadImages, 1);
    
    // Optimizar imágenes de fondo
    const bgElements = document.querySelectorAll('[data-bg]');
    
    if ('IntersectionObserver' in window) {
        const bgObserver = new IntersectionObserver(function(entries, observer) {
            entries.forEach(function(entry) {
                if (entry.isIntersecting) {
                    const element = entry.target;
                    const bg = element.getAttribute('data-bg');
                    const bg2x = element.getAttribute('data-bg-2x') || bg;
                    
                    element.style.setProperty('--bg-image', `url(${bg})`);
                    element.style.setProperty('--bg-image-2x', `url(${bg2x})`);
                    element.classList.add('bg-image');
                    
                    bgObserver.unobserve(element);
                }
            });
        });
        
        bgElements.forEach(function(element) {
            bgObserver.observe(element);
        });
    } else {
        // Fallback para navegadores que no soportan IntersectionObserver
        bgElements.forEach(function(element) {
            const bg = element.getAttribute('data-bg');
            const bg2x = element.getAttribute('data-bg-2x') || bg;
            
            element.style.setProperty('--bg-image', `url(${bg})`);
            element.style.setProperty('--bg-image-2x', `url(${bg2x})`);
            element.classList.add('bg-image');
        });
    }
    
    // Detectar si estamos en un dispositivo móvil
    const isMobile = /Android|webOS|iPhone|iPad|iPod|BlackBerry|IEMobile|Opera Mini/i.test(navigator.userAgent);
    
    // Añadir clase al body para estilos específicos de dispositivo
    if (isMobile) {
        document.body.classList.add('is-mobile-device');
    } else {
        document.body.classList.add('is-desktop-device');
    }
});