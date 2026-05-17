@extends('admin.layouts.auth')

@section('title', 'إعادة تعيين كلمة المرور')

@section('content')
<div class="p-6">
    <div class="text-center mb-6">
        <div class="w-20 h-20 bg-gradient-to-br from-primary-500 to-primary-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
            <i class="fas fa-lock-open text-white text-3xl"></i>
        </div>
        <h2 class="text-2xl font-bold text-secondary-800 dark:text-white">إعادة تعيين كلمة المرور</h2>
        <p class="text-secondary-500 dark:text-secondary-400 text-sm mt-1">أدخل كلمة المرور الجديدة</p>
    </div>
    
    @if($errors->any())
        <div class="mb-4 p-3 bg-rose-100 dark:bg-rose-900/30 border-r-4 border-rose-500 text-rose-700 dark:text-rose-300 rounded-lg">
            <ul class="list-disc list-inside">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    
    <form action="{{ route('password.update') }}" method="post">
        @csrf
        <input type="hidden" name="token" value="{{ $token }}">
        
        <div class="mb-4">
            <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">البريد الإلكتروني</label>
            <div class="relative">
                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400">
                    <i class="fas fa-envelope"></i>
                </span>
                <input type="email" name="email" class="w-full pr-10 pl-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-lg bg-secondary-50 dark:bg-secondary-700 text-secondary-500 cursor-not-allowed" value="{{ $email ?? old('email') }}" readonly required>
            </div>
        </div>
        
        <div class="mb-4">
            <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">كلمة المرور الجديدة</label>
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
        
        <div class="mb-6">
            <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">تأكيد كلمة المرور</label>
            <div class="relative">
                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400">
                    <i class="fas fa-lock"></i>
                </span>
                <input type="password" name="password_confirmation" class="w-full pr-10 pl-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-secondary-800 text-secondary-800 dark:text-white" required>
            </div>
        </div>
        
        <button type="submit" class="w-full py-3 bg-gradient-to-r from-primary-500 to-primary-600 hover:from-primary-600 hover:to-primary-700 text-white rounded-lg font-semibold transition-all">
            <i class="fas fa-check-circle ml-2"></i>
            إعادة تعيين كلمة المرور
        </button>
    </form>
    
    <p class="text-center mt-6">
        <a href="{{ route('admin.login') }}" class="text-primary-600 hover:text-primary-700 text-sm">
            <i class="fas fa-arrow-right ml-1"></i>
            العودة لتسجيل الدخول
        </a>
    </p>
</div>
@endsection