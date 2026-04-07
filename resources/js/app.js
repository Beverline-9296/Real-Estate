import './bootstrap';
import Alpine from 'alpinejs';
import { BlockchainService } from './blockchain';

// Initialize Alpine.js
window.Alpine = Alpine;
Alpine.start();

// Initialize BlockchainService
window.blockchainService = new BlockchainService();

// Scroll animations
const observer = new IntersectionObserver((entries) => {
    entries.forEach(entry => {
        if (entry.isIntersecting) {
            entry.target.classList.add('active');
        }
    });
}, { threshold: 0.1 });

document.addEventListener('DOMContentLoaded', () => {
    // Initialize fade animations
    document.querySelectorAll('.fade-in').forEach(el => observer.observe(el));

    // Initialize tooltips
    document.querySelectorAll('[data-tooltip]').forEach(el => {
        el.addEventListener('mouseenter', e => {
            const tooltip = document.createElement('div');
            tooltip.className = 'absolute z-50 px-2 py-1 text-sm bg-gray-900 text-white rounded shadow-lg';
            tooltip.textContent = e.target.dataset.tooltip;
            tooltip.style.top = `${e.target.offsetTop - 30}px`;
            tooltip.style.left = `${e.target.offsetLeft + (e.target.offsetWidth / 2)}px`;
            document.body.appendChild(tooltip);
            e.target.addEventListener('mouseleave', () => tooltip.remove(), { once: true });
        });
    });

    // Handle property search form
    const searchForm = document.querySelector('#property-search');
    if (searchForm) {
        searchForm.addEventListener('submit', e => {
            e.preventDefault();
            const formData = new FormData(searchForm);
            const params = new URLSearchParams(formData);
            window.location.href = `${searchForm.action}?${params.toString()}`;
        });
    }

    // Handle blockchain interactions
    const paymentButtons = document.querySelectorAll('[data-payment]');
    paymentButtons.forEach(button => {
        button.addEventListener('click', async e => {
            e.preventDefault();
            const { orderId, amount, adminAddress } = e.target.dataset;
            
            try {
                button.disabled = true;
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
                
                const result = await window.blockchainService.createEscrow(
                    orderId,
                    adminAddress,
                    amount
                );

                if (result.success) {
                    // Store transaction hash
                    await fetch('/transactions', {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        },
                        body: JSON.stringify({
                            order_id: orderId,
                            tx_hash: result.transaction.hash,
                            amount: amount,
                            type: 'escrow'
                        })
                    });

                    window.location.reload();
                }
            } catch (error) {
                console.error('Payment error:', error);
                alert('Transaction failed. Please try again.');
            } finally {
                button.disabled = false;
                button.innerHTML = 'Pay Now';
            }
        });
    });

    // Handle document signing
    const signButtons = document.querySelectorAll('[data-sign]');
    signButtons.forEach(button => {
        button.addEventListener('click', async e => {
            e.preventDefault();
            const { orderId } = e.target.dataset;
            
            try {
                button.disabled = true;
                button.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Signing...';
                
                const result = await window.blockchainService.signAgreement(orderId);
                
                if (result.success) {
                    // Update order status
                    await fetch(`/orders/${orderId}/sign`, {
                        method: 'POST',
                        headers: {
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                        }
                    });

                    window.location.reload();
                }
            } catch (error) {
                console.error('Signing error:', error);
                alert('Signing failed. Please try again.');
            } finally {
                button.disabled = false;
                button.innerHTML = 'Sign Agreement';
            }
        });
    });
});
