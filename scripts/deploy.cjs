const hre = require("hardhat");

async function main() {
  console.log("Starting deployment...");

  const [deployer] = await hre.ethers.getSigners();
  console.log("Deploying contracts with account:", deployer.address);

  const RealEstateEscrow = await hre.ethers.getContractFactory("RealEstateEscrow");
  const escrow = await RealEstateEscrow.deploy();
  
  await escrow.waitForDeployment();
  const escrowAddress = await escrow.getAddress();

  console.log("RealEstateEscrow deployed to:", escrowAddress);
  console.log("Deployment completed!");

  // Wait for a few block confirmations
  await escrow.deploymentTransaction.wait(5);
  console.log("Confirmed with 5 blocks!");

  // Verify the contract on Etherscan
  if (process.env.ETHERSCAN_API_KEY) {
    console.log("Verifying contract on Etherscan...");
    try {
      await hre.run("verify:verify", {
        address: escrowAddress,
        constructorArguments: []
      });
      console.log("Contract verified on Etherscan!");
    } catch (error) {
      console.log("Error verifying contract:", error);
    }
  }
}

main().catch((error) => {
  console.error(error);
  process.exitCode = 1;
});