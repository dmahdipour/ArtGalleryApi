@extends('templates.ui')
@section('title', 'سمفونی رنگ (تابلوها)')
@section('describe','siteDescribe')

@section('main-content')

{{-- ======================= FILTERS ========================= --}}
@include('ui.components.filter')

{{-- ======================= Projects ========================= --}}
@include('ui.components.project-card')

@endsection

@section('page-js')
<script>
</script>
@endsection