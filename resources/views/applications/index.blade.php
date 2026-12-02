<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>My Applications | JobTrack</title>
</head>
<body>

    <h1>My Job Applications</h1>

    @if(session('success'))
        <p style="color: green;">
            {{ session('success') }}
        </p>
    @endif
    <a href="{{ route('applications.create') }}">+ Add Application</a>

    <hr>

    @if($applications->isEmpty())
        <p>You haven't added any job applications yet.</p>
    @else
        <table border="1" cellpadding="10">
            <thead>
                <tr>
                    <th>Job Title</th>
                    <th>Company</th>
                    <th>Status</th>
                    <th>Employment Type</th>
                    <th>Work Setup</th>
                    <th>Applied Date</th>
                    <th>Actions</th>
                </tr>
            </thead>

            <tbody>
                @foreach($applications as $application)
                    <tr>
                        <td>
                            <a href="{{ route('applications.show', $application->id) }}">
                                {{ $application->job_title }}
                            </a>
                        </td>
                        <td>{{ $application->company->company_name }}</td>
                        <td>{{ $application->status }}</td>
                        <td>{{ $application->employment_type ?? 'N/A' }}</td>
                        <td>{{ $application->work_setup ?? 'N/A' }}</td>
                        <td>
                            {{ $application->applied_at?->format('M d, Y') ?? 'N/A' }}
                        </td>
                        <td>
                            <a href="{{ route('applications.edit', $application->id) }}">
                                Edit Application
                            </a>
                            <form
                                action="{{ route('applications.destroy', $application->id) }}"
                                method="POST"
                                onsubmit="return confirm('Are you sure you want to delete this job application? This action cannot be undone.');"
                            >
                                @csrf
                                @method('DELETE')

                                <button type="submit">
                                    Delete Application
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