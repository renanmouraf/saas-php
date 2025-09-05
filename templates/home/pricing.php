<?php
$title = 'Pricing';
ob_start();
?>
<div class="bg-gray-50 py-12">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <h1 class="text-4xl font-extrabold text-gray-900 sm:text-5xl">
                Simple, transparent pricing
            </h1>
            <p class="mt-4 text-xl text-gray-600">
                Choose the plan that's right for you
            </p>
        </div>

        <div class="mt-16 grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($plans as $plan): ?>
                <div class="bg-white rounded-lg shadow-md divide-y divide-gray-200">
                    <div class="p-6">
                        <h2 class="text-lg leading-6 font-medium text-gray-900"><?php echo $plan['name']; ?></h2>
                        <p class="mt-4 text-sm text-gray-500">
                            <?php if ($plan['price'] == 0): ?>
                                Perfect for getting started
                            <?php else: ?>
                                Everything you need to scale
                            <?php endif; ?>
                        </p>
                        <p class="mt-8">
                            <span class="text-4xl font-extrabold text-gray-900">$<?php echo $plan['price']; ?></span>
                            <span class="text-base font-medium text-gray-500">/<?php echo $plan['interval']; ?></span>
                        </p>

                        <?php if ($plan['popular']): ?>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-primary-100 text-primary-800 mt-4">
                                Most popular
                            </span>
                        <?php endif; ?>

                        <a href="<?php echo $plan['price'] == 0 ? '/register' : '#'; ?>"
                           class="mt-8 block w-full bg-primary-600 border border-transparent rounded-md py-2 px-4 text-center font-medium text-white hover:bg-primary-700 <?php echo $plan['popular'] ? 'ring-2 ring-primary-600' : ''; ?>">
                            <?php echo $plan['price'] == 0 ? 'Get started' : 'Subscribe'; ?>
                        </a>
                    </div>

                    <div class="pt-6 pb-8 px-6">
                        <h3 class="text-xs font-medium text-gray-900 tracking-wide uppercase">
                            What's included
                        </h3>
                        <ul class="mt-6 space-y-4">
                            <?php foreach ($plan['features'] as $feature): ?>
                                <li class="flex">
                                    <svg class="flex-shrink-0 h-5 w-5 text-green-500" fill="currentColor" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                    </svg>
                                    <span class="ml-3 text-sm text-gray-500"><?php echo $feature; ?></span>
                                </li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <div class="mt-16 text-center">
            <p class="text-gray-600">
                All plans include 24/7 support and a 30-day money-back guarantee.
            </p>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
include __DIR__ . '/../base.php';
