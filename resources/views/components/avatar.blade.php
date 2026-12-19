@props([
    'usuario',
    'size' => 'h-10 w-10',
])

@php
    $nomeUsuario = trim((string) $usuario->name);

    $iniciais = collect(preg_split('/\s+/', $nomeUsuario))
        ->filter()
        ->take(2)
        ->map(fn ($nome) => mb_strtoupper(mb_substr($nome, 0, 1)))
        ->implode('');

    $autenticado = auth()->user();

    $podeVisualizar = $autenticado && (
        $autenticado->is($usuario)
        || $autenticado->can('view', $usuario)
        || $autenticado->can('update', $usuario)
    );
@endphp

<div
    role="img"
    aria-label="Avatar de {{ $nomeUsuario }}"
    {{ $attributes->class([
        $size,
        'relative inline-flex shrink-0 items-center justify-center overflow-hidden rounded-full bg-blue-100 font-bold text-blue-700',
    ]) }}
>
    <span aria-hidden="true">{{ $iniciais ?: '?' }}</span>

    @if($usuario->foto && $podeVisualizar)
        <img
            src="{{ route('usuarios.foto.show', $usuario) }}"
            alt=""
            class="absolute inset-0 h-full w-full object-cover"
            onerror="this.remove()"
        >
    @endif
</div>