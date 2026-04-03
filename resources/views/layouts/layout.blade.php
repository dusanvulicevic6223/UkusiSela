<!DOCTYPE html>
<html lang="sr-Latn">
@include ("fixed.head")

<body>
@include("fixed.navigation")
@if (request()->routeIs('home') || request()->routeIs('contact') || request()->routeIs('products'))
    @include('fixed.header')
@endif
@yield("content")
@include("fixed.footer")
@include("fixed.scripts")
</body>
</html>
