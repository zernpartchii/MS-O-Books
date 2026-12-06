@extends('layouts.store')

@section('title', ($active ?? 'login') === 'login' ? 'Sign in' : 'Create account')

@section('content')
    <section class="auth-page">
        <div class="container">
            <div class="surface auth-card">
                <div class="row g-0">
                    <div class="col-md-5 d-none d-md-block">
                        @include('partials.auth-aside', ['reason' => session('url.intended') ? 'Sign in or create an account to continue where you left off.' : 'Welcome back! Sign in to track orders, save addresses and check out faster.'])
                    </div>
                    <div class="col-md-7">
                        <div class="p-4 p-lg-5 pb-lg-4">
                            <h1 class="h3 mb-1">{{ ($active ?? 'login') === 'login' ? 'Welcome back' : 'Create your account' }}</h1>
                            <p class="text-muted small mb-4">Browsing is open to everyone. You only need an account to check out.</p>
                            @include('partials.auth-forms', ['prefix' => 'page', 'active' => $active ?? 'login', 'redirectTo' => ''])
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
