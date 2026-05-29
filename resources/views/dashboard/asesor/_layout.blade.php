@php $active = 'dashboard'; @endphp
@include('dashboard.asesor._layout', ['active' => $active, 'pageTitle' => 'Mi Dashboard'])

@push('content')
{{-- Este archivo usa el layout de _layout.blade.php directamente --}}
@endpush
