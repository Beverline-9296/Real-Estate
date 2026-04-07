// SPDX-License-Identifier: MIT
pragma solidity ^0.8.19;

contract RealEstateEscrow {
    struct Escrow {
        uint256 orderId;
        address payable customer;
        address payable seller;
        address payable admin;
        uint256 amount;
        bool customerSigned;
        bool adminSigned;
        bool released;
        bool refunded;
    }

    mapping(uint256 => Escrow) public escrows;
    
    event EscrowCreated(uint256 orderId, address customer, address seller, address admin, uint256 amount);
    event Signed(uint256 orderId, address signer, string role);
    event FundsReleased(uint256 orderId, uint256 amount);
    event FundsRefunded(uint256 orderId, uint256 amount);

    function createEscrow(uint256 _orderId, address payable _seller, address payable _admin) external payable {
        require(msg.value > 0, "Amount must be greater than 0");
        require(escrows[_orderId].amount == 0, "Escrow already exists");
        
        escrows[_orderId] = Escrow({
            orderId: _orderId,
            customer: payable(msg.sender),
            seller: _seller,
            admin: _admin,
            amount: msg.value,
            customerSigned: false,
            adminSigned: false,
            released: false,
            refunded: false
        });
        
        emit EscrowCreated(_orderId, msg.sender, _seller, _admin, msg.value);
    }

    function signAgreement(uint256 _orderId) external {
        Escrow storage escrow = escrows[_orderId];
        require(escrow.amount > 0, "Escrow does not exist");
        require(!escrow.released && !escrow.refunded, "Funds already released or refunded");
        require(msg.sender == escrow.customer || msg.sender == escrow.admin, "Unauthorized");
        
        if (msg.sender == escrow.customer) {
            require(!escrow.customerSigned, "Customer already signed");
            escrow.customerSigned = true;
            emit Signed(_orderId, msg.sender, "customer");
        } else {
            require(!escrow.adminSigned, "Admin already signed");
            escrow.adminSigned = true;
            emit Signed(_orderId, msg.sender, "admin");
        }

        if (escrow.customerSigned && escrow.adminSigned) {
            releaseFunds(_orderId);
        }
    }

    function releaseFunds(uint256 _orderId) internal {
        Escrow storage escrow = escrows[_orderId];
        require(escrow.customerSigned && escrow.adminSigned, "Both parties must sign");
        require(!escrow.released, "Funds already released");
        
        escrow.released = true;
        uint256 amount = escrow.amount;
        escrow.amount = 0;
        escrow.seller.transfer(amount);
        emit FundsReleased(_orderId, amount);
    }

    function refund(uint256 _orderId) external {
        Escrow storage escrow = escrows[_orderId];
        require(escrow.amount > 0, "Escrow does not exist");
        require(!escrow.released && !escrow.refunded, "Funds already released or refunded");
        require(msg.sender == escrow.admin, "Only admin can refund");
        
        escrow.refunded = true;
        uint256 amount = escrow.amount;
        escrow.amount = 0;
        escrow.customer.transfer(amount);
        emit FundsRefunded(_orderId, amount);
    }

    function getEscrow(uint256 _orderId) external view returns (
        address customer,
        address seller,
        address admin,
        uint256 amount,
        bool customerSigned,
        bool adminSigned,
        bool released,
        bool refunded
    ) {
        Escrow storage escrow = escrows[_orderId];
        return (
            escrow.customer,
            escrow.seller,
            escrow.admin,
            escrow.amount,
            escrow.customerSigned,
            escrow.adminSigned,
            escrow.released,
            escrow.refunded
        );
    }
}