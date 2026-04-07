<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQs</title>
    <style>
    body{
        color: #03fce8;
        background:linear-gradient(180deg, #1a202c 0%, #2d3748 100%);
    }
    #nav {
        display: flex; 
        justify-content: space-between; 
        align-items: center;
        padding: 15px 40px; 
        border-bottom: 2px solid #ddd;
    
    }
    nav a{
        color: #03fce8;
        text-decoration: none; 
        margin: 0 10px;

    }
    .faq-answer{
        color:rgb(246, 252, 251);
    }

    </style>
</head>
<body style="font-family: Arial, sans-serif; margin: 0; padding: 0;">

    <!-- Navbar -->
    <div id="nav">
<h2 style="margin: 0;"></h2>
        <nav>
            <a href="{{ route('welcome') }}">Home</a>
            <a href="{{ route('faq') }}">FAQ</a>
            <a href="{{ route('about') }}">About</a>
            <a href="{{ route('contact') }}">Contact</a>
        </nav>
    </div>

    <!-- FAQ Section -->
    <div style="max-width: 800px; margin: 40px auto; padding: 20px;">
        <h1 style="font-size: 28px; text-transform: uppercase;">FAQs</h1>
        <h3 style="color: goldenrod; text-transform: uppercase;">Real Estate FAQ</h3>
        <div class="faq-item" style="border-bottom: 1px solid black; padding: 15px; cursor: pointer;" onclick="toggleFaq(0)">
                <strong>What is BlockEstate?</strong> <span style="float: right;">+</span>
                <p class="faq-answer" style="display: none; margin-top: 10px;">BlockEstate is a blockchain-based platform for secure and transparent real estate transactions.</p>
            </div>
            <div class="faq-item" style="border-bottom: 1px solid black; padding: 15px; cursor: pointer;" onclick="toggleFaq(1)">
                <strong>How does blockchain improve real estate?</strong> <span style="float: right;">+</span>
                <p class="faq-answer" style="display: none; margin-top: 10px;">It ensures tamper-proof records, automates contracts, and enables instant settlements, reducing costs and time.</p>
            </div>
            <div class="faq-item" style="border-bottom: 1px solid black; padding: 15px; cursor: pointer;" onclick="toggleFaq(2)">
                <strong>Do I need cryptocurrency to use BlockEstate?</strong> <span style="float: right;">+</span>
                <p class="faq-answer" style="display: none; margin-top: 10px;">Yes, transactions are processed in cryptocurrencies like Bitcoin and Ethereum via MetaMask.
            </div>
        <div style="border-top: 1px solid black;">
            <div class="faq-item" style="border-bottom: 1px solid black; padding: 15px; cursor: pointer;" onclick="toggleFaq(3)">
                <strong> What is a Smart Contract in Real Estate?</strong> <span style="float: right;">+</span>
                <p class="faq-answer" style="display: none; margin-top: 10px;">A smart contract is a self-executing digital agreement stored on a blockchain. In real estate, it automates property transactions, ensuring secure, transparent, and tamper-proof deals between buyers and sellers.</p>
            </div>

            <div class="faq-item" style="border-bottom: 1px solid black; padding: 15px; cursor: pointer;" onclick="toggleFaq(4)">
                <strong>How Does the Booking System Work?</strong> <span style="float: right;">+</span>
                <p class="faq-answer" style="display: none; margin-top: 10px;">1.Browse properties and select a listing.<br><br>
                2.Book the property by making a secure transaction using a smart contract.<br><br>
                3.Payment is held in escrow until all conditions are met.<br><br>
                4.Once verified, ownership transfer is automatically recorded on the blockchain.</p>
            </div>

            <div class="faq-item" style="border-bottom: 1px solid black; padding: 15px; cursor: pointer;" onclick="toggleFaq(5)">
                <strong>Is It Safe to Use Blockchain for Real Estate?</strong> <span style="float: right;">+</span>
                <p class="faq-answer" style="display: none; margin-top: 10px;">Yes! Blockchain ensures:<br><br>
                ✅ Transparency – No hidden fees or intermediaries.<br><br>
                ✅ Security – Data is encrypted and immutable.<br><br>
                ✅ Automation – Reduces paperwork and fraud risks.</p>
            </div>

            <div class="faq-item" style="border-bottom: 1px solid black; padding: 15px; cursor: pointer;" onclick="toggleFaq(6)">
                <strong>Can I Pay with Cryptocurrency?</strong> <span style="float: right;">+</span>
                <p class="faq-answer" style="display: none; margin-top: 10px;">Yes! <br><br>Our system supports: Bitcoin (BTC), Ethereum (ETH), and stablecoins (USDT, USDC). Traditional payment methods are also available.</p>
            </div>
            <div class="faq-item" style="border-bottom: 1px solid black; padding: 15px; cursor: pointer;" onclick="toggleFaq(7)">
                <strong>What Happens If a Buyer Cancels a Booking?</strong> <span style="float: right;">+</span>
                <p class="faq-answer" style="display: none; margin-top: 10px;">Our smart contract automates refunds based on booking policies:
                    <br><br>
            1.Before contract execution → Full refund. <br><br>
            2.After agreement is confirmed → Partial refund (deducting service fees).</p>
            </div>
            <div class="faq-item" style="border-bottom: 1px solid black; padding: 15px; cursor: pointer;" onclick="toggleFaq(8)">
                <strong>How does a blockchain-based booking system enhance security?</strong> <span style="float: right;">+</span>
                <p class="faq-answer" style="display: none; margin-top: 10px;">Blockchain's decentralized and immutable nature makes it extremely difficult to tamper with booking records. Each transaction is recorded on a public ledger, ensuring transparency and accountability. This eliminates the risk of fraudulent bookings or double-bookings.</p>
            </div>
            <div class="faq-item" style="border-bottom: 1px solid black; padding: 15px; cursor: pointer;" onclick="toggleFaq(9)">
                <strong> What are the benefits of using cryptocurrency for real estate bookings?</strong> <span style="float: right;">+</span>
                <p class="faq-answer" style="display: none; margin-top: 10px;">Cryptocurrency transactions can be faster and cheaper than traditional methods, especially for international bookings. They also offer increased privacy and security, reducing reliance on centralized payment processors. Smart contracts can automatically handle cryptocurrency payments and release booking rights upon confirmation.</p>
            </div>
            <div class="faq-item" style="border-bottom: 1px solid black; padding: 15px; cursor: pointer;" onclick="toggleFaq(10)">
                <strong> How do I know the property listing is genuine?</strong> <span style="float: right;">+</span>
                <p class="faq-answer" style="display: none; margin-top: 10px;">A blockchain-based system can link property ownership directly to the smart contract. This provides a verifiable chain of ownership, reducing the risk of fraudulent listings. Digital certificates and verified property data can be stored on the blockchain, further enhancing trust.</p>
            </div>
            <div class="faq-item" style="border-bottom: 1px solid black; padding: 15px; cursor: pointer;" onclick="toggleFaq(11)">
                <strong>What happens if there's a dispute regarding a booking?</strong> <span style="float: right;">+</span>
                <p class="faq-answer" style="display: none; margin-top: 10px;">The smart contract outlines the terms and conditions of the booking. If a dispute arises, the contract's code serves as the source of truth. Since the contract is immutable, it provides an objective record of the agreement, simplifying dispute resolution. Escrow mechanisms can also be built into smart contracts to hold funds until both parties agree on a resolution.</p>
            </div>
            <div class="faq-item" style="border-bottom: 1px solid black; padding: 15px; cursor: pointer;" onclick="toggleFaq(12)">
                <strong>How are booking fees and commissions handled?</strong> <span style="float: right;">+</span>
                <p class="faq-answer" style="display: none; margin-top: 10px;"> The smart contract can automatically manage booking fees and commissions. Upon successful booking, the contract can automatically distribute funds to the relevant parties (e.g., property owner, platform, agent) according to the pre-agreed terms.</p>
            </div>
        </div>
    </div>

    <script>
        function toggleFaq(index) {
            var answers = document.querySelectorAll('.faq-answer');
            var icons = document.querySelectorAll('.faq-item span');

            if (answers[index].style.display === "block") {
                answers[index].style.display = "none";
                icons[index].textContent = "+";
            } else {
                answers.forEach(ans => ans.style.display = "none");
                icons.forEach(icon => icon.textContent = "+");

                answers[index].style.display = "block";
                icons[index].textContent = "-";
            }
        }
    </script>

</body>
</html>
