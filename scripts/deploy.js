const hre = require("hardhat");

async function main() {
  const [deployer, seller, arbiter] = await hre.ethers.getSigners();
  const Escrow = await hre.ethers.getContractFactory("Escrow");
  const escrow = await Escrow.deploy(seller.address, arbiter.address);
  await escrow.waitForDeployment();
  console.log("Escrow deployed to:", escrow.target);
}

main().catch((error) => {
  console.error(error);
  process.exitCode = 1;
});