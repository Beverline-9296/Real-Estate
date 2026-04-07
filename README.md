# Real Estate Blockchain Platform

A comprehensive real estate marketplace built with Laravel that integrates blockchain technology for secure property transactions through smart contract-based escrow systems.

## Overview

This platform enables users to list, search, and purchase real estate properties with blockchain-powered escrow functionality. It supports multiple property types (sale, rental, booking) and includes features like user authentication, property management, cart functionality, messaging, and administrative controls.

## Key Features

### 🏠 Property Management
- **Property Listings**: Support for sale, rental, and booking properties
- **Advanced Filtering**: Filter by type, listing type, status, location
- **Image Management**: Multiple property images with primary image support
- **Property Views & Favorites**: Track property views and user favorites

### 👥 User Management
- **Role-based Access**: Admin, customer, and agent roles
- **KYC Verification**: Know Your Customer verification system
- **Wallet Integration**: Ethereum wallet address support
- **User Profiles**: Comprehensive user profiles with contact information

### 🛒 E-commerce Features
- **Shopping Cart**: Add properties to cart for purchase
- **Order Management**: Complete order lifecycle from creation to completion
- **Transaction History**: Detailed transaction records

### ⛓️ Blockchain Integration
- **Smart Contract Escrow**: Secure property transactions using Solidity contracts
- **Ethereum Network**: Deployed on Sepolia testnet with mainnet support
- **Web3 Integration**: PHP Web3 library and Ethers.js for blockchain interaction
- **Admin Oversight**: Admin signatures required for fund releases

### 💬 Communication
- **Property Inquiries**: Direct messaging between buyers and sellers
- **Message System**: Built-in messaging for property discussions
- **Contact Forms**: General contact functionality

### 📊 Admin Dashboard
- **Analytics**: Revenue tracking, user statistics, property counts
- **User Management**: Admin controls for user accounts
- **Order Oversight**: Monitor and manage all orders
- **Transaction Monitoring**: Track blockchain transactions

## Technology Stack

### Backend
- **Laravel 11**: PHP framework for robust web application development
- **MySQL**: Database for storing application data
- **Laravel Sanctum**: API authentication
- **Laravel Breeze**: Authentication scaffolding

### Frontend
- **Tailwind CSS**: Utility-first CSS framework
- **Alpine.js**: Lightweight JavaScript framework
- **Vite**: Fast build tool and development server
- **Axios**: HTTP client for API requests

### Blockchain
- **Solidity 0.8.19**: Smart contract programming language
- **Hardhat**: Ethereum development environment
- **Ethers.js**: Ethereum JavaScript library
- **Web3.php**: PHP Ethereum library
- **Sepolia Testnet**: Ethereum test network

### Development Tools
- **Composer**: PHP dependency management
- **NPM**: Node.js package management
- **PHPUnit**: Testing framework
- **Laravel Pint**: Code style fixer

## Installation

1. **Clone the repository**
   ```bash
   git clone <repository-url>
   cd PROJECT254
   ```

2. **Install PHP dependencies**
   ```bash
   composer install
   ```

3. **Install Node.js dependencies**
   ```bash
   npm install
   ```

4. **Environment Setup**
   ```bash
   cp .env.example .env
   php artisan key:generate
   ```

5. **Database Setup**
   ```bash
   php artisan migrate
   php artisan db:seed
   ```

6. **Blockchain Configuration**
   - Set up your Ethereum wallet private key in `.env`
   - Configure Sepolia RPC URL and Etherscan API key
   - Deploy the smart contract and update contract address

7. **Build Assets**
   ```bash
   npm run build
   ```

8. **Start the Application**
   ```bash
   php artisan serve
   npm run dev
   ```

## Smart Contract

The platform uses a custom `RealEstateEscrow.sol` contract that provides:
- Secure fund holding during transactions
- Multi-signature release mechanism (customer + admin)
- Refund functionality for failed transactions
- Event logging for transparency

## Database Schema

### Key Models
- **User**: User accounts with roles and wallet addresses
- **Property**: Property listings with pricing and details
- **Order**: Purchase orders linking users to properties
- **Transaction**: Blockchain transaction records
- **Cart/CartItem**: Shopping cart functionality
- **Message**: User communication system
- **PropertyInquiry**: Property-specific inquiries

## API Endpoints

The application provides RESTful APIs for:
- Property CRUD operations
- User management
- Order processing
- Transaction monitoring
- Message handling

## Security Features

- **Role-based Access Control**: Different permissions for user types
- **KYC Verification**: Identity verification for users
- **Blockchain Security**: Immutable transaction records
- **CSRF Protection**: Laravel's built-in CSRF protection
- **Input Validation**: Comprehensive request validation

## Testing

Run the test suite with PHPUnit:
```bash
php artisan test
```

## Deployment

The application includes deployment scripts in the `scripts/` directory for production deployment.

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests if applicable
5. Submit a pull request

## License

This project is licensed under the MIT License.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
