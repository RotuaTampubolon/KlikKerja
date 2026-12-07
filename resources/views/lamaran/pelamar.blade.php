
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Pelamar - KlikKerja</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f9;
            margin: 0;
            padding: 30px;
            color: #333;
        }

        .container {
            max-width: 1000px;
            margin: auto;
        }

        .header, .applicant-card {
            background: white;
            padding: 22px;
            border-radius: 10px;
            margin-bottom: 18px;
            box-shadow: 0 2px 8px rgba(0,0,0,0.06);
        }

        h1 {
            margin-top: 0;
        }

        .applicant-card {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 20px;
            flex-wrap: wrap;
        }

        .info p {
            margin: 7px 0;
        }

        .status {
            font-weight: bold;
            text-transform: capitalize;
        }

        .actions {
            display: flex;
            gap: 8px;
            flex-wrap: wrap;
        }

        button {
            border: none;
            border-radius: 6px;
            padding: 10px 15px;
            cursor: pointer;
            color: white;
        }

        .accept {
            background: #198754;
        }

        .reject {
            background: #dc3545;
        }

        .empty {
            background: white;
            padding: 25px;
            border-radius: 10px;
            text-align: center;
        }

        .message {
            background: #d1e7dd;
            padding: 12px;
            border-radius: 6px;
            margin-bottom: 15px;
        }

        .error {
            color: #dc3545;
            margin-bottom: 15px;
        }

        .pagination {
            margin-top: 20px;
        }
    </style>
</head>
<body>
<div class="container">

    <div class="header">
        <h1>Daftar Pelamar</h1>
        <h3>{{ $job->title }}</h3>
        <p>Total pelamar pada halaman ini: {{ $applicants->count() }}</p>

    </div>

    @if (session('status'))
        <div class="message">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="error">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @forelse ($applicants as $application)
        <div class="applicant-card">
            <div class="info">
                <h3>
                    {{ $application->seekerProfile->user->name ?? 'Nama tidak tersedia' }}
                </h3>


<a href="{{ route('job-postings.index') }}">Kembali ke Lowongan Saya</a>
                <p>
                    Tanggal melamar:
                    {{ $application->created_at->format('d-m-Y H:i') }}
                </p>

                <p>
                    Status:
                    <span class="status">
                        {{ $application->status->value }}
                    </span>
                </p>
            </div>

            @if (!$application->status->isFinal())
                <div class="actions">
                    <form method="POST"
                          action="{{ route('applicants.update', [$job, $application]) }}">
                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="status" value="accepted">

                        <button type="submit" class="accept">
                            Terima
                        </button>
                    </form>

                    <form method="POST"
                          action="{{ route('applicants.update', [$job, $application]) }}">
                        @csrf
                        @method('PATCH')

                        <input type="hidden" name="status" value="rejected">

                        <button type="submit" class="reject">
                            Tolak
                        </button>
                    </form>
                </div>
            @else
                <strong>Keputusan sudah diberikan.</strong>
            @endif
        </div>
    @empty
        <div class="empty">
            <p>Belum ada pelamar untuk lowongan ini.</p>
        </div>
    @endforelse

    <div class="pagination">
        {{ $applicants->links() }}
    </div>

</div>
</body>
</html>
