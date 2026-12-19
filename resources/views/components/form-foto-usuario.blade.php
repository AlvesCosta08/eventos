@props(['usuario'])

@php
    $autenticado = auth()->user();
    $podeEditar = $autenticado && (
        $autenticado->is($usuario)
        || $autenticado->can('update', $usuario)
    );

    $inputId = 'foto-' . \Illuminate\Support\Str::uuid();
@endphp

<section class="adtc-card min-w-0 p-4 sm:p-5" data-form-foto-usuario>
    <h3 class="text-base font-bold text-slate-900">
        Foto de perfil
    </h3>

    <div class="my-4 flex flex-col items-center gap-2">
        <x-avatar
            :usuario="$usuario"
            size="h-24 w-24"
            class="text-2xl"
        />

        <p class="max-w-full break-words text-center text-sm font-semibold text-slate-700">
            {{ $usuario->name }}
        </p>
    </div>

    @if($podeEditar)
        <form
            action="{{ route('usuarios.foto.update', $usuario) }}"
            method="POST"
            enctype="multipart/form-data"
            class="space-y-4"
        >
            @csrf
            @method('PUT')

            <div>
                <label for="{{ $inputId }}" class="block text-sm font-semibold text-slate-700">
                    Selecionar fotografia
                </label>

                <input
                    id="{{ $inputId }}"
                    type="file"
                    name="foto"
                    accept="image/jpeg,image/png,image/webp"
                    required
                    aria-describedby="{{ $inputId }}-ajuda"
                    class="mt-2 block w-full min-w-0 rounded-lg border border-slate-200 p-2 text-sm text-slate-700 file:mr-2 file:rounded-md file:border-0 file:bg-blue-50 file:px-2 file:py-2 file:font-semibold file:text-blue-700"
                >

                <p id="{{ $inputId }}-ajuda" class="mt-2 text-xs leading-relaxed text-slate-500">
                    JPG, PNG ou WebP. Máximo de 2 MB e 3000 × 3000 pixels.
                </p>

                @error('foto')
                    <p role="alert" class="mt-2 break-words text-sm text-red-700">
                        {{ $message }}
                    </p>
                @enderror
            </div>

            <div data-foto-preview hidden class="rounded-lg bg-slate-50 p-3 text-center">
                <p class="mb-2 text-xs font-semibold text-slate-600">Pré-visualização</p>
                <img data-foto-preview-imagem
                     alt="Pré-visualização da nova fotografia"
                     class="mx-auto h-24 w-24 rounded-full object-cover">
            </div>

            <button
                type="submit"
                class="adtc-button-primary flex min-h-[44px] w-full items-center justify-center"
            >
                Salvar fotografia
            </button>
        </form>

        @if($usuario->foto)
            <form
                method="POST"
                action="{{ route('usuarios.foto.destroy', $usuario) }}"
                class="mt-3"
                onsubmit="return confirm('Deseja remover a fotografia?')"
            >
                @csrf
                @method('DELETE')

                <button
                    type="submit"
                    class="min-h-[44px] w-full rounded-lg border border-red-200 px-4 py-3 text-sm font-semibold text-red-700 transition-colors hover:bg-red-50"
                >
                    Remover fotografia
                </button>
            </form>
        @endif
    @endif
</section>

<script>
    (() => {
        const section = document.currentScript.previousElementSibling;

        if (!section || !section.hasAttribute('data-form-foto-usuario')) {
            return;
        }

        const input = section.querySelector('input[name="foto"]');
        const preview = section.querySelector('[data-foto-preview]');
        const image = section.querySelector('[data-foto-preview-imagem]');

        if (!input || !preview || !image) {
            return;
        }

        let objectUrl = null;

        function resetPreview() {
            if (objectUrl) {
                URL.revokeObjectURL(objectUrl);
                objectUrl = null;
            }

            image.removeAttribute('src');
            preview.hidden = true;
        }

        input.addEventListener('change', () => {
            resetPreview();

            const file = input.files[0];

            if (!file || !['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 2 * 1024 * 1024) {
                return;
            }

            objectUrl = URL.createObjectURL(file);
            image.src = objectUrl;
            preview.hidden = false;
        });

        image.addEventListener('error', resetPreview);
        window.addEventListener('pagehide', resetPreview);
    })();
</script>