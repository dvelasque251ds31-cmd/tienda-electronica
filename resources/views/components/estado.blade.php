@props(['activo'])

<span class="badge-estado {{ $activo ? 'badge-activo' : 'badge-inactivo' }}">
    {{ $activo ? 'Activo' : 'Inactivo' }}
</span>