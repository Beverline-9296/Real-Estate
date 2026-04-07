import { BlockchainService } from './blockchain';

document.addEventListener('DOMContentLoaded', () => {
    // Initialize payment buttons
    setupPaymentButtons();
});

function setupPaymentButtons() {
    const payButtons = document.querySelectorAll('.pay-now-btn');
    
    payButtons.forEach(button => {
        button.addEventListener('click', async (e) => {
            e.preventDefault();
            
            const orderId = button.getAttribute('data-order-id');
            const amount = button.getAttribute('data-amount');
            const adminAddress = button.getAttribute('data-admin-address');
            
            try {
                // Show loading state
                button.disabled = true;
                button.textContent = 'Processing...';
                
                // Open MetaMask extension first
                window.open('chrome-extension://nkbihfbeogaeaoehlefnkodbefgpgknn/home.html#unlock', '_blank');

                // Small delay to allow MetaMask to open
                await new Promise(resolve => setTimeout(resolve, 500));
                
                // Initialize blockchain service
                const blockchainService = new BlockchainService();
                await blockchainService.initialize();
                
                // Create escrow and pay using MetaMask
                const result = await blockchainService.createEscrow(
                    orderId,
                    adminAddress,
                    amount
                );
                
                if (result.success) {
                    // Submit the form to update backend
                    const form = document.getElementById(`payment-form-${orderId}`);
                    const txHashInput = document.createElement('input');
                    txHashInput.type = 'hidden';
                    txHashInput.name = 'transaction_hash';
                    txHashInput.value = result.transaction.hash;
                    form.appendChild(txHashInput);
                    form.submit();
                }
            } catch (error) {
                console.error('Payment error:', error);
                button.disabled = false;
                button.textContent = 'Pay Now';
                
                if (error.message.includes('MetaMask')) {
                    alert(error.message);
                } else {
                    alert('Payment failed. Please try again.');
                }
            }
        });
    });
} 