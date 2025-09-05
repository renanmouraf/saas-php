<?php
$title = 'Premium Features';
ob_start();
?>
<div class="py-6">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="md:flex md:items-center md:justify-between">
            <div class="flex-1 min-w-0">
                <h1 class="text-2xl font-semibold text-gray-900">Premium Features</h1>
                <p class="mt-2 text-sm text-gray-600">
                    Access exclusive features available to premium subscribers
                </p>
            </div>
        </div>

        <div class="mt-8 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
            <?php foreach ($premium_content as $feature): ?>
                <div class="bg-white overflow-hidden shadow rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <svg class="h-8 w-8 text-primary-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                                </svg>
                            </div>
                            <div class="ml-5 w-0 flex-1">
                                <h3 class="text-lg font-medium text-gray-900"><?php echo $feature['title']; ?></h3>
                            </div>
                        </div>
                        <div class="mt-4">
                            <p class="text-sm text-gray-600"><?php echo $feature['description']; ?></p>
                        </div>
                        <div class="mt-4">
                            <ul class="text-sm text-gray-600 space-y-1">
                                <?php foreach ($feature['features'] as $item): ?>
                                    <li class="flex items-center">
                                        <svg class="h-4 w-4 text-green-500 mr-2" fill="currentColor" viewBox="0 0 20 20">
                                            <path fill-rule="evenodd" d="M16.707 5.293a1 1 0 010 1.414l-8 8a1 1 0 01-1.414 0l-4-4a1 1 0 011.414-1.414L8 12.586l7.293-7.293a1 1 0 011.414 0z" clip-rule="evenodd"/>
                                        </svg>
                                        <?php echo $item; ?>
                                    </li>
                                <?php endforeach; ?>
                            </ul>
                        </div>
                        <div class="mt-6">
                            <button class="btn btn-primary w-full justify-center">
                                Try Feature
                            </button>
                        </div>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>

        <!-- Sample Premium Content -->
        <div class="mt-8">
            <div class="bg-white shadow rounded-lg">
                <div class="px-4 py-5 sm:p-6">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 mb-4">Advanced Analytics Dashboard</h3>
                    <div class="bg-gray-50 rounded-lg p-6">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div class="text-center">
                                <div class="text-2xl font-bold text-primary-600">1,234</div>
                                <div class="text-sm text-gray-600">Total Users</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-green-600">$12,345</div>
                                <div class="text-sm text-gray-600">Revenue</div>
                            </div>
                            <div class="text-center">
                                <div class="text-2xl font-bold text-blue-600">98.5%</div>
                                <div class="text-sm text-gray-600">Uptime</div>
                            </div>
                        </div>
                        <div class="mt-6">
                            <div class="bg-white rounded p-4">
                                <h4 class="text-sm font-medium text-gray-900 mb-2">Activity Chart</h4>
                                <div class="h-32 bg-gradient-to-r from-primary-100 to-primary-200 rounded flex items-end justify-around px-2">
                                    <div class="w-6 bg-primary-600 rounded-t" style="height: 40%"></div>
                                    <div class="w-6 bg-primary-600 rounded-t" style="height: 60%"></div>
                                    <div class="w-6 bg-primary-600 rounded-t" style="height: 80%"></div>
                                    <div class="w-6 bg-primary-600 rounded-t" style="height: 70%"></div>
                                    <div class="w-6 bg-primary-600 rounded-t" style="height: 90%"></div>
                                    <div class="w-6 bg-primary-600 rounded-t" style="height: 50%"></div>
                                    <div class="w-6 bg-primary-600 rounded-t" style="height: 75%"></div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
<?php
$content = ob_get_clean();
include __DIR__ . '/../base.php';
