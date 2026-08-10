<?php
namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckAdminRole
{
    public function handle(Request $request, Closure $next)
    {
        // Kiem tra da dang nhap chua va co phai admin khong
        if (Auth::check() && Auth::user()->role === 'admin') {
            return $next($request);
        }

        // Neu khong phai admin, chan lai bang loi 403
        abort(403, 'Bạn không có quyền truy cập khu vực Quản trị.');
    }
}
