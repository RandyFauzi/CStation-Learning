<!DOCTYPE html>
<html lang="id">
<head>
    <x-head-assets :title="trim($__env->yieldContent('title', 'CStation Learning'))" />
</head>
<body class="min-h-[100dvh] bg-[#FBF9F5] text-slate-900 antialiased flex items-center justify-center p-3 sm:p-6">
    @yield('content')
</body>
</html>
