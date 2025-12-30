<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Carbon;

class ForgotPasswordController extends Controller
{
    public function showLinkRequestForm()
    {
        return view('admin.password.email');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:admins,email']);

        $token = Str::random(64);

        DB::table('admin_password_resets')->updateOrInsert(
            ['email' => $request->email],
            ['token' => $token, 'created_at' => Carbon::now()]
        );

        $resetLink = route('password.reset', $token) . '?email=' . urlencode($request->email);

        Mail::raw("Reset your admin password: $resetLink", function ($message) use ($request) {
            $message->to($request->email)
                    ->subject('Admin Password Reset');
        });

        return back()->with('status', 'Reset link sent to your email.');
    }
}