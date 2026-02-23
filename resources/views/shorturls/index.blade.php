<x-app-layout>
    <div style="padding:20px">

        <h2>Short URL Management</h2>

        <p>
            Logged in as:
            <strong>{{ auth()->user()->role }}</strong>
        </p>

        @if(session('success'))
            <div style="color:green">
                {{ session('success') }}
            </div>
        @endif

        @can('create', App\Models\ShortUrl::class)
            <hr>
            <h3>Create Short URL</h3>

            <form method="POST" action="{{ route('shorturls.store') }}">
                @csrf

                <input type="text"
                       name="original_url"
                       placeholder="Enter full URL"
                       value="{{ old('original_url') }}"
                       style="width:300px">

                @error('original_url')
                    <div style="color:red">{{ $message }}</div>
                @enderror

                <button type="submit">
                    Create
                </button>
            </form>
        @endcan

        <hr>
        <h3>All URLs</h3>

        @forelse($urls as $url)
            <div style="margin-bottom:15px;">
                <div>
                    <strong>Original:</strong>
                    {{ $url->original_url }}
                </div>

                <div>
                    <strong>Short:</strong>
                    <a href="{{ url('/s/'.$url->short_code) }}" target="_blank">
                        {{ url('/s/'.$url->short_code) }}
                    </a>
                </div>

                <div>
                    <strong>Created By:</strong>
                    {{ $url->user->name }}
                </div>

                <hr>
            </div>
        @empty
            <p>No URLs found.</p>
        @endforelse

    </div>
</x-app-layout>