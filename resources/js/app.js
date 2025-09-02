import './bootstrap';

// Invoice calculation functions
window.calculateInvoiceTotal = function() {
    let subtotal = 0;
    
    document.querySelectorAll('.invoice-item').forEach(item => {
        const quantity = parseFloat(item.querySelector('.quantity').value) || 0;
        const unitPrice = parseFloat(item.querySelector('.unit-price').value) || 0;
        const amount = quantity * unitPrice;
        
        item.querySelector('.amount').value = '₹' + amount.toFixed(2);
        subtotal += amount;
    });
    
    const taxRate = 0.10;
    const taxAmount = subtotal * taxRate;
    const total = subtotal + taxAmount;
    
    document.getElementById('subtotal').textContent = '₹' + subtotal.toFixed(2);
    document.getElementById('tax-amount').textContent = '₹' + taxAmount.toFixed(2);
    document.getElementById('total-amount').textContent = '₹' + total.toFixed(2);
};

// Status update function
window.updateInvoiceStatus = function(invoiceId, status) {
    fetch(`/invoices/${invoiceId}/status`, {
        method: 'PATCH',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
        },
        body: JSON.stringify({ status: status })
    })
    .then(response => response.json())
    .then(data => {
        if (data.success) {
            location.reload();
        }
    })
    .catch(error => {
        console.error('Error:', error);
    });
};
