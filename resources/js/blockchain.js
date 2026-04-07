import { ethers } from 'ethers';
import RealEstateEscrowABI from './RealEstateEscrowABI.json';

export class BlockchainService {
    constructor() {
        this.contractAddress = import.meta.env.VITE_CONTRACT_ADDRESS;
        this.provider = null;
        this.signer = null;
        this.contract = null;
    }

    async initialize() {
        try {
            if (typeof window.ethereum === 'undefined') {
                throw new Error('MetaMask is not installed. Please install MetaMask to use this feature.');
            }

            // Open MetaMask extension
            window.open('chrome-extension://nkbihfbeogaeaoehlefnkodbefgpgknn/home.html#unlock', '_blank');

            // Request account access
            try {
                await window.ethereum.request({ method: 'eth_requestAccounts' });
            } catch (error) {
                if (error.code === 4001) {
                    throw new Error('Please connect your MetaMask wallet to continue.');
                }
                throw error;
            }

            this.provider = new ethers.BrowserProvider(window.ethereum);
            this.signer = await this.provider.getSigner();
            this.contract = new ethers.Contract(
                this.contractAddress,
                RealEstateEscrowABI,
                this.signer
            );

            // Listen for account changes
            window.ethereum.on('accountsChanged', () => {
                window.location.reload();
            });

            // Listen for network changes
            window.ethereum.on('chainChanged', () => {
                window.location.reload();
            });

            return true;
        } catch (error) {
            console.error('Blockchain initialization error:', error);
            if (error.message.includes('MetaMask')) {
                alert(error.message);
            } else {
                alert('Failed to initialize blockchain connection. Please try again.');
            }
            throw error;
        }
    }

    async createEscrow(orderId, adminAddress, amount) {
        try {
            if (!this.contract) await this.initialize();

            // Check if we're on the correct network (Sepolia)
            const network = await this.provider.getNetwork();
            if (network.chainId !== 11155111n) { // Sepolia chainId
                // Try to switch to Sepolia
                try {
                    await window.ethereum.request({
                        method: 'wallet_switchEthereumChain',
                        params: [{ chainId: '0xaa36a7' }], // Sepolia chainId in hex
                    });
                } catch (switchError) {
                    // This error code indicates that the chain has not been added to MetaMask
                    if (switchError.code === 4902) {
                        try {
                            await window.ethereum.request({
                                method: 'wallet_addEthereumChain',
                                params: [
                                    {
                                        chainId: '0xaa36a7',
                                        chainName: 'Sepolia',
                                        nativeCurrency: {
                                            name: 'ETH',
                                            symbol: 'ETH',
                                            decimals: 18
                                        },
                                        rpcUrls: ['https://sepolia.infura.io/v3/'],
                                        blockExplorerUrls: ['https://sepolia.etherscan.io']
                                    }
                                ]
                            });
                        } catch (addError) {
                            console.error('Failed to add Sepolia network:', addError);
                        }
                    }
                }
                
                // Wait a moment for the network switch to complete
                await new Promise(resolve => setTimeout(resolve, 1000));

                // Refresh the provider after network switch
                this.provider = new ethers.BrowserProvider(window.ethereum);
                this.signer = await this.provider.getSigner();
                this.contract = new ethers.Contract(
                    this.contractAddress,
                    RealEstateEscrowABI,
                    this.signer
                );
            }

            const tx = await this.contract.createEscrow(orderId, adminAddress, {
                value: ethers.parseEther(amount.toString())
            });
            await tx.wait();

            return {
                success: true,
                transaction: tx
            };
        } catch (error) {
            console.error('Create escrow error:', error);
            if (error.message.includes('insufficient funds')) {
                alert('Insufficient funds in your wallet. Please add more ETH.');
            } else if (error.message.includes('user rejected') || error.message.includes('User rejected')) {
                // User rejected the transaction, no need to show alert
                console.log('Transaction rejected by user');
            } else {
                alert('Failed to create escrow. Please try again.');
            }
            throw error;
        }
    }

    async signAgreement(orderId) {
        try {
            if (!this.contract) await this.initialize();

            const tx = await this.contract.signAgreement(orderId);
            await tx.wait();

            return {
                success: true,
                transaction: tx
            };
        } catch (error) {
            console.error('Sign agreement error:', error);
            throw error;
        }
    }

    async releaseFunds(orderId) {
        try {
            if (!this.contract) await this.initialize();

            const tx = await this.contract.releaseFunds(orderId);
            await tx.wait();

            return {
                success: true,
                transaction: tx
            };
        } catch (error) {
            console.error('Release funds error:', error);
            throw error;
        }
    }

    async refund(orderId) {
        try {
            if (!this.contract) await this.initialize();

            const tx = await this.contract.refund(orderId);
            await tx.wait();

            return {
                success: true,
                transaction: tx
            };
        } catch (error) {
            console.error('Refund error:', error);
            throw error;
        }
    }

    async getEscrow(orderId) {
        try {
            if (!this.contract) await this.initialize();

            const escrow = await this.contract.getEscrow(orderId);
            return {
                customer: escrow[0],
                admin: escrow[1],
                amount: ethers.formatEther(escrow[2]),
                customerSigned: escrow[3],
                adminSigned: escrow[4],
                released: escrow[5],
                refunded: escrow[6]
            };
        } catch (error) {
            console.error('Get escrow error:', error);
            throw error;
        }
    }
}
