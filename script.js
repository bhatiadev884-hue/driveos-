document.addEventListener('DOMContentLoaded', () => {
    // Sidebar Mobile Toggle
    const sidebar = document.getElementById('sidebar');
    const toggleBtn = document.querySelector('.mobile-nav button');
    
    if (toggleBtn && sidebar) {
        toggleBtn.addEventListener('click', (e) => {
            e.stopPropagation();
            sidebar.classList.toggle('show');
        });

        // Close sidebar when clicking outside on mobile
        document.addEventListener('click', (e) => {
            if (window.innerWidth < 992 && sidebar.classList.contains('show')) {
                if (!sidebar.contains(e.target) && !toggleBtn.contains(e.target)) {
                    sidebar.classList.remove('show');
                }
            }
        });
    }

    // Active Link Highlighting (if not handled by PHP)
    const currentPath = window.location.pathname;
    const sidebarLinks = document.querySelectorAll('.sidebar-link');
    sidebarLinks.forEach(link => {
        if (link.getAttribute('href').includes(currentPath) && currentPath !== '/') {
            link.classList.add('active');
        }
    });

    // Tooltips
    const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]');
    const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl));

    // Price Calculator based on exact hours
    const startDateInput = document.getElementById('start_date');
    const startTimeInput = document.getElementById('start_time');
    const endDateInput = document.getElementById('end_date');
    const endTimeInput = document.getElementById('end_time');
    const rentPerHourInput = document.getElementById('rent_per_hour');
    const totalPriceDisplay = document.getElementById('total_price_display');
    const totalPriceInput = document.getElementById('total_price');

    if (startDateInput && startTimeInput && endDateInput && endTimeInput && rentPerHourInput && totalPriceDisplay) {
        function calculatePrice() {
            if (startDateInput.value && startTimeInput.value && endDateInput.value && endTimeInput.value) {
                const startVal = startDateInput.value + 'T' + startTimeInput.value;
                const endVal = endDateInput.value + 'T' + endTimeInput.value;
                const start = new Date(startVal);
                const end = new Date(endVal);
                const rate = parseFloat(rentPerHourInput.value) || 0;
                
                if (!isNaN(start) && !isNaN(end) && end > start) {
                    const diffMs = end - start;
                    const hours = Math.ceil(diffMs / (1000 * 60 * 60));
                    if (hours > 0) {
                        const total = (hours * rate).toFixed(0);
                        totalPriceDisplay.textContent = '₹' + parseInt(total).toLocaleString('en-IN');
                        if (totalPriceInput) totalPriceInput.value = total;
                        return;
                    }
                }
            }
            totalPriceDisplay.textContent = '₹0';
        }

        [startDateInput, startTimeInput, endDateInput, endTimeInput].forEach(el => {
            el.addEventListener('change', calculatePrice);
        });
    }
});
