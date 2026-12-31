<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lab Work 9 - Laravel Helpers</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f4f7fb; color: #1e293b; }
        .navbar { background: #172554; }
        .navbar-brand { color: white !important; font-weight: 700; }
        .page { padding-top: 35px; padding-bottom: 45px; }
        .card { border: 0; border-radius: 14px; box-shadow: 0 6px 24px rgba(15,23,42,.06); }
        .section-title { font-weight: 700; }
        .code-name { color: #3347a9; font-family: monospace; }
        .example-row { padding: 12px 0; border-bottom: 1px solid #edf0f5; }
        .example-row:last-child { border-bottom: 0; }
        .result { overflow-wrap: anywhere; }
    </style>
</head>
<body>
<nav class="navbar navbar-dark">
    <div class="container">
        <a class="navbar-brand" href="{{ route('lab9.index') }}">Laravel Lab Work 9</a>
        <span class="text-white-50 small">Message Bags • String Helpers • trans_choice()</span>
    </div>
</nav>

<main class="container page">
    <div class="mb-4">
        <h1 class="h3 fw-bold">Laravel Helper Functions Demo</h1>
        <p class="text-secondary mb-0">Practical implementation of three Laravel features.</p>
    </div>

    {{-- Normal session flash message --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    <div class="row g-4">
        <div class="col-lg-6">
            <section class="card h-100">
                <div class="card-body p-4">
                    <h2 class="h5 section-title">1. Message Bags</h2>
                    <p class="text-secondary small">Submit the form empty to see validation errors in the named message bag.</p>

                    {{-- Named error bag: profileForm --}}
                    @if ($errors->profileForm->any())
                        <div class="alert alert-danger">
                            <strong>Please correct these errors:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach ($errors->profileForm->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form method="POST" action="{{ route('lab9.submit') }}">
                        @csrf
                        <div class="mb-3">
                            <label class="form-label">Name</label>
                            <input type="text" name="name" value="{{ old('name') }}" class="form-control" placeholder="Enter your name">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="text" name="email" value="{{ old('email') }}" class="form-control" placeholder="Enter your email">
                        </div>
                        <div class="mb-3">
                            <label class="form-label">Message</label>
                            <textarea name="message" rows="3" class="form-control" placeholder="Write at least 10 characters">{{ old('message') }}</textarea>
                        </div>
                        <button class="btn btn-primary" type="submit">Submit Form</button>
                    </form>
                    <hr>
                    <p class="small text-secondary mb-0">
                        Controller uses <code>withErrors($validator, 'profileForm')</code>.
                        Success is shown using <code>session('success')</code>.
                    </p>
                </div>
            </section>
        </div>

        <div class="col-lg-6">
            <section class="card h-100">
                <div class="card-body p-4">
                    <h2 class="h5 section-title">2. String Helper Functions</h2>
                    <p class="text-secondary small">These examples are generated using Laravel's Str class.</p>

                    @foreach ($stringExamples as $label => $value)
                        <div class="example-row">
                            <div class="small fw-semibold">{{ $label }}</div>
                            <div class="result">{{ $value }}</div>
                        </div>
                    @endforeach
                </div>
            </section>
        </div>

        <div class="col-12">
            <section class="card">
                <div class="card-body p-4">
                    <h2 class="h5 section-title">3. trans_choice() — Singular and Plural</h2>
                    <p class="text-secondary small">Laravel selects the correct translation according to the number.</p>
                    <div class="row g-3">
                        @foreach ([0, 1, 2, 5] as $count)
                            <div class="col-6 col-md-3">
                                <div class="p-3 rounded bg-light">
                                    <div class="small text-secondary">Count: {{ $count }}</div>
                                    <strong>{{ trans_choice('messages.items', $count, ['count' => $count]) }}</strong>
                                </div>
                            </div>
                        @endforeach
                    </div>
                    <p class="small text-secondary mt-3 mb-0">
                        Translation file: <code>lang/en/messages.php</code>.
                        Example: <code>trans_choice('messages.items', $count)</code>.
                    </p>
                </div>
            </section>
        </div>
    </div>
</main>
</body>
</html>
