@if(session('status'))
    <div role="status" class="mb-6 rounded-xl border border-blue-200 bg-blue-50 p-4 text-sm text-slate-700">{{ session('status') }}</div>
@endif
@if($errors->any())
    <div role="alert" class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
        <ul class="list-inside list-disc space-y-1">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif
