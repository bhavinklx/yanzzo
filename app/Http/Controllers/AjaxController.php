<?php

namespace App\Http\Controllers;

use App\Helpers\SiteHelper;
use App\Models\Customer;
use App\Models\Favourite;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Str;

class AjaxController extends Controller
{
    public function __construct()
    {
        SiteHelper::loadSettings();
    }

    private function safeRedirectUrl(?string $encodedUri): string
    {
        if (empty($encodedUri)) {
            return url('/');
        }

        $decoded = base64_decode($encodedUri, true);
        if (!$decoded) {
            return url('/');
        }

        $appHost = parse_url(url('/'), PHP_URL_HOST);
        $targetHost = parse_url($decoded, PHP_URL_HOST);

        if ($targetHost === null && str_starts_with($decoded, '/')) {
            return url($decoded);
        }

        if ($targetHost && $appHost && strcasecmp($targetHost, $appHost) === 0) {
            return $decoded;
        }

        return url('/');
    }

    private function getNoReplyAddress(): string
    {
        if (defined('FROM_EMAIL') && FROM_EMAIL !== '') {
            return FROM_EMAIL;
        }

        return config('mail.from.address', 'no-reply@yanzzo.com') ?: 'no-reply@yanzzo.com';
    }

    public function validate_email(Request $request)
    {
        try {
            $email = strtolower(trim((string) $request->email));
            if ($email === '') {
                return response('Please enter your email');
            }
            if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
                return response('Please enter a valid email address');
            }
            if (Customer::where('customer_email', $email)->exists()) {
                return response('Email id already exist');
            }
            return response('');
        } catch (\Exception $e) {
            Log::error('Catch error validate_email: ' . $e->getMessage());
            return response('');
        }
    }

    public function validate_mobile(Request $request)
    {
        try {
            $mobile = preg_replace('/\D+/', '', (string) $request->mobile);
            if ($mobile === '' || strlen($mobile) < 10) {
                return response('Mobile number must be 10 digits.');
            }
            if (Customer::where('customer_mobile', $mobile)->exists()) {
                return response('Mobile Number already exist');
            }
            return response('');
        } catch (\Exception $e) {
            Log::error('Catch error validate_mobile: ' . $e->getMessage());
            return response('');
        }
    }

    public function validate_signup(Request $request)
    {
        try {
            $validator = Validator::make($request->all(), [
                'user_name' => 'required|string|max:120',
                'user_email' => 'required|email|max:255',
                'user_mobile' => 'required|digits:10',
                'user_password' => 'required|string|min:6',
            ]);

            if ($validator->fails()) {
                return response()->json(['message' => 'wrong', 'msg_text' => $validator->errors()->first()], 422);
            }

            $email = strtolower(trim($request->user_email));
            $mobile = trim($request->user_mobile);
            $name = strip_tags(ucwords(strtolower(trim($request->user_name))));

            if (Customer::where('customer_mobile', $mobile)->exists()) {
                return response()->json(['message' => 'wrong', 'msg_text' => 'Mobile Number already exist']);
            }
            if (Customer::where('customer_email', $email)->exists()) {
                return response()->json(['message' => 'wrong', 'msg_text' => 'Email id already exist']);
            }

            $otp = (string) random_int(100000, 999999);
            $lastOrder = Customer::orderBy('customer_id', 'DESC')->first();

            $customer = Customer::create([
                'customer_name' => $name,
                'customer_email' => $email,
                'customer_mobile' => $mobile,
                'customer_password' => Hash::make(trim($request->user_password)),
                'customer_created_ip' => $request->ip(),
                'customer_status' => '0',
                'customer_order' => (!empty($lastOrder)) ? $lastOrder->customer_order + 1 : 1,
                'customer_otp' => $otp,
                'customer_is_whatsapp' => $request->user_is_whatsapp ? '1' : '0',
                'created_at' => now(),
            ]);

            if (!$customer) {
                return response()->json(['message' => 'wrong', 'msg_text' => 'Registration failed. Please try again.'], 500);
            }

            Session::put('otp_pending_customer_id', $customer->customer_id);
            Session::put('otp_expires_at', now()->addMinutes(15)->timestamp);

            $last = e(substr($mobile, -4));
            $otp_form =
                '<div class="modal-header">
                    <h5 class="modal-title"><i class="feather-shield me-2 text-primary"></i>OTP Verify</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="post" id="otp_verify_form" name="otp_verify_form" onsubmit="return false;">
                        <div id="optFrm">
                            <input type="hidden" name="verify_mobile" id="verify_mobile" value="' . e(base64_encode($mobile)) . '">
                            <p style="margin-bottom: 0px;">OTP has been sent to ******<span id="mobile_id">' . $last . '</span></p>
                            <div class="mb-3">
                                <div class="input-space mb-0">
                                    <label class="form-label" for="user_otp">OTP</label>
                                    <input class="form-control mb-0" type="password" id="user_otp" name="user_otp" onkeypress="return isNumberKey(event);" maxlength="6">
                                </div>
                                <span class="help-block" id="uotp_msg"></span>
                            </div>
                            <button class="btn btn-primary w-100" type="button" id="verifyOtpBtn" name="verifyOtpBtn" onclick="return verify_otp();">Verify</button>
                        </div>
                        <div class="text-center" id="otpThankMsg" style="margin-top: 15px;"></div>
                    </form>
                </div>
                <div class="modal-footer" id="resend_otp" style="display: unset !important;">
                    <p style="text-align: center">Didn\'t receive code? <a href="javascript: void (0)" class="text-blue" onclick="resend_otp();">Resend</a></p>
                </div>';

            $homeController = new HomeController();
            $homeController->sendMail(
                $this->getNoReplyAddress(),
                $email,
                'Yanzzo',
                $name,
                'OTP for Yanzzo',
                'Your one time password (OTP) code for Yanzzo is: ' . $otp
            );

            return response()->json([
                'message' => 'success',
                'email' => $email,
                'otp_form' => $otp_form,
            ]);
        } catch (\Exception $e) {
            Log::error('Catch error validate_signup: ' . $e->getMessage());
            return response()->json(['message' => 'wrong', 'msg_text' => 'Unable to process registration.'], 500);
        }
    }

    public function resend_otp(Request $request)
    {
        try {
            $rateKey = 'resend-otp:' . $request->ip();
            if (RateLimiter::tooManyAttempts($rateKey, 5)) {
                return response()->json(['message' => 'wrong', 'msg_text' => 'Too many OTP requests. Please wait a minute.']);
            }
            RateLimiter::hit($rateKey, 120);

            $verifyTarget = base64_decode((string) $request->mobile, true);
            if (!$verifyTarget) {
                return response()->json(['message' => 'wrong']);
            }

            $customerDetail = Customer::where(function ($query) use ($verifyTarget) {
                $query->where('customer_email', $verifyTarget)->orWhere('customer_mobile', $verifyTarget);
            })->first();

            if (!$customerDetail) {
                return response()->json(['message' => 'wrong']);
            }

            // Generate a fresh non-empty OTP on resend so cleared OTPs cannot stay invalid/empty
            $otp = (string) random_int(100000, 999999);
            $customerDetail->update(['customer_otp' => $otp]);
            Session::put('otp_expires_at', now()->addMinutes(15)->timestamp);

            $homeController = new HomeController();
            $homeController->sendMail(
                $this->getNoReplyAddress(),
                $customerDetail->customer_email,
                'Yanzzo',
                $customerDetail->customer_name,
                'OTP for Yanzzo',
                'Your one time password (OTP) code for Yanzzo is: ' . $otp
            );

            return response()->json(['message' => 'success']);
        } catch (\Exception $e) {
            Log::error('Catch error resend_otp: ' . $e->getMessage());
            return response()->json(['message' => 'wrong']);
        }
    }

    public function verify_otp(Request $request)
    {
        $rateKey = 'verify-otp:' . $request->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            return response()->json(['message' => 'unauthorised', 'msg_text' => 'Too many invalid OTP attempts. Please try again later.']);
        }

        $validator = Validator::make($request->all(), [
            'verify_mobile' => 'required|string',
            'user_otp' => 'required|digits:6',
        ]);

        if ($validator->fails()) {
            RateLimiter::hit($rateKey, 300);
            return response()->json(['message' => 'wrong']);
        }

        $verifyTarget = base64_decode((string) $request->verify_mobile, true);
        if (!$verifyTarget) {
            RateLimiter::hit($rateKey, 300);
            return response()->json(['message' => 'wrong']);
        }

        $otpExpiresAt = Session::get('otp_expires_at');
        if ($otpExpiresAt && now()->timestamp > (int) $otpExpiresAt) {
            return response()->json(['message' => 'unauthorised', 'msg_text' => 'OTP has expired. Please request a new code.']);
        }

        $customerDetail = Customer::where(function ($query) use ($verifyTarget) {
            $query->where('customer_email', $verifyTarget)->orWhere('customer_mobile', $verifyTarget);
        })
            ->where('customer_otp', '!=', '')
            ->whereNotNull('customer_otp')
            ->where('customer_otp', (string) $request->user_otp)
            ->first();

        if (!$customerDetail) {
            RateLimiter::hit($rateKey, 300);
            return response()->json(['message' => 'wrong']);
        }

        RateLimiter::clear($rateKey);

        if ($customerDetail->customer_status == '0') {
            $customerDetail->customer_status = '1';
        }

        $resetToken = Str::random(40);
        if ($request->mode === 'forgot') {
            Session::put('password_reset_authorized', [
                'customer_id' => $customerDetail->customer_id,
                'token' => $resetToken,
                'expires_at' => now()->addMinutes(10)->timestamp,
            ]);
        }

        $reset_form =
            '<div class="modal-header">
                <h5 class="modal-title">Reset Password</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <form method="post" id="resetPass_form" name="resetPass_form" onsubmit="return false;">
                    <div class="ps-form__content" id="resetPassFrm">
                        <input type="hidden" name="reset_mobile" id="reset_mobile" value="' . e(base64_encode($customerDetail->customer_mobile)) . '">
                        <input type="hidden" name="reset_token" id="reset_token" value="' . e($resetToken) . '">
                        <div class="mb-3">
                            <div class="input-space mb-0">
                                <label class="form-label" for="resetpassword">Password</label>
                                <div class="position-relative">
                                    <input class="form-control mb-0" type="password" id="resetpassword" name="resetpassword" style="padding-right: 40px;">
                                    <span class="position-absolute" onclick="togglePasswordVisibility(\'resetpassword\', this)" style="right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #666;">
                                        <i class="far fa-eye-slash"></i>
                                    </span>
                                </div>
                            </div>
                            <span class="help-block" id="rpass_msg"></span>
                        </div>
                        <div class="mb-3">
                            <div class="input-space mb-0">
                                <label class="form-label" for="resetcpassword">Confirm Password</label>
                                <div class="position-relative">
                                    <input class="form-control mb-0" type="password" id="resetcpassword" name="resetcpassword" style="padding-right: 40px;">
                                    <span class="position-absolute" onclick="togglePasswordVisibility(\'resetcpassword\', this)" style="right: 15px; top: 50%; transform: translateY(-50%); cursor: pointer; color: #666;">
                                        <i class="far fa-eye-slash"></i>
                                    </span>
                                </div>
                            </div>
                            <span class="help-block" id="rcpass_msg"></span>
                        </div>
                        <button class="btn btn-primary w-100" type="button" id="resetPassBtn" name="resetPassBtn" onclick="return reset_password();">Reset Password</button>
                    </div>
                    <div class="text-center" id="fotpThankMsg" style="margin-top: 15px;"></div>
                </form>
            </div>';

        if ($request->mode !== 'forgot') {
            $request->session()->regenerate();
            Session::put('customer_id', $customerDetail->customer_id);
            Session::put('customer_name', $customerDetail->customer_name);
            Session::put('customer_email', $customerDetail->customer_email);
            Session::put('customer_phone', $customerDetail->customer_mobile);

            $customerDetail->customer_otp = '';
            $customerDetail->customer_last_login_date = now();
            $customerDetail->customer_last_login_ip = $request->ip();
            $customerDetail->save();
        } else {
            $customerDetail->customer_otp = '';
            $customerDetail->save();
        }

        Session::forget(['otp_pending_customer_id', 'otp_expires_at']);

        return response()->json([
            'message' => 'success',
            'redirect_url' => ($request->mode !== 'forgot') ? $this->safeRedirectUrl($request->input('URI')) : '',
            'reset_form' => $reset_form,
        ]);
    }

    public function validate_forgot(Request $request)
    {
        $rateKey = 'forgot-otp:' . $request->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 5)) {
            return response()->json(['message' => 'wrong', 'msg_text' => 'Too many password reset requests. Please try again shortly.']);
        }
        RateLimiter::hit($rateKey, 300);

        $email = strtolower(trim((string) $request->forgot_email));
        $customerDetail = Customer::where('customer_email', $email)->first();

        if ($customerDetail) {
            $otp = (string) random_int(100000, 999999);
            $customerDetail->update(['customer_otp' => $otp]);
            Session::put('otp_expires_at', now()->addMinutes(15)->timestamp);

            $emailParts = explode('@', $customerDetail->customer_email);
            $masked = e(substr($emailParts[0], 0, 2) . '****@' . ($emailParts[1] ?? ''));

            $otp_form =
                '<div class="modal-header">
                    <h5 class="modal-title">OTP Verify</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <form method="post" id="otp_verify_form" name="otp_verify_form" onsubmit="return false;">
                        <div class="ps-form__content" id="optFrm">
                            <input type="hidden" name="verify_mobile" id="verify_mobile" value="' . e(base64_encode($email)) . '">
                            <p style="margin-bottom: 0px;">OTP has been sent to <span id="mobile_id">' . $masked . '</span></p>
                            <div class="mb-3">
                                <div class="input-space mb-0">
                                    <label class="form-label" for="user_otp">OTP</label>
                                    <input class="form-control mb-0" type="password" id="user_otp" name="user_otp" onkeypress="return isNumberKey(event);" maxlength="6">
                                </div>
                                <span class="help-block" id="uotp_msg"></span>
                            </div>
                            <button class="btn btn-primary w-100" type="button" id="verifyOtpBtn" name="verifyOtpBtn" onclick="return forgot_password();">Verify</button>
                        </div>
                        <div class="text-center" id="fotpThankMsg" style="margin-top: 15px;"></div>
                    </form>
                </div>
                <div class="modal-footer" id="resend_otp" style="display: unset !important;">
                    <p style="text-align: center">Didn\'t receive code? <a href="javascript: void (0)" class="text-blue" onclick="resend_otp();">Resend</a></p>
                </div>';

            $homeController = new HomeController();
            $homeController->sendMail(
                $this->getNoReplyAddress(),
                $customerDetail->customer_email,
                'Yanzzo',
                $customerDetail->customer_name,
                'OTP for Yanzzo Password Reset',
                'Your one time password (OTP) code for Yanzzo is: ' . $otp
            );

            return response()->json([
                'message' => 'success',
                'email' => $customerDetail->customer_email,
                'otp_form' => $otp_form,
            ]);
        }

        return response()->json([
            'message' => 'wrong',
            'msg_text' => 'Email address not found. Please register your account.',
        ]);
    }

    public function reset_password(Request $request)
    {
        try {
            $resetAuth = Session::get('password_reset_authorized');
            $targetMobile = base64_decode((string) $request->reset_mobile, true);
            $submittedToken = (string) $request->input('reset_token', '');

            if (
                empty($resetAuth) ||
                empty($targetMobile) ||
                !hash_equals((string) ($resetAuth['token'] ?? ''), $submittedToken) ||
                now()->timestamp > (int) ($resetAuth['expires_at'] ?? 0)
            ) {
                return response()->json([
                    'message' => 'wrong',
                    'msg_text' => 'Your password reset session has expired. Please request a new OTP.',
                ]);
            }

            $validator = Validator::make($request->all(), [
                'resetpassword' => 'required|string|min:6',
            ]);
            if ($validator->fails()) {
                return response()->json(['message' => 'wrong', 'msg_text' => $validator->errors()->first()]);
            }

            $customerDetail = Customer::where('customer_id', $resetAuth['customer_id'])
                ->where('customer_mobile', $targetMobile)
                ->first();

            if ($customerDetail) {
                $customerDetail->update([
                    'customer_password' => Hash::make(trim($request->resetpassword)),
                    'customer_otp' => '',
                ]);

                Session::forget('password_reset_authorized');

                return response()->json([
                    'message' => 'success',
                    'msg_text' => 'Password reset Successfully',
                ]);
            }

            return response()->json(['message' => 'wrong', 'msg_text' => 'Error during reset password']);
        } catch (\Exception $e) {
            Log::error('Catch error reset_password: ' . $e->getMessage());
            return response()->json(['message' => 'wrong', 'msg_text' => 'Error during reset password']);
        }
    }

    public function validate_login(Request $request)
    {
        $rateKey = 'customer-login:' . $request->ip();
        if (RateLimiter::tooManyAttempts($rateKey, 10)) {
            return response()->json(['message' => 'wrong', 'msg_text' => 'Too many login attempts. Please try again later.']);
        }

        $username = trim((string) $request->input('username', ''));
        $password = trim((string) $request->input('userpassword', ''));

        if ($username === '' || $password === '') {
            return response()->json(['message' => 'wrong', 'msg_text' => 'Invalid mobile number or password']);
        }

        $result = Customer::where(function ($query) use ($username) {
            $query->where('customer_email', $username)->orWhere('customer_mobile', $username);
        })->first();

        $passwordMatches = false;
        if ($result) {
            $storedHash = (string) $result->customer_password;
            if (Str::startsWith($storedHash, ['$2y$', '$2b$', '$argon2'])) {
                $passwordMatches = Hash::check($password, $storedHash);
            } elseif (hash_equals($storedHash, md5($password))) {
                $passwordMatches = true;
                // Transparently upgrade legacy md5 password to bcrypt on login
                $result->customer_password = Hash::make($password);
            }
        }

        if ($result && $passwordMatches && $result->customer_status == '1') {
            RateLimiter::clear($rateKey);
            $request->session()->regenerate();

            Session::put('customer_id', $result->customer_id);
            Session::put('customer_name', $result->customer_name);
            Session::put('customer_email', $result->customer_email);
            Session::put('customer_phone', $result->customer_mobile);

            $result->customer_last_login_date = now();
            $result->customer_last_login_ip = $request->ip();
            $result->save();

            return response()->json([
                'message' => 'success',
                'redirect_url' => $this->safeRedirectUrl($request->input('URI')),
                'msg_text' => 'Login Successfully',
            ]);
        }

        RateLimiter::hit($rateKey, 300);

        if ($result && $passwordMatches && $result->customer_status == '0') {
            return response()->json([
                'message' => 'wrong',
                'msg_text' => 'Your account has not been activated yet. Please verify or reset your account.',
            ]);
        }

        return response()->json([
            'message' => 'wrong',
            'msg_text' => 'Invalid mobile number or password',
        ]);
    }

    public function logout(Request $request)
    {
        try {
            Session::forget(['customer_id', 'customer_name', 'customer_email', 'customer_phone', 'password_reset_authorized', 'otp_pending_customer_id', 'otp_expires_at']);
            $request->session()->regenerateToken();

            return response()->json(['message' => 'success']);
        } catch (\Exception $e) {
            Log::error('Catch error logout: ' . $e->getMessage());
            return response()->json(['message' => 'error'], 500);
        }
    }

    public function favourite_toggle(Request $request)
    {
        if (!Session::has('customer_id') || Session::get('customer_id') <= 0) {
            return response()->json(['message' => 'login_required']);
        }

        $customerId = Session::get('customer_id');
        $productId = (int) $request->product_id;

        $favourite = Favourite::where('customer_id', $customerId)
            ->where('product_id', $productId)
            ->first();

        if ($favourite) {
            $favourite->delete();
            return response()->json(['message' => 'removed']);
        }

        Favourite::create([
            'customer_id' => $customerId,
            'product_id' => $productId,
        ]);

        return response()->json(['message' => 'added']);
    }
}
