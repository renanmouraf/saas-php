<?php
$title = 'Create your account';
ob_start();
?>
<div class="min-h-screen flex items-center justify-center bg-gray-50 py-12 px-4 sm:px-6 lg:px-8">
    <div class="max-w-md w-full space-y-8">
        <div>
            <h2 class="mt-6 text-center text-3xl font-extrabold text-gray-900">
                Create your account
            </h2>
            <p class="mt-2 text-center text-sm text-gray-600">
                Or
                <a href="/login" class="font-medium text-primary-600 hover:text-primary-500">
                    sign in to existing account
                </a>
            </p>
        </div>

        <form class="mt-8 space-y-6" action="/register" method="POST" data-validate>
            <input type="hidden" name="csrf_token" value="<?php echo $csrf_token; ?>" />

            <div class="rounded-md shadow-sm -space-y-px">
                <div>
                    <label for="first_name" class="sr-only">First name</label>
                    <input id="first_name" name="first_name" type="text" autocomplete="given-name" required
                           class="input relative block w-full rounded-t-md"
                           placeholder="First name" value="<?php echo $_POST['first_name'] ?? ''; ?>">
                </div>
                <div>
                    <label for="last_name" class="sr-only">Last name</label>
                    <input id="last_name" name="last_name" type="text" autocomplete="family-name" required
                           class="input relative block w-full"
                           placeholder="Last name" value="<?php echo $_POST['last_name'] ?? ''; ?>">
                </div>
                <div>
                    <label for="email" class="sr-only">Email address</label>
                    <input id="email" name="email" type="email" autocomplete="email" required
                           class="input relative block w-full"
                           placeholder="Email address" value="<?php echo $_POST['email'] ?? ''; ?>">
                </div>
                <div>
                    <label for="password" class="sr-only">Password</label>
                    <input id="password" name="password" type="password" autocomplete="new-password" required
                           minlength="<?php echo PASSWORD_MIN_LENGTH; ?>"
                           class="input relative block w-full"
                           placeholder="Password (min <?php echo PASSWORD_MIN_LENGTH; ?> characters)">
                </div>
                <div>
                    <label for="confirm_password" class="sr-only">Confirm password</label>
                    <input id="confirm_password" name="confirm_password" type="password" autocomplete="new-password" required
                           data-confirm="#password"
                           class="input relative block w-full rounded-b-md"
                           placeholder="Confirm password">
                </div>
            </div>

            <div class="flex items-center">
                <input id="terms" name="terms" type="checkbox" required
                       class="h-4 w-4 text-primary-600 focus:ring-primary-500 border-gray-300 rounded">
                <label for="terms" class="ml-2 block text-sm text-gray-900">
                    I agree to the
                    <a href="/terms" class="text-primary-600 hover:text-primary-500">Terms of Service</a>
                    and
                    <a href="/privacy" class="text-primary-600 hover:text-primary-500">Privacy Policy</a>
                </label>
            </div>

            <div>
                <button type="submit" class="btn btn-primary w-full justify-center">
                    Create account
                </button>
            </div>

            <div class="mt-6">
                <div class="relative">
                    <div class="absolute inset-0 flex items-center">
                        <div class="w-full border-t border-gray-300"></div>
                    </div>
                    <div class="relative flex justify-center text-sm">
                        <span class="px-2 bg-gray-50 text-gray-500">Or register with</span>
                    </div>
                </div>

                <div class="mt-6">
                    <a href="/auth/google" class="w-full inline-flex justify-center py-2 px-4 border border-gray-300 rounded-md shadow-sm bg-white text-sm font-medium text-gray-500 hover:bg-gray-50">
                        <svg class="w-5 h-5" viewBox="0 0 24 24">
                            <path fill="currentColor" d="M22.56 12.25c0-.78-.07-1.53-.2-2.25H12v4.26h5.92c-.26 1.37-1.04 2.53-2.21 3.31v2.77h3.57c2.08-1.92 3.28-4.74 3.28-8.09z"/>
                            <path fill="currentColor" d="M12 23c2.97 0 5.46-.98 7.28-2.66l-3.57-2.77c-.98.66-2.23 1.06-3.71 1.06-2.86 0-5.29-1.93-6.16-4.53H2.18v2.84C3.99 20.53 7.7 23 12 23z"/>
                            <path fill="currentColor" d="M5.84 14.09c-.22-.66-.35-1.36-.35-2.09s.13-1.43.35-2.09V7.07H2.18C1.43 8.55 1 10.22 1 12s.43 3.45 1.18 4.93l2.85-2.22.81-.62z"/>
                            <path fill="currentColor" d="M12 5.38c1.62 0 3.06.56 4.21 1.64l3.15-3.15C17.45 2.09 14.97 1 12 1 7.7 1 3.99 3.47 2.18 7.07l3.66 2.84c.87-2.6 3.3-4.53 6.16-4.53z"/>
                        </svg>
                        <span class="ml-2">Sign up with Google</span>
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>
<?php
$content = ob_get_clean();
include __DIR__ . '/../base.php';
