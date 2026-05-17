@extends('admin.layouts.auth')

@section('title', 'تسجيل الدخول')

@section('content')
<div class="p-6">
    <div class="text-center mb-6">
        <div class="w-20 h-20 bg-gradient-to-br from-primary-500 to-primary-700 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
            <i class="fas fa-store text-white text-3xl"></i>
        </div>
        <h2 class="text-2xl font-bold text-secondary-800 dark:text-white">تسجيل الدخول</h2>
        <p class="text-secondary-500 dark:text-secondary-400 text-sm mt-1">أدخل بياناتك للوصول إلى لوحة التحكم</p>
    </div>
    
    <form action="{{ route('admin.login') }}" method="post">
        @csrf
        
        <div class="mb-4">
            <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">البريد الإلكتروني أو رقم الهاتف</label>
            <div class="relative">
                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400">
                    <i class="fas fa-user"></i>
                </span>
                <input type="text" name="login" class="w-full pr-10 pl-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-secondary-800 text-secondary-800 dark:text-white @error('login') border-red-500 @enderror" value="{{ old('login') }}" required autofocus>
            </div>
            @error('login')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="mb-4">
            <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">كلمة المرور</label>
            <div class="relative">
                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400">
                    <i class="fas fa-lock"></i>
                </span>
                <input type="password" name="password" class="w-full pr-10 pl-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-secondary-800 text-secondary-800 dark:text-white @error('password') border-red-500 @enderror" required>
            </div>
            @error('password')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <div class="flex items-center justify-between mb-6">
            <label class="flex items-center gap-2 cursor-pointer">
                <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded border-secondary-300 text-primary-500 focus:ring-primary-500">
                <span class="text-sm text-secondary-600 dark:text-secondary-400">تذكرني</span>
            </label>
            <a href="{{ route('admin.forgot') }}" class="text-sm text-primary-600 hover:text-primary-700 dark:text-primary-400">نسيت كلمة المرور؟</a>
        </div>
        
        <button type="submit" class="w-full py-3 bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white rounded-lg font-semibold transition-all">
            <i class="fas fa-sign-in-alt ml-2"></i>
            تسجيل الدخول
        </button>
    </form>
    
    <p class="text-center text-secondary-500 dark:text-secondary-400 text-xs mt-6">
        &copy; {{ date('Y') }} {{ config('app.name') }}. جميع الحقوق محفوظة
    </p>
</div>
@endsection