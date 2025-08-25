// Set minimum date to today for the date picker
document.addEventListener('DOMContentLoaded', function() {
    const today = new Date().toISOString().split('T')[0];
    document.getElementById('date').setAttribute('min', today);
    
    // Pre-select service if coming from a service card
    const urlParams = new URLSearchParams(window.location.search);
    const service = urlParams.get('service');
    if (service) {
        document.getElementById('service').value = service;
    }
    
    // Add click event to service booking buttons
    document.querySelectorAll('[data-service]').forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const serviceName = this.getAttribute('data-service');
            const serviceSelect = document.getElementById('service');
            
            for (let i = 0; i < serviceSelect.options.length; i++) {
                if (serviceSelect.options[i].text.includes(serviceName)) {
                    serviceSelect.selectedIndex = i;
                    break;
                }
            }
            
            document.getElementById('booking').scrollIntoView({
                behavior: 'smooth'
            });
        });
    });
    
    // Show alerts if they exist
    setTimeout(() => {
        const alerts = document.querySelectorAll('.alert');
        alerts.forEach(alert => {
            alert.style.display = 'none';
        });
    }, 5000);
});