@extends('admin.layouts.auth')

@section('title', 'نسيت كلمة المرور')

@section('content')
<div class="p-6">
    <div class="text-center mb-6">
        <div class="w-20 h-20 bg-gradient-to-br from-amber-500 to-amber-600 rounded-2xl flex items-center justify-center mx-auto mb-4 shadow-lg">
            <i class="fas fa-key text-white text-3xl"></i>
        </div>
        <h2 class="text-2xl font-bold text-secondary-800 dark:text-white">نسيت كلمة المرور؟</h2>
        <p class="text-secondary-500 dark:text-secondary-400 text-sm mt-1">أدخل بريدك الإلكتروني لإعادة تعيين كلمة المرور</p>
    </div>
    
    @if(session('success'))
        <div class="mb-4 p-3 bg-emerald-100 dark:bg-emerald-900/30 border-r-4 border-emerald-500 text-emerald-700 dark:text-emerald-300 rounded-lg">
            {{ session('success') }}
        </div>
    @endif
    
    @if(session('error'))
        <div class="mb-4 p-3 bg-rose-100 dark:bg-rose-900/30 border-r-4 border-rose-500 text-rose-700 dark:text-rose-300 rounded-lg">
            {{ session('error') }}
        </div>
    @endif
    
    <form action="{{ route('admin.forgot') }}" method="post">
        @csrf
        
        <div class="mb-6">
            <label class="block text-sm font-semibold text-secondary-700 dark:text-secondary-300 mb-2">البريد الإلكتروني</label>
            <div class="relative">
                <span class="absolute right-3 top-1/2 -translate-y-1/2 text-secondary-400">
                    <i class="fas fa-envelope"></i>
                </span>
                <input type="email" name="email" class="w-full pr-10 pl-4 py-3 border border-secondary-300 dark:border-secondary-600 rounded-lg focus:ring-2 focus:ring-primary-500 focus:border-primary-500 bg-white dark:bg-secondary-800 text-secondary-800 dark:text-white @error('email') border-red-500 @enderror" value="{{ old('email') }}" required>
            </div>
            @error('email')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>
        
        <button type="submit" class="w-full py-3 bg-gradient-to-r from-amber-500 to-amber-600 hover:from-amber-600 hover:to-amber-700 text-white rounded-lg font-semibold transition-all">
            <i class="fas fa-paper-plane ml-2"></i>
            إرسال رابط إعادة تعيين كلمة المرور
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