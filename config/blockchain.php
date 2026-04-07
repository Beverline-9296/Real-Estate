<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Blockchain Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains the configuration for interacting with the blockchain.
    |
    */

    // Admin wallet address (receives payments)
    'admin_address' => env('ADMIN_WALLET_ADDRESS', '0x123456789abcdef123456789abcdef123456789a'),

    // Smart contract address on the blockchain
    'contract_address' => env('VITE_CONTRACT_ADDRESS', ''),

    // Blockchain network (mainnet, sepolia, etc.)
    'network' => env('BLOCKCHAIN_NETWORK', 'sepolia'),
]; 