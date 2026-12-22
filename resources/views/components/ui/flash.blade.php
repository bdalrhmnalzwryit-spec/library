@if (session('success'))
    <div class="alert alert-success" role="status">
        <x-ui.icon name="check" />
        <span>{{ session('success') }}</span>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-error" role="alert">
        <x-ui.icon name="alert" />
        <span>{{ session('error') }}</span>
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-error" role="alert">
        <x-ui.icon name="alert" />
        <div>
            <strong>يرجى مراجعة البيانات المدخلة:</strong>
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    </div>
@endif
