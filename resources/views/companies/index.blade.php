<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Companies | JobTrack</title>
</head>
<body>

    <h1>My Companies</h1>

    <a href="{{ route('companies.create') }}">
        + Add Company
    </a>

    <hr>

    @if($companies->isEmpty())

        <p>You haven't added any companies yet.</p>

    @else
    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif

    @if(session('error'))
        <p style="color: red;">
            {{ session('error') }}
        </p>
    @endif

        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>Company Name</th>
                    <th>Website</th>
                    <th>Email</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($companies as $company)
                    <tr>
                        <td>{{ $company->company_name }}</td>

                        <td>
                            {{ $company->company_website ?? 'N/A' }}
                        </td>

                        <td>
                            {{ $company->company_email ?? 'N/A' }}
                        </td>

                        <td>
                            <a href="{{ route('companies.edit', $company->id) }}">
                                Edit
                            </a>

                            <form
                                action="{{ route('companies.destroy', $company->id) }}"
                                method="POST"
                                style="display:inline;"
                            >
                                @csrf
                                @method('DELETE')

                                <button
                                    type="submit"
                                    onclick="return confirm('Are you sure you want to delete this company?')"
                                >
                                    Delete
                                </button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>

        </table>

    @endif

</body>
</html>