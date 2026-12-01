@extends($activeTemplate.'layouts.frontend')

@section('content')
<style>
.breadcumb {
    display: none !important;
}

.corp-auth-section {
    min-height: calc(100vh - 120px);
    background-color: #f8fafc;
    background-image:
        radial-gradient(circle at 10% 20%, rgba(195, 0, 9, 0.03) 0%, transparent 40%),
        radial-gradient(circle at 90% 80%, rgba(37, 99, 235, 0.03) 0%, transparent 40%);
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 72px 20px 60px;
}

@media (max-width: 576px) {
    .corp-auth-section {
        min-height: auto;
        padding: 48px 16px 44px;
    }
}
</style>

<section class="corp-auth-section">
    @include($activeTemplate.'components.auth_login_card', ['isModal' => false, 'idPrefix' => ''])
</section>
@endsection