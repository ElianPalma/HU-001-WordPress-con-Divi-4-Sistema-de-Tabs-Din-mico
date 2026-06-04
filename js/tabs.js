document.addEventListener('DOMContentLoaded', function() {
    // Usamos delegación de eventos para mayor rendimiento
    document.addEventListener('click', function (e) {
        const link = e.target.closest('.tab-link');
        if (!link) return;

        e.preventDefault();

        const container = link.closest('.tabs-container');
        if (!container) return;

        const tabLinks = container.querySelectorAll('.tab-link');
        const tabPanels = container.querySelectorAll('.tab-panel');

        // Remover estados activos de todos los elementos
        tabLinks.forEach(item => item.classList.remove('active-tab'));
        tabPanels.forEach(panel => panel.classList.remove('active-panel'));

        // Añadir estado activo a la pestaña clicada
        link.classList.add('active-tab');

        // Añadir estado activo (y lanzar la animación CSS) al panel correspondiente
        const targetTabId = link.getAttribute('data-tab');
        const targetPanel = container.querySelector('#' + targetTabId);

        if (targetPanel) {
            targetPanel.classList.add('active-panel');
        }
    });
});