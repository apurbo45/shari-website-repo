document.addEventListener('DOMContentLoaded', function() {
    // Product Image Zoom (Simple implementation)
    const zoomContainer = document.querySelector('.zoom-container');
    if (zoomContainer) {
        const img = zoomContainer.querySelector('img');
        zoomContainer.addEventListener('mousemove', (e) => {
            const { left, top, width, height } = zoomContainer.getBoundingClientRect();
            const x = ((e.pageX - left) / width) * 100;
            const y = ((e.pageY - top) / height) * 100;
            img.style.transformOrigin = `${x}% ${y}%`;
        });
    }

    // Add to Cart Ajax (Conceptual)
    const addToCartButtons = document.querySelectorAll('.add-to-cart-btn');
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const productId = this.dataset.productId;
            // You can implement AJAX here to add to cart without refresh
            // For now, we'll let the form submission handle it or redirect
        });
    });
});
