@extends('templates.ui')
@section('title', 'تابلوهای کار شده در حوزه ی '.$title)

@section('main-content')

{{-- ======================= Projects ========================= --}}
@include('ui.components.project-card')

@endsection

@section('page-js')
<script>
</script>
@endsection