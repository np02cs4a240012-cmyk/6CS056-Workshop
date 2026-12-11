@if ($errors->any())
    <div style="color: red; margin-bottom: 15px;">
        <strong>Please fix these errors:</strong>

        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif