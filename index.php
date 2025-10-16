<?php
require_once '../common/config.php'; // यह लाइन डेटाबेस कनेक्शन बनाती है

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}
$user_id = $_SESSION['user_id'];

// अब हम डेटाबेस का उपयोग कर सकते हैं क्योंकि कनेक्शन बन चुका है

// Fetch user's balance
$stmt = $conn->prepare("SELECT wallet_balance FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$stmt->bind_result($wallet_balance);
$stmt->fetch();
$stmt->close();

// Fetch investment products
$products_result = $conn->query("SELECT * FROM products WHERE status = 'active' ORDER BY price ASC LIMIT 4");

// Fetch active banners
$banners_result = $conn->query("SELECT image_url FROM banners WHERE status = 'active' ORDER BY created_at DESC");

// अब HTML हेडर को शामिल करें
require_once '../common/header.php';
?>

<!-- Header -->
<header class="bg-gray-900 p-4 shadow-md sticky top-0 z-40">
    <div class="flex justify-between items-center">
        <h1 class="text-xl font-bold text-orange-500">Adept Invest</h1>
        <div class="text-right">
            <span class="text-gray-400 text-sm">Balance</span>
            <p class="font-bold text-lg text-white">₹<?php echo number_format($wallet_balance, 2); ?></p>
        </div>
    </div>
</header>

<!-- Main Content -->
<main class="p-4 space-y-6">
    <!-- Banner Slider -->
    <div class="relative rounded-lg overflow-hidden h-40" x-data="{ activeSlide: 1, slideCount: <?php echo $banners_result->num_rows > 0 ? $banners_result->num_rows : 1; ?> }" x-init="setInterval(() => { activeSlide = activeSlide % slideCount + 1 }, 3000)">
        <?php if ($banners_result->num_rows > 0): ?>
            <?php $i = 1; while($banner = $banners_result->fetch_assoc()): ?>
                <div x-show="activeSlide === <?php echo $i; ?>" class="absolute inset-0 transition-opacity duration-500 ease-in-out">
                    <img src="../<?php echo htmlspecialchars($banner['image_url']); ?>" alt="Investment Banner" class="w-full h-full object-cover">
                    <div class="absolute inset-0 bg-black bg-opacity-40"></div>
                </div>
            <?php $i++; endwhile; ?>
        <?php else: ?>
             <div class="absolute inset-0">
                <img src="https://images.unsplash.com/photo-1621268958223-5a7a13039014?q=80&w=2070" alt="Default Banner" class="w-full h-full object-cover">
                 <div class="absolute inset-0 bg-black bg-opacity-40"></div>
            </div>
        <?php endif; ?>

        <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
             <h2 class="text-white text-2xl font-bold text-center drop-shadow-lg leading-tight">Earn Daily Income <br> With Adept Invest</h2>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="grid grid-cols-4 gap-4 text-center">
        <a href="wallet.php" class="flex flex-col items-center bg-gray-800 p-3 rounded-lg hover:bg-gray-700">
            <i class="fas fa-wallet text-2xl text-green-500"></i>
            <span class="text-xs mt-2 text-gray-300">Recharge</span>
        </a>
        <a href="wallet.php" class="flex flex-col items-center bg-gray-800 p-3 rounded-lg hover:bg-gray-700">
            <i class="fas fa-hand-holding-usd text-2xl text-orange-500"></i>
            <span class="text-xs mt-2 text-gray-300">Withdraw</span>
        </a>
        <a href="#" class="flex flex-col items-center bg-gray-800 p-3 rounded-lg hover:bg-gray-700">
            <i class="fas fa-calendar-check text-2xl text-blue-500"></i>
            <span class="text-xs mt-2 text-gray-300">Check-in</span>
        </a>
        <a href="team.php" class="flex flex-col items-center bg-gray-800 p-3 rounded-lg hover:bg-gray-700">
            <i class="fas fa-share-alt text-2xl text-purple-500"></i>
            <span class="text-xs mt-2 text-gray-300">Invite</span>
        </a>
    </div>

    <!-- Scrolling Marquee -->
    <div class="bg-gray-800 p-2 rounded-lg overflow-hidden">
        <div class="flex items-center">
            <i class="fas fa-bullhorn text-orange-500 mr-3"></i>
            <marquee class="text-gray-300 text-sm">
                <span>User ***123 just withdrew ₹5,000.</span>
                <span class="mx-4">|</span>
                <span>User ***456 just recharged ₹10,000.</span>
                 <span class="mx-4">|</span>
                <span>Welcome to Adept Invest, start your earning journey today!</span>
            </marquee>
        </div>
    </div>

    <!-- Recommended Plans -->
    <div>
        <h3 class="text-lg font-semibold text-white mb-4">Popular Plans</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <?php while ($product = $products_result->fetch_assoc()): ?>
            <div class="bg-gray-800 rounded-lg shadow-lg overflow-hidden">
                <div class="p-4">
                    <h4 class="text-xl font-bold text-orange-500"><?php echo htmlspecialchars($product['name']); ?></h4>
                    <div class="grid grid-cols-2 gap-4 mt-4 text-center">
                        <div>
                            <p class="text-gray-400 text-sm">Price</p>
                            <p class="font-bold text-white text-lg">₹<?php echo number_format($product['price']); ?></p>
                        </div>
                         <div>
                            <p class="text-gray-400 text-sm">Daily Income</p>
                            <p class="font-bold text-green-500 text-lg">₹<?php echo number_format($product['daily_income']); ?></p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-sm">Total Income</p>
                            <p class="font-bold text-white text-lg">₹<?php echo number_format($product['total_income']); ?></p>
                        </div>
                        <div>
                            <p class="text-gray-400 text-sm">Days</p>
                            <p class="font-bold text-white text-lg"><?php echo $product['duration_days']; ?></p>
                        </div>
                    </div>
                     <a href="plans.php" class="block w-full text-center bg-orange-600 hover:bg-orange-700 text-white font-bold py-2 px-4 rounded-md mt-4 transition duration-300">
                        View Plans
                    </a>
                </div>
            </div>
            <?php endwhile; ?>
        </div>
    </div>
    
     <!-- About Section -->
    <div class="bg-gray-800 p-4 rounded-lg">
        <h3 class="text-lg font-semibold text-white mb-2">About Company</h3>
        <p class="text-gray-400 text-sm leading-relaxed">
            Adept Invest is a leading platform for agricultural technology investments. We provide our users with stable and high-return investment products by focusing on modern farming equipment and technologies. Join us to build a wealthier future together.
        </p>
    </div>

</main>
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
<?php
$products_result->close();
$conn->close();
require_once '../common/bottom.php';
?>